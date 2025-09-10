<?php
// product-detail.php

require_once '../config/db.php';
require_once '../models/Product.php';

$product_id = $_GET['id'] ?? null;

if ($product_id) {
    $product = new Product($db);
    $product_details = $product->getProductById($product_id);
} else {
    header("Location: product-list.php");
    exit();
}

include 'header.php';
?>

<div class="product-detail">
    <?php if ($product_details): ?>
        <h1><?php echo htmlspecialchars($product_details['name']); ?></h1>
        <img src="../images/<?php echo htmlspecialchars($product_details['image']); ?>" alt="<?php echo htmlspecialchars($product_details['name']); ?>">
        <p><?php echo htmlspecialchars($product_details['description']); ?></p>
        <p>Price: $<?php echo htmlspecialchars($product_details['price']); ?></p>
        <button>Add to Cart</button>
    <?php else: ?>
        <p>Product not found.</p>
    <?php endif; ?>
</div>

<?php include 'footer.php'; ?>