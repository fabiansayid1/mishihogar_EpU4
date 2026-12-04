<?php
declare(strict_types=1);

namespace App\persistence\entity;

class MedicalRecord
{
    public function __construct(
        private ?int $id = null,
        private int $catId = 0,
        private string $treatmentType = '',
        private string $visitDate = '',
        private string $veterinarian = '',
        private string $notes = '',
        private string $catName = ''
    ) {}

    public function getId(): ?int { return $this->id; }
    public function getCatId(): int { return $this->catId; }
    public function getTreatmentType(): string { return $this->treatmentType; }
    public function getVisitDate(): string { return $this->visitDate; }
    public function getVeterinarian(): string { return $this->veterinarian; }
    public function getNotes(): string { return $this->notes; }
    public function getCatName(): string { return $this->catName; }
}
