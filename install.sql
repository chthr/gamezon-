-- =========================================================
-- GameZone - Script complet (Missions 1 à 6)
-- À exécuter dans phpMyAdmin, dans ta base (onglet SQL).
-- Préfixe AP3_ partout (sur Hostinger les majuscules comptent).
-- ATTENTION : supprime les anciennes tables AP3_ et leurs données.
-- =========================================================
SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS AP3_reset_password, AP3_inscrire, AP3_tournoi, AP3_joueur, AP3_jeu;
SET FOREIGN_KEY_CHECKS = 1;

-- Mission 1 : les jeux
CREATE TABLE AP3_jeu (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nom VARCHAR(50) NOT NULL,
    description TEXT,
    logo VARCHAR(255)            -- nom du fichier dans images/jeux/
) DEFAULT CHARSET=utf8mb4;

-- Missions 1 et 2 : les joueurs (mot de passe hashé + type)
CREATE TABLE AP3_joueur (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nom VARCHAR(50) NOT NULL,
    prenom VARCHAR(50) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    mdp VARCHAR(255) NOT NULL,
    type TINYINT NOT NULL DEFAULT 0   -- 0 = joueur, 1 = administrateur
) DEFAULT CHARSET=utf8mb4;

-- Mission 4 : tournois et inscriptions
CREATE TABLE AP3_tournoi (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nom VARCHAR(100) NOT NULL,
    date DATE NOT NULL,
    jeu_id INT NOT NULL,
    FOREIGN KEY (jeu_id) REFERENCES AP3_jeu(id)
) DEFAULT CHARSET=utf8mb4;

-- Clé primaire composée : impossible de s'inscrire deux fois au même tournoi
CREATE TABLE AP3_inscrire (
    joueur_id INT NOT NULL,
    tournoi_id INT NOT NULL,
    PRIMARY KEY (joueur_id, tournoi_id),
    FOREIGN KEY (joueur_id) REFERENCES AP3_joueur(id) ON DELETE CASCADE,
    FOREIGN KEY (tournoi_id) REFERENCES AP3_tournoi(id) ON DELETE CASCADE
) DEFAULT CHARSET=utf8mb4;

-- Mission 3 : réinitialisation du mot de passe par token
CREATE TABLE AP3_reset_password (
    id INT PRIMARY KEY AUTO_INCREMENT,
    joueur_id INT NOT NULL,
    token VARCHAR(255) NOT NULL,
    expiration DATETIME NOT NULL,
    utilise TINYINT NOT NULL DEFAULT 0,
    FOREIGN KEY (joueur_id) REFERENCES AP3_joueur(id) ON DELETE CASCADE
) DEFAULT CHARSET=utf8mb4;

-- Données de départ
INSERT INTO AP3_jeu (nom, description, logo) VALUES
('League of Legends', 'MOBA 5 contre 5', 'lol.jpg'),
('Valorant', 'FPS tactique 5 contre 5', 'valorant.jpg'),
('Rocket League', 'Football avec des voitures', 'rocket-league.jpg'),
('Fortnite', 'Battle royale', 'fortnite.jpg'),
('Counter-Strike', 'FPS tactique', 'counter-strike.jpg');

INSERT INTO AP3_tournoi (nom, date, jeu_id) VALUES
('Coupe LoL du lycée', '2027-01-20', 1),
('Valorant Cup', '2027-02-10', 2),
('Rocket Night', '2027-03-05', 3);

-- Pour devenir administrateur : inscris-toi sur le site, puis exécute
-- UPDATE AP3_joueur SET type = 1 WHERE email = 'ton.adresse@mail.fr';
