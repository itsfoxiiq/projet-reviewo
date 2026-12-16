<?php
/** @var array $critique  une ligne de recuperer_critiques() */
/** @var bool|null $avec_jeu  true pour afficher le nom du jeu (par défaut) */
$avec_jeu = $avec_jeu ?? true;
$moi = utilisateur();
$peut_modifier = $moi && ($moi['id'] == $critique['id_user'] || $moi['role'] === 'admin');
?>
<article class="carte-critique"
         data-filter-item
         data-search="<?= e($critique['titre'] . ' ' . $critique['contenu'] . ' ' . $critique['pseudo'] . ' ' . $critique['nom_jeu']) ?>"
         data-category="<?= (int) $critique['id_jeu'] ?>">
    <span class="note <?= classe_note($critique['note']) ?>"><?= (int) $critique['note'] ?></span>

    <div class="carte-critique-corps">
        <div class="carte-critique-entete">
            <div>
                <?php if ($avec_jeu): ?>
                    <a href="critiques.php?jeu=<?= (int) $critique['id_jeu'] ?>" class="jeu-lie"><?= e($critique['nom_jeu']) ?></a>
                <?php endif; ?>
                <h3><a href="critique.php?id=<?= (int) $critique['id'] ?>"><?= e($critique['titre']) ?></a></h3>
            </div>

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

        <p>
            <?= e(extrait($critique['contenu'])) ?>
            <a href="critique.php?id=<?= (int) $critique['id'] ?>" class="lire-suite">Lire la suite</a>
        </p>

        <div class="carte-critique-bas">
            <div class="auteur">
                <strong><?= e($critique['pseudo']) ?></strong>
                <?php if ($critique['role'] === 'critique'): ?>
                    <span class="badge badge-critique">Critique</span>
                <?php endif; ?>
                <span>· <?= date_courte($critique['date_creation']) ?></span>
            </div>
            <?php include __DIR__ . '/bouton-like.php'; ?>
        </div>
    </div>
</article>
