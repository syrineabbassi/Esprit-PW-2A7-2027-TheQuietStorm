<?php

require_once __DIR__ . '/../config.php';

class ResetUser
{
    // Rechercher un utilisateur par email
    public static function findByEmail($email)
    {
        $db = config::getConnexion();

        $query = $db->prepare(
            "SELECT * FROM user WHERE email = :email"
        );

        $query->execute([
            'email' => $email
        ]);

        return $query->fetch();
    }


    // Rechercher un utilisateur par identifiant
    public static function findById($id)
    {
        $db = config::getConnexion();

        $query = $db->prepare(
            "SELECT * FROM user WHERE id_user = :id"
        );

        $query->execute([
            'id' => $id
        ]);

        return $query->fetch();
    }


    // Modifier le mot de passe
    public static function updatePassword($id, $password)
    {
        $db = config::getConnexion();

        $hashedPassword = password_hash(
            $password,
            PASSWORD_DEFAULT
        );

        $query = $db->prepare(
            "UPDATE user
             SET mot_de_passe = :password
             WHERE id_user = :id"
        );

        return $query->execute([
            'password' => $hashedPassword,
            'id' => $id
        ]);
    }


    // Afficher tous les utilisateurs
    public static function all()
    {
        $db = config::getConnexion();

        $query = $db->prepare(
            "SELECT id_user, nom, prenom,
                    email, role, statut
             FROM user
             ORDER BY id_user DESC"
        );

        $query->execute();

        return $query->fetchAll();
    }
}