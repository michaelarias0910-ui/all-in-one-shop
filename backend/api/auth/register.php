<?php
require_once '../../includes/config.php';
require_once '../../includes/database.php';
require_once '../../classes/User.php';

header('Content-Type: application/json');

$data = json_decode(file_get_contents("php://input"), true);

$user = new User($db);

if ($user->register($data)) {
    echo json_encode([
        "status" => "success",
        "message" => "Registration successful. Please verify your email."
    ]);
} else {
    http_response_code(400);
    echo json_encode(["status" => "error", "message" => "Registration failed"]);
}
