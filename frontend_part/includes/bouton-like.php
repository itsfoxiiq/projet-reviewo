<?php
// Bouton « J'aime » d'une critique (géré en AJAX par js/likes.js).
// Visiteur : simple lien vers la connexion.
/** @var array $critique  la critique (id, nb_likes), fournie par la page qui inclut ce fichier */
$nb_likes = (int) $critique['nb_likes'];
?>
<?php if (utilisateur()): ?>
    <?php $aime = in_array((int) $critique['id'], critiques_aimees(), true); ?>
    <button type="button" class="btn-like<?= $aime ? ' aime' : '' ?>"
            data-like-button
            data-like-url="like.php"
            data-critique-id="<?= (int) $critique['id'] ?>"
            data-csrf-token="<?= e(csrf_token()) ?>"
            aria-pressed="<?= $aime ? 'true' : 'false' ?>"
            title="J'aime">
        <span class="coeur" aria-hidden="true">♥</span>
        J'aime (<span data-like-count><?= $nb_likes ?></span>)
    </button>
<?php else: ?>
    <a href="connexion.php" class="btn-like" title="Connectez-vous pour aimer cette critique">
        <span class="coeur" aria-hidden="true">♥</span>
        J'aime (<?= $nb_likes ?>)
    </a>
<?php endif; ?>
