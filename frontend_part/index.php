<?php
require __DIR__ . '/../partie_sql/pdo.php';

/** @var PDO $pdo */

// Les 5 jeux qui ont le plus de critiques
$jeux = $pdo->query("
    SELECT j.*,
           COUNT(c.id) AS nb_critiques,
           AVG(c.note) AS moyenne
    FROM jeux j
    LEFT JOIN critiques c ON c.id_jeu = j.id
    GROUP BY j.id
    ORDER BY nb_critiques DESC, moyenne DESC, j.nom
    LIMIT 5
")->fetchAll(PDO::FETCH_ASSOC);

// Les 5 dernières critiques
// Les 5 dernières critiques
$critiques = $pdo->query("
    SELECT c.*, 
           j.nom AS jeu_nom,
           u.pseudo AS utilisateur_nom
    FROM critiques c
    JOIN jeux j ON j.id = c.id_jeu
    JOIN users u ON u.id = c.id_user
    ORDER BY c.date_creation DESC
    LIMIT 5
")->fetchAll(PDO::FETCH_ASSOC);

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
                <a href="ecrire-critique.php" class="btn btn-contour">Écrire une critique</a>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="conteneur">
            <div class="section-titre">
                <h2>Jeux populaires</h2>
                <a href="jeux.php">Tout voir</a>
            </div>
            <div class="grille-jeux">
                <?php foreach ($jeux as $jeu): ?>
<div class="carte-jeu">

    <?php if (!empty($jeu['image'])): ?>
        <img
            src="/projet-reviewo/frontend_part/img/<?= htmlspecialchars($jeu['image']) ?>"
            alt="<?= htmlspecialchars($jeu['nom']) ?>"
            class="image-jeu"
        >
    <?php else: ?>
        <p>Image non disponible</p>
    <?php endif; ?>

    <h3>
        <?= htmlspecialchars($jeu['nom']) ?>
    </h3>

    <p>
        Nombre de critiques :
        <?= $jeu['nb_critiques'] ?>
    </p>

    <p>
        Note moyenne :

        <?php if ($jeu['moyenne'] !== null): ?>
            <?= number_format($jeu['moyenne'], 1) ?>/10
        <?php else: ?>
            Aucune note
        <?php endif; ?>
    </p>

</div>
        <?php endforeach; ?>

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
                    <p class="vide">Aucune critique pour l'instant. <a href="ecrire-critique.php">Écrivez la première.</a></p>
                <?php endif; ?>
                <?php foreach ($critiques as $critique): ?>
                    <?php include 'includes/carte-critique.php'; ?>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
</main>

<?php require 'includes/footer.php'; ?>
