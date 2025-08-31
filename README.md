# RED-CROSS PHARMA - Pharmacy Management System

## Description

RED-CROSS PHARMA is a comprehensive, web-based pharmacy management system developed using PHP and MySQL. This application facilitates the core operations of a pharmacy, providing a seamless experience for both customers and administrators. Customers can browse products, upload prescriptions for verification, manage their orders, and track deliveries. The system features a robust admin panel that allows for complete control over product inventory, user management, and order processing, making it a full-fledged solution for a digital pharmacy.

## Features

-   **User Authentication**: Secure sign-in and sign-up functionality for customers and administrators with role-based access control. Passwords are encrypted for enhanced security.
-   **Customer Dashboard**: A personalized dashboard for customers to manage their profile information, view order history, and track the status of their current orders.
-   **Product Catalog**: A dynamic product display where users can browse through various categories like Ayurvedic Care, Baby Care, Personal Care, Vitamins & Supplements, and Medical Devices.
-   **Prescription Upload**: Customers can easily upload their medical prescriptions, which can then be reviewed by the pharmacy staff for order processing and verification.
-   **Shopping Cart & Ordering**: A fully functional shopping cart system allowing users to add products and place orders seamlessly.
-   **Admin Panel**: A powerful administrative dashboard that provides functionalities for:
    -   **Product Management**: Add, update, and delete products from the inventory.
    -   **User Management**: View, add, edit, and delete user accounts and manage their roles (e.g., admin, customer).
-   **Order Tracking**: An integrated system for customers to track their order status from confirmation to delivery.
-   **Complaint & Feedback System**: A dedicated form for users to submit complaints or provide feedback, helping to improve service quality.

## Technologies Used

-   **Frontend**: HTML, CSS, JavaScript
-   **Backend**: PHP
-   **Database**: MySQL

## Project Structure

The project is organized into a main directory containing several subdirectories for assets and specific functionalities:

```
REDCROSS_PHARMA/
├── Add Product/        # Contains files for adding products
├── assets/
│   ├── css/            # CSS stylesheets
│   ├── images/         # Images for products, logos, icons, etc.
│   └── js/             # JavaScript files
├── uploads/            # Directory for uploaded prescription files
├── about us.html
├── addproduct.php
├── adminpanel.html
├── config.php          # Database configuration
├── customer_dashboard.php
├── database.php        # Database connection logic
├── index.html          # Main landing page
├── login.php
├── register.php
├── prescription.php
└── ... (other PHP and HTML files)
```

## Setup and Installation

To run this project on your local machine, follow these steps:

1.  **Clone the Repository**
    ```bash
    git clone [https://github.com/your-username/REDCROSS_PHARMA.git](https://github.com/your-username/REDCROSS_PHARMA.git)
    cd REDCROSS_PHARMA
    ```

2.  **Web Server**
    -   You will need a local web server environment like XAMPP, WAMP, or MAMP.
    -   Place the entire `REDCROSS_PHARMA` folder into the `htdocs` (for XAMPP) or `www` (for WAMP/MAMP) directory of your server.

3.  **Database Configuration**
    -   Open phpMyAdmin or any other MySQL client.
    -   Create a new database named `red_cross_pharma`.
    -   Import the SQL schema and data from the `sql.txt` file into the `red_cross_pharma` database. This will create the necessary tables (`users`, `products`, `prescriptions`, etc.) and populate them with some initial data.
    -   Open the `config.php` file and update the database credentials (host, username, password, and database name) to match your local server setup.
        ```php
        define('DB_HOST', 'localhost');
        define('DB_USER', 'your_username');
        define('DB_PASS', 'your_password');
        define('DB_NAME', 'red_cross_pharma');
        ```

4.  **Run the Application**
    -   Start your Apache and MySQL services from your server control panel (e.g., XAMPP Control Panel).
    -   Open your web browser and navigate to `http://localhost/REDCROSS_PHARMA/index.html` to access the application.

## Usage

-   **Customer**:
    -   Navigate to the registration page (`login.html`) to create a new account.
    -   Log in to access your personal dashboard, browse products, upload prescriptions, and place orders.
-   **Admin**:
    -   Log in with administrative credentials. You will be redirected to the admin panel (`adminpanel.html`).
    -   From the admin panel, you can manage users, add or update product listings, and view all orders and prescriptions.
