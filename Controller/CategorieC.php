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

    /**
     * STATISTIQUES par catégorie (LEFT JOIN : les catégories vides sont comptées avec 0).
     * Pour chaque catégorie : nombre d'exercices, pourcentage, durée moyenne, durée totale,
     * et répartition par niveau.
     */
    public function statistiquesCategories()
    {
        $sql = "SELECT c.id_categorie, c.nom_categorie, c.icone,
                       COUNT(e.id_exercice) AS nb_exercices,
                       COALESCE(ROUND(COUNT(e.id_exercice) * 100 / (SELECT COUNT(*) FROM exercice), 1), 0) AS pourcentage,
                       COALESCE(ROUND(AVG(e.duree), 1), 0) AS duree_moyenne,
                       COALESCE(SUM(e.duree), 0) AS duree_totale,
                       COALESCE(SUM(e.niveau = 'debutant'), 0)      AS nb_debutant,
                       COALESCE(SUM(e.niveau = 'intermediaire'), 0) AS nb_intermediaire,
                       COALESCE(SUM(e.niveau = 'avance'), 0)        AS nb_avance
                FROM categorie c
                LEFT JOIN exercice e ON e.id_categorie = c.id_categorie
                GROUP BY c.id_categorie, c.nom_categorie, c.icone
                ORDER BY nb_exercices DESC, c.nom_categorie";
        $db = config::getConnexion();
        try {
            return $db->query($sql)->fetchAll();
        } catch (Exception $e) {
            die('Error: ' . $e->getMessage());
        }
    }

    /**
     * STATISTIQUES globales : nombre de catégories, d'exercices, de catégories vides,
     * et durée moyenne de tous les exercices.
     */
    public function statistiquesGlobales()
    {
        $sql = "SELECT
                    (SELECT COUNT(*) FROM categorie) AS nb_categories,
                    (SELECT COUNT(*) FROM exercice)  AS nb_exercices,
                    (SELECT COUNT(*) FROM categorie c
                      WHERE NOT EXISTS (SELECT 1 FROM exercice e WHERE e.id_categorie = c.id_categorie)) AS nb_vides,
                    (SELECT COALESCE(ROUND(AVG(duree), 1), 0) FROM exercice) AS duree_moyenne";
        $db = config::getConnexion();
        try {
            return $db->query($sql)->fetch();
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
            return $query->fetch(); //Retourne une seule catégorie.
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
        } elseif (mb_strlen($nom) < 3 || mb_strlen($nom) > 50) { //mb_strlen() : calcule le nombre de caractères.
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
