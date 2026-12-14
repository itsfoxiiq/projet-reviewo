<?php
/* =========================================================
   INSTALLATION AUTOMATIQUE DE LA BASE
   Inclus par config.php. Ne fait rien si tout est déjà en place.
   ========================================================= */

// Est-ce que la base est complète ? (dernière table créée + colonne image)
$table_likes = $pdo->query("SHOW TABLES LIKE 'likes'")->fetch();
$table_jeux = $pdo->query("SHOW TABLES LIKE 'jeux'")->fetch();
$colonne_image = $table_jeux ? $pdo->query("SHOW COLUMNS FROM jeux LIKE 'image'")->fetch() : false;

if (!$table_likes || !$colonne_image) {

    // Table jeux déjà créée par l'ancien script, mais sans la colonne image : on l'ajoute
    if ($table_jeux && !$colonne_image) {
        $pdo->exec('ALTER TABLE jeux ADD COLUMN image VARCHAR(255) NULL');
    }

    // On exécute sql/installation.sql instruction par instruction
    $script = file_get_contents(__DIR__ . '/../sql/installation.sql');
    $script = preg_replace('/^\s*--.*$/m', '', $script);   // retire les commentaires
    $instructions = preg_split('/;\s*(\r?\n|$)/', $script);

    foreach ($instructions as $instruction) {
        if (trim($instruction) !== '') {
            $pdo->exec($instruction);
        }
    }
}
