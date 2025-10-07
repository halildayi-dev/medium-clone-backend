<?php
require_once __DIR__ . '/../../config/Database.php';

class Like {
    private $conn;

    public function __construct() {
        $this->conn = Database::getInstance();
    }

    public function toggle($userId, $articleId) {
        $stmt = $this->conn->prepare("SELECT * FROM likes WHERE user_id = :user_id AND article_id = :article_id LIMIT 1");
        $stmt->execute([':user_id' => $userId, ':article_id' => $articleId]);
        $like = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($like) {
            $stmt = $this->conn->prepare("DELETE FROM likes WHERE id = :id");
            $stmt->execute([':id' => $like['id']]);
            return ['liked' => false];
        } else {
            $stmt = $this->conn->prepare("INSERT INTO likes (user_id, article_id) VALUES (:user_id, :article_id)");
            $stmt->execute([':user_id' => $userId, ':article_id' => $articleId]);
            return ['liked' => true];
        }
    }

    public function getByUser($userId) {
        $stmt = $this->conn->prepare("SELECT * FROM likes WHERE user_id = :user_id");
        $stmt->execute([':user_id' => $userId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function countByArticle($articleId) {
        $stmt = $this->conn->prepare("SELECT COUNT(*) as total FROM likes WHERE article_id = :article_id");
        $stmt->execute([':article_id' => $articleId]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['total'] ?? 0;
    }

    public function hasLiked($userId, $articleId) {
        $stmt = $this->conn->prepare("SELECT 1 FROM likes WHERE user_id = :user_id AND article_id = :article_id LIMIT 1");
        $stmt->execute([':user_id' => $userId, ':article_id' => $articleId]);
        return $stmt->fetch(PDO::FETCH_ASSOC) ? true : false;
    }
}
