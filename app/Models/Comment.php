<?php 
require_once __DIR__ . '/../../config/Database.php';

class Comment {
    private $conn;

    public function __construct() {
        $this->conn = Database::getInstance();
    }

    // Create new comment
    public function create($userId, $articleId, $content) {
        $stmt = $this->conn->prepare("
            INSERT INTO comments (user_id, article_id, content)
            VALUES (:user_id, :article_id, :content)
        ");
        return $stmt->execute([
            ':user_id' => $userId,
            ':article_id' => $articleId,
            ':content' => $content
        ]);
    }

    // Update comment (only own comment)
    public function update($id, $userId, $content) {
        $stmt = $this->conn->prepare("
            UPDATE comments
            SET content = :content
            WHERE id = :id AND user_id = :user_id
        ");
        return $stmt->execute([
            ':content' => $content,
            ':id' => $id,
            ':user_id' => $userId
        ]);
    }

    // Delete comment (only own comment)
    public function delete($id, $userId) {
        $stmt = $this->conn->prepare("
            DELETE FROM comments
            WHERE id = :id AND user_id = :user_id
        ");
        return $stmt->execute([
            ':id' => $id,
            ':user_id' => $userId
        ]);
    }

    // Get comments by article
    public function getByArticle($articleId) {
        $stmt = $this->conn->prepare("
            SELECT c.*, u.username 
            FROM comments c
            JOIN users u ON c.user_id = u.id
            WHERE c.article_id = :article_id
            ORDER BY c.created_at ASC
        ");
        $stmt->execute([':article_id' => $articleId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Get comments by user
    public function getByUser($userId) {
        $stmt = $this->conn->prepare("
            SELECT * FROM comments
            WHERE user_id = :user_id
            ORDER BY created_at DESC
        ");
        $stmt->execute([':user_id' => $userId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
