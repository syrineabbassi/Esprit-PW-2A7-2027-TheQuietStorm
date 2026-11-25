<?php
class LoginLog
{
    private ?int $id;
    private ?string $email;
    private ?string $ip;
    private ?bool $succes;
    private ?string $motif;

    public function __construct(?int $id, ?string $email, ?string $ip, ?bool $succes, ?string $motif = null)
    {
        $this->id = $id;
        $this->email = $email;
        $this->ip = $ip;
        $this->succes = $succes;
        $this->motif = $motif;
    }

    public function getId(): ?int { return $this->id; }
    public function setId(?int $id): void { $this->id = $id; }

    public function getEmail(): ?string { return $this->email; }
    public function setEmail(?string $email): void { $this->email = $email; }

    public function getIp(): ?string { return $this->ip; }
    public function setIp(?string $ip): void { $this->ip = $ip; }

    public function getSucces(): ?bool { return $this->succes; }
    public function setSucces(?bool $succes): void { $this->succes = $succes; }

    public function getMotif(): ?string { return $this->motif; }
    public function setMotif(?string $motif): void { $this->motif = $motif; }
}
