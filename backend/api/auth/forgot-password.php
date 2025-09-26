<?php
require_once '../../includes/config.php';
require_once '../../includes/database.php';
require_once '../../classes/User.php';
require_once '../../includes/email.php';

header('Content-Type: application/json');

$data = json_decode(file_get_contents("php://input"), true);
$email = $data['email'] ?? '';

$user = new User($db);

if ($user->sendPasswordReset($email)) {
    echo json_encode(["status" => "success", "message" => "Password reset email sent"]);
} else {
    echo json_encode(["status" => "error", "message" => "Email not found"]);
}
