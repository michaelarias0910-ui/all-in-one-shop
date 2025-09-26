<?php
require_once '../../includes/config.php';
require_once '../../includes/database.php';
require_once '../../includes/auth.php';
require_once '../../includes/validation.php';
require_once '../../classes/Product.php';

header('Content-Type: application/json');

$userId = requireAuth();
$data = json_decode(file_get_contents("php://input"), true);

$productId = intval($data['id'] ?? 0);
$name = sanitize($data['name'] ?? '');
$price = floatval($data['price'] ?? 0);
$stock = intval($data['stock'] ?? 0);
$category = sanitize($data['category'] ?? '');
$description = sanitize($data['description'] ?? '');

$product = new Product($db);

if ($product->update($userId, $productId, $name, $price, $stock, $category, $description)) {
    echo json_encode(["status" => "success", "message" => "Product updated"]);
} else {
    http_response_code(400);
    echo json_encode(["status" => "error", "message" => "Update failed"]);
}
