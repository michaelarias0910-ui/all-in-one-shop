<?php
require_once '../../includes/config.php';
require_once '../../includes/database.php';
require_once '../../includes/validation.php';
require_once '../../classes/Delivery.php';

header('Content-Type: application/json');

$data = json_decode(file_get_contents("php://input"), true);

$name    = sanitize($data['name'] ?? '');
$email   = filter_var($data['email'] ?? '', FILTER_VALIDATE_EMAIL);
$phone   = sanitize($data['phone'] ?? '');
$license = sanitize($data['license'] ?? '');

if (!$name || !$email || !$phone || !$license) {
    http_response_code(400);
    echo json_encode(["status" => "error", "message" => "Missing application fields"]);
    exit;
}

$delivery = new Delivery($db);

if ($delivery->applyRider($name, $email, $phone, $license)) {
    echo json_encode(["status" => "success", "message" => "Application submitted"]);
} else {
    http_response_code(500);
    echo json_encode(["status" => "error", "message" => "Application failed"]);
}
