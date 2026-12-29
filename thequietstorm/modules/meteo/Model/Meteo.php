<?php
/** Données de Meteo ; les requêtes PDO sont dans Controller. */
class Meteo
{
    private ?int $id;
    private string $titre;
    private string $codeMeteo;
    private string $situation;
    private string $image;
    private int $idSentiment;
    private int $actif;

    public function __construct(
        ?int $id,
        string $titre,
        string $codeMeteo,
        string $situation,
        string $image,
        int $idSentiment,
        int $actif
    ) {
        $this->id = $id;
        $this->titre = $titre;
        $this->codeMeteo = $codeMeteo;
        $this->situation = $situation;
        $this->image = $image;
        $this->idSentiment = $idSentiment;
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

    public function getTitre(): string
    {
        return $this->titre;
    }

    public function setTitre(string $titre): void
    {
        $this->titre = $titre;
    }

    public function getCodeMeteo(): string
    {
        return $this->codeMeteo;
    }

    public function setCodeMeteo(string $codeMeteo): void
    {
        $this->codeMeteo = $codeMeteo;
    }

    public function getSituation(): string
    {
        return $this->situation;
    }

    public function setSituation(string $situation): void
    {
        $this->situation = $situation;
    }

    public function getImage(): string
    {
        return $this->image;
    }

    public function setImage(string $image): void
    {
        $this->image = $image;
    }

    public function getIdSentiment(): int
    {
        return $this->idSentiment;
    }

    public function setIdSentiment(int $idSentiment): void
    {
        $this->idSentiment = $idSentiment;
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
