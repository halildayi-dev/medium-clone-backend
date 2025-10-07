<?php
require_once __DIR__ . '/../Models/Like.php';

class LikeController {
    private $likeModel;

    public function __construct() {
        $this->likeModel = new Like();
    }

    public function toggleLike($userId, $articleId) {
        if (empty($userId) || empty($articleId)) {
            return ['success' => false, 'message' => 'User ID and Article ID are required!'];
        }

        $result = $this->likeModel->toggle($userId, $articleId);

        return [
            'success' => true,
            'liked' => $result['liked'],
            'message' => $result['liked'] ? 'Article liked!' : 'Like removed!'
        ];
    }

    public function getUserLikes($userId) {
        if (empty($userId)) {
            return ['success' => false, 'message' => 'User ID is required!'];
        }

        $likes = $this->likeModel->getByUser($userId);
        return ['success' => true, 'likes' => $likes];
    }

    public function getArticleLikes($articleId) {
        if (empty($articleId)) {
            return ['success' => false, 'message' => 'Article ID is required!'];
        }

        $total = $this->likeModel->countByArticle($articleId);
        return ['success' => true, 'total_likes' => $total];
    }

    public function hasLiked($userId, $articleId) {
        if (empty($userId) || empty($articleId)) {
            return ['success' => false, 'message' => 'User ID and Article ID are required!'];
        }

        $liked = $this->likeModel->hasLiked($userId, $articleId);
        return ['success' => true, 'liked' => $liked];
    }
}
