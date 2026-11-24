<?php
/**
 * model/UserModel.php
 * Représente UN utilisateur (table user).
 * Uniquement des attributs privés + getters/setters + fromArray().
 * Aucune requête SQL, aucune logique métier.
 */
class UserModel
{
    // ------------------------------------------------------------
    // ATTRIBUTES
    // ------------------------------------------------------------
    private int $id = 0;
    private string $nom = '';
    private string $prenom = '';
    private string $pseudo = '';
    private string $email = '';
    private string $motDePasse = '';
    private string $role = 'utilisateur';
    private string $statut = 'actif';
    private int $tentativesEchec = 0;
    private ?string $verrouilleJusqua = null;
    private ?string $derniereConnexion = null;
    private string $dateInscription = '';

    // ------------------------------------------------------------
    // CONSTRUCTOR
    // ------------------------------------------------------------
    public function __construct()
    {
    }

    // ------------------------------------------------------------
    // GETTERS
    // ------------------------------------------------------------
    public function getId(): int
    {
        return $this->id;
    }

    public function getNom(): string
    {
        return $this->nom;
    }

    public function getPrenom(): string
    {
        return $this->prenom;
    }

    public function getPseudo(): string
    {
        return $this->pseudo;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function getMotDePasse(): string
    {
        return $this->motDePasse;
    }

    public function getRole(): string
    {
        return $this->role;
    }

    public function getStatut(): string
    {
        return $this->statut;
    }

    public function getTentativesEchec(): int
    {
        return $this->tentativesEchec;
    }

    public function getVerrouilleJusqua(): ?string
    {
        return $this->verrouilleJusqua;
    }

    public function getDerniereConnexion(): ?string
    {
        return $this->derniereConnexion;
    }

    public function getDateInscription(): string
    {
        return $this->dateInscription;
    }

    // ------------------------------------------------------------
    // SETTERS
    // ------------------------------------------------------------
    public function setId(int $id): void
    {
        $this->id = $id;
    }

    public function setNom(string $nom): void
    {
        $this->nom = $nom;
    }

    public function setPrenom(string $prenom): void
    {
        $this->prenom = $prenom;
    }

    public function setPseudo(string $pseudo): void
    {
        $this->pseudo = $pseudo;
    }

    public function setEmail(string $email): void
    {
        $this->email = $email;
    }

    public function setMotDePasse(string $motDePasse): void
    {
        $this->motDePasse = $motDePasse;
    }

    public function setRole(string $role): void
    {
        $this->role = $role;
    }

    public function setStatut(string $statut): void
    {
        $this->statut = $statut;
    }

    public function setTentativesEchec(int $tentativesEchec): void
    {
        $this->tentativesEchec = $tentativesEchec;
    }

    public function setVerrouilleJusqua(?string $verrouilleJusqua): void
    {
        $this->verrouilleJusqua = $verrouilleJusqua;
    }

    public function setDerniereConnexion(?string $derniereConnexion): void
    {
        $this->derniereConnexion = $derniereConnexion;
    }

    public function setDateInscription(string $dateInscription): void
    {
        $this->dateInscription = $dateInscription;
    }

    // ------------------------------------------------------------
    // CONVERT ARRAY TO OBJECT
    // ------------------------------------------------------------
    public static function fromArray(array $row): self
    {
        $user = new self();
        $user->setId((int) ($row['id_user'] ?? 0));
        $user->setNom((string) ($row['nom'] ?? ''));
        $user->setPrenom((string) ($row['prenom'] ?? ''));
        $user->setPseudo((string) ($row['pseudo'] ?? ''));
        $user->setEmail((string) ($row['email'] ?? ''));
        $user->setMotDePasse((string) ($row['mot_de_passe'] ?? ''));
        $user->setRole((string) ($row['role'] ?? 'utilisateur'));
        $user->setStatut((string) ($row['statut'] ?? 'actif'));
        $user->setTentativesEchec((int) ($row['tentatives_echec'] ?? 0));
        $user->setVerrouilleJusqua($row['verrouille_jusqua'] ?? null);
        $user->setDerniereConnexion($row['derniere_connexion'] ?? null);
        $user->setDateInscription((string) ($row['date_inscription'] ?? ''));
        return $user;
    }
}
