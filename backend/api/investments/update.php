<?php
require_once '../../includes/config.php';
require_once '../../includes/database.php';
require_once '../../includes/auth.php';
require_once '../../includes/validation.php';
require_once '../../classes/Investment.php';

header('Content-Type: application/json');

$userId = requireAuth('investor');
$data = json_decode(file_get_contents("php://input"), true);

$investmentId = intval($data['investment_id'] ?? 0);
$newAmount    = floatval($data['amount'] ?? 0);

if (!$investmentId || $newAmount <= 0) {
    http_response_code(400);
    echo json_encode(["status" => "error", "message" => "Invalid investment update"]);
    exit;
}

$investment = new Investment($db);

if ($investment->update($investmentId, $userId, $newAmount)) {
    echo json_encode(["status" => "success", "message" => "Investment updated"]);
} else {
    http_response_code(403);
    echo json_encode(["status" => "error", "message" => "Update failed or unauthorized"]);
}
