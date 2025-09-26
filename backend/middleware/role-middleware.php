<?php
require_once __DIR__ . '/auth-middleware.php';

function requireRole($allowedRoles = []) {
    $decoded = requireAuth();
    $role = $decoded['role'] ?? '';

    if (!in_array($role, $allowedRoles)) {
        jsonResponse(false, "Forbidden - Insufficient Permissions", null, 403);
    }

    return $decoded;
}

// Shortcut for admins
function requireAdmin() {
    return requireRole(['admin']);
}

// Shortcut for business owners
function requireBusiness() {
    return requireRole(['business']);
}
