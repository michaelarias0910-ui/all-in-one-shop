<?php
require_once '../../includes/config.php';
require_once '../../includes/database.php';
require_once '../../includes/auth.php';
require_once '../../classes/User.php';

header('Content-Type: application/json');

$userId = requireAuth();
$user = new User($db);

if ($user->deleteAccount($userId)) {
    echo json_encode(["status" => "success", "message" => "Account deleted"]);
} else {
    http_response_code(400);
    echo json_encode(["status" => "error", "message" => "Failed to delete account"]);
}
