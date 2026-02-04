<?php
header("Content-Type: application/json");

require_once "../../config/database.php";


$data = json_decode(file_get_contents("php://input"), true);

if (!isset($data['id'])) {
    echo json_encode([
        "status" => "error",
        "message" => "ID is required"
    ]);
    exit;
}

$query = "DELETE FROM users WHERE id = :id";
$stmt = $conn->prepare($query);
$stmt->bindParam(":id", $data['id'], PDO::PARAM_INT);

if ($stmt->execute()) {
    echo json_encode([
        "status" => "success",
        "message" => "User deleted"
    ]);
} else {
    echo json_encode([
        "status" => "error",
        "message" => "Failed to delete user"
    ]);
}
