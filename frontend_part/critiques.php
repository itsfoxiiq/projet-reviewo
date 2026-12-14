<?php
require 'config.php';

$id_jeu = (int) ($_GET['id_jeu'] ?? 0);
$tri = $_GET['tri'] ?? 'recent';

// Ordre de tri (on n'insère jamais directement $_GET dans la requête)
$ordres = [
    'recent' => 'c.date_creation DESC',
    'likes'  => 'nb_likes DESC, c.date_creation DESC',
    'note'   => 'c.note DESC, c.date_creation DESC',
];
$ordre = $ordres[$tri] ?? $ordres['recent'];

if ($id_jeu) {
    $critiques = recuperer_critiques($pdo, 'c.id_jeu = :id_jeu', ['id_jeu' => $id_jeu], $ordre);
} else {
    $critiques = recuperer_critiques($pdo, '', [], $ordre);
}

$liste_jeux = $pdo->query('SELECT id, nom FROM jeux ORDER BY nom')->fetchAll();

$titre = 'Toutes les critiques';
$page = 'critiques';
require 'includes/header.php';
?>

<main class="conteneur">
    <div class="titre-page">
        <h1>Toutes les critiques</h1>
        <p><?= count($critiques) ?> critique<?= count($critiques) > 1 ? 's' : '' ?></p>
    </div>

    <form class="filtres" action="critiques.php" method="get">
        <select name="id_jeu">
            <option value="">Tous les jeux</option>
            <?php foreach ($liste_jeux as $j): ?>
                <option value="<?= $j['id'] ?>" <?= $j['id'] == $id_jeu ? 'selected' : '' ?>><?= e($j['nom']) ?></option>
            <?php endforeach; ?>
        </select>
        <select name="tri">
            <option value="recent" <?= $tri === 'recent' ? 'selected' : '' ?>>Plus récentes</option>
            <option value="likes" <?= $tri === 'likes' ? 'selected' : '' ?>>Plus likées</option>
            <option value="note" <?= $tri === 'note' ? 'selected' : '' ?>>Meilleures notes</option>
        </select>
        <button type="submit" class="btn btn-principal">Appliquer</button>
    </form>

    <div class="liste-critiques">
        <?php if (!$critiques): ?>
            <p class="vide">Aucune critique trouvée.</p>
        <?php endif; ?>
        <?php foreach ($critiques as $critique): ?>
            <?php include 'includes/carte-critique.php'; ?>
        <?php endforeach; ?>
    </div>
</main>

<?php require 'includes/footer.php'; ?>
