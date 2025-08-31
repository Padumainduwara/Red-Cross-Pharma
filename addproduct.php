<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Product</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <?php
    session_start();
    if(!isset($_SESSION['user_id'])){
        header("Location: login.php");
        exit();
    }
    ?>

    <div class="container">
        <h2>Add New Product</h2>
        <form action="upload.php" method="post" enctype="multipart/form-data">
            <label for="product_name">Product Name:</label>
            <input type="text" id="product_name" name="product_name" required>

            <label for="product_image">Product Image:</label>
            <input type="file" id="product_image" name="product_image" required>

            <label for="description">Description:</label>
            <textarea id="description" name="description" rows="4" required></textarea>

            <label for="expire_date">Expire Date:</label>
            <input type="date" id="expire_date" name="expire_date" required>

            <label for="manufacture_date">Manufacture Date:</label>
            <input type="date" id="manufacture_date" name="manufacture_date" required>

            <label for="batch_number">Batch Number:</label>
            <input type="text" id="batch_number" name="batch_number" required>

            <label for="quantity">Quantity:</label>
            <input type="number" id="quantity" name="quantity" required>

            <label for="price">Price:</label>
            <input type="double" id="price" name="price" required>

            <button type="submit">Add Product</button>
        </form>
    </div>
</body>
</html>
