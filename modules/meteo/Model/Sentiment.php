<?php
/** Données de Sentiment ; les requêtes PDO sont dans Controller. */
class Sentiment
{
    private ?int $id;
    private string $nom;
    private string $description;
    private int $actif;

    public function __construct(
        ?int $id,
        string $nom,
        string $description,
        int $actif
    ) {
        $this->id = $id;
        $this->nom = $nom;
        $this->description = $description;
        $this->actif = $actif;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(?int $id): void
    {
        $this->id = $id;
    }

    public function getNom(): string
    {
        return $this->nom;
    }

    public function setNom(string $nom): void
    {
        $this->nom = $nom;
    }

    public function getDescription(): string
    {
        return $this->description;
    }

    public function setDescription(string $description): void
    {
        $this->description = $description;
    }

    public function getActif(): int
    {
        return $this->actif;
    }

    public function setActif(int $actif): void
    {
        $this->actif = $actif;
    }
}
