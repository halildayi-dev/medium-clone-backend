<?php
require_once __DIR__ . '/../../config/Database.php';

class User {
    private $conn;

    public function __construct() {
        $this->conn = Database::getInstance();
    }

    // This function creates a new user.
    public function create($username, $email, $pwd) {
      try {
        $hashedPwd = password_hash($pwd, PASSWORD_BCRYPT);

        $stmt = $this->conn->prepare("
            INSERT INTO users (username, email, pwd)
            VALUES (:username, :email, :pwd)
        ");

        $success = $stmt->execute([
            ':username' => $username,
            ':email' => $email,
            ':pwd' => $hashedPwd,
        ]);

        return $success;
      } catch (PDOException $e) {
          return false;
      }
    }

    // This function finds a user whose email value is equal to the given parameter.
    public function findByEmail($email) {
        $stmt = $this->conn->prepare("SELECT * FROM users WHERE email = :email LIMIT 1");
        $stmt->execute([':email' => $email]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // This function logs in user if the email and password is correct.
    public function login($email, $pwd) {
        $user = $this->findByEmail($email);

        if ($user && password_verify($pwd, $user['pwd'])) {
          return $user;
        }

        return false;
    }
}
