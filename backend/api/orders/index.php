<?php
require_once '../../includes/config.php';
require_once '../../includes/database.php';
require_once '../../includes/auth.php';
require_once '../../classes/Order.php';

header('Content-Type: application/json');

$userId = requireAuth();
$order = new Order($db);

$page = isset($_GET['page']) ? (int) $_GET['page'] : 1;
$limit = isset($_GET['limit']) ? (int) $_GET['limit'] : 20;

$orders = $order->getAll($userId, $page, $limit);

echo json_encode([
    "status" => "success",
    "data" => $orders
]);
