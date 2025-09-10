# Laptop Shop E-Commerce Project

This is a simple e-commerce website project for a laptop and accessories shop. The project is built using HTML, CSS, JavaScript, PHP, and MySQL. Below are the setup instructions and an overview of the project structure.

## Project Structure

```
laptop-shop
├── public
│   ├── css
│   │   └── styles.css
│   ├── js
│   │   └── main.js
│   ├── images
│   └── index.html
│   └── product.html
│   └── cart.html
│   └── checkout.html
│   └── login.html
│   └── register.html
├── src
│   ├── config
│   │   └── db.php
│   ├── controllers
│   │   ├── ProductController.php
│   │   ├── CartController.php
│   │   ├── UserController.php
│   │   └── OrderController.php
│   ├── models
│   │   ├── Product.php
│   │   ├── User.php
│   │   ├── Cart.php
│   │   └── Order.php
│   ├── views
│   │   ├── header.php
│   │   ├── footer.php
│   │   ├── product-list.php
│   │   ├── product-detail.php
│   │   ├── cart.php
│   │   ├── checkout.php
│   │   ├── login.php
│   │   └── register.php
│   └── routes
│       └── web.php
├── sql
│   └── schema.sql
├── .htaccess
└── README.md
```

## Setup Instructions for XAMPP

1. Install XAMPP and start the Apache and MySQL services.
2. Create a new folder named "laptop-shop" in the "htdocs" directory of your XAMPP installation.
3. Copy the project files into the "laptop-shop" folder, maintaining the directory structure.
4. Open phpMyAdmin (http://localhost/phpmyadmin) and create a new database named "laptop_shop".
5. Import the "sql/schema.sql" file into the "laptop_shop" database to create the necessary tables.
6. Update the database connection settings in "src/config/db.php" with your database credentials.
7. Access the website by navigating to http://localhost/laptop-shop/public/index.html in your web browser.

## Features

- User registration and login
- Product listing and detail view
- Shopping cart functionality
- Checkout process
- Responsive design

Feel free to customize and expand upon this project as needed!# Laptop-Shop
