<?php
require_once '../../includes/config.php';
require_once '../../includes/database.php';
require_once '../../includes/auth.php';
require_once '../../classes/Cart.php';

header('Content-Type: application/json');

$userId = requireAuth();
$cart = new Cart($db);

$items = $cart->getItems($userId);

echo json_encode([
    "status" => "success",
    "data" => $items
]);
