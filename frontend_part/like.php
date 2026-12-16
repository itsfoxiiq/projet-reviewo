<?php
// Like / unlike d'une critique, appelé en AJAX par js/likes.js.
// Reçoit (POST) : id_critique, csrf_token
// Répond (JSON) : { success, liked, likes_count } ou { success: false, message }
require 'config.php';

header('Content-Type: application/json; charset=utf-8');

// Envoie la réponse JSON et arrête le script
function repondre($code_http, $donnees)
{
    http_response_code($code_http);
    echo json_encode($donnees);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    repondre(405, ['success' => false, 'message' => 'Méthode non autorisée.']);
}

if (!utilisateur()) {
    repondre(401, ['success' => false, 'message' => 'Connectez-vous pour aimer une critique.']);
}

if (!csrf_valide($_POST['csrf_token'] ?? null)) {
    repondre(403, ['success' => false, 'message' => 'Jeton de sécurité invalide. Rechargez la page.']);
}

$id_user = (int) utilisateur()['id'];
$id_critique = (int) ($_POST['id_critique'] ?? 0);

// La critique doit exister
$requete = $pdo->prepare('SELECT 1 FROM critiques WHERE id = :id');
$requete->execute(['id' => $id_critique]);
if (!$requete->fetch()) {
    repondre(404, ['success' => false, 'message' => "Cette critique n'existe pas."]);
}

$params = ['id_user' => $id_user, 'id_critique' => $id_critique];

// Déjà aimée -> on retire le like. Sinon -> on l'ajoute.
$requete = $pdo->prepare('SELECT 1 FROM likes WHERE id_user = :id_user AND id_critique = :id_critique');
$requete->execute($params);
$deja_aimee = (bool) $requete->fetch();

if ($deja_aimee) {
    $requete = $pdo->prepare('DELETE FROM likes WHERE id_user = :id_user AND id_critique = :id_critique');
} else {
    $requete = $pdo->prepare('INSERT INTO likes (id_user, id_critique) VALUES (:id_user, :id_critique)');
}
$requete->execute($params);

// Nouveau nombre de likes
$requete = $pdo->prepare('SELECT COUNT(*) FROM likes WHERE id_critique = :id_critique');
$requete->execute(['id_critique' => $id_critique]);

repondre(200, [
    'success'     => true,
    'liked'       => !$deja_aimee,
    'likes_count' => (int) $requete->fetchColumn(),
]);
