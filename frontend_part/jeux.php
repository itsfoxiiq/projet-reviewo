<?php
require 'config.php';

// Filtres envoyés par le formulaire (jeux.php?recherche=...&genre=...&plateforme=...)
$recherche = trim($_GET['recherche'] ?? '');
$genre = $_GET['genre'] ?? '';
$plateforme = $_GET['plateforme'] ?? '';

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
if ($plateforme !== '') {
    $conditions[] = 'j.plateforme LIKE :plateforme';
    $params['plateforme'] = '%' . $plateforme . '%';
}

$sql = sql_jeux();
if ($conditions) {
    $sql .= ' WHERE ' . implode(' AND ', $conditions);
}
$sql .= ' GROUP BY j.id ORDER BY j.nom';

$requete = $pdo->prepare($sql);
$requete->execute($params);
$jeux = $requete->fetchAll();

// Liste des genres pour le menu déroulant
$genres = $pdo->query('SELECT DISTINCT genre FROM jeux ORDER BY genre')->fetchAll(PDO::FETCH_COLUMN);
$plateformes = ['PC', 'PlayStation', 'Xbox', 'Switch'];

$titre = 'Tous les jeux';
$page = 'jeux';
require 'includes/header.php';
?>

<main class="conteneur">
    <div class="titre-page">
        <h1>Tous les jeux</h1>
        <p><?= count($jeux) ?> jeu<?= count($jeux) > 1 ? 'x' : '' ?></p>
    </div>

    <form class="filtres" action="jeux.php" method="get">
        <input type="text" name="recherche" placeholder="Rechercher un jeu..." value="<?= e($recherche) ?>">
        <select name="genre">
            <option value="">Tous les genres</option>
            <?php foreach ($genres as $g): ?>
                <option value="<?= e($g) ?>" <?= $g === $genre ? 'selected' : '' ?>><?= e($g) ?></option>
            <?php endforeach; ?>
        </select>
        <select name="plateforme">
            <option value="">Toutes les plateformes</option>
            <?php foreach ($plateformes as $p): ?>
                <option value="<?= $p ?>" <?= $p === $plateforme ? 'selected' : '' ?>><?= $p ?></option>
            <?php endforeach; ?>
        </select>
        <button type="submit" class="btn btn-principal">Filtrer</button>
    </form>

    <?php if (!$jeux): ?>
        <p class="vide">Aucun jeu ne correspond à votre recherche. <a href="jeux.php">Voir tous les jeux</a></p>
    <?php endif; ?>

    <div class="grille-jeux">
        <?php foreach ($jeux as $jeu): ?>
            <?php include 'includes/carte-jeu.php'; ?>
        <?php endforeach; ?>
    </div>
</main>

<?php require 'includes/footer.php'; ?>
