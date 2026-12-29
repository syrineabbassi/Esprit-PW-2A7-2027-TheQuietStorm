-- Installation ISOLÉE. Arrêt si la base existe déjà ; pas de DROP.
SET NAMES utf8mb4;

-- Source : thequietstorm.sql
CREATE DATABASE quietstorm_9918 CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE quietstorm_9918;

CREATE TABLE IF NOT EXISTS user (
  id_user            INT AUTO_INCREMENT PRIMARY KEY,
  nom                VARCHAR(50)  NOT NULL,
  prenom             VARCHAR(50)  NOT NULL,
  pseudo             VARCHAR(20)  DEFAULT NULL UNIQUE,   -- anonymat (forum, suivi) ; obligatoire pour 'utilisateur'
  email              VARCHAR(100) NOT NULL UNIQUE,
  mot_de_passe       VARCHAR(255) NOT NULL,              -- hash password_hash()
  telephone          VARCHAR(20)  DEFAULT NULL,
  date_naissance     DATE         DEFAULT NULL,
  sexe               ENUM('homme','femme') DEFAULT NULL,
  photo              VARCHAR(255) DEFAULT NULL,
  role               ENUM('utilisateur','medecin','admin') NOT NULL DEFAULT 'utilisateur',
  -- médecin / thérapeute (NULL pour les autres)
  specialite         VARCHAR(100) DEFAULT NULL,          -- psychiatre, psychologue, addictologue...
  num_ordre          VARCHAR(50)  DEFAULT NULL,
  -- utilisateur : personne à prévenir en cas de crise (optionnel)
  contact_urgence    VARCHAR(20)  DEFAULT NULL,
  statut             ENUM('actif','bloque','en_attente','desactive','refuse') NOT NULL DEFAULT 'actif',
  motif_refus        VARCHAR(255) DEFAULT NULL,          -- motif saisi par l'admin quand il refuse un médecin
  -- protection contre le brute-force
  tentatives_echec   TINYINT NOT NULL DEFAULT 0,
  verrouille_jusqua  DATETIME DEFAULT NULL,
  date_inscription   DATETIME DEFAULT CURRENT_TIMESTAMP,
  derniere_connexion DATETIME DEFAULT NULL
) ENGINE=InnoDB;

