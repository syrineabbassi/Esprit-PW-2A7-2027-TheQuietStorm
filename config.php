<?php
// config.php : connexion à la base de données avec PDO
// (même principe que le config.php du Chapitre 6 - PDO CRUD)

class Config
{
    private static $pdo = null;

    public static function getConnexion()
    {
        if (self::$pdo === null) {
            try {
                self::$pdo = new PDO(
                    'mysql:host=localhost;dbname=quietstorm;charset=utf8mb4',
                    'root',   // utilisateur par défaut de XAMPP
                    '',       // mot de passe vide par défaut
                    [
                        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
                    ]
                );
            } catch (Exception $e) {
                die('Erreur de connexion : ' . $e->getMessage());
            }
        }
        return self::$pdo;
    }
}
