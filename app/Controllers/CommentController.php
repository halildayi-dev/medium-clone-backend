<?php
require_once __DIR__ . '/../Models/Comment.php';

class CommentController {
    private $commentModel;

    public function __construct() {
        $this->commentModel = new Comment();
    }

    // Create a new comment
    public function create($userId, $articleId, $content) {
        if (empty($userId) || empty($articleId) || empty($content)) {
            return ['success' => false, 'message' => 'All fields are required!'];
        }

        $created = $this->commentModel->create($userId, $articleId, $content);

        if ($created) {
            return ['success' => true, 'message' => 'Comment added successfully!'];
        }
        return ['success' => false, 'message' => 'Error while adding comment.'];
    }

    // Update a comment
    public function update($commentId, $userId, $content) {
        if (empty($commentId) || empty($userId) || empty($content)) {
            return ['success' => false, 'message' => 'All fields are required!'];
        }

        $updated = $this->commentModel->update($commentId, $userId, $content);

        if ($updated) {
            return ['success' => true, 'message' => 'Comment updated successfully!'];
        }
        return ['success' => false, 'message' => 'Error while updating comment or not authorized.'];
    }

    // Delete a comment
    public function delete($commentId, $userId) {
        if (empty($commentId) || empty($userId)) {
            return ['success' => false, 'message' => 'Comment ID and User ID are required!'];
        }

        $deleted = $this->commentModel->delete($commentId, $userId);

        if ($deleted) {
            return ['success' => true, 'message' => 'Comment deleted successfully!'];
        }
        return ['success' => false, 'message' => 'Error while deleting comment or not authorized.'];
    }

    // Get comments of a specific article
    public function getByArticle($articleId) {
        if (empty($articleId)) {
            return ['success' => false, 'message' => 'Article ID is required!'];
        }

        $comments = $this->commentModel->getByArticle($articleId);
        return ['success' => true, 'comments' => $comments];
    }

    // Get all comments by a specific user
    public function getByUser($userId) {
        if (empty($userId)) {
            return ['success' => false, 'message' => 'User ID is required!'];
        }

        $comments = $this->commentModel->getByUser($userId);
        return ['success' => true, 'comments' => $comments];
    }
}
