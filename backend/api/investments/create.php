<?php
require_once '../../includes/config.php';
require_once '../../includes/database.php';
require_once '../../includes/auth.php';
require_once '../../includes/validation.php';
require_once '../../classes/Investment.php';

header('Content-Type: application/json');

$userId = requireAuth('investor');
$data = json_decode(file_get_contents("php://input"), true);

$businessId = intval($data['business_id'] ?? 0);
$amount     = floatval($data['amount'] ?? 0);

if (!$businessId || $amount <= 0) {
    http_response_code(400);
    echo json_encode(["status" => "error", "message" => "Invalid business or amount"]);
    exit;
}

$investment = new Investment($db);

if ($investment->create($userId, $businessId, $amount)) {
    echo json_encode(["status" => "success", "message" => "Investment created"]);
} else {
    http_response_code(500);
    echo json_encode(["status" => "error", "message" => "Investment creation failed"]);
}
