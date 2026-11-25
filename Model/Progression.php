<?php

require_once __DIR__ . '/../config.php';

class Progression
{
    public static function create($id_user, $date_debut, $objectif)
    {
        $db = config::getConnexion();

        $query = $db->prepare(
            "INSERT INTO progression
            (id_user, date_debut, objectif_personnel)
            VALUES (:id_user, :date_debut, :objectif)"
        );

        return $query->execute([
            'id_user' => $id_user,
            'date_debut' => $date_debut,
            'objectif' => $objectif
        ]);
    }

    public static function findByUser($id_user)
    {
        $db = config::getConnexion();

        $query = $db->prepare(
            "SELECT * FROM progression
             WHERE id_user = :id_user
             ORDER BY date_debut DESC"
        );

        $query->execute([
            'id_user' => $id_user
        ]);

        return $query->fetchAll();
    }

    public static function findById($id, $id_user)
    {
        $db = config::getConnexion();

        $query = $db->prepare(
            "SELECT * FROM progression
             WHERE id_progression = :id
             AND id_user = :id_user"
        );

        $query->execute([
            'id' => $id,
            'id_user' => $id_user
        ]);

        return $query->fetch();
    }

    public static function update(
        $id,
        $id_user,
        $date_debut,
        $objectif
    ) {
        $db = config::getConnexion();

        $query = $db->prepare(
            "UPDATE progression
             SET date_debut = :date_debut,
                 objectif_personnel = :objectif,
                 date_mise_a_jour = NOW()
             WHERE id_progression = :id
             AND id_user = :id_user"
        );

        return $query->execute([
            'date_debut' => $date_debut,
            'objectif' => $objectif,
            'id' => $id,
            'id_user' => $id_user
        ]);
    }

    public static function delete($id, $id_user)
    {
        $db = config::getConnexion();

        $query = $db->prepare(
            "DELETE FROM progression
             WHERE id_progression = :id
             AND id_user = :id_user"
        );

        $query->execute([
            'id' => $id,
            'id_user' => $id_user
        ]);

        return $query->rowCount() === 1;
    }
}