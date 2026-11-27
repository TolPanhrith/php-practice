<?php
header("Content-Type: application/json");
require __DIR__. '/../config/db.php';

$id = trim($_POST['id'] ?? '');

if ($id === ''){
    http_response_code(422);
    echo json_encode(["success"=> false ,"meassage" =>"Missing products id"]);
    exit;
}

$stmt = $pdo->prepare("SELECT image FROM products WHERE id =?");
$stmt->execute([$id]);
$image= $stmt->fetchColumn();

$stmt = $pdo->prepare("DELETE FROM products WHERE id = ?");
$stmt->execute([$id]);

if ($image && file_exists(__DIR__ . '/../uploads/' . $image)) {
    unlink(__DIR__ . '/../uploads/' . $image);
}

echo json_encode(["success" => true, "message" => "Product deleted successfully"]);
