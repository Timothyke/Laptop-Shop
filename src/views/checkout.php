<?php
session_start();
require_once '../config/db.php';
require_once '../models/Cart.php';
require_once '../models/Order.php';

$cart = new Cart();
$order = new Order();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$cart_items = $cart->getCartItems($user_id);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $order_id = $order->createOrder($user_id, $cart_items);
    if ($order_id) {
        $cart->clearCart($user_id);
        header("Location: order-confirmation.php?order_id=" . $order_id);
        exit();
    } else {
        $error_message = "There was an error processing your order. Please try again.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout</title>
    <link rel="stylesheet" href="../public/css/styles.css">
</head>
<body>
    <?php include 'header.php'; ?>

    <div class="checkout-container">
        <h1>Checkout</h1>
        <?php if (isset($error_message)): ?>
            <div class="error-message"><?php echo $error_message; ?></div>
        <?php endif; ?>
        <form method="POST" action="">
            <h2>Your Cart</h2>
            <ul>
                <?php foreach ($cart_items as $item): ?>
                    <li><?php echo $item['product_name']; ?> - $<?php echo $item['price']; ?></li>
                <?php endforeach; ?>
            </ul>
            <button type="submit">Place Order</button>
        </form>
    </div>

    <?php include 'footer.php'; ?>
</body>
</html>