<?php
declare(strict_types=1);

namespace App\persistence\repository;

use App\persistence\entity\User;

class RepositoryUser extends Repository
{
    public function findAll(): array
    {
        $stmt = $this->pdo->prepare("SELECT id, name, email, password, role FROM users ORDER BY id DESC");
        $stmt->execute();
        $rows = $stmt->fetchAll();
        $users = [];
        foreach ($rows as $row) {
            $users[] = new User((int)$row['id'], $row['name'], $row['email'], $row['password'], $row['role']);
        }
        return $users;
    }

    public function findById(int $id): ?User
    {
        $stmt = $this->pdo->prepare("SELECT id, name, email, password, role FROM users WHERE id = :id");
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        if (!$row) {
            return null;
        }
        return new User((int)$row['id'], $row['name'], $row['email'], $row['password'], $row['role']);
    }

    public function findByEmail(string $email): ?User
    {
        $stmt = $this->pdo->prepare("SELECT id, name, email, password, role FROM users WHERE email = :email");
        $stmt->execute([':email' => $email]);
        $row = $stmt->fetch();
        if (!$row) {
            return null;
        }
        return new User((int)$row['id'], $row['name'], $row['email'], $row['password'], $row['role']);
    }

    public function save(object $entity): bool
    {
        $stmt = $this->pdo->prepare(
            "INSERT INTO users (name, email, password, role) VALUES (:name, :email, :password, :role)"
        );
        return $stmt->execute([
            ':name' => $entity->getName(),
            ':email' => $entity->getEmail(),
            ':password' => $entity->getPassword(),
            ':role' => $entity->getRole(),
        ]);
    }

    public function update(object $entity): bool
    {
        if ($entity->getPassword() !== '') {
            $stmt = $this->pdo->prepare(
                "UPDATE users SET name = :name, email = :email, password = :password, role = :role WHERE id = :id"
            );
            return $stmt->execute([
                ':name' => $entity->getName(),
                ':email' => $entity->getEmail(),
                ':password' => $entity->getPassword(),
                ':role' => $entity->getRole(),
                ':id' => $entity->getId(),
            ]);
        }

        $stmt = $this->pdo->prepare(
            "UPDATE users SET name = :name, email = :email, role = :role WHERE id = :id"
        );
        return $stmt->execute([
            ':name' => $entity->getName(),
            ':email' => $entity->getEmail(),
            ':role' => $entity->getRole(),
            ':id' => $entity->getId(),
        ]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->pdo->prepare("DELETE FROM users WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }
}
