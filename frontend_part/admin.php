<?php
require 'config.php';
exiger_admin();

$moi = utilisateur();
$erreurs = [];

/* =========================================================
   ACTIONS (chaque formulaire envoie un champ "action")
   ========================================================= */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    // ---------- Ajouter un jeu ----------
    if ($action === 'ajouter_jeu') {
        $nom = trim($_POST['nom'] ?? '');
        $genre = trim($_POST['genre'] ?? '');
        $plateforme = trim($_POST['plateforme'] ?? '');
        $editeur = trim($_POST['editeur'] ?? '');
        $date_sortie = $_POST['date_sortie'] ?? '';
        $image = null;

        if ($nom === '' || $genre === '' || $plateforme === '') {
            $erreurs[] = 'Le nom, le genre et la plateforme sont obligatoires.';
        }

        // Envoi de la jaquette (facultatif)
        if (!empty($_FILES['image']['name'])) {
            $extension = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
            if (!in_array($extension, ['jpg', 'jpeg', 'png', 'webp'])) {
                $erreurs[] = "L'image doit être en JPG, PNG ou WEBP.";
            } elseif ($_FILES['image']['error'] !== UPLOAD_ERR_OK || !getimagesize($_FILES['image']['tmp_name'])) {
                $erreurs[] = "L'image n'a pas pu être envoyée.";
            } else {
                // Nom de fichier propre : "Elden Ring" -> "elden-ring-1734187000.jpg"
                $nom_fichier = strtolower(trim(preg_replace('/[^a-zA-Z0-9]+/', '-', $nom), '-'));
                $image = $nom_fichier . '-' . time() . '.' . $extension;
            }
        }

        if (!$erreurs) {
            if ($image) {
                move_uploaded_file($_FILES['image']['tmp_name'], __DIR__ . '/img/' . $image);
            }
            $requete = $pdo->prepare('INSERT INTO jeux (nom, genre, plateforme, editeur, date_sortie, image) VALUES (:nom, :genre, :plateforme, :editeur, :date_sortie, :image)');
            $requete->execute([
                'nom'         => $nom,
                'genre'       => $genre,
                'plateforme'  => $plateforme,
                'editeur'     => $editeur ?: null,
                'date_sortie' => $date_sortie ?: null,
                'image'       => $image,
            ]);
            message_flash('Le jeu "' . $nom . '" a été ajouté.');
            rediriger('admin.php');
        }
    }

    // ---------- Supprimer un jeu (ses critiques sont supprimées aussi : ON DELETE CASCADE) ----------
    if ($action === 'supprimer_jeu') {
        $requete = $pdo->prepare('DELETE FROM jeux WHERE id = :id');
        $requete->execute(['id' => (int) $_POST['id']]);
        message_flash('Le jeu a été supprimé.');
        rediriger('admin.php');
    }

    // ---------- Changer le rôle d'un utilisateur ----------
    if ($action === 'changer_role') {
        $id = (int) $_POST['id'];
        $role = $_POST['role'] ?? '';
        if ($id == $moi['id']) {
            message_flash('Vous ne pouvez pas changer votre propre rôle.', 'erreur');
        } elseif (in_array($role, ['utilisateur', 'critique', 'admin'])) {
            $requete = $pdo->prepare('UPDATE users SET role = :role WHERE id = :id');
            $requete->execute(['role' => $role, 'id' => $id]);
            message_flash('Le rôle a été modifié.');
        }
        rediriger('admin.php');
    }

    // ---------- Supprimer un utilisateur ----------
    if ($action === 'supprimer_user') {
        $id = (int) $_POST['id'];
        if ($id == $moi['id']) {
            message_flash('Vous ne pouvez pas supprimer votre propre compte ici.', 'erreur');
        } else {
            $requete = $pdo->prepare('DELETE FROM users WHERE id = :id');
            $requete->execute(['id' => $id]);
            message_flash("L'utilisateur a été supprimé.");
        }
        rediriger('admin.php');
    }
}

/* =========================================================
   DONNÉES À AFFICHER
   ========================================================= */
$users = $pdo->query(
    'SELECT u.id, u.pseudo, u.email, u.role, COUNT(c.id) AS nb_critiques
     FROM users u LEFT JOIN critiques c ON c.id_user = u.id
     GROUP BY u.id ORDER BY u.id'
)->fetchAll();

$jeux = $pdo->query(sql_jeux() . ' GROUP BY j.id ORDER BY j.id')->fetchAll();

$titre = 'Administration';
$page = 'admin';
require 'includes/header.php';
?>

