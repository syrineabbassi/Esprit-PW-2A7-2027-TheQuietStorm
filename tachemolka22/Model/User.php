<?php
class User
{
    private ?int $id;
    private ?string $nom;
    private ?string $prenom;
    private ?string $pseudo;
    private ?string $email;
    private ?string $telephone;
    private ?string $dateNaissance;
    private ?string $sexe;
    private ?string $photo;
    private ?string $role;
    private ?string $password;

    public function __construct(?int $id, ?string $nom, ?string $prenom, ?string $pseudo, ?string $email, ?string $telephone, ?string $dateNaissance, ?string $sexe, ?string $photo, ?string $role, ?string $password = null)
    {
        $this->id = $id;
        $this->nom = $nom;
        $this->prenom = $prenom;
        $this->pseudo = $pseudo;
        $this->email = $email;
        $this->telephone = $telephone;
        $this->dateNaissance = $dateNaissance;
        $this->sexe = $sexe;
        $this->photo = $photo;
        $this->role = $role;
        $this->password = $password;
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

    public function getTelephone(): ?string { return $this->telephone; }
    public function setTelephone(?string $telephone): void { $this->telephone = $telephone; }

    public function getDateNaissance(): ?string { return $this->dateNaissance; }
    public function setDateNaissance(?string $dateNaissance): void { $this->dateNaissance = $dateNaissance; }

    public function getSexe(): ?string { return $this->sexe; }
    public function setSexe(?string $sexe): void { $this->sexe = $sexe; }

    public function getPhoto(): ?string { return $this->photo; }
    public function setPhoto(?string $photo): void { $this->photo = $photo; }

    public function getRole(): ?string { return $this->role; }
    public function setRole(?string $role): void { $this->role = $role; }

    public function getPassword(): ?string { return $this->password; }
    public function setPassword(?string $password): void { $this->password = $password; }
}
