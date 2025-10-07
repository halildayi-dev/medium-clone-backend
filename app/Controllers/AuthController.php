<?php
require_once __DIR__ . '/../Models/User.php';

class AuthController {
    private $userModel;

    public function __construct() {
        $this->userModel = new User();
    }

    // Register new user
    public function register($username, $email, $pwd) {
      // Check if the values are empty.
      if (empty($username) || empty($email) || empty($pwd)) {
        return ['success' => false, 'message' => 'All fields are required!'];
      }

      // Check if the email is in the true format
      if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
         return ['success' => false, 'message' => 'Invalid email format!'];
      }

      // Check if email already exists
      if ($this->userModel->findByEmail($email)) {
        return ['success' => false, 'message' => 'This email is already in use!'];
      }

      // Try to create user
      $created = $this->userModel->create($username, $email, $pwd);

      if (!$created) {
        return ['success' => false, 'message' => 'Error occurred while creating account.'];
      }

      return ['success' => true, 'message' => 'Your account has been created successfully!'];
    }

    // Login user
    public function login($email, $pwd) {
      // Check if the values are empty.
      if (empty($email) || empty($pwd)) {
          return ['success' => false, 'message' => 'Email and password are required!'];
      }

      // Check if the email is in the true format
      if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
          return ['success' => false, 'message' => 'Invalid email format!'];
      }

      $user = $this->userModel->login($email, $pwd);

      if (!$user) {
          return ['success' => false, 'message' => 'Invalid email or password!'];
      }

      return [
        'success' => true,
        'message' => 'Login successful!',
        'user' => $user
      ];
    }

    // Logout user
    public function logout() {
        return ['success' => true, 'message' => 'You have been logged out.'];
    }
}
