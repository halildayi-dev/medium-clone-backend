<?php
require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../app/Controllers/AuthController.php';
require_once __DIR__ . '/../app/Controllers/ArticleController.php';
require_once __DIR__ . '/../app/Controllers/CommentController.php';
require_once __DIR__ . '/../app/Controllers/LikeController.php';
require_once __DIR__ . '/../app/Controllers/FollowController.php';

header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, GET, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");


$method = $_SERVER['REQUEST_METHOD'];
$path   = $_GET['action'] ?? null;


$authController    = new AuthController();
$articleController = new ArticleController();
$commentController = new CommentController();
$likeController = new LikeController();
$followController = new FollowController();


$routes = require __DIR__ . '/../routes/web.php';

if (isset($routes[$path][$method])) {
    $callback = $routes[$path][$method];
    echo json_encode($callback());
} else {
    echo json_encode(['success' => false, 'message' => 'Endpoint not found or method not allowed']);
}
