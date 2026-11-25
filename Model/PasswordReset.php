<?php

require_once __DIR__ . '/../config.php';

class PasswordReset
{
    // 1. Compter les demandes de la derniere heure
    public static function countRecent($id_user)
    {
        $db = config::getConnexion();

        $sql = "SELECT COUNT(*) 
                FROM password_reset
                WHERE id_user = :id_user
                AND date_demande >=
                DATE_SUB(NOW(), INTERVAL 1 HOUR)";

        $query = $db->prepare($sql);

        $query->execute([
            'id_user' => $id_user
        ]);

        return (int) $query->fetchColumn();
    }

    // 2. Invalider les anciens liens
    public static function invalidateUser($id_user)
    {
        $db = config::getConnexion();

        $sql = "UPDATE password_reset
                SET utilise = 1
                WHERE id_user = :id_user
                AND utilise = 0";

        $query = $db->prepare($sql);

        return $query->execute([
            'id_user' => $id_user
        ]);
    }

    // 3. Creer une demande de reinitialisation
    public static function create($id_user, $token)
    {
        $db = config::getConnexion();

        $token_hash = hash('sha256', $token);

        $sql = "INSERT INTO password_reset
                (id_user, token_hash, date_demande,
                date_expiration, utilise)
                VALUES
                (:id_user, :token_hash, NOW(),
                DATE_ADD(NOW(), INTERVAL 30 MINUTE),
                0)";

        $query = $db->prepare($sql);

        return $query->execute([
            'id_user' => $id_user,
            'token_hash' => $token_hash
        ]);
    }

    // 4. Rechercher un jeton valide
    public static function findValid($token)
    {
        $db = config::getConnexion();

        $token_hash = hash('sha256', $token);

        $sql = "SELECT * FROM password_reset
                WHERE token_hash = :token_hash
                AND utilise = 0
                AND date_expiration > NOW()";

        $query = $db->prepare($sql);

        $query->execute([
            'token_hash' => $token_hash
        ]);

        return $query->fetch();
    }

    // 5. Marquer un jeton comme utilise
    public static function markUsed($id_reset)
    {
        $db = config::getConnexion();

        $sql = "UPDATE password_reset
                SET utilise = 1
                WHERE id_reset = :id_reset
                AND utilise = 0
                AND date_expiration > NOW()";

        $query = $db->prepare($sql);

        $query->execute([
            'id_reset' => $id_reset
        ]);

        return $query->rowCount() === 1;
    }

    // 6. Afficher l'historique des demandes
    public static function history()
    {
        $db = config::getConnexion();

        $sql = "SELECT
                    pr.id_reset,
                    pr.id_user,
                    pr.date_demande,
                    pr.date_expiration,
                    pr.utilise,
                    u.nom,
                    u.prenom,
                    u.email,
                    CASE
                        WHEN pr.utilise = 1
                            THEN 'Invalide'
                        WHEN pr.date_expiration <= NOW()
                            THEN 'Expire'
                        ELSE 'Valide'
                    END AS statut
                FROM password_reset pr
                INNER JOIN user u
                    ON pr.id_user = u.id_user
                ORDER BY pr.date_demande DESC";

        $query = $db->prepare($sql);
        $query->execute();

        return $query->fetchAll();
    }
}