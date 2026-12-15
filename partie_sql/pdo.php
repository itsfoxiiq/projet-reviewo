<?php

$host = "localhost";
$dbname = "revieweo";
$username = "root";
$password = "";

try {
    $pdo = new PDO(
    "mysql:host=127.0.0.1;port=3307;dbname=revieweo;charset=utf8mb4",
    $username,
    $password
);

    $pdo->setAttribute(
        PDO::ATTR_ERRMODE,
        PDO::ERRMODE_EXCEPTION
    );

} catch (PDOException $e) {
    die("Erreur de connexion : " . $e->getMessage());
}

session_start();

?>