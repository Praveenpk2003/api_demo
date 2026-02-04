//<?php
// header("Content-Type: application/json");

// require_once "config/database.php";

// $method = $_SERVER['REQUEST_METHOD'];

// switch ($method) {

//     case 'GET':
//         $query = "SELECT id, name, email FROM users";
//         $stmt = $conn->prepare($query);
//         $stmt->execute();

//         $users = $stmt->fetchAll(PDO::FETCH_ASSOC);

//         echo json_encode([
//             "status" => "success",
//             "data" => $users
//         ]);
//         break;

//     case 'POST':
//         $data = json_decode(file_get_contents("php://input"), true);

//         if (!isset($data['name']) || !isset($data['email'])) {
//             echo json_encode([
//                 "status" => "error",
//                 "message" => "Name and email required"
//             ]);
//             exit;
//         }

//         $query = "INSERT INTO users (name, email) VALUES (:name, :email)";
//         $stmt = $conn->prepare($query);
//         $stmt->bindParam(":name", $data['name']);
//         $stmt->bindParam(":email", $data['email']);

//         $stmt->execute();

//         echo json_encode([
//             "status" => "success",
//             "message" => "User created"
//         ]);
//         break;

//     case 'DELETE':
//         $data = json_decode(file_get_contents("php://input"), true);

//         if (!isset($data['id'])) {
//             echo json_encode([
//                 "status" => "error",
//                 "message" => "ID required"
//             ]);
//             exit;
//         }

//         $query = "DELETE FROM users WHERE id = :id";
//         $stmt = $conn->prepare($query);
//         $stmt->bindParam(":id", $data['id'], PDO::PARAM_INT);

//         $stmt->execute();

//         echo json_encode([
//             "status" => "success",
//             "message" => "User deleted"
//         ]);
//         break;

//     default:
//         echo json_encode([
//             "status" => "error",
//             "message" => "Method not allowed"
//         ]);
// }
