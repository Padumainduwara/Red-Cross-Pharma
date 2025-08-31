<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include_once 'database.php';
include_once 'useclass.php';

$database = new Database();
$db = $database->getConnection();

$user = new User($db);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user->username = $_POST['username'];
    $user->email = $_POST['email'];
    $user->password = $_POST['password'];
    $user->role = $_POST['role'];

    if ($user->register()) {
        echo '<script type="text/javascript">';  
        echo 'alert("Registration successful!");';  
        echo 'window.location.href = "adminpanel.html";'; // Redirect to the dashboard after success
        echo '</script>';  
    } else {
        echo '<script type="text/javascript">';  
        echo 'alert("Unable to register. Email might already exist.");';  
        echo 'window.history.back();'; // Redirect back to the form in case of failure
        echo '</script>';  
    }
}
?>
