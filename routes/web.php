<?php
return [
    // Auth
    'register' => [
        'POST' => function() use ($authController) {
            $input = json_decode(file_get_contents("php://input"), true);
            $username = $input['username'] ?? '';
            $email    = $input['email'] ?? '';
            $pwd      = $input['password'] ?? '';
            return $authController->register($username, $email, $pwd);
        }
    ],

    'login' => [
        'POST' => function() use ($authController) {
            $input = json_decode(file_get_contents("php://input"), true);
            $email = $input['email'] ?? '';
            $pwd   = $input['password'] ?? '';
            return $authController->login($email, $pwd);
        }
    ],


    // Articles
    'articles/create' => [
        'POST' => function() use ($articleController) {
            $input = json_decode(file_get_contents("php://input"), true);
            return $articleController->create(
                $input['user_id'] ?? 0,
                $input['title'] ?? '',
                $input['content'] ?? ''
            );
        }
    ],

    'articles/update' => [
        'POST' => function() use ($articleController) {
            $input = json_decode(file_get_contents("php://input"), true);
            return $articleController->update(
                $input['id'] ?? 0,
                $input['user_id'] ?? 0,
                $input['title'] ?? '',
                $input['content'] ?? ''
            );
        }
    ],

    'articles/delete' => [
        'POST' => function() use ($articleController) {
            $input = json_decode(file_get_contents("php://input"), true);
            return $articleController->delete(
                $input['id'] ?? 0,
                $input['user_id'] ?? 0
            );
        }
    ],

    'articles/all' => [
        'GET' => function() use ($articleController) {
            return $articleController->getAll();
        }
    ],

    'articles/user' => [
        'POST' => function() use ($articleController) {
            $input = json_decode(file_get_contents("php://input"), true);
            return $articleController->getByUser($input['user_id'] ?? 0);
        }
    ],

    'articles/find' => [
        'POST' => function() use ($articleController) {
            $input = json_decode(file_get_contents("php://input"), true);
            return $articleController->search($input['title'] ?? '');
        }
    ],

    // Comments
    'comments/create' => [
        'POST' => function() use ($commentController) {
            $input = json_decode(file_get_contents("php://input"), true);
            return $commentController->create(
                $input['user_id'] ?? 0,
                $input['article_id'] ?? 0,
                $input['content'] ?? ''
            );
        }
    ],
    'comments/update' => [
        'POST' => function() use ($commentController) {
            $input = json_decode(file_get_contents("php://input"), true);
            return $commentController->update(
                $input['id'] ?? 0,
                $input['user_id'] ?? 0,
                $input['content'] ?? ''
            );
        }
    ],
    'comments/delete' => [
        'POST' => function() use ($commentController) {
            $input = json_decode(file_get_contents("php://input"), true);
            return $commentController->delete(
                $input['id'] ?? 0,
                $input['user_id'] ?? 0
            );
        }
    ],
    'comments/article' => [
        'POST' => function() use ($commentController) {
            $input = json_decode(file_get_contents("php://input"), true);
            return $commentController->getByArticle($input['article_id'] ?? 0);
        }
    ],
    'comments/user' => [
        'POST' => function() use ($commentController) {
            $input = json_decode(file_get_contents("php://input"), true);
            return $commentController->getByUser($input['user_id'] ?? 0);
        }
    ],


    // Likes
    'likes/toggle' => [
        'POST' => function() use ($likeController) {
            $input = json_decode(file_get_contents("php://input"), true);
            $userId = $input['user_id'] ?? 0;
            $articleId = $input['article_id'] ?? 0;
            return $likeController->toggleLike($userId, $articleId);
        }
    ],

    'likes/user' => [
        'POST' => function() use ($likeController) {
            $input = json_decode(file_get_contents("php://input"), true);
            $userId = $input['user_id'] ?? 0;
            return $likeController->getUserLikes($userId);
        }
    ],

    'likes/article' => [
        'POST' => function() use ($likeController) {
            $input = json_decode(file_get_contents("php://input"), true);
            $articleId = $input['article_id'] ?? 0;
            return $likeController->getArticleLikes($articleId);
        }
    ],

    'likes/hasLiked' => [
        'POST' => function() use ($likeController) {
            $input = json_decode(file_get_contents("php://input"), true);
            $userId = $input['user_id'] ?? 0;
            $articleId = $input['article_id'] ?? 0;
            return $likeController->hasLiked($userId, $articleId);
        }
    ],

    // Follow
    'follow' => [
        'POST' => function() use ($followController) {
            $input = json_decode(file_get_contents("php://input"), true);
            $followerId = $input['follower_id'] ?? 0;
            $followingId = $input['following_id'] ?? 0;
            return $followController->follow($followerId, $followingId);
        }
    ],

    'unfollow' => [
        'POST' => function() use ($followController) {
            $input = json_decode(file_get_contents("php://input"), true);
            $followerId = $input['follower_id'] ?? 0;
            $followingId = $input['following_id'] ?? 0;
            return $followController->unfollow($followerId, $followingId);
        }
    ],

    'isFollowing' => [
        'POST' => function() use ($followController) {
            $input = json_decode(file_get_contents("php://input"), true);
            $followerId = $input['follower_id'] ?? 0;
            $followingId = $input['following_id'] ?? 0;
            return $followController->isFollowing($followerId, $followingId);
        }
    ],

    'followers' => [
        'POST' => function() use ($followController) {
            $input = json_decode(file_get_contents("php://input"), true);
            $userId = $input['user_id'] ?? 0;
            return $followController->getFollowers($userId);
        }
    ],

    'following' => [
        'POST' => function() use ($followController) {
            $input = json_decode(file_get_contents("php://input"), true);
            $userId = $input['user_id'] ?? 0;
            return $followController->getFollowing($userId);
        }
    ],

];
