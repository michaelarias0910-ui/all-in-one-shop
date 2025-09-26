<?php
require_once '../../includes/config.php';
require_once '../../includes/database.php';
require_once '../../includes/auth.php';
require_once '../../classes/User.php';

header('Content-Type: application/json');

$userId = requireAuth();
$data = json_decode(file_get_contents("php://input"), true);

$currentPassword = $data['current_password'] ?? '';
$newPassword = $data['new_password'] ?? '';

$user = new User($db);

if ($user->changePassword($userId, $currentPassword, $newPassword)) {
    echo json_encode(["status" => "success", "message" => "Password changed"]);
} else {
    http_response_code(400);
    echo json_encode(["status" => "error", "message" => "Invalid password"]);
}
