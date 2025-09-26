<?php
require_once '../../includes/config.php';
require_once '../../includes/database.php';
require_once '../../includes/auth.php';
require_once '../../classes/Business.php';

header('Content-Type: application/json');
requireAdmin();

$business = new Business($db);

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    echo json_encode(["status" => "success", "data" => $business->getAll()]);
} elseif ($_SERVER['REQUEST_METHOD'] === 'PUT') {
    $data = json_decode(file_get_contents("php://input"), true);
    $id = intval($data['id'] ?? 0);
    $status = $data['status'] ?? null;
    if ($id && $status && $business->updateStatus($id, $status)) {
        echo json_encode(["status" => "success", "message" => "Business updated"]);
    } else {
        http_response_code(400);
        echo json_encode(["status" => "error", "message" => "Update failed"]);
    }
} else {
    http_response_code(405);
    echo json_encode(["status" => "error", "message" => "Method not allowed"]);
}
