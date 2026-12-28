<?php
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
function migrerMetiersAvances(PDO $db): void
{
    $db->exec("CREATE TABLE IF NOT EXISTS sentiment_regle (
        id_sentiment INT PRIMARY KEY,
        seuil TINYINT NOT NULL DEFAULT 3,
        message VARCHAR(500) NOT NULL,
        actif TINYINT NOT NULL DEFAULT 1,
        FOREIGN KEY(id_sentiment) REFERENCES sentiment(id_sentiment) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    $db->exec("CREATE TABLE IF NOT EXISTS meteo_proposition (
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
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    $db->exec("INSERT IGNORE INTO sentiment_regle(id_sentiment,seuil,message,actif)
        SELECT id_sentiment,3,'Ce sentiment revient dans votre carnet. Vous pouvez prendre un moment pour noter ce qui a marqué votre semaine, sans vous juger.',1
        FROM sentiment WHERE owner_id IS NULL");
}
if (realpath($_SERVER['SCRIPT_FILENAME'] ?? '') === __FILE__) {
    require_once __DIR__.'/../config.php';
    migrerMetiersAvances(config::getConnexion());
    echo "Métiers avancés installés sans effacer le carnet.\n";
}
