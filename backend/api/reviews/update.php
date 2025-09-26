<?php
require_once '../../includes/config.php';
require_once '../../includes/database.php';
require_once '../../includes/auth.php';
require_once '../../includes/validation.php';
require_once '../../classes/Review.php';

header('Content-Type: application/json');

$userId = requireAuth();
$data = json_decode(file_get_contents("php://input"), true);

$reviewId = intval($data['review_id'] ?? 0);
$rating   = intval($data['rating'] ?? 0);
$comment  = sanitize($data['comment'] ?? '');

if (!$reviewId || $rating < 1 || $rating > 5) {
    http_response_code(400);
    echo json_encode(["status" => "error", "message" => "Invalid review update data"]);
    exit;
}

$review = new Review($db);

if ($review->update($reviewId, $userId, $rating, $comment)) {
    echo json_encode(["status" => "success", "message" => "Review updated"]);
} else {
    http_response_code(403);
    echo json_encode(["status" => "error", "message" => "Not authorized or update failed"]);
}
