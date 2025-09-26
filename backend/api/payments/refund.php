<?php
require_once '../../includes/config.php';
require_once '../../includes/database.php';
require_once '../../includes/auth.php';
require_once '../../includes/validation.php';
require_once '../../classes/Payment.php';

header('Content-Type: application/json');

$userId = requireAuth();
$data = json_decode(file_get_contents("php://input"), true);

$transactionId = sanitize($data['transaction_id'] ?? '');
$reason        = sanitize($data['reason'] ?? 'No reason provided');

if (!$transactionId) {
    http_response_code(400);
    echo json_encode(["status" => "error", "message" => "Missing transaction ID"]);
    exit;
}

$payment = new Payment($db);

if ($payment->refund($transactionId, $userId, $reason)) {
    echo json_encode(["status" => "success", "message" => "Refund processed"]);
} else {
    http_response_code(400);
    echo json_encode(["status" => "error", "message" => "Refund failed"]);
}
