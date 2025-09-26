<?php
require_once '../../includes/config.php';
require_once '../../includes/database.php';
require_once '../../includes/auth.php';
require_once '../../includes/validation.php';
require_once '../../classes/Order.php';

header('Content-Type: application/json');

$userId = requireAuth();
$data = json_decode(file_get_contents("php://input"), true);

$cartItems = $data['cart_items'] ?? [];
$paymentMethod = sanitize($data['payment_method'] ?? '');
$address = sanitize($data['address'] ?? '');

$order = new Order($db);

if ($orderId = $order->create($userId, $cartItems, $paymentMethod, $address)) {
    echo json_encode([
        "status" => "success",
        "message" => "Order placed successfully",
        "order_id" => $orderId
    ]);
} else {
    http_response_code(400);
    echo json_encode(["status" => "error", "message" => "Failed to place order"]);
}
