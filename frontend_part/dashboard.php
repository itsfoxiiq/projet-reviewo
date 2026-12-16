
<?php
require 'config.php';

// Vérifier que l'utilisateur est connecté et possède le rôle critique ou admin
exiger_critique();

$moi = utilisateur();

// Récupérer les statistiques du critique
$requete = $pdo->prepare("
    SELECT COUNT(*) AS nombre_critiques,
           AVG(note) AS moyenne_notes
    FROM critiques
    WHERE id_user = :id_user
");

$requete->execute(['id_user' => $moi['id']]);
$stats = $requete->fetch(PDO::FETCH_ASSOC);

// Récupérer les critiques publiées par cet utilisateur
$requete = $pdo->prepare("
    SELECT c.*, j.nom AS jeu_nom
    FROM critiques c
    JOIN jeux j ON j.id = c.id_jeu
    WHERE c.id_user = :id_user
    ORDER BY c.date_creation DESC
");

$requete->execute(['id_user' => $moi['id']]);
$critiques = $requete->fetchAll(PDO::FETCH_ASSOC);

$titre = 'Mon dashboard';
$page = 'dashboard';

require 'includes/header.php';
?>


<main class="conteneur dashboard">

    <div class="dashboard-haut">
        <div>
            <h1>Mon dashboard</h1>
            <p>Bienvenue <?= e($moi['pseudo']) ?> ! Gérez vos critiques ici.</p>
        </div>

        <a href="ecrire-critique.php" class="btn btn-principal">
            + Écrire une critique
        </a>
    </div>

    <div class="statistiques">

        <div class="carte-stat">
            <p class="stat-label">MES CRITIQUES</p>
            <h2><?= (int) $stats['nombre_critiques'] ?></h2>
            <p class="stat-description">Critiques publiées</p>
        </div>

        <div class="carte-stat">
            <p class="stat-label">NOTE MOYENNE</p>
            <h2>
                <?= $stats['moyenne_notes'] !== null
                    ? number_format((float) $stats['moyenne_notes'], 1) . '/10'
                    : '—' ?>
            </h2>
            <p class="stat-description">Moyenne de vos notes</p>
        </div>

    </div>

    <section class="section-critiques">
        <div class="section-titre">
            <div>
                <h2>Mes dernières critiques</h2>
                <p>Retrouvez toutes vos publications.</p>
            </div>
        </div>

        <?php if (empty($critiques)): ?>

            <div class="aucune-critique">
                <p>Vous n'avez pas encore publié de critique.</p>
                <a href="ecrire-critique.php">Publier ma première critique</a>
            </div>

        <?php else: ?>

            <div class="tableau-responsive">
                <table class="table-dashboard">
                    <thead>
                        <tr>
                            <th>Jeu</th>
                            <th>Titre</th>
                            <th>Note</th>
                            <th>Date</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php foreach ($critiques as $critique): ?>
                            <tr>
                                <td><?= e($critique['jeu_nom']) ?></td>
                                <td><?= e($critique['titre']) ?></td>
                                <td>
                                    <span class="note-jeu">
                                        <?= (int) $critique['note'] ?>/10
                                    </span>
                                </td>
                                <td>
                                    <?= date('d/m/Y', strtotime($critique['date_creation'])) ?>
                                </td>
                                <td>
                                    <a class="action-modifier"
                                       href="ecrire-critique.php?id=<?= (int) $critique['id'] ?>">
                                        Modifier
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

        <?php endif; ?>
    </section>

</main>


<?php require 'includes/footer.php'; ?>
