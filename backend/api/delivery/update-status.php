<?php
require_once '../../includes/config.php';
require_once '../../includes/database.php';
require_once '../../includes/auth.php';
require_once '../../includes/validation.php';
require_once '../../classes/Delivery.php';

header('Content-Type: application/json');

$userId = requireAuth('rider'); 
$data = json_decode(file_get_contents("php://input"), true);

$deliveryId = intval($data['delivery_id'] ?? 0);
$status     = sanitize($data['status'] ?? ''); 

$allowed = ['pending','picked','delivered','failed'];

if (!$deliveryId || !in_array($status, $allowed)) {
    http_response_code(400);
    echo json_encode(["status" => "error", "message" => "Invalid status"]);
    exit;
}

$delivery = new Delivery($db);

if ($delivery->updateStatus($deliveryId, $userId, $status)) {
    echo json_encode(["status" => "success", "message" => "Delivery updated"]);
} else {
    http_response_code(403);
    echo json_encode(["status" => "error", "message" => "Update failed or unauthorized"]);
}
