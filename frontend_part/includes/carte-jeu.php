<?php
// Carte d'un jeu. Variable attendue : $jeu (une ligne de sql_jeux())
// Un clic affiche les critiques de ce jeu.
/** @var array $jeu  une ligne de sql_jeux(), fournie par la page qui inclut la carte */
?>
<a href="critiques.php?jeu=<?= (int) $jeu['id'] ?>" class="carte-jeu"
   data-filter-item
   data-search="<?= e($jeu['nom'] . ' ' . $jeu['editeur'] . ' ' . $jeu['plateforme']) ?>"
   data-category="<?= e($jeu['genre']) ?>">
    <?= jaquette($jeu) ?>
    <div class="carte-jeu-contenu">
        <span class="badge"><?= e($jeu['genre']) ?></span>
        <h3><?= e($jeu['nom']) ?></h3>
        <p class="carte-jeu-infos">
            <?= e($jeu['plateforme']) ?>
            <?php if (!empty($jeu['editeur'])): ?> · <?= e($jeu['editeur']) ?><?php endif; ?>
            <?php if (!empty($jeu['date_sortie'])): ?> · <?= date('Y', strtotime($jeu['date_sortie'])) ?><?php endif; ?>
        </p>
        <div class="carte-jeu-bas">
            <span><?= (int) $jeu['nb_critiques'] ?> critique<?= $jeu['nb_critiques'] > 1 ? 's' : '' ?></span>
            <span class="note <?= classe_note($jeu['moyenne']) ?>"><?= afficher_moyenne($jeu['moyenne']) ?></span>
        </div>
    </div>
</a>
