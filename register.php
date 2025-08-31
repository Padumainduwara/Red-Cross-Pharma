<?php
include_once 'database.php';
include_once 'useclass.php';

$database = new Database();
$db = $database->getConnection();

$user = new User($db);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user->username = $_POST['username'];
    $user->email = $_POST['email'];
    $user->phone = $_POST['phone'];
    $user->age = $_POST['age'];
    $user->password = $_POST['password'];
    $user->role = 'customer';

    if ($user->register()) {
        echo '<script type="text/JavaScript">';  
        echo 'alert("Registration successful!")';  
        echo '</script>';  
    } else {
        echo '<script type="text/JavaScript">';  
        echo 'alert("Unable to register.")';  
        echo '</script>';  
    }
}
?>
