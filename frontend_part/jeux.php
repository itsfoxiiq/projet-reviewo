<?php
require 'config.php';

/* ---------- Filtres (dans l'URL : jeux.php?q=...&genre=...&tri=...) ---------- */
$recherche = trim($_GET['q'] ?? '');
$genre = $_GET['genre'] ?? '';

// Tris autorisés (jamais de texte de l'URL directement dans le SQL)
$tris = [
    'populaires' => ['Les plus critiqués', 'nb_critiques DESC, moyenne DESC, j.nom'],
    'note'       => ['Meilleure note', 'moyenne DESC, nb_critiques DESC, j.nom'],
    'recents'    => ['Sortie la plus récente', 'j.date_sortie DESC, j.nom'],
    'nom'        => ['Nom (A-Z)', 'j.nom'],
];
$tri = isset($tris[$_GET['tri'] ?? '']) ? $_GET['tri'] : 'populaires';

$conditions = [];
$params = [];
if ($recherche !== '') {
    $conditions[] = 'j.nom LIKE :recherche';
    $params['recherche'] = '%' . $recherche . '%';
}
if ($genre !== '') {
    $conditions[] = 'j.genre = :genre';
    $params['genre'] = $genre;
}

$sql = sql_jeux();
if ($conditions) {
    $sql .= ' WHERE ' . implode(' AND ', $conditions);
}
$sql .= ' GROUP BY j.id ORDER BY ' . $tris[$tri][1];

$requete = $pdo->prepare($sql);
$requete->execute($params);
$jeux = $requete->fetchAll();

$genres = $pdo->query('SELECT DISTINCT genre FROM jeux ORDER BY genre')->fetchAll(PDO::FETCH_COLUMN);

$titre = 'Jeux';
$page = 'jeux';
require 'includes/header.php';
?>

<!-- data-filter-container : la recherche et le genre filtrent en direct (js/filters.js).
     Le bouton « Filtrer » reste utile pour le tri, et sans JavaScript. -->
<main class="conteneur" data-filter-container>
    <div class="titre-page">
        <h1>Jeux</h1>
        <p data-filter-count data-singulier="jeu" data-pluriel="jeux"><?= count($jeux) ?> jeu<?= count($jeux) > 1 ? 'x' : '' ?></p>
    </div>

    <form action="jeux.php" method="get" class="filtres">
        <input type="search" name="q" value="<?= e($recherche) ?>" placeholder="Rechercher un jeu" data-filter-input>
        <select name="genre" data-filter-category>
            <option value="">Tous les genres</option>
            <?php foreach ($genres as $g): ?>
                <option value="<?= e($g) ?>" <?= $g === $genre ? 'selected' : '' ?>><?= e($g) ?></option>
            <?php endforeach; ?>
        </select>
        <select name="tri">
            <?php foreach ($tris as $cle => [$libelle]): ?>
                <option value="<?= $cle ?>" <?= $cle === $tri ? 'selected' : '' ?>><?= $libelle ?></option>
            <?php endforeach; ?>
        </select>
        <button type="submit" class="btn btn-principal">Filtrer</button>
    </form>

    <?php if (!$jeux): ?>
        <p class="vide">Aucun jeu ne correspond à votre recherche. <a href="jeux.php">Voir tous les jeux</a></p>
    <?php endif; ?>
    <p class="vide" data-filter-empty hidden>Aucun jeu ne correspond à votre recherche.</p>

    <div class="grille-jeux">
        <?php foreach ($jeux as $jeu): ?>
            <?php include 'includes/carte-jeu.php'; ?>
        <?php endforeach; ?>
    </div>
</main>

<?php require 'includes/footer.php'; ?>