<main class="conteneur">
    <div class="titre-page">
        <h1>Administration</h1>
        <p><?= count($users) ?> utilisateurs · <?= count($jeux) ?> jeux</p>
    </div>

    <!-- ===== AJOUTER UN JEU ===== -->
    <section class="section">
        <div class="section-titre">
            <h2>Ajouter un jeu</h2>
        </div>

        <?php if ($erreurs): ?>
            <div class="message message-erreur">
                <?php foreach ($erreurs as $erreur): ?>
                    <?= e($erreur) ?><br>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form action="admin.php" method="post" enctype="multipart/form-data" class="formulaire-admin">
            <input type="hidden" name="action" value="ajouter_jeu">
            <div class="champ">
                <label for="nom">Nom *</label>
                <input type="text" id="nom" name="nom" maxlength="150" required>
            </div>
            <div class="champ">
                <label for="genre">Genre *</label>
                <input type="text" id="genre" name="genre" maxlength="80" required>
            </div>
            <div class="champ">
                <label for="plateforme">Plateforme(s) *</label>
                <input type="text" id="plateforme" name="plateforme" maxlength="100" placeholder="PC, PlayStation, Xbox" required>
            </div>
            <div class="champ">
                <label for="editeur">Éditeur</label>
                <input type="text" id="editeur" name="editeur" maxlength="100">
            </div>
            <div class="champ">
                <label for="date_sortie">Date de sortie</label>
                <input type="date" id="date_sortie" name="date_sortie">
            </div>
            <div class="champ">
                <label for="image">Jaquette</label>
                <input type="file" id="image" name="image" accept=".jpg,.jpeg,.png,.webp">
            </div>
            <button type="submit" class="btn btn-principal">Ajouter le jeu</button>
        </form>
    </section>

    <!-- ===== UTILISATEURS ===== -->
    <section class="section">
        <div class="section-titre">
            <h2>Utilisateurs</h2>
        </div>
        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle tableau-admin">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Pseudo</th>
                        <th>Email</th>
                        <th>Critiques</th>
                        <th>Rôle</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $u): ?>
                        <tr>
                            <td><?= $u['id'] ?></td>
                            <td><a href="profil.php?id=<?= $u['id'] ?>"><?= e($u['pseudo']) ?></a></td>
                            <td><?= e($u['email']) ?></td>
                            <td><?= $u['nb_critiques'] ?></td>
                            <?php if ($u['id'] == $moi['id']): ?>
                                <td><?= e($u['role']) ?> (vous)</td>
                                <td></td>
                            <?php else: ?>
                                <td>
                                    <form action="admin.php" method="post" class="actions">
                                        <input type="hidden" name="action" value="changer_role">
                                        <input type="hidden" name="id" value="<?= $u['id'] ?>">
                                        <select name="role">
                                            <?php foreach (['utilisateur', 'critique', 'admin'] as $r): ?>
                                                <option value="<?= $r ?>" <?= $u['role'] === $r ? 'selected' : '' ?>><?= $r ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                        <button type="submit" class="btn btn-contour btn-petit">Enregistrer</button>
                                    </form>
                                </td>
                                <td>
                                    <form action="admin.php" method="post" onsubmit="return confirm('Supprimer cet utilisateur et toutes ses critiques ?');">
                                        <input type="hidden" name="action" value="supprimer_user">
                                        <input type="hidden" name="id" value="<?= $u['id'] ?>">
                                        <button type="submit" class="btn btn-danger btn-petit">Supprimer</button>
                                    </form>
                                </td>
                            <?php endif; ?>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>

    <!-- ===== JEUX ===== -->
    <section class="section">
        <div class="section-titre">
            <h2>Jeux</h2>
        </div>
        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle tableau-admin">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nom</th>
                        <th>Genre</th>
                        <th>Éditeur</th>
                        <th>Sortie</th>
                        <th>Critiques</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($jeux as $j): ?>
                        <tr>
                            <td><?= $j['id'] ?></td>
                            <td><a href="critiques.php?jeu=<?= (int) $j['id'] ?>"><?= e($j['nom']) ?></a></td>
                            <td><?= e($j['genre']) ?></td>
                            <td><?= e($j['editeur']) ?></td>
                            <td><?= $j['date_sortie'] ? date_courte($j['date_sortie']) : '' ?></td>
                            <td><?= $j['nb_critiques'] ?></td>
                            <td>
                                <form action="admin.php" method="post" onsubmit="return confirm('Supprimer ce jeu et toutes ses critiques ?');">
                                    <input type="hidden" name="action" value="supprimer_jeu">
                                    <input type="hidden" name="id" value="<?= $j['id'] ?>">
                                    <button type="submit" class="btn btn-danger btn-petit">Supprimer</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>
</main>

<?php require 'includes/footer.php'; ?>
