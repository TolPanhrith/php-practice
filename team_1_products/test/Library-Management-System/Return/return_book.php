<?php
require_once __DIR__ . '/../Authentication/auth_check.php';
require_once __DIR__ . '/return_controller.php';

$id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
if ($id > 0) returnBook($pdo, $id);
header('Location: ../Borrow/index.php');
exit;
