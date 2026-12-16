<?php
require 'config.php';
exiger_critique(); // connecté ET rôle critique ou admin

$moi = utilisateur();
$erreurs = [];

/* ---------- Modification : ecrire-critique.php?id=... ---------- */
$id = (int) ($_GET['id'] ?? $_POST['id'] ?? 0);
$critique = null;

if ($id > 0) {
    $critique = $critiqueController->show($id);

    // Seuls l'auteur et l'admin peuvent modifier une critique
    if (!$critique || ($critique['id_user'] != $moi['id'] && !est_admin())) {
        message_flash("Cette critique n'existe pas ou ne vous appartient pas.", 'erreur');
        rediriger('critiques.php');
    }
}

// Valeurs du formulaire : envoyées, sinon celles de la critique, sinon vides
$valeurs = [
    'id_jeu'  => (int) ($_POST['id_jeu'] ?? $critique['id_jeu'] ?? $_GET['jeu'] ?? 0),
    'titre'   => trim($_POST['titre'] ?? $critique['titre'] ?? ''),
    'note'    => (int) ($_POST['note'] ?? $critique['note'] ?? 5),
    'contenu' => trim($_POST['contenu'] ?? $critique['contenu'] ?? ''),
];

$jeux = $pdo->query('SELECT id, nom FROM jeux ORDER BY nom')->fetchAll();

/* ---------- Envoi du formulaire ---------- */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $ids_jeux = array_column($jeux, 'id');

    if (!in_array($valeurs['id_jeu'], array_map('intval', $ids_jeux), true)) {
        $erreurs[] = 'Choisissez un jeu.';
    }
    if ($valeurs['titre'] === '') {
        $erreurs[] = 'Le titre est obligatoire.';
    } elseif (strlen($valeurs['titre']) > 150) {
        $erreurs[] = 'Le titre ne doit pas dépasser 150 caractères.';
    }
    if ($valeurs['note'] < 0 || $valeurs['note'] > 10) {
        $erreurs[] = 'La note doit être comprise entre 0 et 10.';
    }
    if (strlen($valeurs['contenu']) < 1) {
        $erreurs[] = 'Veuillez entrer un contenu pour la critique.';
    }

    if (!$erreurs) {
        try {
            if ($critique) {
                $critiqueController->update(
                    $id,
                    $valeurs['titre'],
                    $valeurs['contenu'],
                    $valeurs['note'],
                    (int) $moi['id'],
                    $valeurs['id_jeu'],
                    $moi['role']
                );
                message_flash('Votre critique a été modifiée.');
            } else {
                $critiqueController->store(
                    $valeurs['titre'],
                    $valeurs['contenu'],
                    $valeurs['note'],
                    (int) $moi['id'],
                    $valeurs['id_jeu'],
                    $moi['role']
                );
                message_flash('Votre critique a été publiée.');
            }
            rediriger('critiques.php?jeu=' . $valeurs['id_jeu']);
        } catch (InvalidArgumentException $exception) {
            // Règles du backend (rôle, validation) : on affiche le message sur le formulaire
            $erreurs[] = $exception->getMessage();
        }
    }
}

$titre = $critique ? 'Modifier ma critique' : 'Écrire une critique';
$page = 'ecrire';
require 'includes/header.php';
?>

<main class="conteneur">
    <div class="boite-formulaire large">
        <h1><?= $critique ? 'Modifier la critique' : 'Écrire une critique' ?></h1>
        <p>Donnez une note de 0 à 10 et expliquez votre avis.</p>

        <?php if ($erreurs): ?>
            <div class="message message-erreur">
                <?php foreach ($erreurs as $erreur): ?>
                    <?= e($erreur) ?><br>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form action="ecrire-critique.php" method="post">
            <?php if ($critique): ?>
                <input type="hidden" name="id" value="<?= $id ?>">
            <?php endif; ?>

            <div class="champ">
                <label for="id_jeu">Jeu *</label>
                <select id="id_jeu" name="id_jeu" required>
                    <option value="">Choisir un jeu</option>
                    <?php foreach ($jeux as $j): ?>
                        <option value="<?= (int) $j['id'] ?>" <?= $j['id'] == $valeurs['id_jeu'] ? 'selected' : '' ?>><?= e($j['nom']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="champ">
                <label for="titre">Titre *</label>
                <input type="text" id="titre" name="titre" maxlength="150" value="<?= e($valeurs['titre']) ?>" required>
            </div>

            <div class="champ">
                <label for="note">Note *</label>
                <div class="choix-note">
                    <input type="range" id="note" name="note" min="0" max="10" step="1" value="<?= $valeurs['note'] ?>"
                           oninput="document.getElementById('note-affichee').value = this.value + ' / 10'">
                    <output id="note-affichee" for="note"><?= $valeurs['note'] ?> / 10</output>
                </div>
            </div>

            <div class="champ">
                <label for="contenu">Votre critique *</label>
                <textarea id="contenu" name="contenu" minlength="1" required><?= e($valeurs['contenu']) ?></textarea>
                <p class="aide">Veuillez entrer un contenu pour la critique.</p>
            </div>

            <button type="submit" class="btn btn-principal btn-large"><?= $critique ? 'Enregistrer les modifications' : 'Publier la critique' ?></button>
        </form>
    </div>
</main>

<?php require 'includes/footer.php'; ?>
