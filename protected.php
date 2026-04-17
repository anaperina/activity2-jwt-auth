<?php
require 'vendor/autoload.php';
use \Firebase\JWT\JWT;
use \Firebase\JWT\Key;

header("Content-Type: application/json");

// --- START SMART HEADER CHECK ---
$authHeader = '';
if (isset($_SERVER['HTTP_AUTHORIZATION'])) {
    $authHeader = $_SERVER['HTTP_AUTHORIZATION'];
} elseif (isset($_SERVER['REDIRECT_HTTP_AUTHORIZATION'])) {
    $authHeader = $_SERVER['REDIRECT_HTTP_AUTHORIZATION'];
} elseif (function_exists('apache_request_headers')) {
    $headers = apache_request_headers();
    if (isset($headers['Authorization'])) {
        $authHeader = $headers['Authorization'];
    }
}
// --- END SMART HEADER CHECK ---

if (preg_match('/Bearer\s(\S+)/', $authHeader, $matches)) {
    $jwt = $matches[1];
    $key = "this_is_a_very_long_and_secure_secret_key_for_my_activity_12345"; 

    try {
        $decoded = JWT::decode($jwt, new Key($key, 'HS256'));
        echo json_encode([
            "status" => "success",
            "message" => "Access Granted! Welcome to the protected route.",
            "user_id" => $decoded->userid
        ]);
    } catch (Exception $e) {
        http_response_code(401);
        echo json_encode([
            "status" => "error",
            "message" => "Access Denied! Your token is invalid.",
            "error" => $e->getMessage()
        ]);
    }
} else {
    http_response_code(401);
    echo json_encode([
        "status" => "error",
        "message" => "No token provided. Please login first.",
        
    ]);
}