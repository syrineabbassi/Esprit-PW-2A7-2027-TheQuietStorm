<?php
/**
 * Modèle « LoginLog » : une ligne du journal des connexions.
 * Les requêtes SQL sont dans LoginLogController.
 */
class LoginLog
{
    private ?int $id_log;
    private ?int $id_user;
    private string $email_saisi;
    private ?string $ip;
    private bool $succes;
    private ?string $date_log;

    public function __construct(
        ?int $id_log = null,
        ?int $id_user = null,
        string $email_saisi = '',
        ?string $ip = null,
        bool $succes = false,
        ?string $date_log = null
    ) {
        $this->id_log      = $id_log;
        $this->id_user     = $id_user;
        $this->email_saisi = $email_saisi;
        $this->ip          = $ip;
        $this->succes      = $succes;
        $this->date_log    = $date_log;
    }

    public function getIdLog(): ?int { return $this->id_log; }
    public function setIdLog(?int $id_log): void { $this->id_log = $id_log; }

    public function getIdUser(): ?int { return $this->id_user; }
    public function setIdUser(?int $id_user): void { $this->id_user = $id_user; }

    public function getEmailSaisi(): string { return $this->email_saisi; }
    public function setEmailSaisi(string $email_saisi): void { $this->email_saisi = $email_saisi; }

    public function getIp(): ?string { return $this->ip; }
    public function setIp(?string $ip): void { $this->ip = $ip; }

    public function isSucces(): bool { return $this->succes; }
    public function setSucces(bool $succes): void { $this->succes = $succes; }

    public function getDateLog(): ?string { return $this->date_log; }
    public function setDateLog(?string $date_log): void { $this->date_log = $date_log; }
}
