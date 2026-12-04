<?php
declare(strict_types=1);

namespace App\persistence\entity;

class Adoption
{
    public function __construct(
        private ?int $id = null,
        private int $catId = 0,
        private int $adopterId = 0,
        private string $adoptionDate = '',
        private string $status = 'Pendiente',
        private string $notes = '',
        private string $catName = '',
        private string $adopterName = ''
    ) {}

    public function getId(): ?int { return $this->id; }
    public function getCatId(): int { return $this->catId; }
    public function getAdopterId(): int { return $this->adopterId; }
    public function getAdoptionDate(): string { return $this->adoptionDate; }
    public function getStatus(): string { return $this->status; }
    public function getNotes(): string { return $this->notes; }
    public function getCatName(): string { return $this->catName; }
    public function getAdopterName(): string { return $this->adopterName; }
}
