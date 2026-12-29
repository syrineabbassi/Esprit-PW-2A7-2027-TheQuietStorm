<?php
// =====================================================================
//  PARAMÈTRES  (à adapter à votre machine)
// =====================================================================
define('BASE_URL', getenv('QUIET_STORM_BASE_URL') ?: (str_starts_with($_SERVER['SCRIPT_NAME'] ?? '', '/quietstorm/') ? '/quietstorm' : '/' . rawurlencode(basename(__DIR__))));          // dossier dans htdocs
define('APP_URL',  '');                        // ex. 'http://localhost' : si vide, déduit de la requête

define('DB_HOST', 'localhost');
define('DB_NAME', getenv('QUIET_STORM_DB_NAME') ?: 'quietstorm_9918');
define('DB_USER', 'root');
define('DB_PASS', getenv('QUIET_STORM_DB_PASS') ?: '');

define('SESSION_TIMEOUT', 1800);               // 30 min d'inactivité
define('RESET_TOKEN_MINUTES', 30);

// ----- E-mails -----
// 'log'  : développement, le mail est écrit dans storage/mail.log ET le lien est affiché à l'écran
// 'smtp' : envoi réel (Gmail : activer la validation en 2 étapes puis créer un "mot de passe d'application")
define('MAIL_MODE', 'log');
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_PORT', 587);                      // 587 + 'tls'  |  465 + 'ssl'  |  25/1025 + 'none'
define('SMTP_SECURE', 'tls');                  // 'tls' | 'ssl' | 'none'
define('SMTP_USER', 'votre.email@gmail.com');
define('SMTP_PASS', getenv('QUIET_STORM_SMTP_PASS') ?: '');
define('SMTP_VERIFY_PEER', true);              // laisser true en production
define('MAIL_FROM', 'votre.email@gmail.com');  // avec Gmail, doit être la même adresse que SMTP_USER

// =====================================================================
//  CONNEXION PDO (singleton) — même principe que le projet d'exemple
// =====================================================================
class config
{
    private static ?PDO $pdo = null;

    public static function getConnexion(): PDO
    {
        if (self::$pdo === null) {
            try {
                self::$pdo = new PDO(
                    'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4',
                    DB_USER,
                    DB_PASS,
                    [
                        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                        PDO::ATTR_EMULATE_PREPARES   => false,
                    ]
                );
            } catch (PDOException $e) {
                error_log('DB: ' . $e->getMessage());
                http_response_code(500);
                die('Erreur de connexion à la base de données.');
            }
        }
        return self::$pdo;
    }
}

// Sessions, en-têtes de sécurité, CSRF, messages flash, gardes d'accès et fonctions communes.
// Éviter de partager une session avec les installations locales précédentes.
if (session_status() === PHP_SESSION_NONE) session_name('QUIETSTORM9918');
require_once __DIR__ . '/helpers/functions.php';
