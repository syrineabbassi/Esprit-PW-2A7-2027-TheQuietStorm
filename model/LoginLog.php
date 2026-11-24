<?php
/**
 * model/LoginLog.php : journal des tentatives de connexion (Sirine).
 */
require_once __DIR__ . '/../config/database.php';

class LoginLog
{
    /** Enregistre une tentative (réussie ou non). */
    public static function add(string $email, string $ip, bool $succes, ?string $motif = null): void
    {
        $st = Database::getConnexion()->prepare(
            'INSERT INTO login_log (email, ip, succes, motif) VALUES (?, ?, ?, ?)'
        );
        $st->execute([$email, $ip, $succes ? 1 : 0, $motif]);
    }

    /**
     * Dernières tentatives, avec filtres optionnels :
     *   $f['succes'] = '1' | '0' | ''   $f['email'] = texte   $f['date'] = 'YYYY-MM-DD'
     */
    public static function latest(array $f = [], int $limit = 100): array
    {
        $sql    = 'SELECT * FROM login_log WHERE 1=1';
        $params = [];

        if (isset($f['succes']) && ($f['succes'] === '1' || $f['succes'] === '0')) {
            $sql .= ' AND succes = ?';
            $params[] = (int) $f['succes'];
        }
        if (!empty($f['email'])) {
            $sql .= ' AND email LIKE ?';
            $params[] = '%' . $f['email'] . '%';
        }
        if (!empty($f['date'])) {
            $sql .= ' AND DATE(date_tentative) = ?';
            $params[] = $f['date'];
        }
        $sql .= ' ORDER BY date_tentative DESC, id_log DESC LIMIT ' . (int) $limit;

        $st = Database::getConnexion()->prepare($sql);
        $st->execute($params);
        return $st->fetchAll();
    }

    /** Petites statistiques pour l'en-tête de la page. */
    public static function stats(): array
    {
        return Database::getConnexion()->query(
            'SELECT COUNT(*) AS total,
                    COALESCE(SUM(succes = 1), 0) AS reussies,
                    COALESCE(SUM(succes = 0), 0) AS echouees
             FROM login_log WHERE date_tentative >= CURDATE()'
        )->fetch();
    }
}
