<?php
require 'config.php';

/* ---------- Supprimer une critique (bouton sur chaque carte) ---------- */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'supprimer') {
    exiger_connexion();
    $moi = utilisateur();

    // L'auteur peut supprimer sa critique, l'admin peut supprimer toutes les critiques
    $id = (int) ($_POST['id'] ?? 0);
    if (est_admin()) {
        $requete = $pdo->prepare('DELETE FROM critiques WHERE id = :id');
        $requete->execute(['id' => $id]);
    } else {
        $requete = $pdo->prepare('DELETE FROM critiques WHERE id = :id AND id_user = :moi');
        $requete->execute(['id' => $id, 'moi' => $moi['id']]);
    }

    if ($requete->rowCount() > 0) {
        message_flash('La critique a été supprimée.');
    } else {
        message_flash('Vous ne pouvez pas supprimer cette critique.', 'erreur');
    }
    rediriger('critiques.php');
}

/* ---------- Filtres (dans l'URL : critiques.php?jeu=...&tri=...) ---------- */
$id_jeu = (int) ($_GET['jeu'] ?? 0);

$tris = [
    'recentes' => ['Les plus récentes', 'c.date_creation DESC'],
    'note'     => ['Meilleure note', 'c.note DESC, c.date_creation DESC'],
    'likes'    => ["Les plus aimées", 'nb_likes DESC, c.date_creation DESC'],
];
$tri = isset($tris[$_GET['tri'] ?? '']) ? $_GET['tri'] : 'recentes';

if ($id_jeu > 0) {
    $critiques = recuperer_critiques($pdo, 'c.id_jeu = :id_jeu', ['id_jeu' => $id_jeu], $tris[$tri][1]);
} else {
    $critiques = recuperer_critiques($pdo, '', [], $tris[$tri][1]);
}

$jeux = $pdo->query('SELECT id, nom FROM jeux ORDER BY nom')->fetchAll();

// Nom du jeu filtré, pour le titre
$nom_jeu = '';
foreach ($jeux as $j) {
    if ($j['id'] == $id_jeu) {
        $nom_jeu = $j['nom'];
    }
}

$titre = $nom_jeu ? 'Critiques de ' . $nom_jeu : 'Critiques';
$page = 'critiques';
require 'includes/header.php';
?>

<main class="conteneur">
    <div class="titre-page">
        <h1><?= $nom_jeu ? 'Critiques de ' . e($nom_jeu) : 'Critiques' ?></h1>
        <p><?= count($critiques) ?> critique<?= count($critiques) > 1 ? 's' : '' ?></p>
    </div>

    <form action="critiques.php" method="get" class="filtres">
        <select name="jeu">
            <option value="">Tous les jeux</option>
            <?php foreach ($jeux as $j): ?>
                <option value="<?= (int) $j['id'] ?>" <?= $j['id'] == $id_jeu ? 'selected' : '' ?>><?= e($j['nom']) ?></option>
            <?php endforeach; ?>
        </select>
        <select name="tri">
            <?php foreach ($tris as $cle => [$libelle]): ?>
                <option value="<?= $cle ?>" <?= $cle === $tri ? 'selected' : '' ?>><?= $libelle ?></option>
            <?php endforeach; ?>
        </select>
        <button type="submit" class="btn btn-principal">Filtrer</button>
        <a href="ecrire-critique.php<?= $id_jeu ? '?jeu=' . $id_jeu : '' ?>" class="btn btn-contour">Écrire une critique</a>
    </form>

    <div class="liste-critiques">
        <?php if (!$critiques): ?>
            <p class="vide">Aucune critique pour l'instant. <a href="ecrire-critique.php<?= $id_jeu ? '?jeu=' . $id_jeu : '' ?>">Écrivez la première.</a></p>
        <?php endif; ?>
        <?php $avec_jeu = !$id_jeu; ?>
        <?php foreach ($critiques as $critique): ?>
            <?php include 'includes/carte-critique.php'; ?>
        <?php endforeach; ?>
    </div>
</main>

<?php require 'includes/footer.php'; ?>
