<?php
header("Content-Type: application/json");
require "../config.php";

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $result = $conn->query("SELECT * FROM users WHERE id=$id");

    echo json_encode([
        "success" => true,
        "data" => $result->fetch_assoc()
    ]);
} else {
    $result = $conn->query("SELECT * FROM users");
    $users = [];

    while ($row = $result->fetch_assoc()) $users[] = $row;

    echo json_encode([
        "success" => true,
        "data" => $users
    ]);
}
