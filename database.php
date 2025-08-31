<?php
include_once 'config.php';

class Database {
    private $conn;

    public function getConnection() {
        $this->conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

        if ($this->conn->connect_error) {
            die("Connection failed: " . $this->conn->connect_error);
        }

        echo '<script type="text/JavaScript">';  
        echo 'alert("Connected successfully")';  
        echo '</script>';  

        return $this->conn;
    }
}

$db = new Database();
$conn = $db->getConnection();
?>
