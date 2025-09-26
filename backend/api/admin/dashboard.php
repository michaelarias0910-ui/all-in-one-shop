<?php
require_once '../../includes/config.php';
require_once '../../includes/database.php';
require_once '../../includes/auth.php';
require_once '../../classes/User.php';
require_once '../../classes/Business.php';
require_once '../../classes/Order.php';
require_once '../../classes/Investment.php';

header('Content-Type: application/json');

// Admin-only route
requireAdmin();

$user = new User($db);
$business = new Business($db);
$order = new Order($db);
$investment = new Investment($db);

$response = [
    "total_users" => $user->countAll(),
    "total_businesses" => $business->countAll(),
    "total_orders" => $order->countAll(),
    "total_investments" => $investment->countAll(),
];

echo json_encode(["status" => "success", "data" => $response]);
