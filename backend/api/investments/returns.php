<?php
require_once '../../includes/config.php';
require_once '../../includes/database.php';
require_once '../../includes/auth.php';
require_once '../../classes/Investment.php';

header('Content-Type: application/json');

$userId = requireAuth('investor');

$investment = new Investment($db);
$returns = $investment->getReturns($userId);

echo json_encode([
    "status" => "success",
    "data" => $returns
]);
