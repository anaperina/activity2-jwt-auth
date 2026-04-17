<?php
header("Content-Type: application/json");

// In a real app, the frontend would delete the JWT from its local storage here.
echo json_encode([
    "status" => "success",
    "message" => "Successfully logged out. Token has been cleared from client memory."
]);
?>