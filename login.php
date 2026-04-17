<?php
require 'vendor/autoload.php';
use \Firebase\JWT\JWT;
include_once 'db.php';

$data = json_decode(file_get_contents("php://input"));

// Updated table name from 'users' to 'accounts'
$query = "SELECT id, password FROM accounts WHERE email = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("s", $data->email);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

if($user && password_verify($data->password, $user['password'])){
   $key = "this_is_a_very_long_and_secure_secret_key_for_my_activity_12345"; // Keep this secret!
    $payload = [
        "iat" => time(),
        "exp" => time() + 3600, // Token lasts 1 hour
        "userid" => $user['id']
    ];
    
    // Generate the "Digital ID card" (JWT)
    $jwt = JWT::encode($payload, $key, 'HS256');
    
    echo json_encode([
        "message" => "Login success", 
        "jwt" => $jwt
    ]);
} else {
    // If the email isn't in 'accounts' or password doesn't match
    http_response_code(401);
    echo json_encode(["message" => "Invalid Login"]);
}
?>