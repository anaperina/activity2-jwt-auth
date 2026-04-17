<?php
include_once 'db.php';
$data = json_decode(file_get_contents("php://input"));

if(!empty($data->name) && !empty($data->email) && !empty($data->password)){
    $password_hash = password_hash($data->password, PASSWORD_BCRYPT);
    // Updated table name from 'users' to 'accounts'
    $query = "INSERT INTO accounts (name, email, password) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("sss", $data->name, $data->email, $password_hash);
    
    if($stmt->execute()){
        echo json_encode(["message" => "User registered!"]);
    } else {
        echo json_encode(["message" => "Registration failed: " . $stmt->error]);
    }
}
?>