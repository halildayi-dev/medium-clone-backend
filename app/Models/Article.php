<?php
require_once __DIR__ . '/../../config/Database.php';

class Article
{
  private $conn;

  public function __construct()
  {
    $this->conn = Database::getInstance();
  }

  // Create a new article
  public function create($userId, $title, $slug, $content) {
    $stmt = $this->conn->prepare("
      INSERT INTO articles (user_id, title, slug, content)
      VALUES (:user_id, :title, :slug, :content)
    ;");

    $success = $stmt->execute([
      ':user_id' => $userId,
      ':title'   => $title,
      ':slug'    => $slug,
      ':content' => $content
    ]);

    if (!$success) {
      return ['success' => false, 'message' => 'Error occurred while creating article.'];
    }

    return ['success' => true, 'message' => 'Article created successfully!'];
  }

  // Update an article
  public function update($id, $userId, $title, $content)
  {
    // Only author can update
    $stmt = $this->conn->prepare("
            UPDATE articles
            SET title = :title, content = :content
            WHERE id = :id AND user_id = :user_id
        ");

    $success = $stmt->execute([
      ':id'      => $id,
      ':user_id' => $userId,
      ':title'   => $title,
      ':content' => $content
    ]);

    return $success;
  }

  // Delete an article
  public function delete($id, $userId)
  {
    $stmt = $this->conn->prepare("
            DELETE FROM articles WHERE id = :id AND user_id = :user_id
        ");

    return $stmt->execute([
      ':id' => $id,
      ':user_id' => $userId
    ]);
  }

  // Get all articles
  public function getAll()
  {
    $stmt = $this->conn->query("SELECT * FROM articles ORDER BY created_at DESC");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
  }

  // Get articles by specific user
  public function getByUser($userId)
  {
    $stmt = $this->conn->prepare("
            SELECT * FROM articles WHERE user_id = :user_id ORDER BY created_at DESC
        ");
    $stmt->execute([':user_id' => $userId]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
  }

  // Search articles by title keyword
public function searchByTitle($title) {
    $stmt = $this->conn->prepare("
        SELECT * FROM articles 
        WHERE title LIKE :title 
        ORDER BY created_at DESC
    ");
    $stmt->execute([':title' => "%$title%"]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

}
