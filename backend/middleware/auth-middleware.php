<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

function requireAuth() {
    $headers = apache_request_headers();
    $authHeader = $headers['Authorization'] ?? '';

    if (!$authHeader || !preg_match('/Bearer\s(\S+)/', $authHeader, $matches)) {
        jsonResponse(false, "Unauthorized - Missing Token", null, 401);
    }

    $token = $matches[1];
    $decoded = Auth::verifyToken($token);

    if (!$decoded) {
        jsonResponse(false, "Unauthorized - Invalid Token", null, 401);
    }

    return $decoded; // return user payload {user_id, role, etc.}
}
