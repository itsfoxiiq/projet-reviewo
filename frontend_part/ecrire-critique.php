<?php
require 'config.php';
exiger_connexion();

$moi = utilisateur();
$erreurs = [];

// Mode modification si on reçoit ?id=... (critique existante)
$id_critique = (int) ($_GET['id'] ?? $_POST['id'] ?? 0);
$critique = null;

if ($id_critique) {
    $requete = $pdo->prepare('SELECT * FROM critiques WHERE id = :id');
    $requete->execute(['id' => $id_critique]);
    $critique = $requete->fetch();

    // Seul l'auteur ou un admin peut modifier
    if (!$critique || ($critique['id_user'] != $moi['id'] && !est_admin())) {
        message_flash("Vous ne pouvez pas modifier cette critique.", 'erreur');
        rediriger('critiques.php');
    }
}

// Valeurs du formulaire (vides, ou celles de la critique à modifier)
$valeurs = [
    'id_jeu'  => $critique['id_jeu'] ?? (int) ($_GET['id_jeu'] ?? 0),
    'titre'   => $critique['titre'] ?? '',
    'note'    => $critique['note'] ?? 5,
    'contenu' => $critique['contenu'] ?? '',
];

// ---------- Envoi du formulaire ----------
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $valeurs = [
        'id_jeu'  => (int) ($_POST['id_jeu'] ?? 0),
        'titre'   => trim($_POST['titre'] ?? ''),
        'note'    => (int) ($_POST['note'] ?? -1),
        'contenu' => trim($_POST['contenu'] ?? ''),
    ];

    // Vérifications
    $requete = $pdo->prepare('SELECT id FROM jeux WHERE id = :id');
    $requete->execute(['id' => $valeurs['id_jeu']]);
    if (!$requete->fetch()) {
        $erreurs[] = 'Choisissez un jeu.';
    }
    if ($valeurs['titre'] === '' || mb_strlen($valeurs['titre']) > 150) {
        $erreurs[] = 'Le titre est obligatoire (150 caractères maximum).';
    }
    if ($valeurs['note'] < 0 || $valeurs['note'] > 10) {
        $erreurs[] = 'La note doit être comprise entre 0 et 10.';
    }
    if (mb_strlen($valeurs['contenu']) < 20) {
        $erreurs[] = 'Votre critique doit faire au moins 20 caractères.';
    }

    if (!$erreurs) {
        if ($critique) {
            $requete = $pdo->prepare('UPDATE critiques SET id_jeu = :id_jeu, titre = :titre, note = :note, contenu = :contenu WHERE id = :id');
            $requete->execute($valeurs + ['id' => $critique['id']]);
            message_flash('Votre critique a été modifiée.');
        } else {
            $requete = $pdo->prepare('INSERT INTO critiques (id_jeu, titre, note, contenu, id_user) VALUES (:id_jeu, :titre, :note, :contenu, :id_user)');
            $requete->execute($valeurs + ['id_user' => $moi['id']]);
            message_flash('Votre critique a été publiée.');
        }
        rediriger('jeu.php?id=' . $valeurs['id_jeu']);
    }
}

$liste_jeux = $pdo->query('SELECT id, nom FROM jeux ORDER BY nom')->fetchAll();

$titre = $critique ? 'Modifier ma critique' : 'Écrire une critique';
$page = 'ecrire';
require 'includes/header.php';
?>

<main class="conteneur">
    <div class="boite-formulaire large">
        <h1><?= $critique ? 'Modifier ma critique' : 'Écrire une critique' ?></h1>
        <p>Votre critique sera visible sur la page du jeu.</p>

        <?php if ($erreurs): ?>
            <div class="message message-erreur">
                <?php foreach ($erreurs as $erreur): ?>
                    <?= e($erreur) ?><br>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form action="ecrire-critique.php" method="post">
            <?php if ($critique): ?>
                <input type="hidden" name="id" value="<?= $critique['id'] ?>">
            <?php endif; ?>

            <div class="champ">
                <label for="id_jeu">Jeu</label>
                <select id="id_jeu" name="id_jeu" required>
                    <option value="">-- Choisir un jeu --</option>
                    <?php foreach ($liste_jeux as $j): ?>
                        <option value="<?= $j['id'] ?>" <?= $j['id'] == $valeurs['id_jeu'] ? 'selected' : '' ?>><?= e($j['nom']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="champ">
                <label for="titre">Titre de la critique</label>
                <input type="text" id="titre" name="titre" maxlength="150" placeholder="Ex : Un chef-d'œuvre du genre" value="<?= e($valeurs['titre']) ?>" required>
            </div>

            <div class="champ">
                <label for="note">Note</label>
                <div class="choix-note">
                    <input type="range" id="note" name="note" min="0" max="10" value="<?= (int) $valeurs['note'] ?>"
                           oninput="valeurNote.value = this.value + ' / 10'">
                    <output id="valeurNote"><?= (int) $valeurs['note'] ?> / 10</output>
                </div>
            </div>

            <div class="champ">
                <label for="contenu">Votre critique</label>
                <textarea id="contenu" name="contenu" placeholder="Qu'avez-vous pensé du gameplay, de l'histoire, des graphismes ?" required><?= e($valeurs['contenu']) ?></textarea>
            </div>

            <button type="submit" class="btn btn-principal btn-large">
                <?= $critique ? 'Enregistrer les modifications' : 'Publier la critique' ?>
            </button>
        </form>
    </div>
</main>

<?php require 'includes/footer.php'; ?>
