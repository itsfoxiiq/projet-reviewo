-- 1. Table des utilisateurs
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    pseudo VARCHAR(50) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('utilisateur', 'critique', 'admin')
    DEFAULT 'utilisateur'
);


-- 2. Table des jeux vidéo
CREATE TABLE IF NOT EXISTS jeux (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(150) NOT NULL,
    genre VARCHAR(80) NOT NULL,
    plateforme VARCHAR(100) NOT NULL,
    editeur VARCHAR(100),
    date_sortie DATE NULL
);


-- 3. Table des critiques
CREATE TABLE IF NOT EXISTS critiques (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titre VARCHAR(150) NOT NULL,
    contenu TEXT NOT NULL,
    note INT NOT NULL,
    date_creation DATETIME DEFAULT CURRENT_TIMESTAMP,
    id_user INT NOT NULL,
    id_jeu INT NOT NULL,

    FOREIGN KEY (id_user)
    REFERENCES users(id)
    ON DELETE CASCADE,

    FOREIGN KEY (id_jeu)
    REFERENCES jeux(id)
    ON DELETE CASCADE
);


-- 4. Table des likes
CREATE TABLE IF NOT EXISTS likes (
    id_user INT NOT NULL,
    id_critique INT NOT NULL,

    PRIMARY KEY (id_user, id_critique),

    FOREIGN KEY (id_user)
    REFERENCES users(id)
    ON DELETE CASCADE,

    FOREIGN KEY (id_critique)
    REFERENCES critiques(id)
    ON DELETE CASCADE
);


-- 5. Ajout de quelques jeux vidéo
INSERT INTO jeux (nom, genre, plateforme, editeur, date_sortie)
SELECT 'Valorant', 'FPS', 'PC', 'Riot Games', '2020-06-02'
WHERE NOT EXISTS (
    SELECT 1 FROM jeux WHERE nom = 'Valorant'
);

INSERT INTO jeux (nom, genre, plateforme, editeur, date_sortie)
SELECT 'Minecraft', 'Sandbox', 'PC, PlayStation, Xbox, Switch',
'Mojang', '2011-11-18'
WHERE NOT EXISTS (
    SELECT 1 FROM jeux WHERE nom = 'Minecraft'
);

INSERT INTO jeux (nom, genre, plateforme, editeur, date_sortie)
SELECT 'GTA VI', 'Action / Aventure', 'PlayStation, Xbox',
'Rockstar Games', '2026-11-19'
WHERE NOT EXISTS (
    SELECT 1 FROM jeux WHERE nom = 'GTA VI'
);

INSERT INTO jeux (nom, genre, plateforme, editeur, date_sortie)
SELECT 'Red Dead Redemption 2', 'Action / Aventure',
'PC, PlayStation, Xbox', 'Rockstar Games', '2018-10-26'
WHERE NOT EXISTS (
    SELECT 1 FROM jeux WHERE nom = 'Red Dead Redemption 2'
);
