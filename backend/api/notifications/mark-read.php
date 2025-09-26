<?php
require_once '../../includes/config.php';
require_once '../../includes/database.php';
require_once '../../includes/auth.php';
require_once '../../classes/Notification.php';

header('Content-Type: application/json');

$userId = requireAuth();

$data = json_decode(file_get_contents("php://input"), true);
$notificationId = intval($data['id'] ?? 0);

$notification = new Notification($db);

if ($notificationId) {
    $success = $notification->markRead($userId, $notificationId);
} else {
    $success = $notification->markAllRead($userId);
}

if ($success) {
    echo json_encode(["status" => "success", "message" => "Marked as read"]);
} else {
    http_response_code(400);
    echo json_encode(["status" => "error", "message" => "Failed to update notifications"]);
}
