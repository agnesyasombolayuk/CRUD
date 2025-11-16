<?php
header("Content-Type: application/json");
require "../config.php";

$data = json_decode(file_get_contents("php://input"));

$username = $data->username;
$email    = $data->email;
$password = $data->password;

$stmt = $conn->prepare("INSERT INTO users(username, email, password) VALUES (?, ?, ?)");
$stmt->bind_param("sss", $username, $email, $password);
$stmt->execute();

echo json_encode([
    "success" => true,
    "message" => "User created successfully",
    "id"      => $stmt->insert_id
]);
