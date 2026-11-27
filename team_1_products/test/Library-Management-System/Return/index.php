<?php
require_once __DIR__ . '/../Authentication/auth_check.php';
require_once __DIR__ . '/../Database/database.php';

$pageTitle  = 'Returned Books';
$activePage = 'borrow';
$records = $pdo->query("
    SELECT br.*, m.name AS member_name, bk.title AS book_title
    FROM borrowings br
    JOIN members m ON m.id = br.member_id
    JOIN books bk ON bk.id = br.book_id
    WHERE br.status = 'Returned'
    ORDER BY br.return_date DESC
")->fetchAll();

require __DIR__ . '/../Includes/header.php';
require __DIR__ . '/../Includes/navbar.php';
?>
<main class="main-content">
    <h1 class="page-title">Returned Books</h1>
    <div class="card">
        <table class="data-table">
            <tr><th>#</th><th>Student</th><th>Book</th><th>Issued</th><th>Returned</th></tr>
            <?php foreach ($records as $r): ?>
            <tr>
                <td>B<?= str_pad($r['id'], 3, '0', STR_PAD_LEFT) ?></td>
                <td><?= htmlspecialchars($r['member_name']) ?></td>
                <td><?= htmlspecialchars($r['book_title']) ?></td>
                <td><?= htmlspecialchars($r['issue_date']) ?></td>
                <td><?= htmlspecialchars($r['return_date']) ?></td>
            </tr>
            <?php endforeach; ?>
            <?php if (!$records): ?><tr><td colspan="5">No returned books yet.</td></tr><?php endif; ?>
        </table>
    </div>
</main>
<?php require __DIR__ . '/../Includes/footer.php'; ?>
