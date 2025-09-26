<?php
require_once '../../includes/config.php';
require_once '../../includes/database.php';
require_once '../../classes/Product.php';

header('Content-Type: application/json');

$product = new Product($db);
$categories = $product->getCategories();

echo json_encode([
    "status" => "success",
    "data" => $categories
]);
