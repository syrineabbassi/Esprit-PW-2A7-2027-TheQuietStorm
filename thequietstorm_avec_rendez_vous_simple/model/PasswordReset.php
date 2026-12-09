<?php
/**
 * Modèle « PasswordReset » : une demande de réinitialisation de mot de passe.
 * On ne stocke que le hash SHA-256 du jeton, jamais le jeton en clair.
 * Les requêtes SQL sont dans PasswordResetController.
 */
class PasswordReset
{
    private ?int $id_reset;
    private int $id_user;
    private string $token_hash;
    private ?string $expire_le;
    private bool $utilise;
    private string $origine;
    private ?string $date_creation;

    public function __construct(
        ?int $id_reset = null,
        int $id_user = 0,
        string $token_hash = '',
        ?string $expire_le = null,
        bool $utilise = false,
        string $origine = 'user',
        ?string $date_creation = null
    ) {
        $this->id_reset      = $id_reset;
        $this->id_user       = $id_user;
        $this->token_hash    = $token_hash;
        $this->expire_le     = $expire_le;
        $this->utilise       = $utilise;
        $this->origine       = $origine;
        $this->date_creation = $date_creation;
    }

    public function getIdReset(): ?int { return $this->id_reset; }
    public function setIdReset(?int $id_reset): void { $this->id_reset = $id_reset; }

    public function getIdUser(): int { return $this->id_user; }
    public function setIdUser(int $id_user): void { $this->id_user = $id_user; }

    public function getTokenHash(): string { return $this->token_hash; }
    public function setTokenHash(string $token_hash): void { $this->token_hash = $token_hash; }

    public function getExpireLe(): ?string { return $this->expire_le; }
    public function setExpireLe(?string $expire_le): void { $this->expire_le = $expire_le; }

    public function isUtilise(): bool { return $this->utilise; }
    public function setUtilise(bool $utilise): void { $this->utilise = $utilise; }

    public function getOrigine(): string { return $this->origine; }
    public function setOrigine(string $origine): void { $this->origine = $origine; }

    public function getDateCreation(): ?string { return $this->date_creation; }
    public function setDateCreation(?string $date_creation): void { $this->date_creation = $date_creation; }
}
