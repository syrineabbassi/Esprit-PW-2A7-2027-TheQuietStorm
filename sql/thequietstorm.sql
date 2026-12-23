CREATE DATABASE IF NOT EXISTS thequietstorm CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE thequietstorm;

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
