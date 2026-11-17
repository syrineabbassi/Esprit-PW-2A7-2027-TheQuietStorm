<?php
// Model Exercice : tout ce qui touche à la table "exercice"
require_once __DIR__ . '/../config.php';

class Exercice
{
    private $id_exercice;
    private $nom_exercice;
    private $description;
    private $duree;
    private $instructions;
    private $image;
    private $niveau;
    private $id_categorie;

    public function __construct($id = null, $nom = null, $description = null, $duree = null,
                                $instructions = null, $image = null, $niveau = null, $id_categorie = null)
    {
        $this->id_exercice  = $id;
        $this->nom_exercice = $nom;
        $this->description  = $description;
        $this->duree        = $duree;
        $this->instructions = $instructions;
        $this->image        = $image;
        $this->niveau       = $niveau;
        $this->id_categorie = $id_categorie;
    }

    // ----- Getters -----
    public function getId()           { return $this->id_exercice; }
    public function getNom()          { return $this->nom_exercice; }
    public function getDescription()  { return $this->description; }
    public function getDuree()        { return $this->duree; }
    public function getInstructions() { return $this->instructions; }
    public function getImage()        { return $this->image; }
    public function getNiveau()       { return $this->niveau; }
    public function getIdCategorie()  { return $this->id_categorie; }

    // ----- Méthodes de base de données -----
    public function afficherParCategorie($id_categorie)
    {
        $pdo = Config::getConnexion();
        $req = $pdo->prepare('SELECT * FROM exercice WHERE id_categorie = :id');
        $req->execute(['id' => $id_categorie]);
        return $req->fetchAll();
    }

    public function afficherUn($id)
    {
        $pdo = Config::getConnexion();
        $req = $pdo->prepare('SELECT * FROM exercice WHERE id_exercice = :id');
        $req->execute(['id' => $id]);
        return $req->fetch();
    }

    public function afficherTous()
    {
        $pdo = Config::getConnexion();
        $req = $pdo->query('SELECT * FROM exercice');
        return $req->fetchAll();
    }

    // TODO semaine prochaine (CRUD) :
    // ajouter(), modifier(), supprimer($id)
}
