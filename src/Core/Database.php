<?php
namespace Core;

class Database
{
    // Singleton pattern
    private static $instance = null;
    private $connection;

    private function __construct()
    {
        try {
            // Load config từ file config.php
            $configFile = __DIR__ . '/../../config/config.php';
            $config = file_exists($configFile) ? require $configFile : [];
            
            $host = $config['DB_HOST'] ?? 'localhost';
            $dbname = $config['DB_NAME'] ?? 'library_db';
            $username = $config['DB_USER'] ?? 'root';
            $password = $config['DB_PASS'] ?? '';

            $this->connection = new \PDO(
                "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
                $username,
                $password,
                [\PDO::ATTR_ERRMODE => \PDO::ERRMODE_EXCEPTION]
            );
        } catch (\PDOException $e) {
            throw new \Exception("Database connection failed: " . $e->getMessage());
        }
    }

    public static function getInstance()
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    public function getConnection()
    {
        return $this->connection;
    }
}
