<?php
/**
 * Modèle « RendezVous » : une ligne de la table rendez_vous.
 * Attributs privés + constructeur + getters/setters. Aucune requête SQL ici :
 * les requêtes sont dans RendezVousController.
 */
class RendezVous
{
    private ?int $id_rdv;
    private int $id_patient;
    private ?int $id_medecin;
    private string $specialite;
    private string $motif;
    private string $date_heure;
    private ?string $deja_consulte;
    private ?string $prend_medicaments;
    private ?int $niveau_stress;
    private string $statut;
    private ?string $date_creation;
    private ?string $date_modification;

    public function __construct(
        ?int $id_rdv = null,
        int $id_patient = 0,
        ?int $id_medecin = null,
        string $specialite = '',
        string $motif = '',
        string $date_heure = '',
        ?string $deja_consulte = null,
        ?string $prend_medicaments = null,
        ?int $niveau_stress = null,
        string $statut = 'en_attente',
        ?string $date_creation = null,
        ?string $date_modification = null
    ) {
        $this->id_rdv           = $id_rdv;
        $this->id_patient       = $id_patient;
        $this->id_medecin       = $id_medecin;
        $this->specialite       = $specialite;
        $this->motif            = $motif;
        $this->date_heure       = $date_heure;
        $this->deja_consulte    = $deja_consulte;
        $this->prend_medicaments = $prend_medicaments;
        $this->niveau_stress    = $niveau_stress;
        $this->statut           = $statut;
        $this->date_creation    = $date_creation;
        $this->date_modification = $date_modification;
    }

    /** Construit un rendez-vous à partir d'un tableau (formulaire ou ligne de la base). */
    public static function fromArray(array $d): self
    {
        return new self(
            isset($d['id_rdv']) && $d['id_rdv'] !== '' ? (int)$d['id_rdv'] : null,
            (int)($d['id_patient'] ?? 0),
            isset($d['id_medecin']) && $d['id_medecin'] !== '' ? (int)$d['id_medecin'] : null,
            (string)($d['specialite'] ?? ''),
            (string)($d['motif'] ?? ''),
            (string)($d['date_heure'] ?? ''),
            ($d['deja_consulte'] ?? '') !== '' ? (string)$d['deja_consulte'] : null,
            ($d['prend_medicaments'] ?? '') !== '' ? (string)$d['prend_medicaments'] : null,
            isset($d['niveau_stress']) && $d['niveau_stress'] !== '' ? (int)$d['niveau_stress'] : null,
            (string)($d['statut'] ?? 'en_attente'),
            ($d['date_creation'] ?? '') !== '' ? (string)$d['date_creation'] : null,
            ($d['date_modification'] ?? '') !== '' ? (string)$d['date_modification'] : null
        );
    }

    public function getIdRdv(): ?int { return $this->id_rdv; }
    public function setIdRdv(?int $id_rdv): void { $this->id_rdv = $id_rdv; }

    public function getIdPatient(): int { return $this->id_patient; }
    public function setIdPatient(int $id_patient): void { $this->id_patient = $id_patient; }

    public function getIdMedecin(): ?int { return $this->id_medecin; }
    public function setIdMedecin(?int $id_medecin): void { $this->id_medecin = $id_medecin; }

    public function getSpecialite(): string { return $this->specialite; }
    public function setSpecialite(string $specialite): void { $this->specialite = $specialite; }

    public function getMotif(): string { return $this->motif; }
    public function setMotif(string $motif): void { $this->motif = $motif; }

    public function getDateHeure(): string { return $this->date_heure; }
    public function setDateHeure(string $date_heure): void { $this->date_heure = $date_heure; }

    public function getDejaConsulte(): ?string { return $this->deja_consulte; }
    public function setDejaConsulte(?string $deja_consulte): void { $this->deja_consulte = $deja_consulte; }

    public function getPrendMedicaments(): ?string { return $this->prend_medicaments; }
    public function setPrendMedicaments(?string $prend_medicaments): void { $this->prend_medicaments = $prend_medicaments; }

    public function getNiveauStress(): ?int { return $this->niveau_stress; }
    public function setNiveauStress(?int $niveau_stress): void { $this->niveau_stress = $niveau_stress; }

    public function getStatut(): string { return $this->statut; }
    public function setStatut(string $statut): void { $this->statut = $statut; }

    public function getDateCreation(): ?string { return $this->date_creation; }
    public function setDateCreation(?string $date_creation): void { $this->date_creation = $date_creation; }

    public function getDateModification(): ?string { return $this->date_modification; }
    public function setDateModification(?string $date_modification): void { $this->date_modification = $date_modification; }
}
