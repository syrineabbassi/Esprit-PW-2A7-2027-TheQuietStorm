<?php
class Categorie
{
    private ?int $id;
    private ?string $nom;
    private ?string $description;
    private ?string $icone;

    public function __construct(?int $id, ?string $nom, ?string $description, ?string $icone = null)
    {
        $this->id = $id;
        $this->nom = $nom;
        $this->description = $description;
        $this->icone = $icone;
    }

    public function getId(): ?int { return $this->id; }
    public function setId(?int $id): void { $this->id = $id; }

    public function getNom(): ?string { return $this->nom; }
    public function setNom(?string $nom): void { $this->nom = $nom; }

    public function getDescription(): ?string { return $this->description; }
    public function setDescription(?string $description): void { $this->description = $description; }

    public function getIcone(): ?string { return $this->icone; }
    public function setIcone(?string $icone): void { $this->icone = $icone; }
}
