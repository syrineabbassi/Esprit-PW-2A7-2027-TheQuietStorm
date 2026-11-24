-- Base de données : quietstorm
-- Module : 5 Minutes Safe Space
-- À importer dans phpMyAdmin (onglet "Importer")

CREATE DATABASE IF NOT EXISTS quietstorm
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_general_ci;

USE quietstorm;

DROP TABLE IF EXISTS exercice;
DROP TABLE IF EXISTS categorie;

-- Table CATEGORIE
CREATE TABLE categorie (
  id_categorie   INT AUTO_INCREMENT PRIMARY KEY,
  nom_categorie  VARCHAR(100) NOT NULL,
  description    TEXT,
  icone          VARCHAR(255)
) ENGINE=InnoDB;

-- Table EXERCICE
-- Une catégorie contient 0..N exercices (0,N)
-- Un exercice appartient à exactement 1 catégorie (1,1)
CREATE TABLE exercice (
  id_exercice    INT AUTO_INCREMENT PRIMARY KEY,
  nom_exercice   VARCHAR(150) NOT NULL,
  description    TEXT,
  duree          INT NOT NULL,               -- en minutes
  instructions   TEXT,
  image          VARCHAR(255),
  niveau         VARCHAR(30) NOT NULL,       -- Débutant / Intermédiaire
  id_categorie   INT NOT NULL,
  FOREIGN KEY (id_categorie) REFERENCES categorie(id_categorie)
    ON DELETE CASCADE
    ON UPDATE CASCADE
) ENGINE=InnoDB;

-- Données de départ
INSERT INTO categorie (nom_categorie, description, icone) VALUES
('Respiration', 'Ralentir le souffle pour apaiser le corps et l''esprit.', 'respiration.svg'),
('Relaxation',  'Détendre les tensions, muscle après muscle.', 'relaxation.svg'),
('Méditation',  'Revenir au moment présent, sans jugement.', 'meditation.svg'),
('Ancrage',     'Reprendre pied grâce à vos cinq sens.', 'ancrage.svg');

INSERT INTO exercice (nom_exercice, description, duree, instructions, image, niveau, id_categorie) VALUES
('Respiration carrée', 'Quatre secondes pour chaque temps : inspirer, retenir, expirer, retenir.', 3,
 'Inspirez 4 s, retenez 4 s, expirez 4 s, retenez 4 s.', 'carree.svg', 'Débutant', 1),
('Respiration 4-7-8', 'Inspirer 4 secondes, retenir 7, expirer 8, pour s''apaiser en fin de journée.', 2,
 'Inspirez 4 s, retenez 7 s, expirez 8 s.', '478.svg', 'Intermédiaire', 1),
('Cohérence cardiaque', 'Cinq minutes de respiration régulière, au rythme de six cycles par minute.', 5,
 'Inspirez 5 s, expirez 5 s pendant 5 minutes.', 'coherence.svg', 'Débutant', 1),
('Respiration abdominale', 'Respirer par le ventre pour relâcher le diaphragme et les épaules.', 1,
 'Posez une main sur le ventre et respirez lentement.', 'abdominale.svg', 'Débutant', 1);
