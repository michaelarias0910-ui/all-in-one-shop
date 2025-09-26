<?php
require_once '../../includes/config.php';
require_once '../../includes/auth.php';

header('Content-Type: application/json');

if (logoutUser()) {
    echo json_encode(["status" => "success", "message" => "Logged out"]);
} else {
    echo json_encode(["status" => "error", "message" => "Logout failed"]);
}
