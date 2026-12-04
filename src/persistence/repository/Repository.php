<?php
declare(strict_types=1);

namespace App\persistence\repository;

use PDO;
use App\persistence\MyConnection;

abstract class Repository
{
    protected PDO $pdo;

    public function __construct()
    {
        $this->pdo = MyConnection::getInstance()->getConnection();
    }

    abstract public function findAll(): array;
    abstract public function findById(int $id): ?object;
    abstract public function save(object $entity): bool;
    abstract public function update(object $entity): bool;
    abstract public function delete(int $id): bool;
}
