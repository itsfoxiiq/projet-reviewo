<?php
require 'config.php';

// Les 5 jeux qui ont le plus de critiques
$jeux = $pdo->query(sql_jeux() . ' GROUP BY j.id ORDER BY nb_critiques DESC, moyenne DESC, j.nom LIMIT 5')->fetchAll();

// Les 5 dernières critiques
$critiques = recuperer_critiques($pdo, '', [], 'c.date_creation DESC', 5);

$titre = 'Accueil';
$page = 'accueil';
require 'includes/header.php';
?>

<main>
    <section class="banniere">
        <div class="conteneur">
            <h1>Critiques de jeux vidéo</h1>
            <p>Notes et avis écrits par les joueurs.</p>
            <div class="banniere-boutons">
                <a href="jeux.php" class="btn btn-principal">Voir les jeux</a>
                <?php if (est_critique()): ?>
                    <a href="ecrire-critique.php" class="btn btn-contour">Écrire une critique</a>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <<section class="jeux-populaires">

    <div class="titre-section">
        <h2>Jeux populaires</h2>
        <a href="jeux.php">Tout voir</a>
    </div>

    <div class="carrousel-jeux">

        <div class="defilement-jeux">
            <div class="groupe-jeux">

            <?php foreach ($jeux as $jeu): ?>

                <a href="jeux.php" class="carte-jeu">
                    <img
                        src="img/<?= e($jeu['image']) ?>"
                        alt="<?= e($jeu['nom']) ?>"
                    >

                    <h3><?= e($jeu['nom']) ?></h3>
                </a>

            <?php endforeach; ?>

        </div>
            <?php foreach ($jeux as $jeu): ?>

                <a href="jeux.php" class="carte-jeu">

                    <img
                        src="img/<?= e($jeu['image']) ?>"
                        alt="<?= e($jeu['nom']) ?>"
                    >

                    <h3><?= e($jeu['nom']) ?></h3>

                </a>

            <?php endforeach; ?>

        </div>

    </div>

</section>

    <section class="section">
        <div class="conteneur">
            <div class="section-titre">
                <h2>Dernières critiques</h2>
                <a href="critiques.php">Tout voir</a>
            </div>
            <div class="liste-critiques">
                <?php if (!$critiques): ?>
                    <p class="vide">Aucune critique pour l'instant.<?php if (est_critique()): ?> <a href="ecrire-critique.php">Écrivez la première.</a><?php endif; ?></p>
                <?php endif; ?>
                <?php foreach ($critiques as $critique): ?>
                    <?php include 'includes/carte-critique.php'; ?>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
</main>

<?php require 'includes/footer.php'; ?>
