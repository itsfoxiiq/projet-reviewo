<?php
require 'config.php';
exiger_connexion();

$moi = utilisateur();

/* ---------- Profil affiché ----------
   profil.php          : son propre tableau de bord
   profil.php?id=...   : un admin peut consulter celui d'un autre membre (lien depuis l'admin) */
$id_profil = (int) $moi['id'];
if (est_admin() && isset($_GET['id'])) {
    $id_profil = (int) $_GET['id'];
}

$requete = $pdo->prepare('SELECT id, pseudo, email, role FROM users WHERE id = :id');
$requete->execute(['id' => $id_profil]);
$membre = $requete->fetch();

if (!$membre) {
    message_flash("Ce membre n'existe pas.", 'erreur');
    rediriger(est_admin() ? 'admin.php' : 'index.php');
}

$c_est_moi = $membre['id'] == $moi['id'];
$peut_publier = in_array($membre['role'], ['critique', 'admin'], true);

// Ses critiques, via le backend (même format que recuperer_critiques())
$critiques = $critiqueController->findByUser((int) $membre['id']);

// Statistiques du tableau de bord
$nb_critiques = count($critiques);
$moyenne = $nb_critiques ? array_sum(array_column($critiques, 'note')) / $nb_critiques : null;
$nb_likes = array_sum(array_column($critiques, 'nb_likes'));

$titre = $c_est_moi ? 'Mon tableau de bord' : 'Profil de ' . $membre['pseudo'];
$page = 'profil';
require 'includes/header.php';
?>

<main class="conteneur">
    <div class="titre-page d-flex flex-wrap justify-content-between align-items-end gap-3">
        <div>
            <h1><?= $c_est_moi ? 'Mon tableau de bord' : 'Profil de ' . e($membre['pseudo']) ?></h1>
            <p>
                <strong><?= e($membre['pseudo']) ?></strong>
                <?php if ($membre['role'] === 'critique'): ?>
                    <span class="badge badge-critique">Critique</span>
                <?php elseif ($membre['role'] === 'admin'): ?>
                    <span class="badge badge-admin">Admin</span>
                <?php endif; ?>
                · <?= e($membre['email']) ?>
            </p>
        </div>
        <?php if ($c_est_moi && $peut_publier): ?>
            <a href="ecrire-critique.php" class="btn btn-principal">Écrire une critique</a>
        <?php endif; ?>
    </div>

    <?php if ($c_est_moi && !$peut_publier): ?>
        <div class="message message-info mt-3">
            Votre compte a le rôle « utilisateur » : vous pouvez lire et aimer les critiques.
            Pour en publier, il faut le rôle « critique », attribué par un administrateur.
        </div>
    <?php endif; ?>

    <!-- Statistiques -->
    <div class="row g-3 my-3">
        <div class="col-12 col-sm-4">
            <div class="stat">
                <span class="stat-valeur"><?= $nb_critiques ?></span>
                <span class="stat-libelle">critique<?= $nb_critiques > 1 ? 's' : '' ?> publiée<?= $nb_critiques > 1 ? 's' : '' ?></span>
            </div>
        </div>
        <div class="col-12 col-sm-4">
            <div class="stat">
                <span class="stat-valeur"><?= afficher_moyenne($moyenne) ?><?= $moyenne !== null ? '<small> / 10</small>' : '' ?></span>
                <span class="stat-libelle">note moyenne donnée</span>
            </div>
        </div>
        <div class="col-12 col-sm-4">
            <div class="stat">
                <span class="stat-valeur"><?= (int) $nb_likes ?></span>
                <span class="stat-libelle">j'aime reçu<?= $nb_likes > 1 ? 's' : '' ?></span>
            </div>
        </div>
    </div>

    <!-- Ses critiques -->
    <section class="section pt-2">
        <div class="section-titre">
            <h2><?= $c_est_moi ? 'Mes critiques' : 'Ses critiques' ?></h2>
        </div>
        <div class="liste-critiques">
            <?php if (!$critiques): ?>
                <p class="vide">
                    Aucune critique publiée pour l'instant.
                    <?php if ($c_est_moi && $peut_publier): ?>
                        <a href="ecrire-critique.php">Écrivez la première.</a>
                    <?php endif; ?>
                </p>
            <?php endif; ?>
            <?php foreach ($critiques as $critique): ?>
                <?php include 'includes/carte-critique.php'; ?>
            <?php endforeach; ?>
        </div>
    </section>
</main>

<?php require 'includes/footer.php'; ?>
