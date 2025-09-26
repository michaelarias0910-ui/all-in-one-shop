<?php
require_once '../../includes/config.php';
require_once '../../includes/database.php';
require_once '../../includes/auth.php';
require_once '../../classes/Order.php';
require_once '../../classes/Investment.php';

header('Content-Type: application/json');
requireAdmin();

$order = new Order($db);
$investment = new Investment($db);

$response = [
    "sales_report" => $order->getSalesReport(),
    "investment_report" => $investment->getInvestmentReport(),
];

echo json_encode(["status" => "success", "data" => $response]);
