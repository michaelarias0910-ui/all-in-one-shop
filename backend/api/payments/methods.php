<?php
require_once '../../includes/config.php';
require_once '../../includes/database.php';
require_once '../../includes/auth.php';

header('Content-Type: application/json');

requireAuth(); // Only logged-in users can view methods

$methods = [
    ["id" => "gcash", "name" => "GCash"],
    ["id" => "paypal", "name" => "PayPal"],
    ["id" => "maya", "name" => "Maya"],
    ["id" => "cod", "name" => "Cash on Delivery"]
];

echo json_encode([
    "status" => "success",
    "data" => $methods
]);
