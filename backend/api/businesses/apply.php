<?php
require_once '../../includes/config.php';
require_once '../../includes/database.php';
require_once '../../includes/auth.php';
require_once '../../includes/validation.php';
require_once '../../classes/Business.php';

header('Content-Type: application/json');

$userId = requireAuth();
$data = json_decode(file_get_contents("php://input"), true);

$name = sanitize($data['name'] ?? '');
$category = sanitize($data['category'] ?? '');
$description = sanitize($data['description'] ?? '');
$address = sanitize($data['address'] ?? '');

$business = new Business($db);

if ($businessId = $business->apply($userId, $name, $category, $description, $address)) {
    echo json_encode([
        "status" => "success",
        "message" => "Business application submitted",
        "business_id" => $businessId
    ]);
} else {
    http_response_code(400);
    echo json_encode(["status" => "error", "message" => "Failed to submit application"]);
}
