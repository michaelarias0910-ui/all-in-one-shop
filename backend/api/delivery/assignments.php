<?php
require_once '../../includes/config.php';
require_once '../../includes/database.php';
require_once '../../includes/auth.php';
require_once '../../classes/Delivery.php';

header('Content-Type: application/json');

$userId = requireAuth('rider'); // only riders

$delivery = new Delivery($db);
$assignments = $delivery->getAssignments($userId);

echo json_encode([
    "status" => "success",
    "data" => $assignments
]);
