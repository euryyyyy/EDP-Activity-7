<?php
/**
 * Database.php
 * Public MySQL connection class for SIS Portal (Activity 4)
 */

class Database {
    // Connection settings – change these to match your environment
    public string $host     = 'localhost';
    public string $dbname   = 'student_information_system';
    public string $username = 'root';
    public string $password = '';
    public string $charset  = 'utf8mb4';

    private ?PDO $pdo = null;

    /**
     * Returns a singleton PDO connection.
     */
    public function connect(): PDO {
        if ($this->pdo === null) {
            $dsn = "mysql:host={$this->host};dbname={$this->dbname};charset={$this->charset}";
            $options = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ];
            try {
                $this->pdo = new PDO($dsn, $this->username, $this->password, $options);
            } catch (PDOException $e) {
                // Surface a friendly error so the UI can show it
                throw new RuntimeException('Database connection failed: ' . $e->getMessage());
            }
        }
        return $this->pdo;
    }

    /**
     * Convenience wrapper – prepare + execute, return PDOStatement.
     */
    public function query(string $sql, array $params = []): PDOStatement {
        $stmt = $this->connect()->prepare($sql);
        $stmt->execute($params);
        return $stmt;
    }

    /**
     * Fetch a single row.
     */
    public function fetchOne(string $sql, array $params = []): array|false {
        return $this->query($sql, $params)->fetch();
    }

    /**
     * Fetch all rows.
     */
    public function fetchAll(string $sql, array $params = []): array {
        return $this->query($sql, $params)->fetchAll();
    }

    /**
     * Return the last inserted ID.
     */
    public function lastInsertId(): string {
        return $this->connect()->lastInsertId();
    }
}
