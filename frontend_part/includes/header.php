<?php
// Variables à définir avant d'inclure ce fichier :
// $titre : titre de l'onglet
// $page  : page active dans le menu ('accueil', 'jeux', 'critiques', 'ecrire', 'admin')
$titre = $titre ?? 'GameCritic';
$page = $page ?? '';
$moi = utilisateur();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($titre) ?> - GameCritic</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

    <header class="entete">
        <div class="conteneur">
            <a href="index.php" class="logo">GAME<span>CRITIC</span></a>
            <nav class="nav">
                <a href="index.php" class="<?= $page === 'accueil' ? 'actif' : '' ?>">Accueil</a>
                <a href="jeux.php" class="<?= $page === 'jeux' ? 'actif' : '' ?>">Jeux</a>
                <a href="critiques.php" class="<?= $page === 'critiques' ? 'actif' : '' ?>">Critiques</a>
                <a href="ecrire-critique.php" class="<?= $page === 'ecrire' ? 'actif' : '' ?>">Écrire une critique</a>
                <?php if (est_admin()): ?>
                    <a href="admin.php" class="<?= $page === 'admin' ? 'actif' : '' ?>">Admin</a>
                <?php endif; ?>
            </nav>
            <div class="nav-compte">
                <?php if ($moi): ?>
                    <a href="profil.php" class="btn btn-contour btn-petit"><?= e($moi['pseudo']) ?></a>
                    <a href="deconnexion.php" class="btn btn-principal btn-petit">Déconnexion</a>
                <?php else: ?>
                    <a href="connexion.php" class="btn btn-contour btn-petit">Connexion</a>
                    <a href="inscription.php" class="btn btn-principal btn-petit">Inscription</a>
                <?php endif; ?>
            </div>
        </div>
    </header>

    <?php if (!empty($_SESSION['flash'])): ?>
        <div class="conteneur">
            <div class="message message-<?= e($_SESSION['flash']['type']) ?> message-haut">
                <?= e($_SESSION['flash']['texte']) ?>
            </div>
        </div>
        <?php unset($_SESSION['flash']); ?>
    <?php endif; ?>
