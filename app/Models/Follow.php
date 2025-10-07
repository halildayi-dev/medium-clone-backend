<?php
require_once __DIR__ . '/../../config/Database.php';

class Follow {
    private $conn;

    public function __construct() {
        $this->conn = Database::getInstance();
    }

    public function follow($followerId, $followingId) {
        if ($followerId == $followingId) return false;
        if ($this->isFollowing($followerId, $followingId)) return false;

        $stmt = $this->conn->prepare("
            INSERT INTO follows (follower_id, following_id)
            VALUES (:follower_id, :following_id)
        ");
        return $stmt->execute([':follower_id' => $followerId, ':following_id' => $followingId]);
    }

    public function unfollow($followerId, $followingId) {
        $stmt = $this->conn->prepare("
            DELETE FROM follows 
            WHERE follower_id = :follower_id AND following_id = :following_id
        ");
        return $stmt->execute([':follower_id' => $followerId, ':following_id' => $followingId]);
    }

    public function isFollowing($followerId, $followingId) {
        $stmt = $this->conn->prepare("
            SELECT * FROM follows 
            WHERE follower_id = :follower_id AND following_id = :following_id
            LIMIT 1
        ");
        $stmt->execute([':follower_id' => $followerId, ':following_id' => $followingId]);
        return $stmt->fetch(PDO::FETCH_ASSOC) ? true : false;
    }

    public function getFollowers($userId) {
        $stmt = $this->conn->prepare("
            SELECT follower_id FROM follows WHERE following_id = :user_id
        ");
        $stmt->execute([':user_id' => $userId]);
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }

    public function getFollowing($userId) {
        $stmt = $this->conn->prepare("
            SELECT following_id FROM follows WHERE follower_id = :user_id
        ");
        $stmt->execute([':user_id' => $userId]);
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }
}
