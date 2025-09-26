<?php
require_once '../../includes/config.php';
require_once '../../includes/auth.php';

header('Content-Type: application/json');

$refreshToken = $_POST['refresh_token'] ?? '';

$newToken = refreshAuthToken($refreshToken);

if ($newToken) {
    echo json_encode(["status" => "success", "token" => $newToken]);
} else {
    http_response_code(401);
    echo json_encode(["status" => "error", "message" => "Invalid refresh token"]);
}
