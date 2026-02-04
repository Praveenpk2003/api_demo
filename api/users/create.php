<?php
header("Content-Type: application/json");

require_once "../../config/database.php";


$data = json_decode(file_get_contents("php://input"), true);

if (!isset($data['name']) || !isset($data['email'])) {
    echo json_encode([
        "status" => "error",
        "message" => "Name and email required"
    ]);
    exit;
}

$query = "INSERT INTO users (name, email)
          VALUES (:name, :email)";

$stmt = $conn->prepare($query);
$stmt->bindParam(":name", $data['name']);
$stmt->bindParam(":email", $data['email']);

if ($stmt->execute()) {
    echo json_encode([
        "status" => "success",
        "message" => "User created"
    ]);
} else {
    echo json_encode([
        "status" => "error",
        "message" => "Failed to create user"
    ]);
}
