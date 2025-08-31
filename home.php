<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RED-CROSS PHARMA</title>
    <link rel="shortcut icon" href="./assets/images/logo/logo.png" type="image/x-icon">
    <link rel="stylesheet" href="./assets/css/style-prefix.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

</head>

<body>


    <header>

        <div class="header-top">

            <div class="container">

                <ul class="header-social-container">

                    <li>
                        <a href="#" class="social-link">
                            <ion-icon name="logo-facebook"></ion-icon>
                        </a>
                    </li>

                    <li>
                        <a href="#" class="social-link">
                            <ion-icon name="logo-twitter"></ion-icon>
                        </a>
                    </li>

                    <li>
                        <a href="#" class="social-link">
                            <ion-icon name="logo-instagram"></ion-icon>
                        </a>
                    </li>

                    <li>
                        <a href="#" class="social-link">
                            <ion-icon name="logo-linkedin"></ion-icon>
                        </a>
                    </li>

                    <li>
                    <div id="userDashboardLink">
                            <a href="customer_dashboard.php">Customer Dashboard</a>
                        </div>
                    </li>

                </ul>

<script>
                    // Check session status on page load
                    fetch('/session.php')
                        .then(response => response.json())
                        .then(data => {
                            if (data.loggedIn) {
                                document.getElementById('userDashboardLink').style.display = 'inline';
                            } else {
                                window.location.href = '/login.html'; // Redirect to login if not logged in
                            }
                        })
                        .catch(error => console.error('Error checking session:', error));
                </script>

            

                
            </div>
        </div>

        <div class="header-main">
            <div class="container">
                <a href="#" class="header-logo">
                    <img src="./assets/images/logo/logo.png" alt="Anon's logo" width="240" height="72">
                </a>

                <div class="header-search-container">
                    <input type="search" name="search" class="search-field" placeholder="Enter your product name...">
                    <button class="search-btn">
                        <ion-icon name="search-outline"></ion-icon>
                    </button>
                </div>

                <div class="header-user-actions">
                    <a href="./login.html">
                        <button class="action-btn">
                            <ion-icon name="person-outline"></ion-icon>
                        </button>
                    </a>

                    <a href="https://example.com/wishlist">
                        <button class="action-btn">
                            <ion-icon name="heart-outline"></ion-icon>
                            <span class="count">0</span>
                        </button>
                    </a>

                    <a href="https://example.com/cart.html">
                        <button class="action-btn">
                            <ion-icon name="bag-handle-outline"></ion-icon>
                            <span class="count">0</span>
                        </button>
                    </a>
                </div>
            </div>
        </div>


        <nav class="desktop-navigation-menu">

            <div class="container">

                <ul class="desktop-menu-category-list">

                    <li class="menu-category">
                        <a href="home.php" class="menu-title">Home</a>
                    </li>

                    <li class="menu-category">
                        <a href="#" class="menu-title">Categories</a>

                        <div class="dropdown-panel">

                            <ul class="dropdown-panel-list">

                                <li class="menu-title">
                                    <a href="ayurvedic.php">Ayurvedic Care</a>
                                </li>

                                <li class="panel-list-item">
                                    <a href="#">Link Samahan</a>
                                </li>

                                <li class="panel-list-item">
                                    <a href="#">Ortho Shield</a>
                                </li>

                                <li class="panel-list-item">
                                    <a href="#">Siddhalepa Spray</a>
                                </li>

                                <li class="panel-list-item">
                                    <a href="#">Shakthi</a>
                                </li>

                                <li class="panel-list-item">
                                    <a href="#">Green Tea</a>
                                </li>

                            </ul>

                            <ul class="dropdown-panel-list">

                                <li class="menu-title">
                                    <a href="Beautycare.php">Cosmetics</a>
                                </li>

                                <li class="panel-list-item">
                                    <a href="#">Nuturee 400</a>
                                </li>

                                <li class="panel-list-item">
                                    <a href="#">Skin White</a>
                                </li>

                                <li class="panel-list-item">
                                    <a href="#">Eve Fairness</a>
                                </li>

                                <li class="panel-list-item">
                                    <a href="#">Clear Fairness</a>
                                </li>

                                <li class="panel-list-item">
                                    <a href="#">Meglow Creams</a>
                                </li>

                            </ul>

                            <ul class="dropdown-panel-list">

                                <li class="menu-title">
                                    <a href="personalcare.php">Personal Care</a>
                                </li>

                                <li class="panel-list-item">
                                    <a href="#">Multivitamins</a>
                                </li>

                                <li class="panel-list-item">
                                    <a href="#">Fish Oil 100MG</a>
                                </li>

                                <li class="panel-list-item">
                                    <a href="#">Skin Treatments
                                    </a>
                                </li>

                                <li class="panel-list-item">
                                    <a href="#">Test Kits</a>
                                </li>

                                <li class="panel-list-item">
                                    <a href="#">Shampoo & Conditioner</a>
                                </li>

                            </ul>

                            <ul class="dropdown-panel-list">

                                <li class="menu-title">
                                    <a href="vitamins.php">VITAMINS & SUPLEMENTS</a>
                                </li>

                                <li class="panel-list-item">
                                    <a href="#">Energy Drinks</a>
                                </li>

                                <li class="panel-list-item">
                                    <a href="#">Bodybuilding Supplements</a>
                                </li>

                                <li class="panel-list-item">
                                    <a href="#">Nutritional Supplements</a>
                                </li>

                                <li class="panel-list-item">
                                    <a href="#">Mouse</a>
                                </li>

                                <li class="panel-list-item">
                                    <a href="#">Microphone</a>
                                </li>
                            </ul>

                        </div>
                    </li>

                    <li class="menu-category">
                        <a href="Beautycare.php" class="menu-title">Beauty Care</a>

                        <ul class="dropdown-list">

                            <li class="dropdown-item">
                                <a href="#">Skin Care</a>
                            </li>

                            <li class="dropdown-item">
                                <a href="#">Hair Care</a>
                            </li>

                            <li class="dropdown-item">
                                <a href="#">Beauty Suplements</a>
                            </li>

                        </ul>
                    </li>

                    <li class="menu-category">
                        <a href="babycare.php" class="menu-title">Baby Care</a>

                        <ul class="dropdown-list">

                            <li class="dropdown-item">
                                <a href="#">Baby Accessories</a>
                            </li>

                            <li class="dropdown-item">
                                <a href="#">Baby Cream</a>
                            </li>

                            <li class="dropdown-item">
                                <a href="#">Baby Food</a>
                            </li>

                            <li class="dropdown-item">
                                <a href="#">Baby Gift packs</a>
                            </li>

                        </ul>
                    </li>

                    <li class="menu-category">
                        <a href="vitamins.php" class="menu-title">Vitamins & Suplements</a>

                        <ul class="dropdown-list">

                            <li class="dropdown-item">
                                <a href="#">Energy Drinks</a>
                            </li>

                            <li class="dropdown-item">
                                <a href="#">Bodybuilding Supplements</a>
                            </li>

                            <li class="dropdown-item">
                                <a href="#">Nutritional Supplements</a>
                            </li>
                        </ul>
                    </li>

                    <li class="menu-category">
                        <a href="devices.php" class="menu-title">Devices</a>

                        <ul class="dropdown-list">

                            <li class="dropdown-item">
                                <a href="#">Accessories</a>
                            </li>

                            <li class="dropdown-item">
                                <a href="#">Dispensers</a>
                            </li>

                            <li class="dropdown-item">
                                <a href="#">Monitors & Diagnostics</a>
                            </li>
                        </ul>
                    </li>

                    

                    <li class="menu-category">
                        <a href="delivery.html" class="menu-title">ORDER TRACKING</a>
                    </li>

                </ul>

            </div>

        </nav>
    </header>


    <main>

        <div class="banner">

            <div class="container">

                <div class="slider-container has-scrollbar">

                    <div class="slider-item">

                        <img src="./assets/images/banner-1.jpg" alt="women's latest fashion sale" class="banner-img">

                        <div class="banner-content">

                            <p class="banner-subtitle">Trending...</p>

                            <h2 class="banner-title">Online Order</h2>

                            <p class="banner-text">
                                Order Your Medications Without Having to <b>Wait!</b>
                            </p>

                            <a href="prescription.html" class="banner-btn"> Send Prescription</a>

                        </div>

                    </div>

                    <div class="slider-item">

                        <img src="./assets/images/banner-3.jpg" alt="modern sunglasses" class="banner-img">

                        <div class="banner-content">

                            <p class="banner-subtitle">Track Now</p>

                            <h2 class="banner-title">Ordering Made Easy!.</h2>

                            <p class="banner-text">

                            </p>

                            <a href="#" class="banner-btn">Order Tracking</a>

                        </div>

                    </div>

                </div>

            </div>

        </div>

        <div class="product-container">

            <div class="container">


                <div class="product-box">

                  

                

                    <div class="product-main">

                        <h2 class="title">New Products</h2>

                        <div class="product-grid">

                            <div class="showcase">

                                <div class="showcase-banner">

                                    <img src="./assets/images/products/jacket-3.jpg" alt="Mens Winter Leathers Jackets" width="300" class="product-img default">
                                    <img src="./assets/images/products/jacket-3.jpg" alt="Mens Winter Leathers Jackets" width="300" class="product-img hover">

                                    <p class="showcase-badge">15%</p>

                                    <div class="showcase-actions">

                                        <button class="btn-action">
                      <ion-icon name="heart-outline"></ion-icon>
                    </button>

                                        <button class="btn-action">
                      <ion-icon name="eye-outline"></ion-icon>
                    </button>

                                        <button class="btn-action">
                      <ion-icon name="repeat-outline"></ion-icon>
                    </button>

                                        <button class="btn-action">
                      <ion-icon name="bag-add-outline"></ion-icon>
                    </button>

                                    </div>

                                </div>

                                <div class="showcase-content">

                                    <a href="#" class="showcase-category">Ayurvedic Care</a>

                                    <a href="#">
                                        <h3 class="showcase-title">Swabha Ceylon Shampoo</h3>
                                    </a>

                                    <div class="showcase-rating">
                                        <ion-icon name="star"></ion-icon>
                                        <ion-icon name="star"></ion-icon>
                                        <ion-icon name="star"></ion-icon>
                                        <ion-icon name="star-outline"></ion-icon>
                                        <ion-icon name="star-outline"></ion-icon>
                                    </div>

                                    <div class="price-box">
                                        <p class="price">LKR 248</p>
                                        <del>LKR 300</del>
                                    </div>

                                </div>

                            </div>

                            <div class="showcase">

                                <div class="showcase-banner">
                                    <img src="./assets/images/products/shirt-1.jpg" alt="Pure Garment Dyed Cotton Shirt" class="product-img default" width="300">
                                    <img src="./assets/images/products/shirt-2.jpg" alt="Pure Garment Dyed Cotton Shirt" class="product-img hover" width="300">

                                    <p class="showcase-badge angle black">sale</p>

                                    <div class="showcase-actions">
                                        <button class="btn-action">
                      <ion-icon name="heart-outline"></ion-icon>
                    </button>

                                        <button class="btn-action">
                      <ion-icon name="eye-outline"></ion-icon>
                    </button>

                                        <button class="btn-action">
                      <ion-icon name="repeat-outline"></ion-icon>
                    </button>

                                        <button class="btn-action">
                      <ion-icon name="bag-add-outline"></ion-icon>
                    </button>
                                    </div>
                                </div>

                                <div class="showcase-content">
                                    <a href="#" class="showcase-category">shirt</a>

                                    <h3>
                                        <a href="#" class="showcase-title">Pure Garment Dyed Cotton Shirt</a>
                                    </h3>

                                    <div class="showcase-rating">
                                        <ion-icon name="star"></ion-icon>
                                        <ion-icon name="star"></ion-icon>
                                        <ion-icon name="star"></ion-icon>
                                        <ion-icon name="star-outline"></ion-icon>
                                        <ion-icon name="star-outline"></ion-icon>
                                    </div>

                                    <div class="price-box">
                                        <p class="price">$45.00</p>
                                        <del>$56.00</del>
                                    </div>

                                </div>

                            </div>

                            <div class="showcase">

                                <div class="showcase-banner">
                                    <img src="./assets/images/products/jacket-5.jpg" alt="MEN Yarn Fleece Full-Zip Jacket" class="product-img default" width="300">
                                    <img src="./assets/images/products/jacket-6.jpg" alt="MEN Yarn Fleece Full-Zip Jacket" class="product-img hover" width="300">

                                    <div class="showcase-actions">
                                        <button class="btn-action">
                      <ion-icon name="heart-outline"></ion-icon>
                    </button>

                                        <button class="btn-action">
                      <ion-icon name="eye-outline"></ion-icon>
                    </button>

                                        <button class="btn-action">
                      <ion-icon name="repeat-outline"></ion-icon>
                    </button>

                                        <button class="btn-action">
                      <ion-icon name="bag-add-outline"></ion-icon>
                    </button>
                                    </div>
                                </div>

                                <div class="showcase-content">
                                    <a href="#" class="showcase-category">Jacket</a>

                                    <h3>
                                        <a href="#" class="showcase-title">MEN Yarn Fleece Full-Zip Jacket</a>
                                    </h3>

                                    <div class="showcase-rating">
                                        <ion-icon name="star"></ion-icon>
                                        <ion-icon name="star"></ion-icon>
                                        <ion-icon name="star"></ion-icon>
                                        <ion-icon name="star-outline"></ion-icon>
                                        <ion-icon name="star-outline"></ion-icon>
                                    </div>

                                    <div class="price-box">
                                        <p class="price">$58.00</p>
                                        <del>$65.00</del>
                                    </div>

                                </div>

                            </div>

                            <div class="showcase">

                                <div class="showcase-banner">
                                    <img src="./assets/images/products/clothes-3.jpg" alt="Black Floral Wrap Midi Skirt" class="product-img default" width="300">
                                    <img src="./assets/images/products/clothes-4.jpg" alt="Black Floral Wrap Midi Skirt" class="product-img hover" width="300">

                                    <p class="showcase-badge angle pink">new</p>

                                    <div class="showcase-actions">
                                        <button class="btn-action">
                      <ion-icon name="heart-outline"></ion-icon>
                    </button>

                                        <button class="btn-action">
                      <ion-icon name="eye-outline"></ion-icon>
                    </button>

                                        <button class="btn-action">
                      <ion-icon name="repeat-outline"></ion-icon>
                    </button>

                                        <button class="btn-action">
                      <ion-icon name="bag-add-outline"></ion-icon>
                    </button>
                                    </div>
                                </div>

                                <div class="showcase-content">
                                    <a href="#" class="showcase-category">skirt</a>

                                    <h3>
                                        <a href="#" class="showcase-title">Black Floral Wrap Midi Skirt</a>
                                    </h3>

                                    <div class="showcase-rating">
                                        <ion-icon name="star"></ion-icon>
                                        <ion-icon name="star"></ion-icon>
                                        <ion-icon name="star"></ion-icon>
                                        <ion-icon name="star"></ion-icon>
                                        <ion-icon name="star"></ion-icon>
                                    </div>

                                    <div class="price-box">
                                        <p class="price">$25.00</p>
                                        <del>$35.00</del>
                                    </div>

                                </div>

                            </div>

                            <div class="showcase">

                                <div class="showcase-banner">
                                    <img src="./assets/images/products/shoe-2.jpg" alt="Casual Men's Brown shoes" class="product-img default" width="300">
                                    <img src="./assets/images/products/shoe-2_1.jpg" alt="Casual Men's Brown shoes" class="product-img hover" width="300">

                                    <div class="showcase-actions">
                                        <button class="btn-action">
                      <ion-icon name="heart-outline"></ion-icon>
                    </button>

                                        <button class="btn-action">
                      <ion-icon name="eye-outline"></ion-icon>
                    </button>

                                        <button class="btn-action">
                      <ion-icon name="repeat-outline"></ion-icon>
                    </button>

                                        <button class="btn-action">
                      <ion-icon name="bag-add-outline"></ion-icon>
                    </button>
                                    </div>
                                </div>

                                <div class="showcase-content">
                                    <a href="#" class="showcase-category">casual</a>

                                    <h3>
                                        <a href="#" class="showcase-title">Casual Men's Brown shoes</a>
                                    </h3>

                                    <div class="showcase-rating">
                                        <ion-icon name="star"></ion-icon>
                                        <ion-icon name="star"></ion-icon>
                                        <ion-icon name="star"></ion-icon>
                                        <ion-icon name="star"></ion-icon>
                                        <ion-icon name="star"></ion-icon>
                                    </div>

                                    <div class="price-box">
                                        <p class="price">$99.00</p>
                                        <del>$105.00</del>
                                    </div>

                                </div>

                            </div>

                            <div class="showcase">

                                <div class="showcase-banner">
                                    <img src="./assets/images/products/watch-3.jpg" alt="Pocket Watch Leather Pouch" class="product-img default" width="300">
                                    <img src="./assets/images/products/watch-4.jpg" alt="Pocket Watch Leather Pouch" class="product-img hover" width="300">

                                    <p class="showcase-badge angle black">sale</p>

                                    <div class="showcase-actions">
                                        <button class="btn-action">
                      <ion-icon name="heart-outline"></ion-icon>
                    </button>

                                        <button class="btn-action">
                      <ion-icon name="eye-outline"></ion-icon>
                    </button>

                                        <button class="btn-action">
                      <ion-icon name="repeat-outline"></ion-icon>
                    </button>

                                        <button class="btn-action">
                      <ion-icon name="bag-add-outline"></ion-icon>
                    </button>
                                    </div>
                                </div>

                                <div class="showcase-content">
                                    <a href="#" class="showcase-category">watches</a>

                                    <h3>
                                        <a href="#" class="showcase-title">Pocket Watch Leather Pouch</a>
                                    </h3>

                                    <div class="showcase-rating">
                                        <ion-icon name="star"></ion-icon>
                                        <ion-icon name="star"></ion-icon>
                                        <ion-icon name="star"></ion-icon>
                                        <ion-icon name="star-outline"></ion-icon>
                                        <ion-icon name="star-outline"></ion-icon>
                                    </div>

                                    <div class="price-box">
                                        <p class="price">$150.00</p>
                                        <del>$170.00</del>
                                    </div>

                                </div>

                            </div>

                            <div class="showcase">

                                <div class="showcase-banner">
                                    <img src="./assets/images/products/watch-1.jpg" alt="Smart watche Vital Plus" class="product-img default" width="300">
                                    <img src="./assets/images/products/watch-2.jpg" alt="Smart watche Vital Plus" class="product-img hover" width="300">

                                    <div class="showcase-actions">
                                        <button class="btn-action">
                      <ion-icon name="heart-outline"></ion-icon>
                    </button>

                                        <button class="btn-action">
                      <ion-icon name="eye-outline"></ion-icon>
                    </button>

                                        <button class="btn-action">
                      <ion-icon name="repeat-outline"></ion-icon>
                    </button>

                                        <button class="btn-action">
                      <ion-icon name="bag-add-outline"></ion-icon>
                    </button>
                                    </div>
                                </div>

                                <div class="showcase-content">
                                    <a href="#" class="showcase-category">watches</a>


                                    <h3>
                                        <a href="#" class="showcase-title">Smart watche Vital Plus</a>
                                    </h3>

                                    <div class="showcase-rating">
                                        <ion-icon name="star"></ion-icon>
                                        <ion-icon name="star"></ion-icon>
                                        <ion-icon name="star"></ion-icon>
                                        <ion-icon name="star"></ion-icon>
                                        <ion-icon name="star-outline"></ion-icon>
                                    </div>

                                    <div class="price-box">
                                        <p class="price">$100.00</p>
                                        <del>$120.00</del>
                                    </div>

                                </div>

                            </div>

                            <div class="showcase">

                                <div class="showcase-banner">
                                    <img src="./assets/images/products/party-wear-1.jpg" alt="Womens Party Wear Shoes" class="product-img default" width="300">
                                    <img src="./assets/images/products/party-wear-2.jpg" alt="Womens Party Wear Shoes" class="product-img hover" width="300">

                                    <p class="showcase-badge angle black">sale</p>

                                    <div class="showcase-actions">
                                        <button class="btn-action">
                      <ion-icon name="heart-outline"></ion-icon>
                    </button>

                                        <button class="btn-action">
                      <ion-icon name="eye-outline"></ion-icon>
                    </button>

                                        <button class="btn-action">
                      <ion-icon name="repeat-outline"></ion-icon>
                    </button>

                                        <button class="btn-action">
                      <ion-icon name="bag-add-outline"></ion-icon>
                    </button>
                                    </div>
                                </div>

                                <div class="showcase-content">
                                    <a href="#" class="showcase-category">party wear</a>

                                    <h3>
                                        <a href="#" class="showcase-title">Womens Party Wear Shoes</a>
                                    </h3>

                                    <div class="showcase-rating">
                                        <ion-icon name="star"></ion-icon>
                                        <ion-icon name="star"></ion-icon>
                                        <ion-icon name="star"></ion-icon>
                                        <ion-icon name="star-outline"></ion-icon>
                                        <ion-icon name="star-outline"></ion-icon>
                                    </div>

                                    <div class="price-box">
                                        <p class="price">$25.00</p>
                                        <del>$30.00</del>
                                    </div>

                                </div>

                            </div>

                            <div class="showcase">

                                <div class="showcase-banner">
                                    <img src="./assets/images/products/jacket-1.jpg" alt="Mens Winter Leathers Jackets" class="product-img default" width="300">
                                    <img src="./assets/images/products/jacket-2.jpg" alt="Mens Winter Leathers Jackets" class="product-img hover" width="300">

                                    <div class="showcase-actions">
                                        <button class="btn-action">
                      <ion-icon name="heart-outline"></ion-icon>
                    </button>

                                        <button class="btn-action">
                      <ion-icon name="eye-outline"></ion-icon>
                    </button>

                                        <button class="btn-action">
                      <ion-icon name="repeat-outline"></ion-icon>
                    </button>

                                        <button class="btn-action">
                      <ion-icon name="bag-add-outline"></ion-icon>
                    </button>
                                    </div>
                                </div>

                                <div class="showcase-content">
                                    <a href="#" class="showcase-category">jacket</a>

                                    <h3>
                                        <a href="#" class="showcase-title">Mens Winter Leathers Jackets</a>
                                    </h3>

                                    <div class="showcase-rating">
                                        <ion-icon name="star"></ion-icon>
                                        <ion-icon name="star"></ion-icon>
                                        <ion-icon name="star"></ion-icon>
                                        <ion-icon name="star"></ion-icon>
                                        <ion-icon name="star-outline"></ion-icon>
                                    </div>

                                    <div class="price-box">
                                        <p class="price">$32.00</p>
                                        <del>$45.00</del>
                                    </div>

                                </div>

                            </div>

                            <div class="showcase">

                                <div class="showcase-banner">
                                    <img src="./assets/images/products/sports-2.jpg" alt="Trekking & Running Shoes - black" class="product-img default" width="300">
                                    <img src="./assets/images/products/sports-4.jpg" alt="Trekking & Running Shoes - black" class="product-img hover" width="300">

                                    <p class="showcase-badge angle black">sale</p>

                                    <div class="showcase-actions">
                                        <button class="btn-action">
                      <ion-icon name="heart-outline"></ion-icon>
                    </button>

                                        <button class="btn-action">
                      <ion-icon name="eye-outline"></ion-icon>
                    </button>

                                        <button class="btn-action">
                      <ion-icon name="repeat-outline"></ion-icon>
                    </button>

                                        <button class="btn-action">
                      <ion-icon name="bag-add-outline"></ion-icon>
                    </button>
                                    </div>
                                </div>

                                <div class="showcase-content">
                                    <a href="#" class="showcase-category">sports</a>

                                    <h3>
                                        <a href="#" class="showcase-title">Trekking & Running Shoes - black</a>
                                    </h3>

                                    <div class="showcase-rating">
                                        <ion-icon name="star"></ion-icon>
                                        <ion-icon name="star"></ion-icon>
                                        <ion-icon name="star"></ion-icon>
                                        <ion-icon name="star-outline"></ion-icon>
                                        <ion-icon name="star-outline"></ion-icon>
                                    </div>

                                    <div class="price-box">
                                        <p class="price">$58.00</p>
                                        <del>$64.00</del>
                                    </div>

                                </div>

                            </div>

                            <div class="showcase">

                                <div class="showcase-banner">
                                    <img src="./assets/images/products/shoe-1.jpg" alt="Men's Leather Formal Wear shoes" class="product-img default" width="300">
                                    <img src="./assets/images/products/shoe-1_1.jpg" alt="Men's Leather Formal Wear shoes" class="product-img hover" width="300">

                                    <div class="showcase-actions">
                                        <button class="btn-action">
                      <ion-icon name="heart-outline"></ion-icon>
                    </button>

                                        <button class="btn-action">
                      <ion-icon name="eye-outline"></ion-icon>
                    </button>

                                        <button class="btn-action">
                      <ion-icon name="repeat-outline"></ion-icon>
                    </button>

                                        <button class="btn-action">
                      <ion-icon name="bag-add-outline"></ion-icon>
                    </button>
                                    </div>
                                </div>

                                <div class="showcase-content">
                                    <a href="#" class="showcase-category">formal</a>

                                    <h3>
                                        <a href="#" class="showcase-title">Men's Leather Formal Wear shoes</a>
                                    </h3>

                                    <div class="showcase-rating">
                                        <ion-icon name="star"></ion-icon>
                                        <ion-icon name="star"></ion-icon>
                                        <ion-icon name="star"></ion-icon>
                                        <ion-icon name="star"></ion-icon>
                                        <ion-icon name="star-outline"></ion-icon>
                                    </div>

                                    <div class="price-box">
                                        <p class="price">$50.00</p>
                                        <del>$65.00</del>
                                    </div>

                                </div>

                            </div>

                            <div class="showcase">

                                <div class="showcase-banner">
                                    <img src="./assets/images/products/shorts-1.jpg" alt="Better Basics French Terry Sweatshorts" class="product-img default" width="300">
                                    <img src="./assets/images/products/shorts-2.jpg" alt="Better Basics French Terry Sweatshorts" class="product-img hover" width="300">

                                    <p class="showcase-badge angle black">sale</p>

                                    <div class="showcase-actions">
                                        <button class="btn-action">
                      <ion-icon name="heart-outline"></ion-icon>
                    </button>

                                        <button class="btn-action">
                      <ion-icon name="eye-outline"></ion-icon>
                    </button>

                                        <button class="btn-action">
                      <ion-icon name="repeat-outline"></ion-icon>
                    </button>

                                        <button class="btn-action">
                      <ion-icon name="bag-add-outline"></ion-icon>
                    </button>
                                    </div>
                                </div>

                                <div class="showcase-content">
                                    <a href="#" class="showcase-category">shorts</a>

                                    <h3>
                                        <a href="#" class="showcase-title">Better Basics French Terry Sweatshorts</a>
                                    </h3>

                                    <div class="showcase-rating">
                                        <ion-icon name="star"></ion-icon>
                                        <ion-icon name="star"></ion-icon>
                                        <ion-icon name="star"></ion-icon>
                                        <ion-icon name="star-outline"></ion-icon>
                                        <ion-icon name="star-outline"></ion-icon>
                                    </div>

                                    <div class="price-box">
                                        <p class="price">$78.00</p>
                                        <del>$85.00</del>
                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>





        <!--
      - TESTIMONIALS, CTA & SERVICE
    -->

        <div>

            <div class="container">

                <div class="testimonials-box">

                    <!--
            - TESTIMONIALS
          -->

                    <div class="testimonial">

                        <h2 class="title">testimonial</h2>

                        <div class="testimonial-card">

                            <img src="./assets/images/testimonial-1.jpg" alt="alan doe" class="testimonial-banner" width="80" height="80">

                            <p class="testimonial-name">Alan Doe</p>

                            <p class="testimonial-title">CEO & Founder Invision</p>

                            <img src="./assets/images/icons/quotes.svg" alt="quotation" class="quotation-img" width="26">

                            <p class="testimonial-desc">
                                They have been extremely helpful in organizing my mother’s medication for me. If you need a requisition filled in a hurry they never let you down. They are also very courteous and friendly and serve you with a smile.
                            </p>

                        </div>

                    </div>



                    <!--
            - CTA
          -->

                    <div class="cta-container">

                        <img src="./assets/images/cta-banner.jpg" alt="summer collection" class="cta-banner">

                        <a href="#" class="cta-content">

                            <p class="discount">25% Discount</p>

                            <button class="cta-btn">Shop now</button>

                        </a>

                    </div>



                    <!--
            - SERVICE
          -->

                    <div class="service">

                        <h2 class="title">Our Services</h2>

                        <div class="service-container">

                            <a href="#" class="service-item">

                                <div class="service-icon">
                                    <ion-icon name="boat-outline"></ion-icon>
                                </div>

                                <div class="service-content">

                                    <h3 class="service-title">Worldwide Delivery</h3>
                                    <p class="service-desc">For Order Over $100</p>

                                </div>

                            </a>

                            <a href="#" class="service-item">

                                <div class="service-icon">
                                    <ion-icon name="rocket-outline"></ion-icon>
                                </div>

                                <div class="service-content">

                                    <h3 class="service-title">Next Day delivery</h3>
                                    <p class="service-desc">UK Orders Only</p>

                                </div>

                            </a>

                            <a href="#" class="service-item">

                                <div class="service-icon">
                                    <ion-icon name="call-outline"></ion-icon>
                                </div>

                                <div class="service-content">

                                    <h3 class="service-title">Best Online Support</h3>
                                    <p class="service-desc">Hours: 8AM - 11PM</p>

                                </div>

                            </a>

                            <a href="#" class="service-item">

                                <div class="service-icon">
                                    <ion-icon name="arrow-undo-outline"></ion-icon>
                                </div>

                                <div class="service-content">

                                    <h3 class="service-title">Return Policy</h3>
                                    <p class="service-desc">Easy & Free Return</p>

                                </div>

                            </a>

                            <a href="#" class="service-item">

                                <div class="service-icon">
                                    <ion-icon name="ticket-outline"></ion-icon>
                                </div>

                                <div class="service-content">

                                    <h3 class="service-title">30% money back</h3>
                                    <p class="service-desc">For Order Over $100</p>

                                </div>

                            </a>

                        </div>

                    </div>

                </div>

            </div>

        </div>





        <!--
      - BLOG
    -->

        

    </main>


    <footer>

        <div class="footer-nav">

            <div class="container">

                <ul class="footer-nav-list">

                    <li class="footer-nav-item">
                        <h2 class="nav-title">Popular Categories</h2>
                    </li>

                    <li class="footer-nav-item">
                        <a href="#" class="footer-nav-link">Fashion</a>
                    </li>

                    <li class="footer-nav-item">
                        <a href="#" class="footer-nav-link">Electronic</a>
                    </li>

                    <li class="footer-nav-item">
                        <a href="#" class="footer-nav-link">Cosmetic</a>
                    </li>

                    <li class="footer-nav-item">
                        <a href="#" class="footer-nav-link">Health</a>
                    </li>

                    <li class="footer-nav-item">
                        <a href="#" class="footer-nav-link">Watches</a>
                    </li>

                </ul>

                <ul class="footer-nav-list">

                    <li class="footer-nav-item">
                        <h2 class="nav-title">Products</h2>
                    </li>

                    <li class="footer-nav-item">
                        <a href="#" class="footer-nav-link">Prices drop</a>
                    </li>

                    <li class="footer-nav-item">
                        <a href="#" class="footer-nav-link">New products</a>
                    </li>

                    <li class="footer-nav-item">
                        <a href="#" class="footer-nav-link">Best sales</a>
                    </li>

                    <li class="footer-nav-item">
                        <a href="#" class="footer-nav-link">Contact us</a>
                    </li>

                    <li class="footer-nav-item">
                        <a href="#" class="footer-nav-link">Sitemap</a>
                    </li>

                </ul>

                <ul class="footer-nav-list">

                    <li class="footer-nav-item">
                        <h2 class="nav-title">Our Company</h2>
                    </li>

                    <li class="footer-nav-item">
                        <a href="#" class="footer-nav-link">Delivery</a>
                    </li>

                    <li class="footer-nav-item">
                        <a href="#" class="footer-nav-link">Legal Notice</a>
                    </li>

                    <li class="footer-nav-item">
                        <a href="#" class="footer-nav-link">Terms and conditions</a>
                    </li>

                    <li class="footer-nav-item">
                        <a href="#" class="footer-nav-link">About us</a>
                    </li>

                    <li class="footer-nav-item">
                        <a href="#" class="footer-nav-link">Secure payment</a>
                    </li>

                </ul>

                <ul class="footer-nav-list">

                    <li class="footer-nav-item">
                        <h2 class="nav-title">Services</h2>
                    </li>

                    <li class="footer-nav-item">
                        <a href="#" class="footer-nav-link">Prices drop</a>
                    </li>

                    <li class="footer-nav-item">
                        <a href="#" class="footer-nav-link">New products</a>
                    </li>

                    <li class="footer-nav-item">
                        <a href="#" class="footer-nav-link">Best sales</a>
                    </li>

                    <li class="footer-nav-item">
                        <a href="#" class="footer-nav-link">Contact us</a>
                    </li>

                    <li class="footer-nav-item">
                        <a href="#" class="footer-nav-link">Sitemap</a>
                    </li>

                </ul>

                <ul class="footer-nav-list">

                    <li class="footer-nav-item">
                        <h2 class="nav-title">Contact</h2>
                    </li>

                    <li class="footer-nav-item flex">
                        <div class="icon-box">
                            <ion-icon name="location-outline"></ion-icon>
                        </div>

                        <address class="content">
              419 State 414 Rte
              Beaver Dams, New York(NY), 14812, USA
            </address>
                    </li>

                    <li class="footer-nav-item flex">
                        <div class="icon-box">
                            <ion-icon name="call-outline"></ion-icon>
                        </div>

                        <a href="tel:+607936-8058" class="footer-nav-link">(607) 936-8058</a>
                    </li>

                    <li class="footer-nav-item flex">
                        <div class="icon-box">
                            <ion-icon name="mail-outline"></ion-icon>
                        </div>

                        <a href="mailto:example@gmail.com" class="footer-nav-link">example@gmail.com</a>
                    </li>

                </ul>

                <ul class="footer-nav-list">

                    <li class="footer-nav-item">
                        <h2 class="nav-title">Follow Us</h2>
                    </li>

                    <li>
                        <ul class="social-link">

                            <li class="footer-nav-item">
                                <a href="#" class="footer-nav-link">
                                    <ion-icon name="logo-facebook"></ion-icon>
                                </a>
                            </li>

                            <li class="footer-nav-item">
                                <a href="#" class="footer-nav-link">
                                    <ion-icon name="logo-twitter"></ion-icon>
                                </a>
                            </li>

                            <li class="footer-nav-item">
                                <a href="#" class="footer-nav-link">
                                    <ion-icon name="logo-linkedin"></ion-icon>
                                </a>
                            </li>

                            <li class="footer-nav-item">
                                <a href="#" class="footer-nav-link">
                                    <ion-icon name="logo-instagram"></ion-icon>
                                </a>
                            </li>

                        </ul>
                    </li>

                </ul>

            </div>

        </div>

        <div class="footer-bottom">

            <div class="container">

                <img src="./assets/images/payment.png" alt="payment method" class="payment-img">

                <p class="copyright">
                    Copyright &copy; <a href="#">Anon</a> all rights reserved.
                </p>

            </div>

        </div>

    </footer>






    <!--
    - custom js link
  -->
    <script src="./assets/js/script.js"></script>

    <!--
    - ionicon link
  -->
    <script type="module" src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.js"></script>

</body>

</html>