<?php
require_once '../../includes/config.php';
require_once '../../includes/database.php';
require_once '../../classes/Delivery.php';

header('Content-Type: application/json');

$orderId = intval($_GET['order_id'] ?? 0);

if (!$orderId) {
    http_response_code(400);
    echo json_encode(["status" => "error", "message" => "Order ID required"]);
    exit;
}

$delivery = new Delivery($db);
$status = $delivery->getTracking($orderId);

echo json_encode([
    "status" => "success",
    "data" => $status
]);
