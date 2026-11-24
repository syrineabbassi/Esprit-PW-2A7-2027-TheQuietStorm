<?php
/**
 * model/LoginLogModel.php
 * Représente UNE tentative de connexion (table login_log).
 * Uniquement des attributs privés + getters/setters + fromArray().
 */
class LoginLogModel
{
    // ------------------------------------------------------------
    // ATTRIBUTES
    // ------------------------------------------------------------
    private int $id = 0;
    private string $email = '';
    private string $ip = '';
    private bool $succes = false;
    private ?string $motif = null;
    private string $dateTentative = '';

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

    public function getEmail(): string
    {
        return $this->email;
    }

    public function getIp(): string
    {
        return $this->ip;
    }

    public function isSucces(): bool
    {
        return $this->succes;
    }

    public function getMotif(): ?string
    {
        return $this->motif;
    }

    public function getDateTentative(): string
    {
        return $this->dateTentative;
    }

    // ------------------------------------------------------------
    // SETTERS
    // ------------------------------------------------------------
    public function setId(int $id): void
    {
        $this->id = $id;
    }

    public function setEmail(string $email): void
    {
        $this->email = $email;
    }

    public function setIp(string $ip): void
    {
        $this->ip = $ip;
    }

    public function setSucces(bool $succes): void
    {
        $this->succes = $succes;
    }

    public function setMotif(?string $motif): void
    {
        $this->motif = $motif;
    }

    public function setDateTentative(string $dateTentative): void
    {
        $this->dateTentative = $dateTentative;
    }

    // ------------------------------------------------------------
    // CONVERT ARRAY TO OBJECT
    // ------------------------------------------------------------
    public static function fromArray(array $row): self
    {
        $log = new self();
        $log->setId((int) ($row['id_log'] ?? 0));
        $log->setEmail((string) ($row['email'] ?? ''));
        $log->setIp((string) ($row['ip'] ?? ''));
        $log->setSucces((bool) ($row['succes'] ?? false));
        $log->setMotif($row['motif'] ?? null);
        $log->setDateTentative((string) ($row['date_tentative'] ?? ''));
        return $log;
    }
}
