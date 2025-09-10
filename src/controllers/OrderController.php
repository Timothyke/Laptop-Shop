<?php
class OrderController {
    private $orderModel;

    public function __construct() {
        require_once '../models/Order.php';
        $this->orderModel = new Order();
    }

    public function createOrder($userId, $cartItems) {
        // Logic to create a new order
        $orderId = $this->orderModel->createOrder($userId, $cartItems);
        return $orderId;
    }

    public function getOrderHistory($userId) {
        // Logic to retrieve order history for a user
        return $this->orderModel->getOrdersByUserId($userId);
    }

    public function getOrderDetails($orderId) {
        // Logic to retrieve details of a specific order
        return $this->orderModel->getOrderById($orderId);
    }
}
?>