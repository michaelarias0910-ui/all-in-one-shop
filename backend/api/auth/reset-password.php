<?php
require_once '../../includes/config.php';
require_once '../../includes/database.php';
require_once '../../classes/User.php';

header('Content-Type: application/json');

$data = json_decode(file_get_contents("php://input"), true);
$token = $data['token'] ?? '';
$newPassword = $data['password'] ?? '';

$user = new User($db);

if ($user->resetPassword($token, $newPassword)) {
    echo json_encode(["status" => "success", "message" => "Password reset successful"]);
} else {
    echo json_encode(["status" => "error", "message" => "Invalid or expired token"]);
}
