<?php
require_once '../../includes/config.php';
require_once '../../includes/database.php';
require_once '../../classes/User.php';

header('Content-Type: application/json');

$token = $_GET['token'] ?? '';

$user = new User($db);

if ($user->verifyEmail($token)) {
    echo json_encode(["status" => "success", "message" => "Email verified"]);
} else {
    echo json_encode(["status" => "error", "message" => "Invalid verification link"]);
}
