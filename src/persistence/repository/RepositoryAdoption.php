<?php
declare(strict_types=1);

namespace App\persistence\repository;

use App\persistence\entity\Adoption;

class RepositoryAdoption extends Repository
{
    public function findAll(): array
    {
        $sql = "SELECT a.*, c.name AS cat_name, ad.full_name AS adopter_name
                FROM adoptions a
                INNER JOIN cats c ON a.cat_id = c.id
                INNER JOIN adopters ad ON a.adopter_id = ad.id
                ORDER BY a.adoption_date DESC, a.id DESC";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();
        $rows = $stmt->fetchAll();
        $adoptions = [];
        foreach ($rows as $row) {
            $adoptions[] = new Adoption(
                (int)$row['id'],
                (int)$row['cat_id'],
                (int)$row['adopter_id'],
                $row['adoption_date'],
                $row['status'],
                $row['notes'] ?? '',
                $row['cat_name'],
                $row['adopter_name']
            );
        }
        return $adoptions;
    }

    public function findById(int $id): ?Adoption
    {
        $sql = "SELECT a.*, c.name AS cat_name, ad.full_name AS adopter_name
                FROM adoptions a
                INNER JOIN cats c ON a.cat_id = c.id
                INNER JOIN adopters ad ON a.adopter_id = ad.id
                WHERE a.id = :id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        if (!$row) {
            return null;
        }
        return new Adoption(
            (int)$row['id'],
            (int)$row['cat_id'],
            (int)$row['adopter_id'],
            $row['adoption_date'],
            $row['status'],
            $row['notes'] ?? '',
            $row['cat_name'],
            $row['adopter_name']
        );
    }

    public function save(object $entity): bool
    {
        $stmt = $this->pdo->prepare(
            "INSERT INTO adoptions (cat_id, adopter_id, adoption_date, status, notes)
             VALUES (:cat_id, :adopter_id, :adoption_date, :status, :notes)"
        );
        return $stmt->execute([
            ':cat_id' => $entity->getCatId(),
            ':adopter_id' => $entity->getAdopterId(),
            ':adoption_date' => $entity->getAdoptionDate(),
            ':status' => $entity->getStatus(),
            ':notes' => $entity->getNotes(),
        ]);
    }

    public function update(object $entity): bool
    {
        $stmt = $this->pdo->prepare(
            "UPDATE adoptions
             SET cat_id = :cat_id, adopter_id = :adopter_id,
                 adoption_date = :adoption_date, status = :status, notes = :notes
             WHERE id = :id"
        );
        return $stmt->execute([
            ':cat_id' => $entity->getCatId(),
            ':adopter_id' => $entity->getAdopterId(),
            ':adoption_date' => $entity->getAdoptionDate(),
            ':status' => $entity->getStatus(),
            ':notes' => $entity->getNotes(),
            ':id' => $entity->getId(),
        ]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->pdo->prepare("DELETE FROM adoptions WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }
}
