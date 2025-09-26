<?php
require_once '../../includes/config.php';
require_once '../../includes/database.php';
require_once '../../includes/auth.php';
require_once '../../classes/Notification.php';

header('Content-Type: application/json');

// Only admin/system can send notifications
requireAdmin();

$data = json_decode(file_get_contents("php://input"), true);

$userId  = intval($data['user_id'] ?? 0);
$title   = trim($data['title'] ?? '');
$message = trim($data['message'] ?? '');

if (!$userId || !$title || !$message) {
    http_response_code(400);
    echo json_encode(["status" => "error", "message" => "Missing required fields"]);
    exit;
}

$notification = new Notification($db);

if ($notification->send($userId, $title, $message)) {
    echo json_encode(["status" => "success", "message" => "Notification sent"]);
} else {
    http_response_code(500);
    echo json_encode(["status" => "error", "message" => "Failed to send notification"]);
}
