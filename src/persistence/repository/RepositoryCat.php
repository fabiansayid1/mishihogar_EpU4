<?php
declare(strict_types=1);

namespace App\persistence\repository;

use App\persistence\entity\Cat;

class RepositoryCat extends Repository
{
    public function findAll(): array
    {
        $stmt = $this->pdo->prepare("SELECT * FROM cats ORDER BY id DESC");
        $stmt->execute();
        $rows = $stmt->fetchAll();
        $cats = [];
        foreach ($rows as $row) {
            $cats[] = new Cat(
                (int)$row['id'],
                $row['name'],
                $row['breed'],
                (int)$row['age_months'],
                $row['gender'],
                $row['status'],
                $row['description'] ?? '',
                $row['photo'] ?? null
            );
        }
        return $cats;
    }

    public function findById(int $id): ?Cat
    {
        $stmt = $this->pdo->prepare("SELECT * FROM cats WHERE id = :id");
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        if (!$row) {
            return null;
        }
        return new Cat(
            (int)$row['id'],
            $row['name'],
            $row['breed'],
            (int)$row['age_months'],
            $row['gender'],
            $row['status'],
            $row['description'] ?? '',
            $row['photo'] ?? null
        );
    }

    public function save(object $entity): bool
    {
        $stmt = $this->pdo->prepare(
            "INSERT INTO cats (name, breed, age_months, gender, status, description, photo)
             VALUES (:name, :breed, :age_months, :gender, :status, :description, :photo)"
        );
        return $stmt->execute([
            ':name' => $entity->getName(),
            ':breed' => $entity->getBreed(),
            ':age_months' => $entity->getAgeMonths(),
            ':gender' => $entity->getGender(),
            ':status' => $entity->getStatus(),
            ':description' => $entity->getDescription(),
            ':photo' => $entity->getPhoto(),
        ]);
    }

    public function update(object $entity): bool
    {
        $stmt = $this->pdo->prepare(
            "UPDATE cats SET name = :name, breed = :breed, age_months = :age_months,
             gender = :gender, status = :status, description = :description, photo = :photo
             WHERE id = :id"
        );
        return $stmt->execute([
            ':name' => $entity->getName(),
            ':breed' => $entity->getBreed(),
            ':age_months' => $entity->getAgeMonths(),
            ':gender' => $entity->getGender(),
            ':status' => $entity->getStatus(),
            ':description' => $entity->getDescription(),
            ':photo' => $entity->getPhoto(),
            ':id' => $entity->getId(),
        ]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->pdo->prepare("DELETE FROM cats WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }
}
