<?php
declare(strict_types=1);

namespace App\persistence\repository;

use App\persistence\entity\Donation;

class RepositoryDonation extends Repository
{
    public function findAll(): array
    {
        $stmt = $this->pdo->prepare("SELECT * FROM donations ORDER BY donation_date DESC, id DESC");
        $stmt->execute();
        $rows = $stmt->fetchAll();
        $donations = [];
        foreach ($rows as $row) {
            $donations[] = new Donation(
                (int)$row['id'],
                $row['donor_name'],
                $row['donation_type'],
                (float)$row['amount'],
                $row['description'] ?? '',
                $row['donation_date']
            );
        }
        return $donations;
    }

    public function findById(int $id): ?Donation
    {
        $stmt = $this->pdo->prepare("SELECT * FROM donations WHERE id = :id");
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        if (!$row) {
            return null;
        }
        return new Donation(
            (int)$row['id'],
            $row['donor_name'],
            $row['donation_type'],
            (float)$row['amount'],
            $row['description'] ?? '',
            $row['donation_date']
        );
    }

    public function save(object $entity): bool
    {
        $stmt = $this->pdo->prepare(
            "INSERT INTO donations (donor_name, donation_type, amount, description, donation_date)
             VALUES (:donor_name, :donation_type, :amount, :description, :donation_date)"
        );
        return $stmt->execute([
            ':donor_name' => $entity->getDonorName(),
            ':donation_type' => $entity->getDonationType(),
            ':amount' => $entity->getAmount(),
            ':description' => $entity->getDescription(),
            ':donation_date' => $entity->getDonationDate(),
        ]);
    }

    public function update(object $entity): bool
    {
        $stmt = $this->pdo->prepare(
            "UPDATE donations
             SET donor_name = :donor_name, donation_type = :donation_type,
                 amount = :amount, description = :description, donation_date = :donation_date
             WHERE id = :id"
        );
        return $stmt->execute([
            ':donor_name' => $entity->getDonorName(),
            ':donation_type' => $entity->getDonationType(),
            ':amount' => $entity->getAmount(),
            ':description' => $entity->getDescription(),
            ':donation_date' => $entity->getDonationDate(),
            ':id' => $entity->getId(),
        ]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->pdo->prepare("DELETE FROM donations WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }
}
