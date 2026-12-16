<?php
// Tout le socle (PDO, session, utilisateur(), est_admin(), message_flash()...)
// est déjà dans config.php : on le réutilise au lieu de le recopier.
require_once __DIR__ . '/../config.php';

function est_connecte(): bool
{
    return utilisateur() !== null;
}

// Un admin a aussi les droits d'un critique
function est_critique(): bool
{
    return in_array(utilisateur()['role'] ?? '', ['critique', 'admin'], true);
}

// Page réservée aux critiques et admins
function exiger_critique()
{
    exiger_connexion();
    if (!est_critique()) {
        message_flash("Vous n'avez pas les droits pour accéder à cette page.", 'erreur');
        rediriger('index.php');
    }
}