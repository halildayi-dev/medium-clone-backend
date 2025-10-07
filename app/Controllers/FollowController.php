<?php
require_once __DIR__ . '/../Models/Follow.php';

class FollowController {
    private $followModel;

    public function __construct() {
        $this->followModel = new Follow();
    }

    public function follow($followerId, $followingId) {
        if (empty($followerId) || empty($followingId)) {
            return ['success' => false, 'message' => 'Both follower and following IDs are required!'];
        }

        $created = $this->followModel->follow($followerId, $followingId);
        if ($created) {
            return ['success' => true, 'message' => 'User followed successfully!'];
        }
        return ['success' => false, 'message' => 'Unable to follow user. Maybe already following or invalid IDs.'];
    }

    public function unfollow($followerId, $followingId) {
        if (empty($followerId) || empty($followingId)) {
            return ['success' => false, 'message' => 'Both follower and following IDs are required!'];
        }

        $deleted = $this->followModel->unfollow($followerId, $followingId);
        if ($deleted) {
            return ['success' => true, 'message' => 'User unfollowed successfully!'];
        }
        return ['success' => false, 'message' => 'Unable to unfollow user. Maybe not following or invalid IDs.'];
    }

    public function isFollowing($followerId, $followingId) {
        if (empty($followerId) || empty($followingId)) {
            return ['success' => false, 'message' => 'Both follower and following IDs are required!'];
        }

        $status = $this->followModel->isFollowing($followerId, $followingId);
        return ['success' => true, 'isFollowing' => $status];
    }

    public function getFollowers($userId) {
        if (empty($userId)) {
            return ['success' => false, 'message' => 'User ID is required!'];
        }

        $followers = $this->followModel->getFollowers($userId);
        return ['success' => true, 'followers' => $followers];
    }

    public function getFollowing($userId) {
        if (empty($userId)) {
            return ['success' => false, 'message' => 'User ID is required!'];
        }

        $following = $this->followModel->getFollowing($userId);
        return ['success' => true, 'following' => $following];
    }
}
