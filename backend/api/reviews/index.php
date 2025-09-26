<?php
require_once '../../includes/config.php';
require_once '../../includes/database.php';
require_once '../../classes/Review.php';

header('Content-Type: application/json');

$productId = intval($_GET['product_id'] ?? 0);

if (!$productId) {
    http_response_code(400);
    echo json_encode(["status" => "error", "message" => "Product ID required"]);
    exit;
}

$review = new Review($db);
$reviews = $review->getByProduct($productId);

echo json_encode([
    "status" => "success",
    "data" => $reviews
]);
