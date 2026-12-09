<?php
/**
 * Modèle « User » : représente une ligne de la table user.
 * Aucune requête SQL ici : c'est le contrôleur (UserController) qui parle à la base.
 * Même style que le modèle Produit du projet d'exemple : attributs privés + getters/setters.
 */
class User
{
    /** Colonnes « profil » modifiables (hors mot de passe / rôle / statut) */
    public const FIELDS = ['nom', 'prenom', 'pseudo', 'email', 'telephone', 'date_naissance', 'sexe', 'specialite', 'num_ordre', 'contact_urgence'];

    private ?int $id_user;
    private string $nom;
    private string $prenom;
    private ?string $pseudo;
    private string $email;
    private string $mot_de_passe;
    private ?string $telephone;
    private ?string $date_naissance;
    private ?string $sexe;
    private ?string $photo;
    private string $role;
    private ?string $specialite;
    private ?string $num_ordre;
    private ?string $contact_urgence;
    private string $statut;
    private ?string $motif_refus;
    private int $tentatives_echec;
    private ?string $verrouille_jusqua;
    private ?string $date_inscription;
    private ?string $derniere_connexion;

    public function __construct(
        ?int $id_user = null,
        string $nom = '',
        string $prenom = '',
        string $email = '',
        string $mot_de_passe = '',
        string $role = 'utilisateur',
        string $statut = 'actif'
    ) {
        $this->id_user          = $id_user;
        $this->nom              = $nom;
        $this->prenom           = $prenom;
        $this->pseudo           = null;
        $this->email            = $email;
        $this->mot_de_passe     = $mot_de_passe;
        $this->telephone        = null;
        $this->date_naissance   = null;
        $this->sexe             = null;
        $this->photo            = null;
        $this->role             = $role;
        $this->specialite       = null;
        $this->num_ordre        = null;
        $this->contact_urgence  = null;
        $this->statut           = $statut;
        $this->motif_refus      = null;
        $this->tentatives_echec = 0;
        $this->verrouille_jusqua = null;
        $this->date_inscription = null;
        $this->derniere_connexion = null;
    }

    /** Construit un User à partir d'un tableau (formulaire ou ligne de la base). */
    public static function fromArray(array $d): self
    {
        $u = new self(
            isset($d['id_user']) && $d['id_user'] !== '' ? (int)$d['id_user'] : null,
            (string)($d['nom'] ?? ''),
            (string)($d['prenom'] ?? ''),
            (string)($d['email'] ?? ''),
            (string)($d['mot_de_passe'] ?? ''),
            (string)($d['role'] ?? 'utilisateur'),
            (string)($d['statut'] ?? 'actif')
        );
        $u->setPseudo(($d['pseudo'] ?? '') !== '' ? (string)$d['pseudo'] : null);
        $u->setTelephone(($d['telephone'] ?? '') !== '' ? (string)$d['telephone'] : null);
        $u->setDateNaissance(($d['date_naissance'] ?? '') !== '' ? (string)$d['date_naissance'] : null);
        $u->setSexe(($d['sexe'] ?? '') !== '' ? (string)$d['sexe'] : null);
        $u->setPhoto(($d['photo'] ?? '') !== '' ? (string)$d['photo'] : null);
        $u->setSpecialite(($d['specialite'] ?? '') !== '' ? (string)$d['specialite'] : null);
        $u->setNumOrdre(($d['num_ordre'] ?? '') !== '' ? (string)$d['num_ordre'] : null);
        $u->setContactUrgence(($d['contact_urgence'] ?? '') !== '' ? (string)$d['contact_urgence'] : null);
        $u->setMotifRefus(($d['motif_refus'] ?? '') !== '' ? (string)$d['motif_refus'] : null);
        $u->setTentativesEchec((int)($d['tentatives_echec'] ?? 0));
        $u->setVerrouilleJusqua(($d['verrouille_jusqua'] ?? '') !== '' ? (string)$d['verrouille_jusqua'] : null);
        $u->setDateInscription(($d['date_inscription'] ?? '') !== '' ? (string)$d['date_inscription'] : null);
        $u->setDerniereConnexion(($d['derniere_connexion'] ?? '') !== '' ? (string)$d['derniere_connexion'] : null);
        return $u;
    }

    // ------------------------- Getters / Setters -------------------------
    public function getIdUser(): ?int { return $this->id_user; }
    public function setIdUser(?int $id_user): void { $this->id_user = $id_user; }

    public function getNom(): string { return $this->nom; }
    public function setNom(string $nom): void { $this->nom = $nom; }

    public function getPrenom(): string { return $this->prenom; }
    public function setPrenom(string $prenom): void { $this->prenom = $prenom; }

    public function getPseudo(): ?string { return $this->pseudo; }
    public function setPseudo(?string $pseudo): void { $this->pseudo = $pseudo; }

    public function getEmail(): string { return $this->email; }
    public function setEmail(string $email): void { $this->email = $email; }

    public function getMotDePasse(): string { return $this->mot_de_passe; }
    public function setMotDePasse(string $mot_de_passe): void { $this->mot_de_passe = $mot_de_passe; }

    public function getTelephone(): ?string { return $this->telephone; }
    public function setTelephone(?string $telephone): void { $this->telephone = $telephone; }

    public function getDateNaissance(): ?string { return $this->date_naissance; }
    public function setDateNaissance(?string $date_naissance): void { $this->date_naissance = $date_naissance; }

    public function getSexe(): ?string { return $this->sexe; }
    public function setSexe(?string $sexe): void { $this->sexe = $sexe; }

    public function getPhoto(): ?string { return $this->photo; }
    public function setPhoto(?string $photo): void { $this->photo = $photo; }

    public function getRole(): string { return $this->role; }
    public function setRole(string $role): void { $this->role = $role; }

    public function getSpecialite(): ?string { return $this->specialite; }
    public function setSpecialite(?string $specialite): void { $this->specialite = $specialite; }

    public function getNumOrdre(): ?string { return $this->num_ordre; }
    public function setNumOrdre(?string $num_ordre): void { $this->num_ordre = $num_ordre; }

    public function getContactUrgence(): ?string { return $this->contact_urgence; }
    public function setContactUrgence(?string $contact_urgence): void { $this->contact_urgence = $contact_urgence; }

    public function getStatut(): string { return $this->statut; }
    public function setStatut(string $statut): void { $this->statut = $statut; }

    public function getMotifRefus(): ?string { return $this->motif_refus; }
    public function setMotifRefus(?string $motif_refus): void { $this->motif_refus = $motif_refus; }

    public function getTentativesEchec(): int { return $this->tentatives_echec; }
    public function setTentativesEchec(int $tentatives_echec): void { $this->tentatives_echec = $tentatives_echec; }

    public function getVerrouilleJusqua(): ?string { return $this->verrouille_jusqua; }
    public function setVerrouilleJusqua(?string $verrouille_jusqua): void { $this->verrouille_jusqua = $verrouille_jusqua; }

    public function getDateInscription(): ?string { return $this->date_inscription; }
    public function setDateInscription(?string $date_inscription): void { $this->date_inscription = $date_inscription; }

    public function getDerniereConnexion(): ?string { return $this->derniere_connexion; }
    public function setDerniereConnexion(?string $derniere_connexion): void { $this->derniere_connexion = $derniere_connexion; }
}
