<?php
require_once '../../includes/config.php';
require_once '../../includes/database.php';
require_once '../../includes/auth.php';
require_once '../../includes/validation.php';
require_once '../../classes/Business.php';

header('Content-Type: application/json');

$userId = requireAuth();
$data = json_decode(file_get_contents("php://input"), true);

$businessId = intval($data['id'] ?? 0);
$name = sanitize($data['name'] ?? '');
$category = sanitize($data['category'] ?? '');
$description = sanitize($data['description'] ?? '');
$address = sanitize($data['address'] ?? '');

$business = new Business($db);

if ($business->update($userId, $businessId, $name, $category, $description, $address)) {
    echo json_encode(["status" => "success", "message" => "Business updated"]);
} else {
    http_response_code(400);
    echo json_encode(["status" => "error", "message" => "Failed to update business"]);
}
