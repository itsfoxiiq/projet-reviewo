<?php
/* =========================================================
   CONFIGURATION - à inclure en haut de chaque page
   ========================================================= */

session_start();

// Paramètres de connexion MySQL (à adapter à votre machine)
// XAMPP / WAMP : utilisateur "root", mot de passe vide
// MAMP : utilisateur "root", mot de passe "root"
$hote = 'localhost';
$base = 'gamecritic';
$utilisateur = 'root';
$mot_de_passe = '';

try {
    // Connexion au serveur MySQL
    $pdo = new PDO(
        "mysql:host=$hote;charset=utf8mb4",
        $utilisateur,
        $mot_de_passe,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );

    // Création de la base si elle n'existe pas encore, puis on l'utilise
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `$base` CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci");
    $pdo->exec("USE `$base`");

    // Création des tables, des jeux et des jaquettes si besoin
    require __DIR__ . '/includes/installation.php';

} catch (PDOException $e) {
    die('<p style="font-family: Arial; padding: 20px;">Impossible de se connecter à MySQL.<br>'
        . 'Vérifiez que MySQL est bien démarré (XAMPP / WAMP) et les identifiants dans config.php.<br><br>'
        . '<small>' . htmlspecialchars($e->getMessage()) . '</small></p>');
}

require __DIR__ . '/includes/fonctions.php';
