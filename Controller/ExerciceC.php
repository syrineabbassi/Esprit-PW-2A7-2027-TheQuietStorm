<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../Model/Exercice.php';

/**
 * Module 5 Minutes Safe Space (Sirine) : CRUD des exercices + upload d'image.
 */
class ExerciceC
{
    const NIVEAUX = [
        'debutant'      => 'Débutant',
        'intermediaire' => 'Intermédiaire',
        'avance'        => 'Avancé'
    ];
    const DOSSIER_IMAGES = __DIR__ . '/../assets/uploads/exercices/';

    /**
     * INNER JOIN : exercices avec le nom de leur catégorie.
     * Filtres possibles : q (texte), categorie (id), niveau, duree_max, tri (nom|duree|recent)
     */
    public function listeExercices($filtres = [])
    {
        $sql = "SELECT e.*, c.nom_categorie, c.icone
                FROM exercice e
                INNER JOIN categorie c ON e.id_categorie = c.id_categorie
                WHERE 1=1";
        $params = [];
        if (!empty($filtres['q'])) { //Cette condition vérifie si l'utilisateur a écrit quelque chose dans la barre de recherche.
            $sql .= " AND (e.nom_exercice LIKE :q1 OR e.description LIKE :q2)";//LIKE : recherche un texte correspondant à un modèle.
            $params[':q1'] = '%' . $filtres['q'] . '%'; //On ajoute les valeurs dans le tableau des paramètres.
            $params[':q2'] = '%' . $filtres['q'] . '%'; //% signifie n'importe quelle suite de caractères.
        }
        ////Filtre par catégorie
        if (!empty($filtres['categorie'])) { 
            $sql .= " AND e.id_categorie = :cat"; //Ajoute une condition pour ne récupérer que les exercices de cette catégorie.
            $params[':cat'] = (int) $filtres['categorie'];
        }
        if (!empty($filtres['niveau']) && isset(self::NIVEAUX[$filtres['niveau']])) { // Filtre par niveau:
         //- isset() : vérifie si une valeur existe.
         //self::NIVEAUX : permet d'accéder à la constante NIVEAUX de la classe actuelle.
            $sql .= " AND e.niveau = :niveau";//Ajoute une condition pour sélectionner uniquement les exercices du niveau choisi
            $params[':niveau'] = $filtres['niveau'];
        }
        //Filtre par durée maximale
        if (!empty($filtres['duree_max'])) {
            $sql .= " AND e.duree <= :duree";
            $params[':duree'] = (int) $filtres['duree_max'];
        }
        // Tri choisi dans une liste fixe (jamais une valeur tapée par l'utilisateur dans le SQL)
        $tris = ['nom' => 'e.nom_exercice', 'duree' => 'e.duree', 'recent' => 'e.id_exercice DESC'];//On crée un tableau qui contient les tris autorisés.
        $sql .= " ORDER BY " . ($tris[$filtres['tri'] ?? ''] ?? 'c.nom_categorie, e.duree');

        $db = config::getConnexion();
        try {
            $query = $db->prepare($sql);
            $query->execute($params);//Exécute la requête SQL avec les paramètres fournis.
            return $query->fetchAll();//Récupère et retourne tous les exercices trouvés.
        } catch (Exception $e) {
            die('Error: ' . $e->getMessage());
        }
    }

    public function getExercice($id)
    {
        $sql = "SELECT e.*, c.nom_categorie, c.icone
                FROM exercice e
                INNER JOIN categorie c ON e.id_categorie = c.id_categorie 
                WHERE e.id_exercice = :id"; //Relie chaque exercice à sa catégorie,Permet de sélectionner uniquement l'exercice dont l'identifiant correspond à $id
        $db = config::getConnexion();
        try {
            $query = $db->prepare($sql);
            $query->execute([':id' => $id]); // Remplace :id par l'identifiant reçu en paramètre.
            return $query->fetch(); // Retourne une seule ligne correspondant à l'exercice.
        } catch (Exception $e) {
            die('Error: ' . $e->getMessage());
        }
    }

    public function nombreExercices()
    {
        $db = config::getConnexion();
        try {
            return (int) $db->query("SELECT COUNT(*) FROM exercice")->fetchColumn();
        } catch (Exception $e) {
            die('Error: ' . $e->getMessage());
        }
    }

    /** RIGHT JOIN : nombre d'exercices et durée moyenne par catégorie (0 si vide). */
    public function statsParCategorie()
    {
        $sql = "SELECT c.nom_categorie, COUNT(e.id_exercice) AS nb,
                       COALESCE(ROUND(AVG(e.duree), 1), 0) AS duree_moy
                FROM exercice e
                RIGHT JOIN categorie c ON e.id_categorie = c.id_categorie
                GROUP BY c.id_categorie, c.nom_categorie
                ORDER BY nb DESC";
        $db = config::getConnexion();
        try {
            return $db->query($sql)->fetchAll();
        } catch (Exception $e) {
            die('Error: ' . $e->getMessage());
        }
    }

