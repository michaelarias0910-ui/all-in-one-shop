<?php
require_once '../../includes/config.php';
require_once '../../includes/database.php';
require_once '../../includes/auth.php';
require_once '../../classes/Notification.php';

header('Content-Type: application/json');

$userId = requireAuth(); // Any logged-in user

$notification = new Notification($db);
$list = $notification->getAll($userId);

echo json_encode([
    "status" => "success",
    "data" => $list
]);
