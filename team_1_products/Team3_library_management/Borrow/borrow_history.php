<?php
require_once __DIR__ . '/../Authentication/auth_check.php';
require_once __DIR__ . '/borrow_controller.php';

$pageTitle  = 'Borrow History';
$activePage = 'borrow';
$records = getAllBorrowings($pdo);

require __DIR__ . '/../Includes/header.php';
require __DIR__ . '/../Includes/navbar.php';
?>
<main class="main-content">
    <link rel="stylesheet" href="style.css">
    <h1 class="page-title">Borrow History</h1>
    <div class="card">
        <table class="data-table">
            <tr><th>#</th><th>Student</th><th>Book</th><th>Issued</th><th>Due</th><th>Returned</th><th>Status</th></tr>
            <?php foreach ($records as $r): ?>
            <tr>
                <td>B<?= str_pad($r['id'], 3, '0', STR_PAD_LEFT) ?></td>
                <td><?= htmlspecialchars($r['member_name']) ?></td>
                <td><?= htmlspecialchars($r['book_title']) ?></td>
                <td><?= htmlspecialchars($r['issue_date']) ?></td>
                <td><?= htmlspecialchars($r['due_date']) ?></td>
                <td><?= htmlspecialchars($r['return_date'] ?? '—') ?></td>
                <td><span class="badge <?= strtolower($r['status']) ?>"><?= htmlspecialchars($r['status']) ?></span></td>
            </tr>
            <?php endforeach; ?>
        </table>
    </div>
</main>
<?php require __DIR__ . '/../Includes/footer.php'; ?>