    /**
     * Contrôle de saisie côté serveur. Retourne un tableau d'erreurs (vide = OK).
     */
    public function controleSaisie($post)
    {
        $errors = [];
        $nom    = trim($post['nom_exercice'] ?? '');
        $desc   = trim($post['description'] ?? '');
        $duree  = trim($post['duree'] ?? '');
        $etapes = array_filter(array_map('trim', preg_split('/\R/', $post['instructions'] ?? '')));
        //preg_split() transforme le texte en tableau :
       //array_filtrer() supprime les éléments vides du tableau.
       //array_map() applique la fonction trim() à chaque élément du tableau.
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
        if (!ctype_digit($duree) || (int) $duree < 1 || (int) $duree > 5) { //ctype_digit() vérifie si le texte contient uniquement des chiffres
            $errors['duree'] = 'La durée doit être un nombre entier entre 1 et 5 minutes.';
        }
        if (count($etapes) < 2) {
            $errors['instructions'] = 'Écrivez au moins 2 étapes (une étape par ligne).';
        }
        if (!isset(self::NIVEAUX[$post['niveau'] ?? ''])) {//Vérifie si le niveau choisi existe dans la constante NIVEAUX.
            $errors['niveau'] = 'Choisissez un niveau.';
        }
        $db = config::getConnexion();
        $query = $db->prepare("SELECT COUNT(*) FROM categorie WHERE id_categorie = :id");
        $query->execute([':id' => (int) ($post['id_categorie'] ?? 0)]);
        if ($query->fetchColumn() == 0) {
            $errors['id_categorie'] = 'Choisissez une catégorie.';
        }
        return $errors;
    }

    /**
     * Upload sécurisé : JPG, PNG ou WEBP, 2 Mo max, vrai type vérifié, nom aléatoire.
     * Retourne [nomFichier, erreur]. [null, null] = pas d'image envoyée.
     */
    public function uploadImage($fichier)
    {
        if (!$fichier || $fichier['error'] === UPLOAD_ERR_NO_FILE) { //Vérifier si une image a été envoyée
            return [null, null];
        }
        if ($fichier['error'] !== UPLOAD_ERR_OK) { //Vérifier les erreurs d'envoi de fichier 
            return [null, 'Erreur lors de l’envoi de l’image.'];
        }
        if ($fichier['size'] > 2 * 1024 * 1024) { //Vérifier la taille de l'image
            return [null, 'L’image ne doit pas dépasser 2 Mo.'];
        }
        $types = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];//Définir les formats autorisés
        $info  = @getimagesize($fichier['tmp_name']);   // lit le vrai contenu, pas l'extension
        $mime  = $info['mime'] ?? '';
        if (!isset($types[$mime])) {
            return [null, 'Formats acceptés : JPG, PNG ou WEBP.'];
        }
        if (!is_dir(self::DOSSIER_IMAGES)) { //Vérifier l'existence du dossier
            mkdir(self::DOSSIER_IMAGES, 0775, true);
        }
        $nom = bin2hex(random_bytes(16)) . '.' . $types[$mime];
        if (!move_uploaded_file($fichier['tmp_name'], self::DOSSIER_IMAGES . $nom)) {
            return [null, 'Impossible d’enregistrer l’image.'];
        }
        return [$nom, null];
    }

  

    public function addExercice(Exercice $exercice)
    {
        $sql = "INSERT INTO exercice (nom_exercice, description, duree, instructions, image, niveau, id_categorie)
                VALUES (:nom, :description, :duree, :instructions, :image, :niveau, :idc)";
                //INSERT INTO : permet d'ajouter une nouvelle ligne dans une table.
                //exercice : table dans laquelle on ajoute les informations.
                //Entre parenthèses : les colonnes à remplir.
                // VALUES : indique les valeurs à insérer.
        $db = config::getConnexion();
        try {
            $query = $db->prepare($sql);
            $query->execute([
                ':nom'          => $exercice->getNom(), //On utilise les getters du Model Exercice.php pour récupérer les valeurs des attributs de l'objet.
                ':description'  => $exercice->getDescription(),
                ':duree'        => $exercice->getDuree(),
                ':instructions' => $exercice->getInstructions(),
                ':image'        => $exercice->getImage(),
                ':niveau'       => $exercice->getNiveau(),
                ':idc'          => $exercice->getIdCategorie()
            ]);
        } catch (Exception $e) {
            die('Error: ' . $e->getMessage());
        }
    }

    public function updateExercice(Exercice $exercice, $id)
    {
        $sql = "UPDATE exercice SET nom_exercice = :nom, description = :description, duree = :duree,
                       instructions = :instructions, image = :image, niveau = :niveau, id_categorie = :idc
                WHERE id_exercice = :id";
        $db = config::getConnexion();
        try {
            $query = $db->prepare($sql);
            $query->execute([
                ':nom'          => $exercice->getNom(),
                ':description'  => $exercice->getDescription(),
                ':duree'        => $exercice->getDuree(),
                ':instructions' => $exercice->getInstructions(),
                ':image'        => $exercice->getImage(),
                ':niveau'       => $exercice->getNiveau(),
                ':idc'          => $exercice->getIdCategorie(),
                ':id'           => $id
            ]);
        } catch (Exception $e) {
            die('Error: ' . $e->getMessage());
        }
    }

    public function deleteExercice($id)
    {
        $exercice = $this->getExercice($id);
        $db = config::getConnexion();
        try {
            $req = $db->prepare("DELETE FROM exercice WHERE id_exercice = :id");//WHERE id_exercice = :id : supprime uniquement l'exercice correspondant à l'identifiant
            $req->execute([':id' => $id]);//Exécute la suppression de l'exercice avec l'identifiant fourni.
        } catch (Exception $e) {
            die('Error: ' . $e->getMessage());
        }
        if ($exercice) { //Vérifie si l'exercice a bien été retrouvé avant sa suppression
            $this->supprimerImage($exercice['image']);//Appelle une fonction qui doit supprimer le fichier image du dossier.
        }
    }
}
