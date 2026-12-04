<?php
declare(strict_types=1);

namespace App\persistence\repository;

use App\persistence\entity\MedicalRecord;

class RepositoryMedicalRecord extends Repository
{
    public function findAll(): array
    {
        $sql = "SELECT m.*, c.name AS cat_name
                FROM medical_records m
                INNER JOIN cats c ON m.cat_id = c.id
                ORDER BY m.visit_date DESC, m.id DESC";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();
        $rows = $stmt->fetchAll();
        $records = [];
        foreach ($rows as $row) {
            $records[] = new MedicalRecord(
                (int)$row['id'],
                (int)$row['cat_id'],
                $row['treatment_type'],
                $row['visit_date'],
                $row['veterinarian'],
                $row['notes'] ?? '',
                $row['cat_name']
            );
        }
        return $records;
    }

    public function findById(int $id): ?MedicalRecord
    {
        $sql = "SELECT m.*, c.name AS cat_name
                FROM medical_records m
                INNER JOIN cats c ON m.cat_id = c.id
                WHERE m.id = :id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        if (!$row) {
            return null;
        }
        return new MedicalRecord(
            (int)$row['id'],
            (int)$row['cat_id'],
            $row['treatment_type'],
            $row['visit_date'],
            $row['veterinarian'],
            $row['notes'] ?? '',
            $row['cat_name']
        );
    }

    public function save(object $entity): bool
    {
        $stmt = $this->pdo->prepare(
            "INSERT INTO medical_records (cat_id, treatment_type, visit_date, veterinarian, notes)
             VALUES (:cat_id, :treatment_type, :visit_date, :veterinarian, :notes)"
        );
        return $stmt->execute([
            ':cat_id' => $entity->getCatId(),
            ':treatment_type' => $entity->getTreatmentType(),
            ':visit_date' => $entity->getVisitDate(),
            ':veterinarian' => $entity->getVeterinarian(),
            ':notes' => $entity->getNotes(),
        ]);
    }

    public function update(object $entity): bool
    {
        $stmt = $this->pdo->prepare(
            "UPDATE medical_records
             SET cat_id = :cat_id, treatment_type = :treatment_type,
                 visit_date = :visit_date, veterinarian = :veterinarian, notes = :notes
             WHERE id = :id"
        );
        return $stmt->execute([
            ':cat_id' => $entity->getCatId(),
            ':treatment_type' => $entity->getTreatmentType(),
            ':visit_date' => $entity->getVisitDate(),
            ':veterinarian' => $entity->getVeterinarian(),
            ':notes' => $entity->getNotes(),
            ':id' => $entity->getId(),
        ]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->pdo->prepare("DELETE FROM medical_records WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }
}
