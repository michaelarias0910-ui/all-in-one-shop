<?php
require_once '../../includes/config.php';
require_once '../../includes/database.php';
require_once '../../includes/auth.php';
require_once '../../classes/Order.php';

header('Content-Type: application/json');

$userId = requireAuth();
$data = json_decode(file_get_contents("php://input"), true);

$orderId = intval($data['id'] ?? 0);
$order = new Order($db);

if ($order->cancel($userId, $orderId)) {
    echo json_encode(["status" => "success", "message" => "Order canceled"]);
} else {
    http_response_code(400);
    echo json_encode(["status" => "error", "message" => "Failed to cancel order"]);
}
