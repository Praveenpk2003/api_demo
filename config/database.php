<?php
$host = "localhost";
$db_name = "api_demo";
$username = "root";
$password = "200323";
$port = "3308"; 

try {
    $conn = new PDO(
        "mysql:host=$host;port=$port;dbname=$db_name",
        $username,
        $password
    );
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo json_encode([
        "error" => $e->getMessage()
    ]);
    exit;
}
