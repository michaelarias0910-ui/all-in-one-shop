<?php
require_once '../../includes/config.php';
require_once '../../includes/database.php';
require_once '../../includes/auth.php';
require_once '../../classes/User.php';

header('Content-Type: application/json');
requireAdmin();

$user = new User($db);

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    echo json_encode(["status" => "success", "data" => $user->getAll()]);
} elseif ($_SERVER['REQUEST_METHOD'] === 'DELETE') {
    $id = intval($_GET['id'] ?? 0);
    if ($id && $user->delete($id)) {
        echo json_encode(["status" => "success", "message" => "User deleted"]);
    } else {
        http_response_code(400);
        echo json_encode(["status" => "error", "message" => "Delete failed"]);
    }
} else {
    http_response_code(405);
    echo json_encode(["status" => "error", "message" => "Method not allowed"]);
}
