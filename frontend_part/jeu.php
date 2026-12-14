<?php
require 'config.php';

// Jeu demandé dans l'adresse : jeu.php?id=4
$id = (int) ($_GET['id'] ?? 0);

$requete = $pdo->prepare(sql_jeux() . ' WHERE j.id = :id GROUP BY j.id');
$requete->execute(['id' => $id]);
$jeu = $requete->fetch();

if (!$jeu) {
    http_response_code(404);
    $titre = 'Jeu introuvable';
    require 'includes/header.php';
    echo '<main class="conteneur"><div class="titre-page"><h1>Jeu introuvable</h1><p><a href="jeux.php">Retour à la liste des jeux</a></p></div></main>';
    require 'includes/footer.php';
    exit;
}

// Critiques de ce jeu (les plus likées en premier)
$critiques = recuperer_critiques($pdo, 'c.id_jeu = :id_jeu', ['id_jeu' => $id], 'nb_likes DESC, c.date_creation DESC');

$titre = $jeu['nom'];
$page = 'jeux';
require 'includes/header.php';
?>

<main class="conteneur">
    <section class="fiche-jeu">
        <?= jaquette($jeu, 'fiche-jeu-image') ?>

        <div>
            <span class="badge"><?= e($jeu['genre']) ?></span>
            <h1><?= e($jeu['nom']) ?></h1>

            <div class="fiche-jeu-note">
                <span class="note note-grande <?= classe_note($jeu['moyenne']) ?>"><?= afficher_moyenne($jeu['moyenne']) ?></span>
                <div>
                    <strong>Note moyenne</strong><br>
                    <small>
                        <?php if ($jeu['nb_critiques'] > 0): ?>
                            Basée sur <?= $jeu['nb_critiques'] ?> critique<?= $jeu['nb_critiques'] > 1 ? 's' : '' ?>
                        <?php else: ?>
                            Pas encore de critique
                        <?php endif; ?>
                    </small>
                </div>
            </div>

            <table class="tableau-infos">
                <tr>
                    <th>Genre</th>
                    <td><?= e($jeu['genre']) ?></td>
                </tr>
                <tr>
                    <th>Plateforme(s)</th>
                    <td><?= e($jeu['plateforme']) ?></td>
                </tr>
                <tr>
                    <th>Éditeur</th>
                    <td><?= e($jeu['editeur'] ?: 'Non communiqué') ?></td>
                </tr>
                <tr>
                    <th>Date de sortie</th>
                    <td><?= date_longue($jeu['date_sortie']) ?></td>
                </tr>
            </table>

            <a href="ecrire-critique.php?id_jeu=<?= $jeu['id'] ?>" class="btn btn-principal">Écrire une critique sur ce jeu</a>
        </div>
    </section>

    <section class="section">
        <div class="section-titre">
            <h2>Critiques (<?= count($critiques) ?>)</h2>
        </div>
        <div class="liste-critiques">
            <?php if (!$critiques): ?>
                <p class="vide">Aucune critique pour ce jeu. <a href="ecrire-critique.php?id_jeu=<?= $jeu['id'] ?>">Soyez le premier à en écrire une.</a></p>
            <?php endif; ?>
            <?php foreach ($critiques as $critique): ?>
                <?php $avec_jeu = false; $complet = true; ?>
                <?php include 'includes/carte-critique.php'; ?>
            <?php endforeach; ?>
        </div>
    </section>
</main>

<?php require 'includes/footer.php'; ?>
