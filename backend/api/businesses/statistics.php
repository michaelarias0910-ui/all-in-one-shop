<?php
require_once '../../includes/config.php';
require_once '../../includes/database.php';
require_once '../../includes/auth.php';
require_once '../../classes/Business.php';

header('Content-Type: application/json');

$userId = requireAuth();
$business = new Business($db);

$businessId = isset($_GET['id']) ? intval($_GET['id']) : 0;

$stats = $business->getStatistics($userId, $businessId);

if ($stats) {
    echo json_encode(["status" => "success", "data" => $stats]);
} else {
    http_response_code(400);
    echo json_encode(["status" => "error", "message" => "No statistics found"]);
}
