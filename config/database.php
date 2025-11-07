<?php
// Database configuration
define('DB_HOST', 'localhost'); // Change for production
define('DB_USER', 'root'); // Change for production
define('DB_PASS', ''); // Change for production
define('DB_NAME', 'curalink_db');

// For Render.com deployment, use environment variables:
// define('DB_HOST', getenv('DB_HOST'));
// define('DB_USER', getenv('DB_USER'));
// define('DB_PASS', getenv('DB_PASS'));
// define('DB_NAME', getenv('DB_NAME'));

class Database {
    private $conn;
    
    public function __construct() {
        try {
            $this->conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
            
            if ($this->conn->connect_error) {
                throw new Exception("Connection failed: " . $this->conn->connect_error);
            }
            
            $this->conn->set_charset("utf8mb4");
        } catch (Exception $e) {
            die("Database connection error: " . $e->getMessage());
        }
    }
    
    public function getConnection() {
        return $this->conn;
    }
    
    public function query($sql) {
        return $this->conn->query($sql);
    }
    
    public function prepare($sql) {
        return $this->conn->prepare($sql);
    }
    
    public function escape($value) {
        return $this->conn->real_escape_string($value);
    }
    
    public function close() {
        if ($this->conn) {
            $this->conn->close();
        }
    }
}
?>