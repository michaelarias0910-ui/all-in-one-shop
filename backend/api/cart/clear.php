<?php
require_once '../../includes/config.php';
require_once '../../includes/database.php';
require_once '../../includes/auth.php';
require_once '../../classes/Cart.php';

header('Content-Type: application/json');

$userId = requireAuth();
$cart = new Cart($db);

if ($cart->clear($userId)) {
    echo json_encode(["status" => "success", "message" => "Cart cleared"]);
} else {
    http_response_code(400);
    echo json_encode(["status" => "error", "message" => "Failed to clear cart"]);
}
