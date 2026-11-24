<?php
/**
 * model/User.php : requêtes SQL sur la table user.
 *
 * Règle d'équipe : chacun ajoute SES fonctions à la fin, sans modifier celles des autres.
 * Fonctions de Sirine : findByEmail(), recordFailure(), touchLogin(), unlock(), isLocked()
 * findById() appartient à Molka (version minimale ici pour pouvoir tester).
 */
require_once __DIR__ . '/../config/database.php';

class User
{
    private static function db(): PDO
    {
        return Database::getConnexion();
    }

    // ------------------------------------------------------------------
    // Molka (version minimale)
    // ------------------------------------------------------------------
    public static function findById(int $id): ?array
    {
        $st = self::db()->prepare('SELECT * FROM user WHERE id_user = ?');
        $st->execute([$id]);
        return $st->fetch() ?: null;
    }

    // ------------------------------------------------------------------
    // Sirine : connexion
    // ------------------------------------------------------------------

    /** Cherche un utilisateur par email (null si introuvable). */
    public static function findByEmail(string $email): ?array
    {
        $st = self::db()->prepare('SELECT * FROM user WHERE email = ? LIMIT 1');
        $st->execute([$email]);
        return $st->fetch() ?: null;
    }

    /** Le compte est-il verrouillé en ce moment ? */
    public static function isLocked(array $user): bool
    {
        return !empty($user['verrouille_jusqua'])
            && strtotime($user['verrouille_jusqua']) > time();
    }

    /**
     * Mauvais mot de passe : +1 échec. Au 5e échec, le compte est verrouillé
     * 15 minutes et le compteur repart à 0.
     * Retourne true si le compte vient d'être verrouillé.
     */
    public static function recordFailure(int $id): bool
    {
        $st = self::db()->prepare(
            'UPDATE user SET
                verrouille_jusqua = IF(tentatives_echec + 1 >= :max1,
                                       NOW() + INTERVAL :duree MINUTE, verrouille_jusqua),
                tentatives_echec  = IF(tentatives_echec + 1 >= :max2, 0, tentatives_echec + 1)
             WHERE id_user = :id'
        );
        $st->execute(['max1' => MAX_ECHECS, 'max2' => MAX_ECHECS, 'duree' => DUREE_VERROU, 'id' => $id]);

        $user = self::findById($id);
        return $user && self::isLocked($user);
    }

    /** Connexion réussie : remet les compteurs à zéro et note la date. */
    public static function touchLogin(int $id): void
    {
        $st = self::db()->prepare(
            'UPDATE user SET tentatives_echec = 0, verrouille_jusqua = NULL,
                             derniere_connexion = NOW()
             WHERE id_user = ?'
        );
        $st->execute([$id]);
    }

    /** Admin : déverrouille un compte. */
    public static function unlock(int $id): void
    {
        $st = self::db()->prepare(
            'UPDATE user SET tentatives_echec = 0, verrouille_jusqua = NULL WHERE id_user = ?'
        );
        $st->execute([$id]);
    }

    /** Admin : comptes actuellement verrouillés (pour la page login_log). */
    public static function lockedAccounts(): array
    {
        return self::db()->query(
            'SELECT id_user, pseudo, email, verrouille_jusqua FROM user
             WHERE verrouille_jusqua IS NOT NULL AND verrouille_jusqua > NOW()
             ORDER BY verrouille_jusqua DESC'
        )->fetchAll();
    }
}
