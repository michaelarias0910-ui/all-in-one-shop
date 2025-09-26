<?php
require_once '../../includes/config.php';
require_once '../../includes/database.php';
require_once '../../includes/auth.php';
require_once '../../classes/User.php';

header('Content-Type: application/json');

$userId = requireAuth(); // ensures JWT/session is valid
$user = new User($db);

$profile = $user->getProfile($userId);

if ($profile) {
    echo json_encode(["status" => "success", "data" => $profile]);
} else {
    http_response_code(404);
    echo json_encode(["status" => "error", "message" => "User not found"]);
}
