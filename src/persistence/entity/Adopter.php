<?php
declare(strict_types=1);

namespace App\persistence\entity;

class Adopter
{
    public function __construct(
        private ?int $id = null,
        private string $fullName = '',
        private string $email = '',
        private string $phone = '',
        private string $address = '',
        private string $housingType = 'Casa'
    ) {}

    public function getId(): ?int { return $this->id; }
    public function getFullName(): string { return $this->fullName; }
    public function getEmail(): string { return $this->email; }
    public function getPhone(): string { return $this->phone; }
    public function getAddress(): string { return $this->address; }
    public function getHousingType(): string { return $this->housingType; }
}
