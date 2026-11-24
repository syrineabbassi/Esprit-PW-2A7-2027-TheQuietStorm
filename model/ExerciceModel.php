<?php
/**
 * model/ExerciceModel.php
 * Représente UN exercice du module 5 Minutes Safe Space (table exercice).
 * Uniquement des attributs privés + getters/setters + fromArray().
 */
class ExerciceModel
{
    // Libellés des niveaux (valeurs de la colonne ENUM niveau)
    public const NIVEAUX = [
        'debutant'      => 'Débutant',
        'intermediaire' => 'Intermédiaire',
        'avance'        => 'Avancé',
    ];

    // ------------------------------------------------------------
    // ATTRIBUTES
    // ------------------------------------------------------------
    private int $id = 0;
    private string $nomExercice = '';
    private string $description = '';
    private int $duree = 0;
    private string $instructions = '';
    private ?string $image = null;
    private string $niveau = 'debutant';
    private int $idCategorie = 0;
    private string $nomCategorie = '';   // rempli par la jointure avec categorie
    private ?string $icone = null;       // rempli par la jointure avec categorie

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

    public function getNomExercice(): string
    {
        return $this->nomExercice;
    }

    public function getDescription(): string
    {
        return $this->description;
    }

    public function getDuree(): int
    {
        return $this->duree;
    }

    public function getInstructions(): string
    {
        return $this->instructions;
    }

    public function getImage(): ?string
    {
        return $this->image;
    }

    public function getNiveau(): string
    {
        return $this->niveau;
    }

    public function getIdCategorie(): int
    {
        return $this->idCategorie;
    }

    public function getNomCategorie(): string
    {
        return $this->nomCategorie;
    }

    public function getIcone(): ?string
    {
        return $this->icone;
    }

    // ------------------------------------------------------------
    // SETTERS
    // ------------------------------------------------------------
    public function setId(int $id): void
    {
        $this->id = $id;
    }

    public function setNomExercice(string $nomExercice): void
    {
        $this->nomExercice = $nomExercice;
    }

    public function setDescription(string $description): void
    {
        $this->description = $description;
    }

    public function setDuree(int $duree): void
    {
        $this->duree = $duree;
    }

    public function setInstructions(string $instructions): void
    {
        $this->instructions = $instructions;
    }

    public function setImage(?string $image): void
    {
        $this->image = $image;
    }

    public function setNiveau(string $niveau): void
    {
        $this->niveau = $niveau;
    }

    public function setIdCategorie(int $idCategorie): void
    {
        $this->idCategorie = $idCategorie;
    }

    public function setNomCategorie(string $nomCategorie): void
    {
        $this->nomCategorie = $nomCategorie;
    }

    public function setIcone(?string $icone): void
    {
        $this->icone = $icone;
    }

    // ------------------------------------------------------------
    // CONVERT ARRAY TO OBJECT
    // ------------------------------------------------------------
    public static function fromArray(array $row): self
    {
        $e = new self();
        $e->setId((int) ($row['id_exercice'] ?? 0));
        $e->setNomExercice((string) ($row['nom_exercice'] ?? ''));
        $e->setDescription((string) ($row['description'] ?? ''));
        $e->setDuree((int) ($row['duree'] ?? 0));
        $e->setInstructions((string) ($row['instructions'] ?? ''));
        $e->setImage($row['image'] ?? null);
        $e->setNiveau((string) ($row['niveau'] ?? 'debutant'));
        $e->setIdCategorie((int) ($row['id_categorie'] ?? 0));
        $e->setNomCategorie((string) ($row['nom_categorie'] ?? ''));
        $e->setIcone($row['icone'] ?? null);
        return $e;
    }
}
