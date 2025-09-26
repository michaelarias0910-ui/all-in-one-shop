<?php
require_once '../../includes/config.php';
require_once '../../includes/database.php';
require_once '../../includes/auth.php';
require_once '../../classes/Business.php';

header('Content-Type: application/json');

$userId = requireAuth();
requireRole($userId, ['admin']); // middleware: only admins

$data = json_decode(file_get_contents("php://input"), true);

$businessId = intval($data['id'] ?? 0);
$status = $data['status'] ?? 'pending'; // approved/rejected

$business = new Business($db);

if ($business->approve($businessId, $status)) {
    echo json_encode(["status" => "success", "message" => "Business status updated"]);
} else {
    http_response_code(400);
    echo json_encode(["status" => "error", "message" => "Failed to update business status"]);
}
