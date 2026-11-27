<?php
$host = "localhost";
$dbname = "php_ajax_image";
$username = "root";
$password = "";

try {
    // Parameter ដំបូង (DSN – Data Source Name)
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    //(default – ERRMODE_SILENT)
    //PDO::ERRMODE_WARNING (show warning. but code still work)
    //PDO::ERRMODE_EXCEPTION (show throw exception and stop code)
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    // PDO::ATTR_DEFAULT_FETCH_MODE (set default fetch mode)
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    $conn = $pdo;
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(["success" => false, "message" => "Connection failed: " . $e->getMessage()]);
    exit;
}

// if not PDO::FETCH_ASSOC
// (
//     [0] => 1
//     [id] => 1
//     [1] => Laptop
//     [name] => Laptop
// )

// if PDO::FETCH_ASSOC
// (
//     [id] => 1
//     [name] => Laptop
// )