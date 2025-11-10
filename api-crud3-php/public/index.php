<?php
require_once "../src/config/Database.php";
require_once "../src/models/User.php";
require_once "../src/controllers/UserController.php";

use Src\Controllers\UserController;

header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

$uri = explode("/", trim(parse_url($_SERVER["REQUEST_URI"], PHP_URL_PATH), "/"));
$method = $_SERVER["REQUEST_METHOD"];
$controller = new UserController();

// Bersihkan array & cari posisi 'users'
$path = array_values(array_filter($uri));
if (in_array("users", $path)) {
    $key = array_search("users", $path);
    $id = $path[$key + 1] ?? null;

    if ($method === "GET" && !$id) {
        $controller->index();
    } elseif ($method === "GET" && $id) {
        $controller->show($id);
    } elseif ($method === "POST") {
        $controller->store();
    } elseif ($method === "PUT" && $id) {
        $controller->update($id);
    } elseif ($method === "DELETE" && $id) {
        $controller->destroy($id);
    } else {
        http_response_code(404);
        echo json_encode(["message" => "Endpoint not found"]);
    }
} else {
    http_response_code(404);
    echo json_encode(["message" => "Invalid route"]);
}
