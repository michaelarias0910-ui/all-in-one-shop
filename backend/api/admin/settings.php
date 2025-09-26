<?php
require_once '../../includes/config.php';
require_once '../../includes/database.php';
require_once '../../includes/auth.php';
require_once '../../classes/Setting.php';

header('Content-Type: application/json');
requireAdmin();

$setting = new Setting($db);

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    echo json_encode(["status" => "success", "data" => $setting->getAll()]);
} elseif ($_SERVER['REQUEST_METHOD'] === 'PUT') {
    $data = json_decode(file_get_contents("php://input"), true);
    if ($setting->update($data)) {
        echo json_encode(["status" => "success", "message" => "Settings updated"]);
    } else {
        http_response_code(500);
        echo json_encode(["status" => "error", "message" => "Update failed"]);
    }
} else {
    http_response_code(405);
    echo json_encode(["status" => "error", "message" => "Method not allowed"]);
}
