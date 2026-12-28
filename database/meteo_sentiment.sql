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
