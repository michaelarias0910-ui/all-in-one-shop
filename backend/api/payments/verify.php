<?php
require_once '../../includes/config.php';
require_once '../../includes/database.php';
require_once '../../includes/auth.php';
require_once '../../classes/Payment.php';

header('Content-Type: application/json');

$userId = requireAuth();
$data = json_decode(file_get_contents("php://input"), true);

$transactionId = sanitize($data['transaction_id'] ?? '');

if (!$transactionId) {
    http_response_code(400);
    echo json_encode(["status" => "error", "message" => "Missing transaction ID"]);
    exit;
}

$payment = new Payment($db);
$status = $payment->verify($transactionId);

if ($status) {
    echo json_encode(["status" => "success", "message" => "Payment verified", "data" => $status]);
} else {
    http_response_code(404);
    echo json_encode(["status" => "error", "message" => "Transaction not found"]);
}
