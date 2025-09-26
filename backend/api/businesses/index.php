<?php
require_once '../../includes/config.php';
require_once '../../includes/database.php';
require_once '../../classes/Business.php';
require_once '../../includes/auth.php';

header('Content-Type: application/json');

$userId = optionalAuth(); // Customers can view public businesses without login
$business = new Business($db);

$page = isset($_GET['page']) ? (int) $_GET['page'] : 1;
$limit = isset($_GET['limit']) ? (int) $_GET['limit'] : 20;

$result = $business->getAll($userId, $page, $limit);

echo json_encode([
    "status" => "success",
    "data" => $result
]);
