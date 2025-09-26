<?php
require_once __DIR__ . "/config.php";
use Firebase\JWT\JWT;
use Firebase\JWT\Key;

class Auth {
    public static function generateToken($userId, $role) {
        $payload = [
            "iss" => JWT_ISSUER,
            "iat" => time(),
            "exp" => time() + JWT_EXPIRE_TIME,
            "user_id" => $userId,
            "role" => $role
        ];
        return JWT::encode($payload, JWT_SECRET, 'HS256');
    }

    public static function verifyToken($token) {
        try {
            $decoded = JWT::decode($token, new Key(JWT_SECRET, 'HS256'));
            return (array) $decoded;
        } catch (Exception $e) {
            return false;
        }
    }
}
