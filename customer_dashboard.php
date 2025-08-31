<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_name = $_SESSION['username'];
$user_email = $_SESSION['email'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Dashboard</title>
    <link rel="stylesheet" href="Customer_Dashboard.css">
</head>
<body>
    <div class="dashboard-container">
        <header class="header">
            <h1>Pharmacy Dashboard</h1>
            <div class="user-info">
                <span id="user-name"><?php echo htmlspecialchars($user_name); ?></span>
                <span id="user-email"><?php echo htmlspecialchars($user_email); ?></span>
            </div>
            <button class="back-btn" onclick="goBack()">Back</button>
            <button class="logout-btn" onclick="logout()">Logout</button>
        </header>
        <nav class="sidebar">
            <ul>
                <li><a href="#upload-prescription">Upload Prescription</a></li>
                <li><a href="#place-order">Place Order</a></li>
            </ul>
        </nav>
        <main class="main-content">
            <section id="upload-prescription" class="section">
                <h2>Upload Prescription</h2>
                <form>
                    <input type="file" name="prescription" accept="image/*,.pdf">
                    <button type="submit">Upload</button>
                </form>
            </section>
            <section id="place-order" class="section">
                <h2>Place Order</h2>
                <form>
                    <input type="text" name="medicine" placeholder="Enter medicine name">
                    <input type="number" name="quantity" placeholder="Enter quantity">
                    <button type="submit">Place Order</button>
                </form>
            </section>
        </main>
    </div>

    <script>
        function goBack() {
            window.history.back();
        }

        function logout() {
            // Handle logout logic here
            window.location.href = 'logout.php';
        }
    </script>
</body>
</html>
