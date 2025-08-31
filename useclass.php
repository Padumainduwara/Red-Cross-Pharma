<?php
class User {
    private $conn;
    private $table_name = "users";

    public $id;
    public $username;
    public $email;
    public $phone;
    public $age;
    public $password;
    public $role;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function register() {
        $query = "INSERT INTO " . $this->table_name . " (username, email, phone, password, age, role) VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $this->conn->prepare($query);

        // sanitize
        $this->username = htmlspecialchars(strip_tags($this->username));
        $this->email = htmlspecialchars(strip_tags($this->email));
        $this->phone = htmlspecialchars(strip_tags($this->phone));
        $this->password = password_hash(htmlspecialchars(strip_tags($this->password)), PASSWORD_BCRYPT);
        $this->age = htmlspecialchars(strip_tags($this->age));
        $this->role = htmlspecialchars(strip_tags($this->role));

        // bind values
        $stmt->bind_param("ssssss", $this->username, $this->email, $this->phone, $this->password, $this->age, $this->role);

        try {
            if ($stmt->execute()) {
                return true;
            }
        } catch (mysqli_sql_exception $e) {
            if ($e->getCode() == 1062) {
                // Duplicate entry error code
                echo '<script type="text/JavaScript">';
                echo 'alert("Email already exists. Please use a different email.");';
                echo '</script>';
            } else {
                throw $e;
            }
        }
        return false;
    }

    public function login() {
        $query = "SELECT id, username, email, password, role FROM " . $this->table_name . " WHERE email = ?";
        $stmt = $this->conn->prepare($query);

        // sanitize
        $this->email = htmlspecialchars(strip_tags($this->email));

        // bind values
        $stmt->bind_param("s", $this->email);

        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $stmt->bind_result($this->id, $this->username, $this->email, $hashed_password, $this->role);
            $stmt->fetch();

            if (password_verify($this->password, $hashed_password)) {

                session_start();
                $_SESSION['user_id'] = $this->id;
                $_SESSION['username'] = $this->username;
                $_SESSION['email'] = $this->email;
                $_SESSION['role'] = $this->role;

                return true;
            }
        }
        return false;
    }
}
?>
