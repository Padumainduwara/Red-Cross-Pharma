<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Cart</title>
    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="styles.css">
</head>

<body>
    <!-- Navigation Bar -->
    <nav class="navbar navbar-expand-lg navbar-light bg-light">
        <div class="container">
            <a href="javascript:history.back()" class="btn btn-secondary">Back</a>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="container mt-4">
        <h2 class="mb-4">Your Cart</h2>
        <div class="row">
            <!-- Repeat this col-12 div for each item in the cart -->
            <div class="col-12 mb-3">
                <div class="card">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-2">
                                <img src="images/product1.jpg" class="img-fluid" alt="Product 1">
                            </div>
                            <div class="col-md-6">
                                <h5 class="card-title">Product 1</h5>
                                <p class="card-text">Description of Product 1.</p>
                            </div>
                            <div class="col-md-2">
                                <p class="card-text">$10.00</p>
                            </div>
                            <div class="col-md-2">
                                <button class="btn btn-danger">Remove</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Repeat for all items in the cart -->
            <div class="col-12 mb-3">
                <div class="card">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-2">
                                <img src="images/product2.jpg" class="img-fluid" alt="Product 2">
                            </div>
                            <div class="col-md-6">
                                <h5 class="card-title">Product 2</h5>
                                <p class="card-text">Description of Product 2.</p>
                            </div>
                            <div class="col-md-2">
                                <p class="card-text">$20.00</p>
                            </div>
                            <div class="col-md-2">
                                <button class="btn btn-danger">Remove</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- More products as needed -->
        </div>
        <div class="row mt-4">
            <div class="col-12 text-right">
                <h4>Total: $30.00</h4>
            </div>
        </div>
        <div class="row mt-4">
            <div class="col-12 text-right">
                <button class="btn btn-success">Checkout</button>
            </div>
        </div>
    </main>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>

</html>
