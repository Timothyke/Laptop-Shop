<?php
// web.php

require_once '../controllers/ProductController.php';
require_once '../controllers/CartController.php';
require_once '../controllers/UserController.php';
require_once '../controllers/OrderController.php';

$router = new Router();

// Home route
$router->get('/', function() {
    require '../views/product-list.php';
});

// Product detail route
$router->get('/product/{id}', function($id) {
    $productController = new ProductController();
    $product = $productController->getProductById($id);
    require '../views/product-detail.php';
});

// Cart route
$router->get('/cart', function() {
    $cartController = new CartController();
    $cartItems = $cartController->getCartItems();
    require '../views/cart.php';
});

// Checkout route
$router->get('/checkout', function() {
    require '../views/checkout.php';
});

// Login route
$router->get('/login', function() {
    require '../views/login.php';
});

// Register route
$router->get('/register', function() {
    require '../views/register.php';
});

// Handle form submissions and other actions
$router->post('/cart/add', function() {
    $cartController = new CartController();
    $cartController->addToCart($_POST['product_id']);
});

// More routes can be added here...

$router->run();
?>