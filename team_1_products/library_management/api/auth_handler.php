<?php
// api/auth_handler.php
// Handles login / register / logout requests (AJAX target)

header("Content-Type: application/json");
require_once '../config/database.php';

session_start();

$db = (new Database())->getConnection();
$action = $_POST['action'] ?? '';

switch ($action) {
    case 'login':
        // TODO: validate $_POST['email'], $_POST['password'] against users table
        break;

    case 'register':
        // TODO: insert new user into users table
        break;

    case 'logout':
        session_destroy();
        echo json_encode(["status" => "success"]);
        break;

    default:
        echo json_encode(["status" => "error", "message" => "Invalid action"]);
}
