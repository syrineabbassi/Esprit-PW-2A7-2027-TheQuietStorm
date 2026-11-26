<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../Model/Categorie.php';

/**
 * Module 5 Minutes Safe Space (Sirine) : CRUD des catégories.
 */
class CategorieC
{
    /**
     * LEFT JOIN : toutes les catégories, même celles sans exercice (nb_exercices = 0)
     */
    public function listeCategories()
    {
        $sql = "SELECT c.id_categorie, c.nom_categorie, c.description, c.icone,
                       COUNT(e.id_exercice) AS nb_exercices
                FROM categorie c
                LEFT JOIN exercice e ON e.id_categorie = c.id_categorie
                GROUP BY c.id_categorie, c.nom_categorie, c.description, c.icone
                ORDER BY c.nom_categorie";
        $db = config::getConnexion();
        try {
            return $db->query($sql)->fetchAll();
        } catch (Exception $e) {
            die('Error: ' . $e->getMessage());
        }
    }

    public function getCategorie($id)
    {
        $db = config::getConnexion();
        try {
            $query = $db->prepare("SELECT * FROM categorie WHERE id_categorie = :id");
            $query->execute([':id' => $id]);
            return $query->fetch();
        } catch (Exception $e) {
            die('Error: ' . $e->getMessage());
        }
    }

    /** Le nom existe-t-il déjà ? ($idExclu : la catégorie en cours de modification) */
    public function nomExiste($nom, $idExclu = 0)
    {
        $db = config::getConnexion();
        try {
            $query = $db->prepare("SELECT COUNT(*) FROM categorie WHERE nom_categorie = :nom AND id_categorie <> :id");
            $query->execute([':nom' => $nom, ':id' => $idExclu]);
            return $query->fetchColumn() > 0;
        } catch (Exception $e) {
            die('Error: ' . $e->getMessage());
        }
    }

    /**
     * Contrôle de saisie côté serveur. Retourne un tableau d'erreurs (vide = OK).
     */
    public function controleSaisie($nom, $description, $icone, $idExclu = 0)
    {
        $errors = [];
        if ($nom === '') {
            $errors['nom_categorie'] = 'Le nom est obligatoire.';
        } elseif (mb_strlen($nom) < 3 || mb_strlen($nom) > 50) {
            $errors['nom_categorie'] = 'Le nom doit contenir entre 3 et 50 caractères.';
        } elseif (!preg_match('/^[\p{L}\s\'-]+$/u', $nom)) {
            $errors['nom_categorie'] = 'Lettres, espaces, apostrophes ou tirets uniquement.';
        } elseif ($this->nomExiste($nom, $idExclu)) {
            $errors['nom_categorie'] = 'Cette catégorie existe déjà.';
        }
        if (mb_strlen($description) > 255) {
            $errors['description'] = 'La description ne doit pas dépasser 255 caractères.';
        }
        if (mb_strlen($icone) > 10) {
            $errors['icone'] = 'L’icône doit être un emoji (10 caractères max).';
        }
        return $errors;
    }

    public function addCategorie(Categorie $categorie)
    {
        $sql = "INSERT INTO categorie (nom_categorie, description, icone)
                VALUES (:nom, :description, :icone)";
        $db = config::getConnexion();
        try {
            $query = $db->prepare($sql);
            $query->execute([
                ':nom'         => $categorie->getNom(),
                ':description' => $categorie->getDescription(),
                ':icone'       => $categorie->getIcone()
            ]);
        } catch (Exception $e) {
            die('Error: ' . $e->getMessage());
        }
    }

    public function updateCategorie(Categorie $categorie, $id)
    {
        $sql = "UPDATE categorie SET nom_categorie = :nom, description = :description, icone = :icone
                WHERE id_categorie = :id";
        $db = config::getConnexion();
        try {
            $query = $db->prepare($sql);
            $query->execute([
                ':nom'         => $categorie->getNom(),
                ':description' => $categorie->getDescription(),
                ':icone'       => $categorie->getIcone(),
                ':id'          => $id
            ]);
        } catch (Exception $e) {
            die('Error: ' . $e->getMessage());
        }
    }

    /** Supprime la catégorie (ses exercices sont supprimés par ON DELETE CASCADE). */
    public function deleteCategorie($id)
    {
        $db = config::getConnexion();
        try {
            $req = $db->prepare("DELETE FROM categorie WHERE id_categorie = :id");
            $req->execute([':id' => $id]);
        } catch (Exception $e) {
            die('Error: ' . $e->getMessage());
        }
    }
}
