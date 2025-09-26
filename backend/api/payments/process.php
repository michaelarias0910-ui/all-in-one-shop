<?php
require_once '../../includes/config.php';
require_once '../../includes/database.php';
require_once '../../includes/auth.php';
require_once '../../includes/validation.php';
require_once '../../classes/Payment.php';

header('Content-Type: application/json');

$userId = requireAuth();
$data = json_decode(file_get_contents("php://input"), true);

$orderId   = intval($data['order_id'] ?? 0);
$method    = sanitize($data['method'] ?? '');
$amount    = floatval($data['amount'] ?? 0);

if (!$orderId || !$method || $amount <= 0) {
    http_response_code(400);
    echo json_encode(["status" => "error", "message" => "Invalid payment data"]);
    exit;
}

$payment = new Payment($db);

$result = $payment->process($userId, $orderId, $method, $amount);

if ($result) {
    echo json_encode(["status" => "success", "message" => "Payment processed", "data" => $result]);
} else {
    http_response_code(400);
    echo json_encode(["status" => "error", "message" => "Payment failed"]);
}
