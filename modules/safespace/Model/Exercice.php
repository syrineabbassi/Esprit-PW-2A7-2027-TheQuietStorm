<?php
class Exercice
{
    private ?int $id;
    private ?string $nom;
    private ?string $description;
    private ?int $duree;           // en minutes (1 à 5)
    private ?string $instructions; // une étape par ligne
    private ?string $image;
    private ?string $niveau;       // debutant, intermediaire, avance
    private ?int $idCategorie;     // clé étrangère -> categorie.id_categorie

    public function __construct(
        ?int $id,
        ?string $nom,
        ?string $description,
        ?int $duree,
        ?string $instructions,
        ?string $image,
        ?string $niveau,
        ?int $idCategorie
    ) {
        $this->id = $id;
        $this->nom = $nom;
        $this->description = $description;
        $this->duree = $duree;
        $this->instructions = $instructions;
        $this->image = $image;
        $this->niveau = $niveau;
        $this->idCategorie = $idCategorie;
    }

    public function getId(): ?int { return $this->id; }
    public function setId(?int $id): void { $this->id = $id; }

    public function getNom(): ?string { return $this->nom; }
    public function setNom(?string $nom): void { $this->nom = $nom; }

    public function getDescription(): ?string { return $this->description; }
    public function setDescription(?string $description): void { $this->description = $description; }

    public function getDuree(): ?int { return $this->duree; }
    public function setDuree(?int $duree): void { $this->duree = $duree; }

    public function getInstructions(): ?string { return $this->instructions; }
    public function setInstructions(?string $instructions): void { $this->instructions = $instructions; }

    public function getImage(): ?string { return $this->image; }
    public function setImage(?string $image): void { $this->image = $image; }

    public function getNiveau(): ?string { return $this->niveau; }
    public function setNiveau(?string $niveau): void { $this->niveau = $niveau; }

    public function getIdCategorie(): ?int { return $this->idCategorie; }
    public function setIdCategorie(?int $idCategorie): void { $this->idCategorie = $idCategorie; }
}
