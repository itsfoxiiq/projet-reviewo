<?php
$titre = $titre ?? 'GameCritic';
$page = $page ?? '';
$moi = function_exists('utilisateur') ? utilisateur() : null;
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($titre, ENT_QUOTES, 'UTF-8') ?> - GameCritic</title>
    <!-- Bootstrap d'abord, puis notre CSS pour garder la main sur le style -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="/projet-reviewo/frontend_part/css/style.css?v=2">
</head>
<body>

    <!-- Barre de navigation Bootstrap : menu burger en dessous de 992 px -->
    <header class="entete navbar navbar-expand-lg navbar-dark">
        <div class="conteneur">
            <a href="index.php" class="logo">GAME<span>CRITIC</span></a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu-principal"
                    aria-controls="menu-principal" aria-expanded="false" aria-label="Ouvrir le menu">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="menu-principal">
                <nav class="nav">
                    <a href="index.php" class="<?= $page === 'accueil' ? 'actif' : '' ?>">Accueil</a>
                    <a href="jeux.php" class="<?= $page === 'jeux' ? 'actif' : '' ?>">Jeux</a>
                    <a href="critiques.php" class="<?= $page === 'critiques' ? 'actif' : '' ?>">Critiques</a>
                    <?php if (function_exists('est_critique') && est_critique()): ?>
                        <a href="ecrire-critique.php" class="<?= $page === 'ecrire' ? 'actif' : '' ?>">Écrire une critique</a>
                    <?php endif; ?>
                    <?php if (function_exists('est_admin') && est_admin()): ?>
                        <a href="admin.php" class="<?= $page === 'admin' ? 'actif' : '' ?>">Admin</a>
                    <?php endif; ?>
                </nav>
                <div class="nav-compte">
                    <?php if ($moi): ?>
                        <a href="profil.php" class="btn btn-contour btn-petit"><?= htmlspecialchars($moi['pseudo'], ENT_QUOTES, 'UTF-8') ?></a>
                        <a href="deconnexion.php" class="btn btn-principal btn-petit">Déconnexion</a>
                    <?php else: ?>
                        <a href="connexion.php" class="btn btn-contour btn-petit">Connexion</a>
                        <a href="inscription.php" class="btn btn-principal btn-petit">Inscription</a>
                    <?php endif; ?>
                    <?php if ($moi && in_array($moi['role'], ['critique', 'admin'], true)): ?>

                         <a href="dashboard.php"> Mon dashboard</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </header>

    <?php if (!empty($_SESSION['flash'])): ?>
        <div class="conteneur">
            <div class="message message-<?= htmlspecialchars($_SESSION['flash']['type'], ENT_QUOTES, 'UTF-8') ?> message-haut">
                <?= htmlspecialchars($_SESSION['flash']['texte'], ENT_QUOTES, 'UTF-8') ?>
            </div>
        </div>
        <?php unset($_SESSION['flash']); ?>
    <?php endif; ?>
