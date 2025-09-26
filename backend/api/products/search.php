<?php
require_once '../../includes/config.php';
require_once '../../includes/database.php';
require_once '../../classes/Product.php';

header('Content-Type: application/json');

$query = $_GET['q'] ?? '';
$product = new Product($db);

$results = $product->search($query);

echo json_encode([
    "status" => "success",
    "data" => $results
]);
