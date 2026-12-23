USE thequietstorm_integration;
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