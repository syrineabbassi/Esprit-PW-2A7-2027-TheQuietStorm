<?php
/**
 * model/CategorieModel.php
 * Représente UNE catégorie du module 5 Minutes Safe Space (table categorie).
 * Uniquement des attributs privés + getters/setters + fromArray().
 */
class CategorieModel
{
    // ------------------------------------------------------------
    // ATTRIBUTES
    // ------------------------------------------------------------
    private int $id = 0;
    private string $nomCategorie = '';
    private ?string $description = null;
    private ?string $icone = null;
    private int $nbExercices = 0;      // rempli par une jointure (affichage)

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

    public function getNomCategorie(): string
    {
        return $this->nomCategorie;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function getIcone(): ?string
    {
        return $this->icone;
    }

    public function getNbExercices(): int
    {
        return $this->nbExercices;
    }

    // ------------------------------------------------------------
    // SETTERS
    // ------------------------------------------------------------
    public function setId(int $id): void
    {
        $this->id = $id;
    }

    public function setNomCategorie(string $nomCategorie): void
    {
        $this->nomCategorie = $nomCategorie;
    }

    public function setDescription(?string $description): void
    {
        $this->description = $description;
    }

    public function setIcone(?string $icone): void
    {
        $this->icone = $icone;
    }

    public function setNbExercices(int $nbExercices): void
    {
        $this->nbExercices = $nbExercices;
    }

    // ------------------------------------------------------------
    // CONVERT ARRAY TO OBJECT
    // ------------------------------------------------------------
    public static function fromArray(array $row): self
    {
        $c = new self();
        $c->setId((int) ($row['id_categorie'] ?? 0));
        $c->setNomCategorie((string) ($row['nom_categorie'] ?? ''));
        $c->setDescription($row['description'] ?? null);
        $c->setIcone($row['icone'] ?? null);
        $c->setNbExercices((int) ($row['nb_exercices'] ?? 0));
        return $c;
    }
}
