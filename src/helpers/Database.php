<?php
/**
 * Database Helper Class
 * Handles all database connections and queries using PDO
 */

namespace App\Helpers;

use PDO;
use PDOException;

class Database {
    private $pdo;
    private $stmt;
    private $error;

    /**
     * Constructor - Establish database connection
     */
    public function __construct() {
        try {
            $dsn = 'mysql:host=' . DB_HOST . ':' . DB_PORT . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET;
            
            $this->pdo = new PDO($dsn, DB_USER, DB_PASSWORD, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_PERSISTENT => false
            ]);
        } catch (PDOException $e) {
            $this->error = $e->getMessage();
            if (APP_DEBUG) {
                die('Database Connection Error: ' . $this->error);
            } else {
                die('Database Connection Error. Please contact support.');
            }
        }
    }

    /**
     * Execute a prepared statement with bound parameters
     * 
     * @param string $sql SQL query with placeholders (?)
     * @param array $params Array of parameters to bind
     * @return PDOStatement|false The statement object or false on failure
     */
    public function query($sql, $params = []) {
        try {
            $this->stmt = $this->pdo->prepare($sql);
            if ($this->stmt->execute($params)) {
                return $this->stmt;
            }
            return false;
        } catch (PDOException $e) {
            $this->error = $e->getMessage();
            if (APP_DEBUG) {
                error_log('Database Query Error: ' . $this->error . ' | SQL: ' . $sql);
            }
            return false;
        }
    }

    /**
     * Fetch all results as array
     * 
     * @return array Results array
     */
    public function fetchAll() {
        return $this->stmt ? $this->stmt->fetchAll() : [];
    }

    /**
     * Fetch single result
     * 
     * @return array Single row as associative array
     */
    public function fetch() {
        return $this->stmt ? $this->stmt->fetch() : null;
    }

    /**
     * Get total row count from last query
     * 
     * @return int Number of affected/fetched rows
     */
    public function rowCount() {
        return $this->stmt ? $this->stmt->rowCount() : 0;
    }

    /**
     * Get last inserted ID
     * 
     * @return string Last insert ID
     */
    public function lastInsertId() {
        return $this->pdo->lastInsertId();
    }

    /**
     * Get last error message
     * 
     * @return string Error message
     */
    public function lastError() {
        return $this->error;
    }

    /**
     * Begin database transaction
     * 
     * @return bool Success status
     */
    public function beginTransaction() {
        return $this->pdo->beginTransaction();
    }

    /**
     * Commit transaction
     * 
     * @return bool Success status
     */
    public function commit() {
        return $this->pdo->commit();
    }

    /**
     * Rollback transaction
     * 
     * @return bool Success status
     */
    public function rollback() {
        return $this->pdo->rollBack();
    }

    /**
     * Close database connection
     */
    public function close() {
        $this->pdo = null;
    }
}
