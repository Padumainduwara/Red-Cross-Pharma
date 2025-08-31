<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['id'];
    $productName = $_POST['product_name'];
    $description = $_POST['description'];
    $expireDate = $_POST['expire_date'];
    $manufactureDate = $_POST['manufacture_date'];
    $batchNumber = $_POST['batch_number'];
    $quantity = $_POST['quantity'];
    $price = $_POST['price'];

    // Database connection
    $conn = new mysqli('localhost', 'root', '', 'pharmacy_db');

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    if (!empty($_FILES["product_image"]["name"])) {
        $targetDir = "uploads/";
        $targetFile = $targetDir . basename($_FILES["product_image"]["name"]);
        move_uploaded_file($_FILES["product_image"]["tmp_name"], $targetFile);
        $stmt = $conn->prepare("UPDATE products SET product_name = ?, product_image = ?, description = ?, expire_date = ?, manufacture_date = ?, batch_number = ?, quantity = ? WHERE id = ?");
        $stmt->bind_param("ssssssii", $productName, $targetFile, $description, $expireDate, $manufactureDate, $batchNumber, $quantity,$price, $id);
    } else {
        $stmt = $conn->prepare("UPDATE products SET product_name = ?, description = ?, expire_date = ?, manufacture_date = ?, batch_number = ?, quantity = ? WHERE id = ?");
        $stmt->bind_param("sssssii", $productName, $description, $expireDate, $manufactureDate, $batchNumber, $quantity,$price, $id);
    }

    if ($stmt->execute()) {
        header("Location: products.php");
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
} else {
    header("Location: products.php");
    exit();
}
?>
