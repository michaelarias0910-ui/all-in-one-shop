<?php
require_once '../../includes/config.php';
require_once '../../includes/database.php';
require_once '../../includes/auth.php';
require_once '../../classes/Review.php';

header('Content-Type: application/json');

$userId = requireAuth();
$data = json_decode(file_get_contents("php://input"), true);

$reviewId = intval($data['review_id'] ?? 0);

if (!$reviewId) {
    http_response_code(400);
    echo json_encode(["status" => "error", "message" => "Review ID required"]);
    exit;
}

$review = new Review($db);

if ($review->delete($reviewId, $userId)) {
    echo json_encode(["status" => "success", "message" => "Review deleted"]);
} else {
    http_response_code(403);
    echo json_encode(["status" => "error", "message" => "Not authorized or delete failed"]);
}
