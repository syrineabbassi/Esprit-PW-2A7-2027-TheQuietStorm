<?php
/**
 * controller/CategorieController.php
 * Module 5 Minutes Safe Space (Sirine) : CRUD des catégories.
 * Toutes les requêtes SQL et la validation sont ici.
 */
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../model/CategorieModel.php';

class CategorieController
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnexion();
    }

    // ==============================================================
    // LECTURE
    // ==============================================================
    /** @return CategorieModel[] toutes les catégories avec leur nombre d'exercices */
    public function getAll(): array
    {
        $stmt = $this->db->query(
            'SELECT c.*, COUNT(e.id_exercice) AS nb_exercices
             FROM categorie c
             LEFT JOIN exercice e ON e.id_categorie = c.id_categorie
             GROUP BY c.id_categorie
             ORDER BY c.nom_categorie'
        );
        return array_map(fn(array $row) => CategorieModel::fromArray($row), $stmt->fetchAll());
    }

    public function findById(int $id): ?CategorieModel
    {
        $stmt = $this->db->prepare('SELECT * FROM categorie WHERE id_categorie = :id');
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        return $row ? CategorieModel::fromArray($row) : null;
    }

    private function nameExists(string $nom, int $exceptId = 0): bool
    {
        $stmt = $this->db->prepare(
            'SELECT COUNT(*) FROM categorie WHERE nom_categorie = :nom AND id_categorie <> :id'
        );
        $stmt->execute(['nom' => $nom, 'id' => $exceptId]);
        return (int) $stmt->fetchColumn() > 0;
    }

    // ==============================================================
    // VALIDATION (contrôle de saisie côté serveur)
    // ==============================================================
    /**
     * Remplit un CategorieModel à partir du formulaire et retourne les erreurs.
     * @return array [CategorieModel, erreurs]
     */
    private function validate(array $post, int $id = 0): array
    {
        $errors = [];
        $nom   = trim($post['nom_categorie'] ?? '');
        $desc  = trim($post['description'] ?? '');
        $icone = trim($post['icone'] ?? '');

        if ($nom === '') {
            $errors['nom_categorie'] = 'Le nom est obligatoire.';
        } elseif (mb_strlen($nom) < 3 || mb_strlen($nom) > 50) {
            $errors['nom_categorie'] = 'Le nom doit contenir entre 3 et 50 caractères.';
        } elseif (!preg_match('/^[\p{L}\s\'-]+$/u', $nom)) {
            $errors['nom_categorie'] = 'Le nom ne peut contenir que des lettres, espaces, apostrophes ou tirets.';
        } elseif ($this->nameExists($nom, $id)) {
            $errors['nom_categorie'] = 'Cette catégorie existe déjà.';
        }
        if (mb_strlen($desc) > 255) {
            $errors['description'] = 'La description ne doit pas dépasser 255 caractères.';
        }
        if (mb_strlen($icone) > 10) {
            $errors['icone'] = 'L’icône doit être un emoji (10 caractères max).';
        }

        $categorie = new CategorieModel();
        $categorie->setId($id);
        $categorie->setNomCategorie($nom);
        $categorie->setDescription($desc === '' ? null : $desc);
        $categorie->setIcone($icone === '' ? null : $icone);

        return [$categorie, $errors];
    }

    // ==============================================================
    // AJOUT / MODIFICATION / SUPPRESSION
    // ==============================================================
    /** @return array erreurs (vide = ajout réussi) */
    public function add(array $post): array
    {
        [$categorie, $errors] = $this->validate($post);
        if ($errors) {
            return $errors;
        }
        $stmt = $this->db->prepare(
            'INSERT INTO categorie (nom_categorie, description, icone) VALUES (:nom, :description, :icone)'
        );
        $stmt->execute([
            'nom'         => $categorie->getNomCategorie(),
            'description' => $categorie->getDescription(),
            'icone'       => $categorie->getIcone(),
        ]);
        return [];
    }

    /** @return array erreurs (vide = modification réussie) */
    public function update(int $id, array $post): array
    {
        if (!$this->findById($id)) {
            return ['global' => 'Catégorie introuvable.'];
        }
        [$categorie, $errors] = $this->validate($post, $id);
        if ($errors) {
            return $errors;
        }
        $stmt = $this->db->prepare(
            'UPDATE categorie SET nom_categorie = :nom, description = :description, icone = :icone
             WHERE id_categorie = :id'
        );
        $stmt->execute([
            'nom'         => $categorie->getNomCategorie(),
            'description' => $categorie->getDescription(),
            'icone'       => $categorie->getIcone(),
            'id'          => $id,
        ]);
        return [];
    }

    /** Supprime la catégorie (ses exercices partent avec ON DELETE CASCADE). */
    public function delete(int $id): bool
    {
        if (!$this->findById($id)) {
            return false;
        }
        $stmt = $this->db->prepare('DELETE FROM categorie WHERE id_categorie = :id');
        $stmt->execute(['id' => $id]);
        return true;
    }
}
