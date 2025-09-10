<?php
class CartController {
    private $cartModel;

    public function __construct() {
        require_once '../models/Cart.php';
        $this->cartModel = new Cart();
    }

    public function addToCart($productId, $quantity) {
        $this->cartModel->addItem($productId, $quantity);
        header('Location: ../public/cart.html');
    }

    public function removeFromCart($productId) {
        $this->cartModel->removeItem($productId);
        header('Location: ../public/cart.html');
    }

    public function viewCart() {
        $cartItems = $this->cartModel->getItems();
        include '../views/cart.php';
    }

    public function updateCart($productId, $quantity) {
        $this->cartModel->updateItem($productId, $quantity);
        header('Location: ../public/cart.html');
    }
}
?>