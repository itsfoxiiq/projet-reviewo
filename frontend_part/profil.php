<?php
require 'config.php';

// profil.php?id=3 : profil d'un autre membre / profil.php : mon profil
$id = (int) ($_GET['id'] ?? 0);
if (!$id) {
    exiger_connexion();
    $id = utilisateur()['id'];
}

$requete = $pdo->prepare('SELECT id, pseudo, role FROM users WHERE id = :id');
$requete->execute(['id' => $id]);
$membre = $requete->fetch();

if (!$membre) {
    rediriger('index.php');
}

$est_moi = utilisateur() && utilisateur()['id'] == $membre['id'];

// Statistiques
$requete = $pdo->prepare(
    'SELECT COUNT(*) AS nb_critiques, ROUND(AVG(note), 1) AS moyenne,
            (SELECT COUNT(*) FROM likes l JOIN critiques c2 ON c2.id = l.id_critique WHERE c2.id_user = :id2) AS nb_likes
     FROM critiques WHERE id_user = :id'
);
$requete->execute(['id' => $id, 'id2' => $id]);
$stats = $requete->fetch();

$critiques = recuperer_critiques($pdo, 'c.id_user = :id_user', ['id_user' => $id]);

$titre = $est_moi ? 'Mon profil' : $membre['pseudo'];
require 'includes/header.php';
?>

<main class="conteneur">
    <section class="entete-profil">
        <span class="avatar"><?= e(mb_strtoupper(mb_substr($membre['pseudo'], 0, 1))) ?></span>
        <div>
            <h1>
                <?= e($membre['pseudo']) ?>
                <?php if ($membre['role'] === 'critique'): ?>
                    <span class="badge badge-critique">Critique</span>
                <?php elseif ($membre['role'] === 'admin'): ?>
                    <span class="badge badge-admin">Admin</span>
                <?php endif; ?>
            </h1>
            <div class="stats">
                <span><strong><?= $stats['nb_critiques'] ?></strong> critique<?= $stats['nb_critiques'] > 1 ? 's' : '' ?></span>
                <span><strong><?= $stats['nb_likes'] ?></strong> like<?= $stats['nb_likes'] > 1 ? 's' : '' ?> reçu<?= $stats['nb_likes'] > 1 ? 's' : '' ?></span>
                <span><strong><?= afficher_moyenne($stats['moyenne']) ?></strong> note moyenne donnée</span>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="section-titre">
            <h2><?= $est_moi ? 'Mes critiques' : 'Ses critiques' ?></h2>
            <?php if ($est_moi): ?>
                <a href="ecrire-critique.php">Nouvelle critique</a>
            <?php endif; ?>
        </div>

        <div class="liste-critiques">
            <?php if (!$critiques): ?>
                <p class="vide">Aucune critique pour l'instant.</p>
            <?php endif; ?>
            <?php foreach ($critiques as $critique): ?>
                <?php include 'includes/carte-critique.php'; ?>
            <?php endforeach; ?>
        </div>
    </section>
</main>

<?php require 'includes/footer.php'; ?>
