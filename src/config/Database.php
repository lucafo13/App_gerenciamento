<?php

namespace App\config;

require __DIR__ . "/../../vendor/autoload.php";

use Dotenv\Dotenv;
use PDO;
use PDOException;

class Database
{
    private $host;
    private $db;
    private $username;
    private $password;
    private $conn;

    public function __construct()
    {
        $envPath = dirname(__DIR__, 2);

        if (!is_file($envPath . '/.env')) {
            $envPath = dirname($envPath);
        }

        $dotenv = Dotenv::createImmutable($envPath);
        $dotenv->load();
        $this->host = $_ENV["DB_HOST"];
        $this->db = $_ENV["DB_NAME"];
        $this->username = $_ENV["DB_USER"];
        $this->password = $_ENV["DB_PASS"];
    }
    public function connect()
    {
        $this->conn = null;
        try {
            $this->conn = new PDO(
                "mysql:host={$this->host};dbname={$this->db};charset=utf8mb4",
                $this->username,
                $this->password,
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
                ]
            );
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

            return $this->conn;
        } catch (PDOException $e) {
            throw $e;
        }
    }
}
