<?php
header('Content-Type: application/json');   
require __DIR__.'/../config/db.php';

if(isset($_GET['id'])) {
    $stmt = $pdo->prepare('SELECT * FROM products WHERE id = ?');
    $stmt->execute([$_GET['id']]);

    echo json_encode([
        'success' => true,
        'data' => $stmt->fetch()
    ]);
    exit;
}

$stmt = $pdo->query('SELECT * FROM products');

echo json_encode(
    [
        'success' => true,
        'data' => $stmt->fetchAll()
    ]
);