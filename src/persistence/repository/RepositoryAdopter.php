<?php
declare(strict_types=1);

namespace App\persistence\repository;

use App\persistence\entity\Adopter;

class RepositoryAdopter extends Repository
{
    public function findAll(): array
    {
        $stmt = $this->pdo->prepare("SELECT * FROM adopters ORDER BY id DESC");
        $stmt->execute();
        $rows = $stmt->fetchAll();
        $adopters = [];
        foreach ($rows as $row) {
            $adopters[] = new Adopter(
                (int)$row['id'],
                $row['full_name'],
                $row['email'],
                $row['phone'],
                $row['address'],
                $row['housing_type']
            );
        }
        return $adopters;
    }

    public function findById(int $id): ?Adopter
    {
        $stmt = $this->pdo->prepare("SELECT * FROM adopters WHERE id = :id");
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        if (!$row) {
            return null;
        }
        return new Adopter(
            (int)$row['id'],
            $row['full_name'],
            $row['email'],
            $row['phone'],
            $row['address'],
            $row['housing_type']
        );
    }

    public function save(object $entity): bool
    {
        $stmt = $this->pdo->prepare(
            "INSERT INTO adopters (full_name, email, phone, address, housing_type)
             VALUES (:full_name, :email, :phone, :address, :housing_type)"
        );
        return $stmt->execute([
            ':full_name' => $entity->getFullName(),
            ':email' => $entity->getEmail(),
            ':phone' => $entity->getPhone(),
            ':address' => $entity->getAddress(),
            ':housing_type' => $entity->getHousingType(),
        ]);
    }

    public function update(object $entity): bool
    {
        $stmt = $this->pdo->prepare(
            "UPDATE adopters
             SET full_name = :full_name, email = :email, phone = :phone,
                 address = :address, housing_type = :housing_type
             WHERE id = :id"
        );
        return $stmt->execute([
            ':full_name' => $entity->getFullName(),
            ':email' => $entity->getEmail(),
            ':phone' => $entity->getPhone(),
            ':address' => $entity->getAddress(),
            ':housing_type' => $entity->getHousingType(),
            ':id' => $entity->getId(),
        ]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->pdo->prepare("DELETE FROM adopters WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }
}
