<?php
require_once __DIR__ . '/../partie_sql/database.php';
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    die("Page réservée à l'administrateur.");
}

/** @var PDO $pdo */
$users = $pdo->query("SELECT id, pseudo, email, role FROM users ORDER BY id")->fetchAll(PDO::FETCH_ASSOC);
$jeux = $pdo->query("SELECT * FROM jeux ORDER BY nom")->fetchAll(PDO::FETCH_ASSOC);
$critiques = $pdo->query("SELECT critiques.id, critiques.titre, users.pseudo, jeux.nom AS jeu
    FROM critiques JOIN users ON critiques.id_user = users.id
    JOIN jeux ON critiques.id_jeu = jeux.id ORDER BY critiques.id DESC")->fetchAll(PDO::FETCH_ASSOC);

require "../frontend_part/header.php";
?>
<h1>Administration</h1>
<p><a class="bouton" href="/REVIEWeo/admin_part/gerer_jeux.php">Ajouter un jeu vidéo</a></p>
<p class="message">Depuis cette page, l'administrateur peut consulter les comptes, les jeux et les critiques.</p>

<h2>Utilisateurs</h2>
<table>
<tr><th>Pseudo</th><th>Email</th><th>Rôle</th></tr>
<?php foreach ($users as $user): ?>
<tr>
    <td><?= htmlspecialchars($user['pseudo']) ?></td>
    <td><?= htmlspecialchars($user['email']) ?></td>
    <td><?= htmlspecialchars($user['role']) ?></td>
</tr>
<?php endforeach; ?>
</table>

<h2>Jeux enregistrés</h2>
<table>
<tr><th>Nom</th><th>Genre</th><th>Plateforme</th></tr>
<?php foreach ($jeux as $jeu): ?>
<tr>
    <td><?= htmlspecialchars($jeu['nom']) ?></td>
    <td><?= htmlspecialchars($jeu['genre']) ?></td>
    <td><?= htmlspecialchars($jeu['plateforme']) ?></td>
</tr>
<?php endforeach; ?>
</table>

<h2>Critiques publiées</h2>
<table>
<tr><th>Jeu</th><th>Titre de la critique</th><th>Auteur</th></tr>
<?php foreach ($critiques as $critique): ?>
<tr>
    <td><?= htmlspecialchars($critique['jeu']) ?></td>
    <td><?= htmlspecialchars($critique['titre']) ?></td>
    <td><?= htmlspecialchars($critique['pseudo']) ?></td>
</tr>
<?php endforeach; ?>
</table>
<?php require "../frontend_part/footer.php"; ?>
