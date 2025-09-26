<?php
require_once '../../includes/config.php';
require_once '../../includes/database.php';
require_once '../../includes/auth.php';
require_once '../../classes/Cart.php';

header('Content-Type: application/json');

$userId = requireAuth();
$data = json_decode(file_get_contents("php://input"), true);

$productId = intval($data['product_id'] ?? 0);

$cart = new Cart($db);

if ($cart->removeItem($userId, $productId)) {
    echo json_encode(["status" => "success", "message" => "Item removed from cart"]);
} else {
    http_response_code(400);
    echo json_encode(["status" => "error", "message" => "Failed to remove item"]);
}
