<?php
// Connexion à la base (pdo.php fait aussi session_start())
require_once __DIR__ . '/../../partie_sql/pdo.php';

// Retourne l'utilisateur connecté (tableau) ou null
function utilisateur(): ?array
{
    return $_SESSION['user'] ?? null;
}

function est_connecte(): bool
{
    return utilisateur() !== null;
}

// Un admin a aussi les droits d'un critique
function est_critique(): bool
{
    $u = utilisateur();
    return $u !== null && in_array($u['role'], ['critique', 'admin'], true);
}

function est_admin(): bool
{
    $u = utilisateur();
    return $u !== null && $u['role'] === 'admin';
}

// Prépare un message affiché une seule fois par header.php
function flash(string $type, string $texte): void
{
    $_SESSION['flash'] = ['type' => $type, 'texte' => $texte];
}

// À mettre en haut d'une page réservée aux connectés
function exiger_connexion(): void
{
    if (!est_connecte()) {
        flash('erreur', 'Vous devez être connecté pour accéder à cette page.');
        header('Location: connexion.php');
        exit;
    }
}

// À mettre en haut d'une page réservée aux critiques et admins
function exiger_critique(): void
{
    exiger_connexion();
    if (!est_critique()) {
        flash('erreur', "Vous n'avez pas les droits pour accéder à cette page.");
        header('Location: index.php');
        exit;
    }
}

// À mettre en haut d'une page réservée aux admins
function exiger_admin(): void
{
    exiger_connexion();
    if (!est_admin()) {
        flash('erreur', 'Accès réservé aux administrateurs.');
        header('Location: index.php');
        exit;
    }
}