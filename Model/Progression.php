<?php

require_once __DIR__ . '/../config.php';

class Progression
{
    // CREATE : Ajouter une progression
    public static function create($id_user, $date_debut, $objectif)
    {
        require_once __DIR__ . '/../helpers/ActiviteCatalogue.php';

        $profil = ActiviteCatalogue::identifierProfil($objectif);

        $db = config::getConnexion();

        $query = $db->prepare(
            "INSERT INTO progression
            (id_user, date_debut, objectif_personnel, profil_parcours)
            VALUES (:id_user, :date_debut, :objectif, :profil)"
        );

        return $query->execute([
            'id_user' => $id_user,
            'date_debut' => $date_debut,
            'objectif' => $objectif,
            'profil' => $profil
        ]);
    }

    // READ : Afficher les progressions d'un utilisateur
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

    // Rechercher une progression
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

    // UPDATE : Modifier une progression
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

    // DELETE : Supprimer une progression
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

    // READ : Afficher les progressions dans le Back Office
    public static function findAllForAdmin()
    {
        $db = config::getConnexion();

        $query = $db->query(
            "SELECT p.id_progression,
                    p.id_user,
                    p.date_debut,
                    COUNT(s.id_suivi) AS nombre_suivis
             FROM progression p
             LEFT JOIN suivi s
             ON p.id_progression = s.id_progression
             GROUP BY p.id_progression,
                      p.id_user,
                      p.date_debut
             ORDER BY p.date_debut DESC"
        );

        return $query->fetchAll();
    }

    // Enregistrer une recompense unique
    public static function choisirRecompense(
        $id_progression,
        $id_user,
        $carte
    ) {
        if (!in_array($carte, [1, 2, 3], true)) {
            return false;
        }

        $db = config::getConnexion();

        $query = $db->prepare(
            "UPDATE progression
             SET carte_recompense = :carte,
                 date_recompense = NOW()
             WHERE id_progression = :id_progression
             AND id_user = :id_user
             AND carte_recompense IS NULL"
        );

        $query->execute([
            'carte' => $carte,
            'id_progression' => $id_progression,
            'id_user' => $id_user
        ]);

        return $query->rowCount() === 1;
    }

    
}
