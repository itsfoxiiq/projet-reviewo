<?php
require 'config.php';

/* ---------- Supprimer une critique (bouton sur chaque carte) ---------- */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'supprimer') {
    exiger_connexion();
    $moi = utilisateur();

    // L'auteur peut supprimer sa critique, l'admin peut supprimer toutes les critiques
    $id = (int) ($_POST['id'] ?? 0);
    try {
        if ($critiqueController->delete($id, (int) $moi['id'], $moi['role'])) {
            message_flash('La critique a été supprimée.');
        } else {
            message_flash('Vous ne pouvez pas supprimer cette critique.', 'erreur');
        }
    } catch (InvalidArgumentException $exception) {
        message_flash($exception->getMessage(), 'erreur');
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

<!-- data-filter-container : la recherche et le choix du jeu filtrent en direct (js/filters.js).
     Le bouton « Filtrer » reste utile pour le tri, et sans JavaScript. -->
<main class="conteneur" data-filter-container>
    <div class="titre-page">
        <h1><?= $nom_jeu ? 'Critiques de ' . e($nom_jeu) : 'Critiques' ?></h1>
        <p data-filter-count data-singulier="critique" data-pluriel="critiques"><?= count($critiques) ?> critique<?= count($critiques) > 1 ? 's' : '' ?></p>
    </div>

    <form action="critiques.php" method="get" class="filtres">
        <input type="search" placeholder="Rechercher une critique" aria-label="Rechercher une critique" data-filter-input>
        <select name="jeu" data-filter-category>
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
        <?php if (est_critique()): ?>
            <a href="ecrire-critique.php<?= $id_jeu ? '?jeu=' . $id_jeu : '' ?>" class="btn btn-contour">Écrire une critique</a>
        <?php endif; ?>
    </form>

    <div class="liste-critiques">
        <?php if (!$critiques): ?>
            <p class="vide">Aucune critique pour l'instant.<?php if (est_critique()): ?> <a href="ecrire-critique.php<?= $id_jeu ? '?jeu=' . $id_jeu : '' ?>">Écrivez la première.</a><?php endif; ?></p>
        <?php endif; ?>
        <p class="vide" data-filter-empty hidden>Aucune critique ne correspond à votre recherche.</p>
        <?php $avec_jeu = !$id_jeu; ?>
        <?php foreach ($critiques as $critique): ?>
            <?php include 'includes/carte-critique.php'; ?>
        <?php endforeach; ?>
    </div>
</main>

<?php require 'includes/footer.php'; ?>