-- Mot de passe oublié : on stocke uniquement le HASH du jeton
CREATE TABLE IF NOT EXISTS password_reset (
  id_reset      INT AUTO_INCREMENT PRIMARY KEY,
  id_user       INT NOT NULL,
  token_hash    CHAR(64) NOT NULL,
  expire_le     DATETIME NOT NULL,
  utilise       TINYINT(1) NOT NULL DEFAULT 0,
  origine       ENUM('user','admin') NOT NULL DEFAULT 'user',   -- qui a demandé le lien
  date_creation DATETIME DEFAULT CURRENT_TIMESTAMP,
  INDEX (token_hash),
  FOREIGN KEY (id_user) REFERENCES user(id_user) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Exemple de FK pour les autres modules :
-- ALTER TABLE suivi ADD FOREIGN KEY (id_user) REFERENCES user(id_user) ON DELETE CASCADE;

-- Journal des connexions (sécurité / audit côté admin)
CREATE TABLE IF NOT EXISTS login_log (
  id_log      INT AUTO_INCREMENT PRIMARY KEY,
  id_user     INT DEFAULT NULL,
  email_saisi VARCHAR(100) NOT NULL,
  ip          VARCHAR(45)  DEFAULT NULL,
  succes      TINYINT(1)   NOT NULL,
  date_log    DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (id_user) REFERENCES user(id_user) ON DELETE SET NULL
) ENGINE=InnoDB;

-- Compte administrateur par défaut (remplace l'ancien setup_admin.php) : admin@thequietstorm.tn / Admin@123
-- CHANGEZ CE MOT DE PASSE dès la première connexion (Mon profil).
INSERT IGNORE INTO user (nom, prenom, email, mot_de_passe, role, statut)
VALUES ('Admin', 'Quiet Storm', 'admin@thequietstorm.tn', '$2y$10$pbkK5f2xOIcHm7sYI7U/Uujjc8kMDLxS.WDPB6ERguFEMLD6WHxAS', 'admin', 'actif');


-- Module Rendez-vous et comptes-rendus (Molka)


CREATE TABLE IF NOT EXISTS rendez_vous (
  id_rdv INT AUTO_INCREMENT PRIMARY KEY,
  id_patient INT NOT NULL,
  id_medecin INT NULL,
  specialite VARCHAR(100) NOT NULL,
  motif TEXT NOT NULL,
  date_heure DATETIME NOT NULL,
  deja_consulte ENUM('oui','non') DEFAULT NULL,
  prend_medicaments ENUM('oui','non') DEFAULT NULL,
  niveau_stress TINYINT UNSIGNED DEFAULT NULL,
  statut ENUM('en_attente','confirme','refuse','reporte','annule') NOT NULL DEFAULT 'en_attente',
  date_creation DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  date_modification DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX idx_rdv_patient (id_patient),
  INDEX idx_rdv_medecin_date (id_medecin,date_heure),
  INDEX idx_rdv_statut (statut),
  CONSTRAINT fk_rdv_patient FOREIGN KEY (id_patient) REFERENCES user(id_user) ON DELETE CASCADE,
  CONSTRAINT fk_rdv_medecin FOREIGN KEY (id_medecin) REFERENCES user(id_user) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS consultation (
  id_consultation INT AUTO_INCREMENT PRIMARY KEY,
  id_rdv INT NOT NULL UNIQUE,
  presence ENUM('present','absent','annule') NOT NULL,
  diagnostic TEXT NOT NULL,
  traitement TEXT DEFAULT NULL,
  prochain_rdv DATETIME DEFAULT NULL,
  urgence ENUM('stable','surveiller','urgent') NOT NULL DEFAULT 'stable',
  date_creation DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  date_modification DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_consultation_rdv FOREIGN KEY (id_rdv) REFERENCES rendez_vous(id_rdv) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- Source : migration_v2.sql
-- TheQuietStorm: migration idempotente pour les anciennes bases.
USE quietstorm_9918;

SET @has = (SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='user' AND COLUMN_NAME='motif_refus');
SET @q = IF(@has=0, 'ALTER TABLE `user` ADD COLUMN `motif_refus` VARCHAR(255) NULL', 'SELECT ''user.motif_refus deja present''');
PREPARE s FROM @q; EXECUTE s; DEALLOCATE PREPARE s;

SET @has = (SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='password_reset' AND COLUMN_NAME='origine');
SET @q = IF(@has=0, 'ALTER TABLE `password_reset` ADD COLUMN `origine` ENUM(''user'',''admin'') NOT NULL DEFAULT ''user''', 'SELECT ''password_reset.origine deja present''');
PREPARE s FROM @q; EXECUTE s; DEALLOCATE PREPARE s;

ALTER TABLE `user` MODIFY `statut` ENUM('actif','bloque','en_attente','desactive','refuse') NOT NULL DEFAULT 'actif';

SELECT TABLE_NAME, COLUMN_NAME, COLUMN_TYPE
FROM INFORMATION_SCHEMA.COLUMNS
WHERE TABLE_SCHEMA=DATABASE()
AND ((TABLE_NAME='user' AND COLUMN_NAME IN ('statut','motif_refus'))
  OR (TABLE_NAME='password_reset' AND COLUMN_NAME='origine'));


-- Source : migration_v3_statuses.sql
-- The Quiet Storm : normalisation des statuts de compte et motif de refus.
-- À exécuter une seule fois dans phpMyAdmin sur la base thequietstorm.
USE quietstorm_9918;

-- S'assurer que la colonne du motif existe.
SET @has_motif = (SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='user' AND COLUMN_NAME='motif_refus');
SET @q = IF(@has_motif=0, 'ALTER TABLE `user` ADD COLUMN `motif_refus` VARCHAR(255) NULL', 'SELECT 1');
PREPARE stmt FROM @q; EXECUTE stmt; DEALLOCATE PREPARE stmt;

-- Passer temporairement en texte pour convertir d'anciennes valeurs sans erreur ENUM.
ALTER TABLE `user` MODIFY `statut` VARCHAR(30) NOT NULL DEFAULT 'actif';
UPDATE `user` SET `statut` = CASE LOWER(TRIM(`statut`))
  WHEN 'active' THEN 'actif'
  WHEN 'blocked' THEN 'bloque'
  WHEN 'bloqué' THEN 'bloque'
  WHEN 'pending' THEN 'en_attente'
  WHEN 'en attente' THEN 'en_attente'
  WHEN 'disabled' THEN 'desactive'
  WHEN 'désactivé' THEN 'desactive'
  WHEN 'rejected' THEN 'refuse'
  WHEN 'refusé' THEN 'refuse'
  ELSE LOWER(TRIM(`statut`)) END;
UPDATE `user` SET `statut`='actif' WHERE `statut` NOT IN ('actif','bloque','en_attente','desactive','refuse') OR `statut` IS NULL OR `statut`='';
ALTER TABLE `user` MODIFY `statut` ENUM('actif','bloque','en_attente','desactive','refuse') NOT NULL DEFAULT 'actif';

SELECT `statut`, COUNT(*) AS nombre FROM `user` GROUP BY `statut` ORDER BY `statut`;


-- Source : migration_v4_deleted_accounts.sql
-- The Quiet Storm : mémoire des comptes supprimés (message « Ce compte a été supprimé » à la connexion).
-- FACULTATIF : la table est créée automatiquement au premier usage. Ce script sert si vous préférez la créer à la main.
-- On ne stocke que l'empreinte SHA-256 de l'e-mail, jamais l'adresse en clair.
USE quietstorm_9918;

CREATE TABLE IF NOT EXISTS compte_supprime (
  email_hash  CHAR(64) NOT NULL PRIMARY KEY,
  supprime_le DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;


-- Source : migration_v5_rendezvous.sql
USE quietstorm_9918;

CREATE TABLE IF NOT EXISTS rendez_vous (
  id_rdv INT AUTO_INCREMENT PRIMARY KEY,
  id_patient INT NOT NULL,
  id_medecin INT NULL,
  specialite VARCHAR(100) NOT NULL,
  motif TEXT NOT NULL,
  date_heure DATETIME NOT NULL,
  deja_consulte ENUM('oui','non') DEFAULT NULL,
  prend_medicaments ENUM('oui','non') DEFAULT NULL,
  niveau_stress TINYINT UNSIGNED DEFAULT NULL,
  statut ENUM('en_attente','confirme','refuse','reporte','annule') NOT NULL DEFAULT 'en_attente',
  date_creation DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  date_modification DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX idx_rdv_patient (id_patient),
  INDEX idx_rdv_medecin_date (id_medecin,date_heure),
  INDEX idx_rdv_statut (statut),
  CONSTRAINT fk_rdv_patient FOREIGN KEY (id_patient) REFERENCES user(id_user) ON DELETE CASCADE,
  CONSTRAINT fk_rdv_medecin FOREIGN KEY (id_medecin) REFERENCES user(id_user) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS consultation (
  id_consultation INT AUTO_INCREMENT PRIMARY KEY,
  id_rdv INT NOT NULL UNIQUE,
  presence ENUM('present','absent','annule') NOT NULL,
  diagnostic TEXT NOT NULL,
  traitement TEXT DEFAULT NULL,
  prochain_rdv DATETIME DEFAULT NULL,
  urgence ENUM('stable','surveiller','urgent') NOT NULL DEFAULT 'stable',
  date_creation DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  date_modification DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_consultation_rdv FOREIGN KEY (id_rdv) REFERENCES rendez_vous(id_rdv) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- Source : migration_v6_rendezvous_affectation.sql
USE quietstorm_9918;

-- Le patient choisit une spécialité, l'administrateur affecte le médecin ensuite.
ALTER TABLE rendez_vous MODIFY id_medecin INT NULL;


-- Source : migration_v7_forum.sql
USE quietstorm_9918;
CREATE TABLE IF NOT EXISTS forum_post (
  id_post     INT AUTO_INCREMENT PRIMARY KEY,
  id_user     INT          NULL,
  titre       VARCHAR(120) NOT NULL,
  contenu     TEXT         NOT NULL,
  categorie   VARCHAR(30)  NOT NULL DEFAULT 'general',
  statut      ENUM('visible','masque') NOT NULL DEFAULT 'visible',
  masque_par  ENUM('auto','admin') DEFAULT NULL,          -- auto = masqué après 3 signalements
  cree_le     DATETIME     NOT NULL,
  modifie_le  DATETIME     DEFAULT NULL,
  CONSTRAINT fk_fpost_user FOREIGN KEY (id_user) REFERENCES user(id_user) ON DELETE SET NULL,
  INDEX idx_fpost_statut_date (statut, cree_le),
  INDEX idx_fpost_cat (categorie),
  INDEX idx_fpost_user (id_user)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
CREATE TABLE IF NOT EXISTS forum_reply (
  id_reply    INT AUTO_INCREMENT PRIMARY KEY,
  id_post     INT          NOT NULL,
  id_user     INT          NULL,
  contenu     TEXT         NOT NULL,
  statut      ENUM('visible','masque') NOT NULL DEFAULT 'visible',
  masque_par  ENUM('auto','admin') DEFAULT NULL,
  cree_le     DATETIME     NOT NULL,
  modifie_le  DATETIME     DEFAULT NULL,
  CONSTRAINT fk_freply_post FOREIGN KEY (id_post) REFERENCES forum_post(id_post) ON DELETE CASCADE,
  CONSTRAINT fk_freply_user FOREIGN KEY (id_user) REFERENCES user(id_user) ON DELETE SET NULL,
  INDEX idx_freply_post (id_post, cree_le),
  INDEX idx_freply_user (id_user)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
CREATE TABLE IF NOT EXISTS forum_report (
  id_report   INT AUTO_INCREMENT PRIMARY KEY,
  id_user     INT          NULL,                           -- la personne qui signale
  cible       ENUM('post','reply') NOT NULL,
  id_cible    INT          NOT NULL,
  motif       VARCHAR(255) NOT NULL,
  statut      ENUM('en_attente','traite','rejete') NOT NULL DEFAULT 'en_attente',
  cree_le     DATETIME     NOT NULL,
  traite_le   DATETIME     DEFAULT NULL,
  CONSTRAINT fk_freport_user FOREIGN KEY (id_user) REFERENCES user(id_user) ON DELETE SET NULL,
  UNIQUE KEY uq_freport (id_user, cible, id_cible),         -- une seule fois par personne et par contenu
  INDEX idx_freport_cible (cible, id_cible, statut),
  INDEX idx_freport_statut (statut, cree_le)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
CREATE TABLE IF NOT EXISTS forum_soutien (
  id_post     INT NOT NULL,
  id_user     INT NOT NULL,
  cree_le     DATETIME NOT NULL,
  PRIMARY KEY (id_post, id_user),
  CONSTRAINT fk_fsout_post FOREIGN KEY (id_post) REFERENCES forum_post(id_post) ON DELETE CASCADE,
  CONSTRAINT fk_fsout_user FOREIGN KEY (id_user) REFERENCES user(id_user) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- Source : migration_v8_safespace.sql
-- =====================================================================
-- Migration v8 : module 02 « 5 min de calme » / 5 Minutes Safe Space (Sirine)
-- Tables categorie et exercice + données de test, copiées de database/quiet_storm.sql
-- du module (sans la table user ni les comptes de test : le projet a les siens).
-- Rejouable (IF NOT EXISTS / INSERT IGNORE).
-- =====================================================================
USE quietstorm_9918;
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


-- Source : migration_v9_addiction.sql
-- Membre 3 / Invisible Cycle (commit source 69f5c6e).
-- Sélectionner la base commune avant d'exécuter ce fichier (ne détruit aucune table).
SET NAMES utf8mb4;
CREATE TABLE IF NOT EXISTS progression (
    id_progression INT AUTO_INCREMENT PRIMARY KEY,
    date_debut DATE NOT NULL,
    objectif_personnel TEXT NOT NULL,
    date_mise_a_jour DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    id_user INT NOT NULL,
    carte_recompense TINYINT UNSIGNED DEFAULT NULL,
    date_recompense DATETIME DEFAULT NULL,
    profil_parcours VARCHAR(30) DEFAULT NULL,
    CONSTRAINT fk_progression_user FOREIGN KEY (id_user)
        REFERENCES user(id_user) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS suivi (
    id_suivi INT AUTO_INCREMENT PRIMARY KEY,
    date_activite DATE NOT NULL,
    type_activite VARCHAR(100) NOT NULL,
    description TEXT,
    ressenti VARCHAR(255),
    id_progression INT NOT NULL,
    CONSTRAINT fk_suivi_progression FOREIGN KEY (id_progression)
        REFERENCES progression(id_progression) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Compatibilité avec les précédentes versions du module (MariaDB/XAMPP).
ALTER TABLE progression
    ADD COLUMN IF NOT EXISTS carte_recompense TINYINT UNSIGNED DEFAULT NULL,
    ADD COLUMN IF NOT EXISTS date_recompense DATETIME DEFAULT NULL,
    ADD COLUMN IF NOT EXISTS profil_parcours VARCHAR(30) DEFAULT NULL;



USE quietstorm_9918;
SET NAMES utf8mb4;

CREATE TABLE IF NOT EXISTS sentiment (
    id_sentiment INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(60) NOT NULL,
    description VARCHAR(500) NOT NULL,
    actif TINYINT(1) NOT NULL DEFAULT 1,
    owner_id INT NULL,
    scope_id INT GENERATED ALWAYS AS (IFNULL(owner_id,0)) STORED,
    UNIQUE KEY unique_sentiment_scope(scope_id,nom),
    FOREIGN KEY(owner_id) REFERENCES user(id_user) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS meteo_scenario (
    id_scenario INT AUTO_INCREMENT PRIMARY KEY,
    titre VARCHAR(100) NOT NULL,
    code_meteo ENUM('ensoleille','nuageux','pluvieux','orageux','brumeux') NOT NULL,
    situation VARCHAR(500) NOT NULL,
    image VARCHAR(190) NOT NULL,
    id_sentiment INT NOT NULL,
    actif TINYINT(1) NOT NULL DEFAULT 1,
    owner_id INT NULL,
    FOREIGN KEY(owner_id) REFERENCES user(id_user) ON DELETE RESTRICT,
    FOREIGN KEY(id_sentiment) REFERENCES sentiment(id_sentiment) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS meteo (
    id_meteo INT AUTO_INCREMENT PRIMARY KEY,
    id_user INT NOT NULL,
    jour DATE NOT NULL,
    humeur ENUM('ensoleille','nuageux','pluvieux','orageux','brumeux') NOT NULL,
    intensite TINYINT NOT NULL,
    note TEXT NULL,
    id_scenario INT NOT NULL,
    id_sentiment INT NOT NULL,
    UNIQUE KEY meteo_day(id_user,jour),
    FOREIGN KEY(id_user) REFERENCES user(id_user) ON DELETE CASCADE,
    FOREIGN KEY(id_scenario) REFERENCES meteo_scenario(id_scenario) ON DELETE RESTRICT,
    FOREIGN KEY(id_sentiment) REFERENCES sentiment(id_sentiment) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS sponsor (
    id_sponsor INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(80) NOT NULL UNIQUE,
    description VARCHAR(500) NOT NULL,
    site_web VARCHAR(190) NULL,
    actif TINYINT(1) NOT NULL DEFAULT 1,
    id_user INT NOT NULL,
    FOREIGN KEY(id_user) REFERENCES user(id_user) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS evenement (
    id_evenement INT AUTO_INCREMENT PRIMARY KEY,
    titre VARCHAR(100) NOT NULL,
    type_evenement ENUM('atelier','conference','groupe_parole','webinaire','marche_solidaire') NOT NULL,
    description VARCHAR(500) NOT NULL,
    date_evenement DATETIME NOT NULL,
    lieu VARCHAR(120) NOT NULL,
    places INT NOT NULL,
    budget INT NOT NULL DEFAULT 0,
    statut ENUM('en_attente','valide','refuse') NOT NULL DEFAULT 'en_attente',
    id_sponsor INT NOT NULL,
    id_user INT NOT NULL,
    FOREIGN KEY(id_sponsor) REFERENCES sponsor(id_sponsor) ON DELETE RESTRICT,
    FOREIGN KEY(id_user) REFERENCES user(id_user) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

START TRANSACTION;

INSERT INTO sentiment(nom,description)
SELECT d.nom, d.description
FROM (
    SELECT 'Joyeux' AS nom, 'Je me sens content et plein d’élan.' AS description
    UNION ALL SELECT 'Calme', 'Je me sens posé et tranquille.'
    UNION ALL SELECT 'Triste', 'Je ressens de la peine.'
    UNION ALL SELECT 'Stressé', 'Je ressens de la tension.'
    UNION ALL SELECT 'Fatigué', 'J’ai besoin de souffler.'
) d
WHERE NOT EXISTS (
    SELECT 1 FROM sentiment s
    WHERE s.owner_id IS NULL AND s.nom = d.nom
);

INSERT INTO meteo_scenario(titre,code_meteo,situation,image,id_sentiment)
SELECT d.titre, d.code_meteo, d.situation,
       CONCAT('assets/img/meteo/', d.code_meteo, '.svg'),
       s.id_sentiment
FROM (
    SELECT 'Une éclaircie' AS titre, 'ensoleille' AS code_meteo,
        'Vous venez de terminer une activité importante.' AS situation,
        'Joyeux' AS sentiment_nom
    UNION ALL SELECT 'Un ciel tranquille', 'nuageux',
        'Vous prenez un moment au calme.', 'Calme'
    UNION ALL SELECT 'Un jour de pluie', 'pluvieux',
        'Une déception vous pèse aujourd’hui.', 'Triste'
    UNION ALL SELECT 'Un orage intérieur', 'orageux',
        'Plusieurs tâches vous préoccupent.', 'Stressé'
    UNION ALL SELECT 'Dans la brume', 'brumeux',
        'Vous avez du mal à vous concentrer.', 'Fatigué'
) d
JOIN sentiment s ON s.nom = d.sentiment_nom
AND s.owner_id IS NULL
WHERE NOT EXISTS (
    SELECT 1 FROM meteo_scenario m
    WHERE m.owner_id IS NULL AND m.titre = d.titre
);

COMMIT;
CREATE TABLE IF NOT EXISTS sentiment_regle (
        id_sentiment INT PRIMARY KEY,
        seuil TINYINT NOT NULL DEFAULT 3,
        message VARCHAR(500) NOT NULL,
        actif TINYINT NOT NULL DEFAULT 1,
        FOREIGN KEY(id_sentiment) REFERENCES sentiment(id_sentiment) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE IF NOT EXISTS meteo_proposition (
        id_proposition INT AUTO_INCREMENT PRIMARY KEY,
        id_scenario INT NULL UNIQUE,
        id_user INT NOT NULL,
        statut ENUM('en_attente','acceptee','refusee','annulee') NOT NULL DEFAULT 'en_attente',
        motif VARCHAR(500) NOT NULL DEFAULT '',
        id_carte_commune INT NULL,
        cree_le DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
        traite_le DATETIME NULL,
        FOREIGN KEY(id_scenario) REFERENCES meteo_scenario(id_scenario) ON DELETE SET NULL,
        FOREIGN KEY(id_user) REFERENCES user(id_user) ON DELETE CASCADE,
        FOREIGN KEY(id_carte_commune) REFERENCES meteo_scenario(id_scenario) ON DELETE SET NULL
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
INSERT IGNORE INTO sentiment_regle(id_sentiment,seuil,message,actif)
        SELECT id_sentiment,3,'Ce sentiment revient dans votre carnet. Vous pouvez prendre un moment pour noter ce qui a marqué votre semaine, sans vous juger.',1
        FROM sentiment WHERE owner_id IS NULL;


USE quietstorm_9918;
CREATE TABLE IF NOT EXISTS inscription (
    id_inscription INT AUTO_INCREMENT PRIMARY KEY,
    id_evenement INT NOT NULL,
    id_user INT NOT NULL,
    statut ENUM('confirme','attente') NOT NULL,
    cree_le DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uq_inscription (id_evenement, id_user),
    FOREIGN KEY(id_evenement) REFERENCES evenement(id_evenement) ON DELETE CASCADE,
    FOREIGN KEY(id_user) REFERENCES user(id_user) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
