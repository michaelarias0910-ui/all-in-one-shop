<?php
require_once '../../includes/config.php';
require_once '../../includes/database.php';
require_once '../../includes/auth.php';
require_once '../../classes/Order.php';

header('Content-Type: application/json');

$userId = requireAuth();
$order = new Order($db);

$history = $order->getHistory($userId);

echo json_encode([
    "status" => "success",
    "data" => $history
]);
