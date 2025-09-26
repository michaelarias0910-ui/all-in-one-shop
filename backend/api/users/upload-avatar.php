<?php
require_once '../../includes/config.php';
require_once '../../includes/database.php';
require_once '../../includes/auth.php';
require_once '../../classes/User.php';
require_once '../../classes/FileUpload.php';

header('Content-Type: application/json');

$userId = requireAuth();
$user = new User($db);

if (!isset($_FILES['avatar'])) {
    http_response_code(400);
    echo json_encode(["status" => "error", "message" => "No file uploaded"]);
    exit;
}

$uploader = new FileUpload('uploads/avatars/');
$filePath = $uploader->upload($_FILES['avatar']);

if ($filePath && $user->updateAvatar($userId, $filePath)) {
    echo json_encode(["status" => "success", "message" => "Avatar updated", "path" => $filePath]);
} else {
    http_response_code(400);
    echo json_encode(["status" => "error", "message" => "Upload failed"]);
}
