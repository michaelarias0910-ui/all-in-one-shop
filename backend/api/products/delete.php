<?php
require_once '../../includes/config.php';
require_once '../../includes/database.php';
require_once '../../includes/auth.php';
require_once '../../classes/Product.php';

header('Content-Type: application/json');

$userId = requireAuth();
$data = json_decode(file_get_contents("php://input"), true);

$productId = intval($data['id'] ?? 0);
$product = new Product($db);

if ($product->delete($userId, $productId)) {
    echo json_encode(["status" => "success", "message" => "Product deleted"]);
} else {
    http_response_code(400);
    echo json_encode(["status" => "error", "message" => "Failed to delete product"]);
}
