<?php
// Migration additive : les anciennes lignes restent dans le catalogue commun (owner_id NULL).
if (PHP_SAPI !== "cli") {
    http_response_code(404);
    exit();
}
function migrateFrontCatalogue(PDO $db): void
{
    foreach (["sentiment", "meteo_scenario"] as $table) {
        $requete = $db->prepare(
            "SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME=? AND COLUMN_NAME=?"
        );
        $requete->execute([$table, "owner_id"]);
        if (!$requete->fetchColumn()) {
            $db->exec(
                "ALTER TABLE $table ADD owner_id INT NULL, ADD CONSTRAINT fk_{$table}_owner FOREIGN KEY(owner_id) REFERENCES user(id_user) ON DELETE RESTRICT"
            );
        }
    }
    $requete = $db->query(
        "SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='sentiment' AND COLUMN_NAME='scope_id'"
    );
    if (!$requete->fetchColumn()) {
        $db->exec(
            "ALTER TABLE sentiment ADD scope_id INT GENERATED ALWAYS AS (IFNULL(owner_id,0)) STORED"
        );
    }
    $requete = $db->query(
        "SELECT COUNT(*) FROM information_schema.STATISTICS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='sentiment' AND INDEX_NAME='unique_sentiment_scope'"
    );
    if (!$requete->fetchColumn()) {
        $db->exec(
            "ALTER TABLE sentiment ADD UNIQUE KEY unique_sentiment_scope(scope_id,nom)"
        );
    }
    $requete = $db->query(
        "SELECT COUNT(*) FROM information_schema.STATISTICS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='sentiment' AND INDEX_NAME='nom'"
    );
    if ($requete->fetchColumn()) {
        $db->exec("ALTER TABLE sentiment DROP INDEX nom");
    }
}
if (realpath($_SERVER["SCRIPT_FILENAME"] ?? "") === __FILE__) {
    require_once __DIR__ . "/../config.php";
    migrateFrontCatalogue(db());
    echo "Catalogue personnel installé, données existantes conservées.\n";
}
