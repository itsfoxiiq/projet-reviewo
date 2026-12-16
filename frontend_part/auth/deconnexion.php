<?php
require_once __DIR__ . '/auth.php';

// On retire seulement l'utilisateur, puis on change l'identifiant de session
unset($_SESSION['user']);
session_regenerate_id(true);

message_flash('Vous êtes déconnecté.', 'succes');
rediriger('index.php');