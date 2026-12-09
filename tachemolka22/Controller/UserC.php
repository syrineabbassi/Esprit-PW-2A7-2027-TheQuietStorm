<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../Model/User.php';

class UserC
{
    public function afficherProfil($id)
    {
        $db = config::getConnexion();
        $query = $db->prepare('SELECT * FROM utilisateur WHERE id = :id');
        $query->execute([':id' => $id]);
        $data = $query->fetch();

        if (!$data) {
            return null;
        }

        return new User(
            (int) $data['id'], $data['nom'], $data['prenom'], $data['pseudo'],
            $data['email'], $data['telephone'], $data['date_naissance'],
            $data['sexe'], $data['photo'], $data['role'], $data['password']
        );
    }

    // Validation côté serveur : aucune validation HTML n'est utilisée comme sécurité.
    public function validerProfil(array $donnees)
    {
        $erreurs = [];
        $nom = trim($donnees['nom'] ?? '');
        $prenom = trim($donnees['prenom'] ?? '');
        $pseudo = trim($donnees['pseudo'] ?? '');
        $email = trim($donnees['email'] ?? '');
        $telephone = trim($donnees['telephone'] ?? '');
        $date = trim($donnees['date_naissance'] ?? '');
        $sexe = trim($donnees['sexe'] ?? '');

        if ($nom === '' || (function_exists('mb_strlen') ? mb_strlen($nom, 'UTF-8') : strlen($nom)) > 100 || !preg_match("/^[\p{L}][\p{L} '\-]*$/u", $nom)) {
            $erreurs[] = 'Le nom est obligatoire et doit contenir uniquement des lettres, espaces, apostrophes ou tirets (100 caractères maximum).';
        }
        if ($prenom === '' || (function_exists('mb_strlen') ? mb_strlen($prenom, 'UTF-8') : strlen($prenom)) > 100 || !preg_match("/^[\p{L}][\p{L} '\-]*$/u", $prenom)) {
            $erreurs[] = 'Le prénom est obligatoire et doit contenir uniquement des lettres, espaces, apostrophes ou tirets (100 caractères maximum).';
        }
        if ($pseudo !== '' && ((function_exists('mb_strlen') ? mb_strlen($pseudo, 'UTF-8') : strlen($pseudo)) < 3 || (function_exists('mb_strlen') ? mb_strlen($pseudo, 'UTF-8') : strlen($pseudo)) > 100 || !preg_match('/^[a-zA-Z0-9_.-]+$/', $pseudo))) {
            $erreurs[] = 'Le pseudo doit contenir entre 3 et 100 caractères (lettres, chiffres, point, tiret ou underscore).';
        }
        if ($email === '' || (function_exists('mb_strlen') ? mb_strlen($email, 'UTF-8') : strlen($email)) > 150 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $erreurs[] = 'Veuillez saisir une adresse email valide (150 caractères maximum).';
        }
        if ($telephone !== '' && !preg_match('/^[0-9+().\s-]{6,30}$/', $telephone)) {
            $erreurs[] = 'Le numéro de téléphone n’est pas valide.';
        }
        if ($date !== '') {
            $dateObj = DateTime::createFromFormat('Y-m-d', $date);
            $dateValide = $dateObj && $dateObj->format('Y-m-d') === $date;
            if (!$dateValide || $date > date('Y-m-d')) {
                $erreurs[] = 'La date de naissance est invalide ou située dans le futur.';
            }
        }
        if ($sexe !== '' && !in_array($sexe, ['homme', 'femme'], true)) {
            $erreurs[] = 'La valeur du sexe sélectionnée est invalide.';
        }

        return $erreurs;
    }

    public function modifierProfil(User $user)
    {
        $sql = 'UPDATE utilisateur SET nom = :nom, prenom = :prenom, pseudo = :pseudo,
                email = :email, telephone = :telephone, date_naissance = :date_naissance,
                sexe = :sexe WHERE id = :id';
        $db = config::getConnexion();
        $query = $db->prepare($sql);
        return $query->execute([
            ':nom' => $user->getNom(),
            ':prenom' => $user->getPrenom(),
            ':pseudo' => $user->getPseudo() ?: null,
            ':email' => $user->getEmail(),
            ':telephone' => $user->getTelephone() ?: null,
            ':date_naissance' => $user->getDateNaissance() ?: null,
            ':sexe' => $user->getSexe() ?: null,
            ':id' => $user->getId()
        ]);
    }

    // BACK-OFFICE : récupérer la liste complète des utilisateurs.
    public function listerUtilisateurs()
    {
        $db = config::getConnexion();
        $query = $db->query('SELECT id, nom, prenom, pseudo, email, telephone, date_naissance, sexe, photo, role FROM utilisateur ORDER BY id DESC');
        return $query->fetchAll();
    }

    // BACK-OFFICE : modifier la fiche d'un utilisateur depuis l'administration.
    public function modifierUtilisateurAdmin($id, array $donnees)
    {
        $rolesAutorises = ['utilisateur', 'medecin', 'admin'];
        if (!in_array($donnees['role'] ?? '', $rolesAutorises, true)) {
            return false;
        }

        $sql = 'UPDATE utilisateur SET nom = :nom, prenom = :prenom, pseudo = :pseudo,
                email = :email, telephone = :telephone, date_naissance = :date_naissance,
                sexe = :sexe, role = :role WHERE id = :id';
        $db = config::getConnexion();
        $query = $db->prepare($sql);
        return $query->execute([
            ':nom' => trim($donnees['nom']),
            ':prenom' => trim($donnees['prenom']),
            ':pseudo' => trim($donnees['pseudo'] ?? '') ?: null,
            ':email' => trim($donnees['email']),
            ':telephone' => trim($donnees['telephone'] ?? '') ?: null,
            ':date_naissance' => trim($donnees['date_naissance'] ?? '') ?: null,
            ':sexe' => trim($donnees['sexe'] ?? '') ?: null,
            ':role' => $donnees['role'],
            ':id' => (int) $id
        ]);
    }

    public function emailExiste($email, $id)
    {
        $db = config::getConnexion();
        $query = $db->prepare('SELECT COUNT(*) FROM utilisateur WHERE email = :email AND id <> :id');
        $query->execute([':email' => $email, ':id' => $id]);
        return (int) $query->fetchColumn() > 0;
    }

    public function verifierAncienMotDePasse($id, $ancienMotDePasse)
    {
        $db = config::getConnexion();
        $query = $db->prepare('SELECT password FROM utilisateur WHERE id = :id');
        $query->execute([':id' => $id]);
        $hash = $query->fetchColumn();
        return $hash && password_verify($ancienMotDePasse, $hash);
    }

    public function modifierMotDePasse($id, $nouveauMotDePasse)
    {
        $hash = password_hash($nouveauMotDePasse, PASSWORD_DEFAULT);
        $db = config::getConnexion();
        $query = $db->prepare('UPDATE utilisateur SET password = :password WHERE id = :id');
        return $query->execute([':password' => $hash, ':id' => $id]);
    }

    public function modifierPhoto($id, $nomPhoto)
    {
        $db = config::getConnexion();
        $query = $db->prepare('UPDATE utilisateur SET photo = :photo WHERE id = :id');
        return $query->execute([':photo' => $nomPhoto, ':id' => $id]);
    }
}
