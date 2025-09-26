<?php
require_once '../../includes/config.php';
require_once '../../includes/database.php';
require_once '../../includes/auth.php';
require_once '../../includes/validation.php';
require_once '../../classes/Review.php';

header('Content-Type: application/json');

$userId = requireAuth();
$data = json_decode(file_get_contents("php://input"), true);

$productId = intval($data['product_id'] ?? 0);
$rating    = intval($data['rating'] ?? 0);
$comment   = sanitize($data['comment'] ?? '');

if (!$productId || $rating < 1 || $rating > 5) {
    http_response_code(400);
    echo json_encode(["status" => "error", "message" => "Invalid review data"]);
    exit;
}

$review = new Review($db);

if ($review->create($userId, $productId, $rating, $comment)) {
    echo json_encode(["status" => "success", "message" => "Review submitted"]);
} else {
    http_response_code(500);
    echo json_encode(["status" => "error", "message" => "Could not save review"]);
}
