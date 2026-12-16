<?php
// Connexion PDO ($pdo), session et fonctions du site (e(), est_admin(), ...)
require_once __DIR__ . '/../frontend_part/config.php';

if (!est_admin()) {
    message_flash('Cette page est réservée aux administrateurs.', 'erreur');
    rediriger('../frontend_part/index.php');
}

$users = $pdo->query("SELECT id, pseudo, email, role FROM users ORDER BY id")->fetchAll(PDO::FETCH_ASSOC);
$jeux = $pdo->query("SELECT * FROM jeux ORDER BY nom")->fetchAll(PDO::FETCH_ASSOC);
$critiques = $pdo->query("SELECT critiques.id, critiques.titre, users.pseudo, jeux.nom AS jeu
    FROM critiques JOIN users ON critiques.id_user = users.id
    JOIN jeux ON critiques.id_jeu = jeux.id ORDER BY critiques.id DESC")->fetchAll(PDO::FETCH_ASSOC);

// Le header du front utilise des liens relatifs à frontend_part/ : cette page a donc le sien
$front = '../frontend_part/';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administration - GameCritic</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="<?= $front ?>css/style.css">
</head>
<body>

<header class="entete">
    <div class="conteneur">
        <a href="<?= $front ?>index.php" class="logo">GAME<span>CRITIC</span></a>
        <nav class="nav">
            <a href="<?= $front ?>index.php">Retour au site</a>
            <a href="<?= $front ?>admin.php">Gestion (ajout / suppression)</a>
        </nav>
    </div>
</header>

<main class="conteneur">
    <div class="titre-page">
        <h1>Administration</h1>
        <p>Depuis cette page, l'administrateur peut consulter les comptes, les jeux et les critiques.</p>
    </div>
    <p><a class="btn btn-principal" href="<?= $front ?>admin.php">Ajouter un jeu vidéo</a></p>

    <section class="section">
        <div class="section-titre"><h2>Utilisateurs</h2></div>
        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle tableau-admin">
                <thead><tr><th>Pseudo</th><th>Email</th><th>Rôle</th></tr></thead>
                <tbody>
                <?php foreach ($users as $user): ?>
                    <tr>
                        <td><?= e($user['pseudo']) ?></td>
                        <td><?= e($user['email']) ?></td>
                        <td><?= e($user['role']) ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>

    <section class="section">
        <div class="section-titre"><h2>Jeux enregistrés</h2></div>
        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle tableau-admin">
                <thead><tr><th>Nom</th><th>Genre</th><th>Plateforme</th></tr></thead>
                <tbody>
                <?php foreach ($jeux as $jeu): ?>
                    <tr>
                        <td><?= e($jeu['nom']) ?></td>
                        <td><?= e($jeu['genre']) ?></td>
                        <td><?= e($jeu['plateforme']) ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>

    <section class="section">
        <div class="section-titre"><h2>Critiques publiées</h2></div>
        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle tableau-admin">
                <thead><tr><th>Jeu</th><th>Titre de la critique</th><th>Auteur</th></tr></thead>
                <tbody>
                <?php foreach ($critiques as $critique): ?>
                    <tr>
                        <td><?= e($critique['jeu']) ?></td>
                        <td><?= e($critique['titre']) ?></td>
                        <td><?= e($critique['pseudo']) ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>
</main>

<footer class="pied">
    <div class="conteneur">
        <span>© <?= date('Y') ?> GameCritic</span>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
