<?php
header("Content-Type: application/json");

require_once "../../config/database.php";

$query = "SELECT id, name, email FROM users";
$stmt = $conn->prepare($query);
$stmt->execute();

$users = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode([
    "status" => "success",
    "data" => $users
]);
