<?php
/**
 * 
 * 
 */

class Database
{
    private static ?Database $instance = null;
    private mysqli $conn;

    /**
     * Private constructor loads DB config and opens the MySQLi connection.
     */
    private function __construct()
    {
        require_once __DIR__ . '/../config/database.php';

        $this->conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

        if ($this->conn->connect_error) {
            throw new RuntimeException('Database connection failed: ' . $this->conn->connect_error);
        }

        $this->conn->set_charset('utf8mb4');
    }
//بحيث يعيد اتصال واحد فقط  singleton patternنستخدم ال.
    /**
     *
     *
     * @return Database
     */
    public static function getInstance(): Database
    {
        if (self::$instance === null) {
            self::$instance = new Database();
        }
        return self::$instance;
    }
// دالة الاتصال بقاعدة البيانات 
    /**
     *
     *
     * @return mysqli
     */
    public function getConnection(): mysqli
    {
        return $this->conn;
    }
}