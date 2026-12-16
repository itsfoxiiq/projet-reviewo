<?php
require 'config.php';

/* ---------- Critique demandée : critique.php?id=... ---------- */
$id = (int) ($_GET['id'] ?? 0);

try {
    $critique = $critiqueController->show($id);
} catch (InvalidArgumentException $exception) {
    $critique = null; // identifiant invalide (0, négatif, texte...)
}

if (!$critique) {
    message_flash("Cette critique n'existe pas.", 'erreur');
    rediriger('critiques.php');
}

// L'auteur et l'admin peuvent modifier ou supprimer la critique
$moi = utilisateur();
$peut_modifier = $moi && ($moi['id'] == $critique['id_user'] || $moi['role'] === 'admin');

$titre = $critique['titre'];
$page = 'critiques';
require 'includes/header.php';
?>

<main class="conteneur">
    <div class="detail-critique">
        <a href="critiques.php?jeu=<?= (int) $critique['id_jeu'] ?>" class="retour">← Toutes les critiques de <?= e($critique['nom_jeu']) ?></a>

        <div class="d-flex align-items-start gap-3 mt-3 mb-4">
            <span class="note note-grande <?= classe_note($critique['note']) ?>"><?= (int) $critique['note'] ?></span>
            <div class="flex-grow-1">
                <a href="critiques.php?jeu=<?= (int) $critique['id_jeu'] ?>" class="jeu-lie"><?= e($critique['nom_jeu']) ?></a>
                <h1 class="mb-2"><?= e($critique['titre']) ?></h1>
                <div class="auteur">
                    <span>Par <strong><?= e($critique['pseudo']) ?></strong></span>
                    <?php if ($critique['role'] === 'critique'): ?>
                        <span class="badge badge-critique">Critique</span>
                    <?php endif; ?>
                    <span>· <?= date_courte($critique['date_creation']) ?></span>
                </div>
            </div>
        </div>

        <div class="detail-critique-contenu">
            <?= nl2br(e($critique['contenu'])) ?>
        </div>

        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mt-4 pt-3 border-top">
            <span>J'aime (<?= (int) $critique['nb_likes'] ?>)</span>

            <?php if ($peut_modifier): ?>
                <div class="actions">
                    <a href="ecrire-critique.php?id=<?= (int) $critique['id'] ?>" class="btn btn-contour btn-petit">Modifier</a>
                    <form action="critiques.php" method="post" onsubmit="return confirm('Supprimer cette critique ?');">
                        <input type="hidden" name="action" value="supprimer">
                        <input type="hidden" name="id" value="<?= (int) $critique['id'] ?>">
                        <button type="submit" class="btn btn-danger btn-petit">Supprimer</button>
                    </form>
                </div>
            <?php endif; ?>
        </div>
    </div>
</main>

<?php require 'includes/footer.php'; ?>
