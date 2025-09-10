<?php
require_once '../config/db.php';
require_once '../models/Product.php';

$productModel = new Product($db);
$products = $productModel->getAllProducts();

include 'header.php';
?>

<div class="container">
    <h1>Product List</h1>
    <div class="product-list">
        <?php foreach ($products as $product): ?>
            <div class="product-item">
                <img src="../public/images/<?php echo $product['image']; ?>" alt="<?php echo $product['name']; ?>">
                <h2><?php echo $product['name']; ?></h2>
                <p><?php echo $product['description']; ?></p>
                <p>Price: $<?php echo $product['price']; ?></p>
                <a href="product-detail.php?id=<?php echo $product['id']; ?>" class="btn">View Details</a>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<?php include 'footer.php'; ?>