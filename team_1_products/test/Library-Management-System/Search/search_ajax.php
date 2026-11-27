<?php
// AJAX endpoint used by Assets/js/ajax.js — returns JSON search results
if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . '/../Database/database.php';
header('Content-Type: application/json');

if (empty($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

$q = trim($_GET['q'] ?? '');
$results = [];
if ($q !== '') {
    $stmt = $pdo->prepare("SELECT b.id, b.title, a.name AS author_name, b.available_copies
                            FROM books b LEFT JOIN authors a ON a.id = b.author_id
                            WHERE b.title LIKE ? OR a.name LIKE ? LIMIT 10");
    $like = "%$q%";
    $stmt->execute([$like, $like]);
    $results = $stmt->fetchAll();
}
echo json_encode($results);
