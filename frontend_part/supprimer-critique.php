<?php
require 'config.php';
exiger_connexion();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    rediriger('index.php');
}

$moi = utilisateur();
$id = (int) ($_POST['id'] ?? 0);

// L'auteur peut supprimer sa critique, l'admin peut tout supprimer
if (est_admin()) {
    $requete = $pdo->prepare('DELETE FROM critiques WHERE id = :id');
    $requete->execute(['id' => $id]);
} else {
    $requete = $pdo->prepare('DELETE FROM critiques WHERE id = :id AND id_user = :id_user');
    $requete->execute(['id' => $id, 'id_user' => $moi['id']]);
}

if ($requete->rowCount() > 0) {
    message_flash('La critique a été supprimée.');
}

// Retour à la page précédente
rediriger($_SERVER['HTTP_REFERER'] ?? 'profil.php');
