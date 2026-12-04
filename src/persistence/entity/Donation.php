<?php
declare(strict_types=1);

namespace App\persistence\entity;

class Donation
{
    public function __construct(
        private ?int $id = null,
        private string $donorName = '',
        private string $donationType = 'Efectivo',
        private float $amount = 0.0,
        private string $description = '',
        private string $donationDate = ''
    ) {}

    public function getId(): ?int { return $this->id; }
    public function getDonorName(): string { return $this->donorName; }
    public function getDonationType(): string { return $this->donationType; }
    public function getAmount(): float { return $this->amount; }
    public function getDescription(): string { return $this->description; }
    public function getDonationDate(): string { return $this->donationDate; }
}
