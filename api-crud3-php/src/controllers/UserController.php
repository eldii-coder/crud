<?php
namespace Src\Controllers;

use Src\Config\Database;
use Src\Models\User;

class UserController {
    private $userModel;

    public function __construct() {
        $database = new Database();
        $db = $database->connect();
        $this->userModel = new User($db);
    }

    public function index() {
        $users = $this->userModel->getAll();
        echo json_encode($users);
    }

    public function show($id) {
        $user = $this->userModel->getById($id);
        if ($user) {
            echo json_encode($user);
        } else {
            http_response_code(404);
            echo json_encode(["message" => "User not found"]);
        }
    }

    public function store() {
        $data = json_decode(file_get_contents("php://input"), true);
        if ($this->userModel->create($data)) {
            http_response_code(201);
            echo json_encode(["message" => "User created successfully"]);
        } else {
            http_response_code(400);
            echo json_encode(["message" => "Failed to create user"]);
        }
    }

    public function update($id) {
        $data = json_decode(file_get_contents("php://input"), true);
        if ($this->userModel->update($id, $data)) {
            echo json_encode(["message" => "User updated successfully"]);
        } else {
            http_response_code(400);
            echo json_encode(["message" => "Failed to update user"]);
        }
    }

    public function destroy($id) {
        if ($this->userModel->delete($id)) {
            echo json_encode(["message" => "User deleted successfully"]);
        } else {
            http_response_code(400);
            echo json_encode(["message" => "Failed to delete user"]);
        }
    }
}
