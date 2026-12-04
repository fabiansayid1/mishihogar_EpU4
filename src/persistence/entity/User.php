<?php
declare(strict_types=1);

namespace App\persistence\entity;

class User
{
    public function __construct(
        private ?int $id = null,
        private string $name = '',
        private string $email = '',
        private string $password = '',
        private string $role = 'voluntario'
    ) {}

    public function getId(): ?int { return $this->id; }
    public function getName(): string { return $this->name; }
    public function getEmail(): string { return $this->email; }
    public function getPassword(): string { return $this->password; }
    public function getRole(): string { return $this->role; }

    public function setId(?int $id): void { $this->id = $id; }
    public function setName(string $name): void { $this->name = $name; }
    public function setEmail(string $email): void { $this->email = $email; }
    public function setPassword(string $password): void { $this->password = $password; }
    public function setRole(string $role): void { $this->role = $role; }
}
