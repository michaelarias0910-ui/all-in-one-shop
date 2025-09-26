<?php
require_once '../../includes/config.php';
require_once '../../includes/database.php';
require_once '../../classes/Product.php';

header('Content-Type: application/json');

$product = new Product($db);

// Optional pagination
$page = isset($_GET['page']) ? (int) $_GET['page'] : 1;
$limit = isset($_GET['limit']) ? (int) $_GET['limit'] : 20;

$products = $product->getAll($page, $limit);

echo json_encode([
    "status" => "success",
    "data" => $products
]);
