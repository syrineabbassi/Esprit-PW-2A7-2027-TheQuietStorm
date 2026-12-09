<?php

require_once __DIR__ . '/../config.php';

class Suivi
{
    // Ajouter un suiviGet-Content .\Model\Progression.php
    public static function create(
        $id_progression,
        $id_user,
        $date_activite,
        $type_activite,
        $description,
        $ressenti
    ) {
        $db = config::getConnexion();

        $query = $db->prepare(
            "INSERT INTO suivi
            (id_progression, date_activite,
             type_activite, description, ressenti)

             SELECT id_progression, :date_activite,
                    :type_activite, :description, :ressenti
             FROM progression
             WHERE id_progression = :id_progression
             AND id_user = :id_user"
        );

        $query->execute([
            'id_progression' => $id_progression,
            'id_user' => $id_user,
            'date_activite' => $date_activite,
            'type_activite' => $type_activite,
            'description' => $description,
            'ressenti' => $ressenti
        ]);

        return $query->rowCount() === 1;
    }


    // Afficher les suivis d'un utilisateur
    public static function findByUser($id_user)
    {
        $db = config::getConnexion();

        $query = $db->prepare(
            "SELECT s.*, p.objectif_personnel
             FROM suivi s
             INNER JOIN progression p
             ON s.id_progression = p.id_progression
             WHERE p.id_user = :id_user
             ORDER BY s.date_activite DESC, s.id_suivi DESC"
        );

        $query->execute([
            'id_user' => $id_user
        ]);

        return $query->fetchAll();
    }


    // Afficher les suivis d'une progression
    public static function findByProgression(
        $id_progression,
        $id_user
    ) {
        $db = config::getConnexion();

        $query = $db->prepare(
            "SELECT s.*
             FROM suivi s
             INNER JOIN progression p
             ON s.id_progression = p.id_progression
             WHERE s.id_progression = :id_progression
             AND p.id_user = :id_user
             ORDER BY s.date_activite DESC"
        );

        $query->execute([
            'id_progression' => $id_progression,
            'id_user' => $id_user
        ]);

        return $query->fetchAll();
    }


    // Rechercher un suivi
    public static function findById($id, $id_user)
    {
        $db = config::getConnexion();

        $query = $db->prepare(
            "SELECT s.*
             FROM suivi s
             INNER JOIN progression p
             ON s.id_progression = p.id_progression
             WHERE s.id_suivi = :id
             AND p.id_user = :id_user"
        );

        $query->execute([
            'id' => $id,
            'id_user' => $id_user
        ]);

        return $query->fetch();
    }


    // Modifier un suivi
    public static function update(
        $id,
        $id_user,
        $date_activite,
        $type_activite,
        $description,
        $ressenti
    ) {
        $db = config::getConnexion();

        $query = $db->prepare(
            "UPDATE suivi s
             INNER JOIN progression p
             ON s.id_progression = p.id_progression

             SET s.date_activite = :date_activite,
                 s.type_activite = :type_activite,
                 s.description = :description,
                 s.ressenti = :ressenti

             WHERE s.id_suivi = :id
             AND p.id_user = :id_user"
        );

        return $query->execute([
            'id' => $id,
            'id_user' => $id_user,
            'date_activite' => $date_activite,
            'type_activite' => $type_activite,
            'description' => $description,
            'ressenti' => $ressenti
        ]);
    }


    // Supprimer un suivi
    public static function delete($id, $id_user)
    {
        $db = config::getConnexion();

        $query = $db->prepare(
            "DELETE s FROM suivi s
             INNER JOIN progression p
             ON s.id_progression = p.id_progression
             WHERE s.id_suivi = :id
             AND p.id_user = :id_user"
        );

        $query->execute([
            'id' => $id,
            'id_user' => $id_user
        ]);

        return $query->rowCount() === 1;
    }


    // Statistiques globales pour le Back Office
    public static function statistiques()
    {
        $db = config::getConnexion();

        $query = $db->query(
            "SELECT COUNT(*) AS total_suivis,
                    COUNT(DISTINCT p.id_user)
                    AS total_utilisateurs,
                    COUNT(DISTINCT s.id_progression)
                    AS total_progressions

             FROM suivi s
             INNER JOIN progression p
             ON s.id_progression = p.id_progression"
        );

        return $query->fetch();
    }
        // Afficher les suivis dans le Back Office
    public static function findAllForAdmin()
    {
        $db = config::getConnexion();

        $query = $db->query(
            "SELECT s.id_suivi,
                    s.id_progression,
                    s.date_activite,
                    p.id_user
             FROM suivi s
             INNER JOIN progression p
             ON s.id_progression = p.id_progression
             ORDER BY s.date_activite DESC"
        );

        return $query->fetchAll();
    }
        public static function findByPeriod(
        $id_user,
        $date_debut,
        $date_fin
    ) {
        $db = config::getConnexion();

        $query = $db->prepare(
            "SELECT s.*, p.objectif_personnel
             FROM suivi s
             INNER JOIN progression p
             ON s.id_progression = p.id_progression
             WHERE p.id_user = :id_user
             AND s.date_activite BETWEEN :date_debut AND :date_fin
             ORDER BY s.date_activite ASC"
        );

        $query->execute([
            'id_user' => $id_user,
            'date_debut' => $date_debut,
            'date_fin' => $date_fin
        ]);

        return $query->fetchAll();
    }
}