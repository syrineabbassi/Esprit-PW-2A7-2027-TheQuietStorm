-- Module 1 autonome uniquement. Aucune donnée des projets précédents.
CREATE TABLE IF NOT EXISTS user (
 id_user INT AUTO_INCREMENT PRIMARY KEY, nom VARCHAR(80) NOT NULL, prenom VARCHAR(80) NOT NULL,
 email VARCHAR(190) NOT NULL UNIQUE, mot_de_passe VARCHAR(255) NOT NULL,
 role ENUM('utilisateur','admin') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
-- Module 1 : catalogue Météo (meteo_scenario) -> Sentiment -> Exercice.
-- La table meteo existante reste le journal personnel pour préserver les données.
CREATE TABLE IF NOT EXISTS sentiment (
 id_sentiment INT AUTO_INCREMENT PRIMARY KEY,
 nom VARCHAR(60) NOT NULL UNIQUE,
 description VARCHAR(500) NOT NULL,
 actif TINYINT(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE IF NOT EXISTS meteo_scenario (
 id_scenario INT AUTO_INCREMENT PRIMARY KEY,
 titre VARCHAR(100) NOT NULL,
 code_meteo ENUM('ensoleille','nuageux','pluvieux','orageux','brumeux') NOT NULL,
 situation VARCHAR(500) NOT NULL,
 image VARCHAR(190) NOT NULL,
 id_sentiment INT NOT NULL,
 actif TINYINT(1) NOT NULL DEFAULT 1,
 CONSTRAINT fk_scenario_sentiment FOREIGN KEY(id_sentiment) REFERENCES sentiment(id_sentiment) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS meteo (
 id_meteo INT AUTO_INCREMENT PRIMARY KEY, id_user INT NOT NULL, jour DATE NOT NULL,
 humeur ENUM('ensoleille','nuageux','pluvieux','orageux','brumeux') NOT NULL,
 intensite TINYINT NOT NULL, note TEXT NULL, id_scenario INT NOT NULL,id_sentiment INT NOT NULL,
 UNIQUE KEY meteo_day(id_user,jour),
 FOREIGN KEY(id_user) REFERENCES user(id_user) ON DELETE CASCADE,
 FOREIGN KEY(id_scenario) REFERENCES meteo_scenario(id_scenario) ON DELETE RESTRICT,
 FOREIGN KEY(id_sentiment) REFERENCES sentiment(id_sentiment) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE IF NOT EXISTS module_migration(version VARCHAR(80) PRIMARY KEY) ENGINE=InnoDB;
