<?php
class Database {
    // Hold the class instance (Singleton Pattern)
    private static $instance = null;
    private $conn;

    // --- YOUR DATABASE SETTINGS ---
    private $host = 'localhost';
    private $db_name = 'ad_db'; // Must match the name you created in phpMyAdmin
    private $username = 'root';        // Default for XAMPP is 'root'
    private $password = '';            // Default for XAMPP is empty (leave blank)

    // Private constructor so no one else can create a new connection directly
    private function __construct() {
        try {
            $this->conn = new PDO("mysql:host=" . $this->host . ";dbname=" . $this->db_name, $this->username, $this->password);
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch(PDOException $e) {
            echo "Connection Error: " . $e->getMessage();
        }
    }

    // This is the static method that controls access to the instance
    public static function getInstance() {
        if (!self::$instance) {
            self::$instance = new Database();
        }
        return self::$instance;
    }

    // Get the actual connection
    public function getConnection() {
        return $this->conn;
    }
}
?>