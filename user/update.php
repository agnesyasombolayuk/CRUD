<?php
header("Content-Type: application/json");
require "../config.php";

$data = json_decode(file_get_contents("php://input"));

$id       = $data->id;
$username = $data->username;
$email    = $data->email;
$password = $data->password;

$stmt = $conn->prepare("UPDATE users SET username=?, email=?, password=? WHERE id=?");
$stmt->bind_param("sssi", $username, $email, $password, $id);
$stmt->execute();

echo json_encode([
    "success" => true,
    "message" => "User updated successfully"
]);
