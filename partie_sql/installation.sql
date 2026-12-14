-- =========================================================
-- Script d'installation, exécuté AUTOMATIQUEMENT par le site
-- (includes/installation.php) quand la base est vide ou incomplète.
-- Inutile de le lancer à la main.
-- Chaque instruction peut être relancée sans risque (IF NOT EXISTS / WHERE NOT EXISTS).
-- =========================================================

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
    date_sortie DATE NULL,
    image VARCHAR(255) NULL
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

-- 5. Jeux vidéo
INSERT INTO jeux (nom, genre, plateforme, editeur, date_sortie)
SELECT 'Valorant', 'FPS', 'PC', 'Riot Games', '2020-06-02' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM jeux WHERE nom = 'Valorant');

INSERT INTO jeux (nom, genre, plateforme, editeur, date_sortie)
SELECT 'Minecraft', 'Sandbox', 'PC, PlayStation, Xbox, Switch', 'Mojang', '2011-11-18' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM jeux WHERE nom = 'Minecraft');

INSERT INTO jeux (nom, genre, plateforme, editeur, date_sortie)
SELECT 'GTA VI', 'Action / Aventure', 'PlayStation, Xbox', 'Rockstar Games', '2026-11-19' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM jeux WHERE nom = 'GTA VI');

INSERT INTO jeux (nom, genre, plateforme, editeur, date_sortie)
SELECT 'Red Dead Redemption 2', 'Action / Aventure', 'PC, PlayStation, Xbox', 'Rockstar Games', '2018-10-26' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM jeux WHERE nom = 'Red Dead Redemption 2');

INSERT INTO jeux (nom, genre, plateforme, editeur, date_sortie)
SELECT 'The Legend of Zelda: Breath of the Wild', 'Action / Aventure', 'Switch', 'Nintendo', '2017-03-03' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM jeux WHERE nom = 'The Legend of Zelda: Breath of the Wild');

INSERT INTO jeux (nom, genre, plateforme, editeur, date_sortie)
SELECT 'The Witcher 3: Wild Hunt', 'RPG', 'PC, PlayStation, Xbox', 'CD Projekt', '2015-05-19' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM jeux WHERE nom = 'The Witcher 3: Wild Hunt');

INSERT INTO jeux (nom, genre, plateforme, editeur, date_sortie)
SELECT 'Cyberpunk 2077', 'RPG', 'PC, PlayStation, Xbox', 'CD Projekt', '2020-12-10' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM jeux WHERE nom = 'Cyberpunk 2077');

INSERT INTO jeux (nom, genre, plateforme, editeur, date_sortie)
SELECT 'Elden Ring', 'RPG', 'PC, PlayStation, Xbox', 'FromSoftware', '2022-02-25' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM jeux WHERE nom = 'Elden Ring');

INSERT INTO jeux (nom, genre, plateforme, editeur, date_sortie)
SELECT 'Horizon Forbidden West', 'Action / Aventure', 'PlayStation', 'Guerrilla Games', '2022-02-18' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM jeux WHERE nom = 'Horizon Forbidden West');

INSERT INTO jeux (nom, genre, plateforme, editeur, date_sortie)
SELECT 'God of War: Ragnarok', 'Action / Aventure', 'PlayStation', 'Santa Monica Studio', '2022-11-09' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM jeux WHERE nom = 'God of War: Ragnarok');

INSERT INTO jeux (nom, genre, plateforme, editeur, date_sortie)
SELECT 'FORTNITE', 'Battle Royale', 'PC, PlayStation, Xbox, Switch', 'Epic Games', '2017-07-21' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM jeux WHERE nom = 'FORTNITE');

INSERT INTO jeux (nom, genre, plateforme, editeur, date_sortie)
SELECT 'FORZA HORIZON 5', 'Course', 'PC, Xbox', 'Playground Games', '2021-11-09' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM jeux WHERE nom = 'FORZA HORIZON 5');

INSERT INTO jeux (nom, genre, plateforme, editeur, date_sortie)
SELECT 'FC 27', 'Simulation de football', 'PC, PlayStation, Xbox', 'EA Sports', '2026-09-29' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM jeux WHERE nom = 'FC 27');

-- 6. Jaquettes (uniquement si le jeu n'a pas encore d'image)
UPDATE jeux SET image = 'valorant.jpg' WHERE nom = 'Valorant' AND image IS NULL;
UPDATE jeux SET image = 'minecraft.jpg' WHERE nom = 'Minecraft' AND image IS NULL;
UPDATE jeux SET image = 'gta-vi.jpg' WHERE nom = 'GTA VI' AND image IS NULL;
UPDATE jeux SET image = 'red-dead-redemption-2.jpg' WHERE nom = 'Red Dead Redemption 2' AND image IS NULL;
UPDATE jeux SET image = 'zelda-breath-of-the-wild.jpg' WHERE nom = 'The Legend of Zelda: Breath of the Wild' AND image IS NULL;
UPDATE jeux SET image = 'the-witcher-3.jpg' WHERE nom = 'The Witcher 3: Wild Hunt' AND image IS NULL;
UPDATE jeux SET image = 'cyberpunk-2077.jpg' WHERE nom = 'Cyberpunk 2077' AND image IS NULL;
UPDATE jeux SET image = 'elden-ring.jpg' WHERE nom = 'Elden Ring' AND image IS NULL;
UPDATE jeux SET image = 'horizon-forbidden-west.jpg' WHERE nom = 'Horizon Forbidden West' AND image IS NULL;
UPDATE jeux SET image = 'god-of-war-ragnarok.jpg' WHERE nom = 'God of War: Ragnarok' AND image IS NULL;
UPDATE jeux SET image = 'fortnite.jpg' WHERE nom = 'FORTNITE' AND image IS NULL;
UPDATE jeux SET image = 'forza-horizon-5.jpg' WHERE nom = 'FORZA HORIZON 5' AND image IS NULL;
UPDATE jeux SET image = 'fc-27.jpg' WHERE nom = 'FC 27' AND image IS NULL;
