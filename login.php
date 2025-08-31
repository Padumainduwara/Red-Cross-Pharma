<?php
session_start();
include_once 'database.php';
include_once 'useclass.php';

$database = new Database();
$db = $database->getConnection();

$user = new User($db);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user->email = $_POST['email'];
    $user->password = $_POST['password'];

   if ($user->login()) {
        $_SESSION['user_id'] = $user->id;
        $_SESSION['username'] = $user->username;
        $_SESSION['role'] = $user->role;

        if ($user->role == 'admin') {
            header("Location: adminpanel.html");
        } elseif ($user->role == 'staff') {
            header("Location: staff_dashboard.html");
        } else {
            header("Location: home.php");
        }
        exit();
    } else {
        echo '<script type="text/JavaScript">';  
        echo 'alert("Login failed. Incorrect email or password.")';  
        echo '</script>';  
    }
}
?>
