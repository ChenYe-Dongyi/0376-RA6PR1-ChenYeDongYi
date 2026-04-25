<?php
// Native PDO SQLite Database Connection - NO EXTERNAL LIBRARIES
class Database {
    private static $instance = null;
    private $pdo;

    private function __construct() {
        try {
            $dbPath = __DIR__ . '/../../data/database.db';
            $this->pdo = new PDO('sqlite:' . $dbPath);
            $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->pdo->exec('PRAGMA foreign_keys = ON;');
            
            // Add department column if it doesn't exist (safe to run multiple times)
            try {
                $this->pdo->exec("ALTER TABLE users ADD COLUMN department TEXT DEFAULT 'General'");
            } catch(Exception $e) {
                // Column already exists - ignore error
            }
        } catch(PDOException $e) {
            die("Database connection failed: " . $e->getMessage());
        }
    }

    public static function getInstance() {
        if(self::$instance === null) {
            self::$instance = new Database();
        }
        return self::$instance;
    }

    public function getConnection() {
        return $this->pdo;
    }

    // Simple query method
    public function query($sql, $params = []) {
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt;
    }

    public function lastInsertId() {
        return $this->pdo->lastInsertId();
    }
}

// Initialize database if not exists
if(!file_exists(__DIR__ . '/../../data/database.db')) {
    $db = Database::getInstance();
    $sql = file_get_contents(__DIR__ . '/../../sql/schema.sql');
    $db->getConnection()->exec($sql);
}
?>