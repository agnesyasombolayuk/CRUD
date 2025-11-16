<?php
header("Content-Type: application/json");
require_once "config.php";
require_once "./controllers/UserController.php";

$controller = new UserController($conn);

$method = $_SERVER['REQUEST_METHOD'];

if ($_SERVER['REQUEST_URI'] === "/users") {

    switch ($method) {
        case "GET":
            if (isset($_GET['id'])) {
                $controller->show($_GET['id']);
            } else {
                $controller->index();
            }
            break;

        case "POST":
            $controller->store();
            break;

        case "PUT":
            $controller->update($_GET['id']);
            break;

        case "DELETE":
            $controller->destroy($_GET['id']);
            break;

        default:
            echo json_encode(["message" => "Method Not Allowed"]);
            break;
    }
}
?>
