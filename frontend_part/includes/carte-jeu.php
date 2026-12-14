<?php
// Carte d'un jeu. Variable attendue : $jeu (une ligne de sql_jeux())
?>
<a href="jeu.php?id=<?= $jeu['id'] ?>" class="carte-jeu">
    <?= jaquette($jeu) ?>
    <div class="carte-jeu-contenu">
        <span class="badge"><?= e($jeu['genre']) ?></span>
        <h3><?= e($jeu['nom']) ?></h3>
        <p class="carte-jeu-infos">
            <?= e($jeu['plateforme']) ?>
            <?php if ($jeu['editeur']): ?> · <?= e($jeu['editeur']) ?><?php endif; ?>
            <?php if ($jeu['date_sortie']): ?> · <?= date('Y', strtotime($jeu['date_sortie'])) ?><?php endif; ?>
        </p>
        <div class="carte-jeu-bas">
            <span><?= $jeu['nb_critiques'] ?> critique<?= $jeu['nb_critiques'] > 1 ? 's' : '' ?></span>
            <span class="note <?= classe_note($jeu['moyenne']) ?>"><?= afficher_moyenne($jeu['moyenne']) ?></span>
        </div>
    </div>
</a>
