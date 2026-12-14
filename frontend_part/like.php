<?php
require 'config.php';
exiger_connexion();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    rediriger('index.php');
}

$id_user = utilisateur()['id'];
$id_critique = (int) ($_POST['id_critique'] ?? 0);

// Déjà liké ? -> on retire le like. Sinon -> on l'ajoute.
$requete = $pdo->prepare('SELECT 1 FROM likes WHERE id_user = :id_user AND id_critique = :id_critique');
$requete->execute(['id_user' => $id_user, 'id_critique' => $id_critique]);

if ($requete->fetch()) {
    $requete = $pdo->prepare('DELETE FROM likes WHERE id_user = :id_user AND id_critique = :id_critique');
} else {
    $requete = $pdo->prepare('INSERT INTO likes (id_user, id_critique) SELECT :id_user, id FROM critiques WHERE id = :id_critique');
}
$requete->execute(['id_user' => $id_user, 'id_critique' => $id_critique]);

// Retour à la page précédente
rediriger($_SERVER['HTTP_REFERER'] ?? 'index.php');
