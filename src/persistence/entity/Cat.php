<?php
declare(strict_types=1);

namespace App\persistence\entity;

class Cat
{
    public function __construct(
        private ?int $id = null,
        private string $name = '',
        private string $breed = '',
        private int $ageMonths = 1,
        private string $gender = 'Macho',
        private string $status = 'Disponible',
        private string $description = '',
        private ?string $photo = null
    ) {}

    public function getId(): ?int { return $this->id; }
    public function getName(): string { return $this->name; }
    public function getBreed(): string { return $this->breed; }
    public function getAgeMonths(): int { return $this->ageMonths; }
    public function getGender(): string { return $this->gender; }
    public function getStatus(): string { return $this->status; }
    public function getDescription(): string { return $this->description; }
    public function getPhoto(): ?string { return $this->photo; }

    public function getPhotoUrl(): string
    {
        if (!$this->photo) {
            return 'resources/img/default-cat.svg';
        }
        if (str_starts_with($this->photo, 'http://') || str_starts_with($this->photo, 'https://')) {
            return $this->photo;
        }
        $catsPath = __DIR__ . '/../../../public/resources/img/cats/' . $this->photo;
        if (file_exists($catsPath)) {
            return 'resources/img/cats/' . $this->photo;
        }
        $imgPath = __DIR__ . '/../../../public/resources/img/' . $this->photo;
        if (file_exists($imgPath)) {
            return 'resources/img/' . $this->photo;
        }
        return 'resources/img/default-cat.svg';
    }

    public function setId(?int $id): void { $this->id = $id; }
    public function setName(string $name): void { $this->name = $name; }
    public function setBreed(string $breed): void { $this->breed = $breed; }
    public function setAgeMonths(int $ageMonths): void { $this->ageMonths = $ageMonths; }
    public function setGender(string $gender): void { $this->gender = $gender; }
    public function setStatus(string $status): void { $this->status = $status; }
    public function setDescription(string $description): void { $this->description = $description; }
    public function setPhoto(?string $photo): void { $this->photo = $photo; }
}
