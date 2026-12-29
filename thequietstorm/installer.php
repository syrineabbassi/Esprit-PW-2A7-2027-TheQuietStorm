<?php
// Diagnostic et installation locale. À supprimer une fois le site fonctionnel.
if (!in_array($_SERVER['REMOTE_ADDR'] ?? '', ['127.0.0.1', '::1'], true)) { http_response_code(404); exit; }
require_once __DIR__ . '/config.php';

function ligne(string $m): void { echo '<p>' . e($m) . '</p>'; }

echo '<!doctype html><meta charset="utf-8"><title>Installation</title><h1>Installation The Quiet Storm</h1>';
ligne('PHP ' . PHP_VERSION);
foreach (['pdo_mysql', 'mysqli', 'mbstring'] as $ext) {
    if (!extension_loaded($ext)) { ligne("Extension manquante : $ext. Activez-la dans php.ini puis redémarrez Apache."); exit; }
}

$hote = explode(';', DB_HOST)[0];
$port = preg_match('/port=(\d+)/', DB_HOST, $m) ? (int) $m[1] : 3306;
ligne("Connexion testée : $hote, port $port, utilisateur " . DB_USER);

try {
    $db = new mysqli($hote, DB_USER, DB_PASS, '', $port);
    $db->set_charset('utf8mb4');
    ligne('Serveur MySQL : connexion réussie (' . $db->server_info . ').');

    $q = $db->prepare("SELECT COUNT(*) FROM information_schema.tables WHERE table_schema = ? AND table_name = 'user'");
    $nom = DB_NAME;
    $q->bind_param('s', $nom);
    $q->execute();
    if ((int) $q->get_result()->fetch_row()[0] > 0) {
        $db->select_db(DB_NAME);
        if ($db->query("SHOW TABLES LIKE 'inscription'")->num_rows) {
            ligne('La base ' . DB_NAME . ' est à jour. Rien n’a été modifié.');
        } elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
            checkCsrf();
            $sql = file_get_contents(__DIR__ . '/sql/migration_v11_inscriptions.sql');
            $db->multi_query(preg_replace('/^USE .*$/m', '', $sql));
            while ($db->more_results() && $db->next_result()) {}
            ligne('Table des inscriptions ajoutée.');
        } else {
            ligne('La table des inscriptions manque.');
            echo '<form method="post">' . csrfField() . '<button>Mettre à jour la base</button></form>';
        }
        echo '<p><a href="index.php">Ouvrir le site</a></p>';
    } elseif ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        ligne('La base ' . DB_NAME . ' n’est pas installée.');
        echo '<form method="post">' . csrfField() . '<button>Installer la base</button></form>';
    } else {
        checkCsrf();
        if (DB_NAME !== 'quietstorm_9918') { ligne('Nom de base inattendu : importez le SQL à la main.'); exit; }
        foreach (['installation_test.sql', 'demo_sponsor.sql'] as $fichier) {
            $sql = file_get_contents(__DIR__ . '/sql/' . $fichier);
            $sql = preg_replace('/^CREATE DATABASE /m', 'CREATE DATABASE IF NOT EXISTS ', $sql);
            $db->multi_query($sql);
            do { if ($r = $db->store_result()) $r->free(); } while ($db->more_results() && $db->next_result());
            ligne("Importé : $fichier");
        }
        ligne('Installation terminée.');
        echo '<p><a href="index.php">Ouvrir le site</a></p>';
    }
} catch (mysqli_sql_exception $erreur) {
    $aides = [
        2002 => 'MySQL ne répond pas : démarrez-le dans XAMPP et vérifiez le port.',
        1045 => 'Utilisateur ou mot de passe refusé : corrigez DB_USER et DB_PASS dans config.php.',
        1050 => 'Des tables existent déjà : la base est installée en partie. Sauvegardez-la avant toute correction.',
    ];
    ligne('Erreur ' . $erreur->getCode() . ' : ' . $erreur->getMessage());
    ligne($aides[$erreur->getCode()] ?? 'Envoyez ce message pour obtenir de l’aide.');
}
