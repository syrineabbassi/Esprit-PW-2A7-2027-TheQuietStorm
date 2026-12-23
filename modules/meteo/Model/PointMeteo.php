<?php
/** Données de PointMeteo ; les requêtes PDO sont dans Controller. */
class PointMeteo
{
    private string $jour;
    private int $intensite;
    private string $note;
    private int $idSentiment;

    public function __construct(
        string $jour,
        int $intensite,
        string $note,
        int $idSentiment
    ) {
        $this->jour = $jour;
        $this->intensite = $intensite;
        $this->note = $note;
        $this->idSentiment = $idSentiment;
    }

    public function getJour(): string
    {
        return $this->jour;
    }

    public function setJour(string $jour): void
    {
        $this->jour = $jour;
    }

    public function getIntensite(): int
    {
        return $this->intensite;
    }

    public function setIntensite(int $intensite): void
    {
        $this->intensite = $intensite;
    }

    public function getNote(): string
    {
        return $this->note;
    }

    public function setNote(string $note): void
    {
        $this->note = $note;
    }

    public function getIdSentiment(): int
    {
        return $this->idSentiment;
    }

    public function setIdSentiment(int $idSentiment): void
    {
        $this->idSentiment = $idSentiment;
    }
}
