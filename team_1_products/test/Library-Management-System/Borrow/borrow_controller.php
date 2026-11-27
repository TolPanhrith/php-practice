<?php
require_once __DIR__ . '/../Database/database.php';

function getAllBorrowings(PDO $pdo): array {
    return $pdo->query("
        SELECT br.*, m.name AS member_name, bk.title AS book_title
        FROM borrowings br
        JOIN members m ON m.id = br.member_id
        JOIN books bk ON bk.id = br.book_id
        ORDER BY br.id DESC
    ")->fetchAll();
}

function issueBook(PDO $pdo, int $bookId, int $memberId, string $dueDate): bool {
    $stmt = $pdo->prepare("SELECT available_copies FROM books WHERE id = ?");
    $stmt->execute([$bookId]);
    $book = $stmt->fetch();
    if (!$book || $book['available_copies'] <= 0) return false;

    $pdo->beginTransaction();
    $stmt = $pdo->prepare("INSERT INTO borrowings (book_id, member_id, issue_date, due_date, status) VALUES (?, ?, CURDATE(), ?, 'Issued')");
    $stmt->execute([$bookId, $memberId, $dueDate]);
    $stmt = $pdo->prepare("UPDATE books SET available_copies = available_copies - 1 WHERE id = ?");
    $stmt->execute([$bookId]);
    $pdo->commit();
    return true;
}
