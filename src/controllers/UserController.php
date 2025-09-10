<?php
class UserController {
    private $userModel;

    public function __construct() {
        require_once '../models/User.php';
        $this->userModel = new User();
    }

    public function register($data) {
        // Validate and register a new user
        if ($this->userModel->createUser($data)) {
            return true;
        }
        return false;
    }

    public function login($email, $password) {
        // Authenticate user
        return $this->userModel->authenticate($email, $password);
    }

    public function logout() {
        // Log out the user
        session_start();
        session_destroy();
        header("Location: /laptop-shop/public/login.html");
    }

    public function getUserProfile($userId) {
        // Retrieve user profile information
        return $this->userModel->getUserById($userId);
    }

    public function updateProfile($userId, $data) {
        // Update user profile information
        return $this->userModel->updateUser($userId, $data);
    }
}
?>