<?php
class User
{
    private ?int $id;
    private ?string $nom;
    private ?string $prenom;
    private ?string $pseudo;
    private ?string $email;
    private ?string $motDePasse;
    private ?string $role;
    private ?string $statut;
    private ?int $tentativesEchec;
    private ?string $verrouilleJusqua;

    public function __construct(
        ?int $id,
        ?string $nom,
        ?string $prenom,
        ?string $pseudo,
        ?string $email,
        ?string $motDePasse,
        ?string $role = 'utilisateur',
        ?string $statut = 'actif',
        ?int $tentativesEchec = 0,
        ?string $verrouilleJusqua = null
    ) {
        $this->id = $id;
        $this->nom = $nom;
        $this->prenom = $prenom;
        $this->pseudo = $pseudo;
        $this->email = $email;
        $this->motDePasse = $motDePasse;
        $this->role = $role;
        $this->statut = $statut;
        $this->tentativesEchec = $tentativesEchec;
        $this->verrouilleJusqua = $verrouilleJusqua;
    }

    public function getId(): ?int { return $this->id; }
    public function setId(?int $id): void { $this->id = $id; }

    public function getNom(): ?string { return $this->nom; }
    public function setNom(?string $nom): void { $this->nom = $nom; }

    public function getPrenom(): ?string { return $this->prenom; }
    public function setPrenom(?string $prenom): void { $this->prenom = $prenom; }

    public function getPseudo(): ?string { return $this->pseudo; }
    public function setPseudo(?string $pseudo): void { $this->pseudo = $pseudo; }

    public function getEmail(): ?string { return $this->email; }
    public function setEmail(?string $email): void { $this->email = $email; }

    public function getMotDePasse(): ?string { return $this->motDePasse; }
    public function setMotDePasse(?string $motDePasse): void { $this->motDePasse = $motDePasse; }

    public function getRole(): ?string { return $this->role; }
    public function setRole(?string $role): void { $this->role = $role; }

    public function getStatut(): ?string { return $this->statut; }
    public function setStatut(?string $statut): void { $this->statut = $statut; }

    public function getTentativesEchec(): ?int { return $this->tentativesEchec; }
    public function setTentativesEchec(?int $tentativesEchec): void { $this->tentativesEchec = $tentativesEchec; }

    public function getVerrouilleJusqua(): ?string { return $this->verrouilleJusqua; }
    public function setVerrouilleJusqua(?string $verrouilleJusqua): void { $this->verrouilleJusqua = $verrouilleJusqua; }
}
