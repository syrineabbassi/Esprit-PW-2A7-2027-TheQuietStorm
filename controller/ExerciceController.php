<?php
/**
 * controller/ExerciceController.php
 * Module 5 Minutes Safe Space (Sirine) : CRUD des exercices, recherche, upload d'image.
 * Toutes les requêtes SQL et la validation sont ici.
 */
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../model/ExerciceModel.php';

class ExerciceController
{
    private const UPLOAD_DIR = __DIR__ . '/../assets/uploads/exercices/';
    private const MAX_IMAGE  = 2 * 1024 * 1024;  // 2 Mo
    private const TYPES      = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];

    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnexion();
    }

    // ==============================================================
    // LECTURE
    // ==============================================================
    /**
     * Recherche avec filtres (front et back) :
     *   q (texte), categorie (id), niveau, duree_max (minutes), tri (nom|duree|recent)
     * @return ExerciceModel[]
     */
    public function search(array $f = []): array
    {
        $sql = 'SELECT e.*, c.nom_categorie, c.icone
                FROM exercice e
                JOIN categorie c ON c.id_categorie = e.id_categorie
                WHERE 1=1';
        $params = [];

        if (!empty($f['q'])) {
            $sql .= ' AND (e.nom_exercice LIKE :q1 OR e.description LIKE :q2)';
            $params['q1'] = '%' . $f['q'] . '%';
            $params['q2'] = '%' . $f['q'] . '%';
        }
        if (!empty($f['categorie'])) {
            $sql .= ' AND e.id_categorie = :categorie';
            $params['categorie'] = (int) $f['categorie'];
        }
        if (!empty($f['niveau']) && isset(ExerciceModel::NIVEAUX[$f['niveau']])) {
            $sql .= ' AND e.niveau = :niveau';
            $params['niveau'] = $f['niveau'];
        }
        if (!empty($f['duree_max'])) {
            $sql .= ' AND e.duree <= :duree';
            $params['duree'] = (int) $f['duree_max'];
        }

        // Tri choisi dans une liste fixe (jamais une valeur brute dans le SQL)
        $tris = ['nom' => 'e.nom_exercice ASC', 'duree' => 'e.duree ASC', 'recent' => 'e.id_exercice DESC'];
        $sql .= ' ORDER BY ' . ($tris[$f['tri'] ?? ''] ?? 'c.nom_categorie ASC, e.duree ASC');

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return array_map(fn(array $row) => ExerciceModel::fromArray($row), $stmt->fetchAll());
    }

    public function findById(int $id): ?ExerciceModel
    {
        $stmt = $this->db->prepare(
            'SELECT e.*, c.nom_categorie, c.icone
             FROM exercice e JOIN categorie c ON c.id_categorie = e.id_categorie
             WHERE e.id_exercice = :id'
        );
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        return $row ? ExerciceModel::fromArray($row) : null;
    }

    public function countAll(): int
    {
        return (int) $this->db->query('SELECT COUNT(*) FROM exercice')->fetchColumn();
    }

    /** Nombre d'exercices et durée moyenne par catégorie (statistiques du back office). */
    public function statsParCategorie(): array
    {
        return $this->db->query(
            'SELECT c.nom_categorie, COUNT(e.id_exercice) AS nb,
                    COALESCE(ROUND(AVG(e.duree), 1), 0) AS duree_moy
             FROM categorie c LEFT JOIN exercice e ON e.id_categorie = c.id_categorie
             GROUP BY c.id_categorie ORDER BY nb DESC'
        )->fetchAll();
    }

    private function categorieExists(int $id): bool
    {
        $stmt = $this->db->prepare('SELECT COUNT(*) FROM categorie WHERE id_categorie = :id');
        $stmt->execute(['id' => $id]);
        return (int) $stmt->fetchColumn() > 0;
    }

    // ==============================================================
    // VALIDATION (contrôle de saisie côté serveur)
    // ==============================================================
    /** @return array [ExerciceModel, erreurs] */
    private function validate(array $post, int $id = 0): array
    {
        $errors = [];
        $nom    = trim($post['nom_exercice'] ?? '');
        $desc   = trim($post['description'] ?? '');
        $duree  = trim($post['duree'] ?? '');
        $niveau = $post['niveau'] ?? '';
        $idCat  = (int) ($post['id_categorie'] ?? 0);
        $etapes = array_filter(array_map('trim', preg_split('/\R/', $post['instructions'] ?? '')));

        if ($nom === '') {
            $errors['nom_exercice'] = 'Le nom est obligatoire.';
        } elseif (mb_strlen($nom) < 3 || mb_strlen($nom) > 100) {
            $errors['nom_exercice'] = 'Le nom doit contenir entre 3 et 100 caractères.';
        }
        if ($desc === '') {
            $errors['description'] = 'La description est obligatoire.';
        } elseif (mb_strlen($desc) < 10 || mb_strlen($desc) > 255) {
            $errors['description'] = 'La description doit contenir entre 10 et 255 caractères.';
        }
        if (!ctype_digit($duree) || (int) $duree < 1 || (int) $duree > 5) {
            $errors['duree'] = 'La durée doit être un nombre entier entre 1 et 5 minutes.';
        }
        if (count($etapes) < 2) {
            $errors['instructions'] = 'Écrivez au moins 2 étapes (une étape par ligne).';
        }
        if (!isset(ExerciceModel::NIVEAUX[$niveau])) {
            $errors['niveau'] = 'Choisissez un niveau.';
        }
        if (!$this->categorieExists($idCat)) {
            $errors['id_categorie'] = 'Choisissez une catégorie.';
        }

        $exercice = new ExerciceModel();
        $exercice->setId($id);
        $exercice->setNomExercice($nom);
        $exercice->setDescription($desc);
        $exercice->setDuree((int) $duree);
        $exercice->setInstructions(implode("\n", $etapes));
        $exercice->setNiveau($niveau);
        $exercice->setIdCategorie($idCat);

        return [$exercice, $errors];
    }

    // ==============================================================
    // UPLOAD SÉCURISÉ DE L'IMAGE
    // ==============================================================
    /**
     * jpg / png / webp, 2 Mo max, vrai type vérifié, nom aléatoire.
     * @return array [nomFichier|null, erreur|null]  (null, null = pas d'image envoyée)
     */
    private function uploadImage(?array $file): array
    {
        if (!$file || $file['error'] === UPLOAD_ERR_NO_FILE) {
            return [null, null];
        }
        if ($file['error'] !== UPLOAD_ERR_OK) {
            return [null, 'Erreur lors de l’envoi de l’image.'];
        }
        if ($file['size'] > self::MAX_IMAGE) {
            return [null, 'L’image ne doit pas dépasser 2 Mo.'];
        }
        $info = @getimagesize($file['tmp_name']);     // lit le vrai contenu, pas l'extension
        $mime = $info['mime'] ?? '';
        if (!isset(self::TYPES[$mime])) {
            return [null, 'Formats acceptés : JPG, PNG ou WEBP.'];
        }
        if (!is_dir(self::UPLOAD_DIR)) {
            mkdir(self::UPLOAD_DIR, 0775, true);
        }
        $nom = bin2hex(random_bytes(16)) . '.' . self::TYPES[$mime];
        if (!move_uploaded_file($file['tmp_name'], self::UPLOAD_DIR . $nom)) {
            return [null, 'Impossible d’enregistrer l’image.'];
        }
        return [$nom, null];
    }

    private function deleteImage(?string $nom): void
    {
        if ($nom && is_file(self::UPLOAD_DIR . basename($nom))) {
            unlink(self::UPLOAD_DIR . basename($nom));
        }
    }

    // ==============================================================
    // AJOUT / MODIFICATION / SUPPRESSION
    // ==============================================================
    /** @return array erreurs (vide = ajout réussi) */
    public function add(array $post, ?array $file): array
    {
        [$exercice, $errors] = $this->validate($post);
        if ($errors) {
            return $errors;
        }
        [$image, $errImage] = $this->uploadImage($file);
        if ($errImage) {
            return ['image' => $errImage];
        }
        $exercice->setImage($image);

        $stmt = $this->db->prepare(
            'INSERT INTO exercice (nom_exercice, description, duree, instructions, image, niveau, id_categorie)
             VALUES (:nom, :description, :duree, :instructions, :image, :niveau, :id_categorie)'
        );
        $stmt->execute([
            'nom'          => $exercice->getNomExercice(),
            'description'  => $exercice->getDescription(),
            'duree'        => $exercice->getDuree(),
            'instructions' => $exercice->getInstructions(),
            'image'        => $exercice->getImage(),
            'niveau'       => $exercice->getNiveau(),
            'id_categorie' => $exercice->getIdCategorie(),
        ]);
        return [];
    }

    /** @return array erreurs (vide = modification réussie) */
    public function update(int $id, array $post, ?array $file): array
    {
        $ancien = $this->findById($id);
        if (!$ancien) {
            return ['global' => 'Exercice introuvable.'];
        }
        [$exercice, $errors] = $this->validate($post, $id);
        if ($errors) {
            return $errors;
        }
        [$image, $errImage] = $this->uploadImage($file);
        if ($errImage) {
            return ['image' => $errImage];
        }

        // Image : nouvelle -> remplace l'ancienne ; case cochée -> supprimée ; sinon -> on garde
        $exercice->setImage($ancien->getImage());
        if ($image) {
            $this->deleteImage($ancien->getImage());
            $exercice->setImage($image);
        } elseif (!empty($post['supprimer_image'])) {
            $this->deleteImage($ancien->getImage());
            $exercice->setImage(null);
        }

        $stmt = $this->db->prepare(
            'UPDATE exercice SET nom_exercice = :nom, description = :description, duree = :duree,
                    instructions = :instructions, image = :image, niveau = :niveau, id_categorie = :id_categorie
             WHERE id_exercice = :id'
        );
        $stmt->execute([
            'nom'          => $exercice->getNomExercice(),
            'description'  => $exercice->getDescription(),
            'duree'        => $exercice->getDuree(),
            'instructions' => $exercice->getInstructions(),
            'image'        => $exercice->getImage(),
            'niveau'       => $exercice->getNiveau(),
            'id_categorie' => $exercice->getIdCategorie(),
            'id'           => $id,
        ]);
        return [];
    }

    public function delete(int $id): bool
    {
        $exercice = $this->findById($id);
        if (!$exercice) {
            return false;
        }
        $stmt = $this->db->prepare('DELETE FROM exercice WHERE id_exercice = :id');
        $stmt->execute(['id' => $id]);
        $this->deleteImage($exercice->getImage());
        return true;
    }
}
