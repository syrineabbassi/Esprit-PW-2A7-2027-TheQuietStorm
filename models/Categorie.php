<?php
// Model Categorie : tout ce qui touche à la table "categorie"
require_once __DIR__ . '/../config.php';

class Categorie
{
    private $id_categorie;
    private $nom_categorie;
    private $description;
    private $icone;

    public function __construct($id = null, $nom = null, $description = null, $icone = null)
    {
        $this->id_categorie  = $id;
        $this->nom_categorie = $nom;
        $this->description   = $description;
        $this->icone         = $icone;
    }

    // ----- Getters -----
    public function getId()          { return $this->id_categorie; }
    public function getNom()         { return $this->nom_categorie; }
    public function getDescription() { return $this->description; }
    public function getIcone()       { return $this->icone; }

    // ----- Setters -----
    public function setNom($nom)               { $this->nom_categorie = $nom; }
    public function setDescription($description) { $this->description = $description; }
    public function setIcone($icone)           { $this->icone = $icone; }

    // ----- Méthodes de base de données -----
    // Cette semaine : lecture simple pour afficher les pages.
    public function afficherToutes()
    {
        $pdo = Config::getConnexion();
        $req = $pdo->query('SELECT * FROM categorie');
        return $req->fetchAll();
    }

    public function afficherUne($id)
    {
        $pdo = Config::getConnexion();
        $req = $pdo->prepare('SELECT * FROM categorie WHERE id_categorie = :id');
        $req->execute(['id' => $id]);
        return $req->fetch();
    }

    // TODO semaine prochaine (CRUD) :
    // public function ajouter() { ... }
    // public function modifier() { ... }
    // public function supprimer($id) { ... }
}
