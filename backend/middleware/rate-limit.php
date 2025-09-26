<?php
require_once __DIR__ . '/../includes/functions.php';

function rateLimit($limit = 100, $window = 60) {
    $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
    $key = "rate_limit_" . md5($ip);

    if (!isset($_SESSION)) {
        session_start();
    }

    if (!isset($_SESSION[$key])) {
        $_SESSION[$key] = [
            "count" => 1,
            "expires" => time() + $window
        ];
    } else {
        if (time() > $_SESSION[$key]['expires']) {
            // Reset window
            $_SESSION[$key] = [
                "count" => 1,
                "expires" => time() + $window
            ];
        } else {
            $_SESSION[$key]['count']++;
        }
    }

    if ($_SESSION[$key]['count'] > $limit) {
        jsonResponse(false, "Too Many Requests - Try again later", null, 429);
    }
}
