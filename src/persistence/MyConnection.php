<?php

declare(strict_types=1);

namespace App\persistence;

use PDO;
use PDOException;
use App\utils\SimpleLogger;

class MyConnection
{
    private static ?MyConnection $instance = null;
    private PDO $connection;

    private string $host = 'localhost';
    private string $port = '3306';
    private string $dbName = 'mishihogar';
    private string $username = 'sayid';
    private string $password = '1234567890';

    private function __construct()
    {
        $dsn = "mysql:host={$this->host};port={$this->port};dbname={$this->dbName};charset=utf8mb4";
        try {
            $this->connection = new PDO($dsn, $this->username, $this->password, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]);
        } catch (PDOException $e) {
            SimpleLogger::error("Error de conexión a BD: " . $e->getMessage());
            die("Error crítico de conexión a la base de datos. Verifica host, usuario y contraseña en src/persistence/MyConnection.php.");
        }
    }

    public static function getInstance(): MyConnection
    {
        if (self::$instance === null) {
            self::$instance = new MyConnection();
        }
        return self::$instance;
    }

    public function getConnection(): PDO
    {
        return $this->connection;
    }

    private function __clone() {}
}
