<?php
// Carte d'une critique. Variables attendues :
// $critique  : une ligne de recuperer_critiques()
// $avec_jeu  : true pour afficher le nom du jeu au-dessus du titre
// $complet   : true pour afficher tout le texte, false pour un extrait
$avec_jeu = $avec_jeu ?? true;
$complet = $complet ?? false;
$moi = utilisateur();
$peut_modifier = $moi && ($moi['id'] == $critique['id_user'] || $moi['role'] === 'admin');
?>
<article class="carte-critique">
    <span class="note <?= classe_note($critique['note']) ?>"><?= $critique['note'] ?></span>

    <div class="carte-critique-corps">
        <div class="carte-critique-entete">
            <div>
                <?php if ($avec_jeu): ?>
                    <a href="jeu.php?id=<?= $critique['id_jeu'] ?>" class="jeu-lie"><?= e($critique['nom_jeu']) ?></a>
                <?php endif; ?>
                <h3><?= e($critique['titre']) ?></h3>
            </div>

            <?php if ($peut_modifier): ?>
                <div class="actions">
                    <a href="ecrire-critique.php?id=<?= $critique['id'] ?>" class="btn btn-contour btn-petit">Modifier</a>
                    <form action="supprimer-critique.php" method="post" onsubmit="return confirm('Supprimer cette critique ?');">
                        <input type="hidden" name="id" value="<?= $critique['id'] ?>">
                        <button type="submit" class="btn btn-danger btn-petit">Supprimer</button>
                    </form>
                </div>
            <?php endif; ?>
        </div>

        <p><?= $complet ? nl2br(e($critique['contenu'])) : e(extrait($critique['contenu'])) ?></p>

        <div class="carte-critique-bas">
            <div class="auteur">
                <a href="profil.php?id=<?= $critique['id_user'] ?>"><?= e($critique['pseudo']) ?></a>
                <?php if ($critique['role'] === 'critique'): ?>
                    <span class="badge badge-critique">Critique</span>
                <?php endif; ?>
                <span>· <?= date_courte($critique['date_creation']) ?></span>
            </div>

            <?php if ($moi): ?>
                <form action="like.php" method="post">
                    <input type="hidden" name="id_critique" value="<?= $critique['id'] ?>">
                    <button type="submit" class="btn-like <?= $critique['deja_aime'] ? 'aime' : '' ?>">
                        J'aime (<?= $critique['nb_likes'] ?>)
                    </button>
                </form>
            <?php else: ?>
                <a href="connexion.php" class="btn-like" title="Connectez-vous pour liker">J'aime (<?= $critique['nb_likes'] ?>)</a>
            <?php endif; ?>
        </div>
    </div>
</article>
