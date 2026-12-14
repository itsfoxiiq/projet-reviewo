-- =========================================================
-- À exécuter UNE FOIS, après votre script de création des tables.
-- (phpMyAdmin > votre base > onglet SQL > coller > Exécuter)
-- =========================================================

-- 1. Colonne pour le nom du fichier de la jaquette (dans le dossier img/)
ALTER TABLE jeux ADD COLUMN image VARCHAR(255) NULL;

-- 2. Jaquettes des jeux existants
UPDATE jeux SET image = 'valorant.jpg' WHERE nom = 'Valorant';
UPDATE jeux SET image = 'minecraft.jpg' WHERE nom = 'Minecraft';
UPDATE jeux SET image = 'gta-vi.jpg' WHERE nom = 'GTA VI';
UPDATE jeux SET image = 'red-dead-redemption-2.jpg' WHERE nom = 'Red Dead Redemption 2';
UPDATE jeux SET image = 'zelda-breath-of-the-wild.jpg' WHERE nom = 'The Legend of Zelda: Breath of the Wild';
UPDATE jeux SET image = 'the-witcher-3.jpg' WHERE nom = 'The Witcher 3: Wild Hunt';
UPDATE jeux SET image = 'cyberpunk-2077.jpg' WHERE nom = 'Cyberpunk 2077';
UPDATE jeux SET image = 'elden-ring.jpg' WHERE nom = 'Elden Ring';
UPDATE jeux SET image = 'horizon-forbidden-west.jpg' WHERE nom = 'Horizon Forbidden West';
UPDATE jeux SET image = 'god-of-war-ragnarok.jpg' WHERE nom = 'God of War: Ragnarok';
UPDATE jeux SET image = 'fortnite.jpg' WHERE nom = 'FORTNITE';
UPDATE jeux SET image = 'forza-horizon-5.jpg' WHERE nom = 'FORZA HORIZON 5';
UPDATE jeux SET image = 'fc-27.jpg' WHERE nom = 'FC 27';

-- 3. Pour devenir admin : inscrivez-vous sur le site, puis exécutez
--    cette ligne en remplaçant l'email par le vôtre.
-- UPDATE users SET role = 'admin' WHERE email = 'votre@email.fr';
