-- =====================================================================
-- Migration v8 : module 02 « 5 min de calme » / 5 Minutes Safe Space (Sirine)
-- Tables categorie et exercice + données de test, copiées de database/quiet_storm.sql
-- du module (sans la table user ni les comptes de test : le projet a les siens).
-- Rejouable (IF NOT EXISTS / INSERT IGNORE).
-- =====================================================================
USE thequietstorm;
SET NAMES utf8mb4;
CREATE TABLE IF NOT EXISTS categorie (
  id_categorie   INT AUTO_INCREMENT PRIMARY KEY,
  nom_categorie  VARCHAR(50)  NOT NULL UNIQUE,
  description    VARCHAR(255) NULL,
  icone          VARCHAR(10)  NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS exercice (
  id_exercice    INT AUTO_INCREMENT PRIMARY KEY,
  nom_exercice   VARCHAR(100) NOT NULL,
  description    VARCHAR(255) NOT NULL,
  duree          INT NOT NULL,                       -- en minutes (1 à 5)
  instructions   TEXT NOT NULL,                      -- une étape par ligne
  image          VARCHAR(255) NULL,
  niveau         ENUM('debutant','intermediaire','avance') NOT NULL DEFAULT 'debutant',
  id_categorie   INT NOT NULL,
  CONSTRAINT fk_exercice_categorie FOREIGN KEY (id_categorie)
    REFERENCES categorie(id_categorie) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;

-- Données de test
INSERT IGNORE INTO categorie (id_categorie, nom_categorie, description, icone) VALUES
(1, 'Respiration', 'Exercices pour calmer le souffle et le rythme cardiaque.', '🌬️'),
(2, 'Relaxation',  'Relâcher les tensions du corps, muscle par muscle.', '🌿'),
(3, 'Méditation',  'Revenir au moment présent, sans jugement.', '🌙');

INSERT IGNORE INTO exercice (id_exercice, nom_exercice, description, duree, instructions, niveau, id_categorie) VALUES
(1, 'Respiration carrée', 'Inspirer, retenir, expirer, retenir : 4 secondes chacun.', 3,
 'Asseyez-vous confortablement, le dos droit.\nInspirez par le nez pendant 4 secondes.\nRetenez votre souffle 4 secondes.\nExpirez doucement par la bouche pendant 4 secondes.\nRestez poumons vides 4 secondes, puis recommencez.', 'debutant', 1),
(2, 'Respiration 4-7-8', 'Une respiration lente qui aide à s’endormir et à apaiser l’anxiété.', 4,
 'Placez la langue derrière les dents du haut.\nInspirez par le nez pendant 4 secondes.\nRetenez votre souffle 7 secondes.\nExpirez lentement par la bouche pendant 8 secondes.\nRépétez 4 cycles.', 'intermediaire', 1),
(3, 'Relaxation progressive', 'Contracter puis relâcher chaque groupe de muscles.', 5,
 'Allongez-vous ou asseyez-vous.\nContractez les pieds 5 secondes, puis relâchez.\nRemontez : mollets, cuisses, ventre, mains, épaules.\nTerminez par le visage.\nRespirez calmement et sentez la détente.', 'debutant', 2),
(4, 'Scan corporel', 'Porter son attention sur chaque partie du corps.', 5,
 'Fermez les yeux.\nPortez l’attention sur le sommet de la tête.\nDescendez lentement vers le visage, le cou, les épaules.\nContinuez jusqu’aux pieds sans rien changer.\nAccueillez chaque sensation sans la juger.', 'intermediaire', 3),
(5, 'Ancrage 5-4-3-2-1', 'Revenir au présent grâce aux cinq sens.', 2,
 'Nommez 5 choses que vous voyez.\nNommez 4 choses que vous pouvez toucher.\nNommez 3 sons que vous entendez.\nNommez 2 odeurs.\nNommez 1 goût.', 'debutant', 3);

INSERT IGNORE INTO exercice (id_exercice, nom_exercice, description, duree, instructions, niveau, id_categorie) VALUES
(6, 'Détente musculaire en vagues', 'Relâcher progressivement les tensions par des contractions douces et ciblées.', 5,
 'Installez-vous assis ou allongé, dans une position confortable. Évitez tout mouvement douloureux.\nContractez doucement les mains et les avant-bras pendant 5 secondes, puis relâchez pendant 10 secondes.\nHaussez légèrement les épaules pendant 5 secondes, puis relâchez-les pendant 10 secondes.\nContractez doucement les jambes et les pieds pendant 5 secondes, puis relâchez pendant 10 secondes.\nDétendez le visage sans serrer la mâchoire, puis parcourez mentalement le corps en laissant chaque zone se relâcher.', 'avance', 2);
