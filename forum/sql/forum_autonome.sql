CREATE DATABASE IF NOT EXISTS thequietstormforum CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE thequietstormforum;
CREATE TABLE IF NOT EXISTS user (
  id_user      INT AUTO_INCREMENT PRIMARY KEY,
  nom          VARCHAR(50)  NOT NULL,
  prenom       VARCHAR(50)  NOT NULL,
  pseudo       VARCHAR(20)  DEFAULT NULL UNIQUE,
  email        VARCHAR(100) NOT NULL UNIQUE,
  mot_de_passe VARCHAR(255) NOT NULL,
  role         ENUM('utilisateur','medecin','admin') NOT NULL DEFAULT 'utilisateur',
  statut       ENUM('actif','bloque','en_attente','desactive','refuse') NOT NULL DEFAULT 'actif'
) ENGINE=InnoDB;
INSERT IGNORE INTO user (id_user, nom, prenom, pseudo, email, mot_de_passe, role, statut) VALUES
  (1, 'Admin',    'Equipe', NULL,      'admin@demo.tn',   '$2y$10$8pwMJ9vA/RTm1tWI22sOYuVFb02Xfxc7X0SDkMaYtNJ5zCpM4nsDq', 'admin',       'actif'),
  (2, 'Alaoui',   'Alice',  'alice_s', 'alice@demo.tn',   '$2y$10$8pwMJ9vA/RTm1tWI22sOYuVFb02Xfxc7X0SDkMaYtNJ5zCpM4nsDq', 'utilisateur', 'actif'),
  (3, 'Brahmi',   'Bob',    'bob_b',   'bob@demo.tn',     '$2y$10$8pwMJ9vA/RTm1tWI22sOYuVFb02Xfxc7X0SDkMaYtNJ5zCpM4nsDq', 'utilisateur', 'actif'),
  (4, 'Chaabane', 'Carol',  'carol_c', 'carol@demo.tn',   '$2y$10$8pwMJ9vA/RTm1tWI22sOYuVFb02Xfxc7X0SDkMaYtNJ5zCpM4nsDq', 'utilisateur', 'actif'),
  (5, 'Ben Salah','Sami',   NULL,      'medecin@demo.tn', '$2y$10$8pwMJ9vA/RTm1tWI22sOYuVFb02Xfxc7X0SDkMaYtNJ5zCpM4nsDq', 'medecin',     'actif');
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
