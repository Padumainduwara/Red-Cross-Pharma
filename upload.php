<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $productName = $_POST['product_name'];
    $description = $_POST['description'];
    $expireDate = $_POST['expire_date'];
    $manufactureDate = $_POST['manufacture_date'];
    $batchNumber = $_POST['batch_number'];
    $quantity = $_POST['quantity'];

    $targetDir = "uploads/";
    $targetFile = $targetDir . basename($_FILES["product_image"]["name"]);
    $imageFileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));

    if (move_uploaded_file($_FILES["product_image"]["tmp_name"], $targetFile)) {
        // Database connection
        $conn = new mysqli('localhost', 'root', '', 'pharmacy_db');

        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }

        $stmt = $conn->prepare("INSERT INTO products (product_name, product_image, description, expire_date, manufacture_date, batch_number, quantity) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssssi", $productName, $targetFile, $description, $expireDate, $manufactureDate, $batchNumber, $quantity);

        if ($stmt->execute()) {
            echo "New product added successfully.";
        } else {
            echo "Error: " . $stmt->error;
        }

        $stmt->close();
        $conn->close();
    } else {
        echo "Sorry, there was an error uploading your file.";
    }
} else {
    header("Location: index.php");
    exit();
}
?>
