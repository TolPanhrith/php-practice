<?php
require_once __DIR__ . '/../Database/database.php';

function returnBook(PDO $pdo, int $borrowId): bool {
    $stmt = $pdo->prepare("SELECT * FROM borrowings WHERE id = ? AND status = 'Issued'");
    $stmt->execute([$borrowId]);
    $b = $stmt->fetch();
    if (!$b) return false;

    $pdo->beginTransaction();
    $stmt = $pdo->prepare("UPDATE borrowings SET return_date = CURDATE(), status = 'Returned' WHERE id = ?");
    $stmt->execute([$borrowId]);
    $stmt = $pdo->prepare("UPDATE books SET available_copies = available_copies + 1 WHERE id = ?");
    $stmt->execute([$b['book_id']]);
    $pdo->commit();
    return true;
}
