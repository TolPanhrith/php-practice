<?php
require_once __DIR__ . '/../Authentication/auth_check.php';
require_once __DIR__ . '/borrow_controller.php';

$pageTitle  = 'Book Issued / Return';
$activePage = 'borrow';
$records = getAllBorrowings($pdo);

require __DIR__ . '/../Includes/header.php';
require __DIR__ . '/../Includes/navbar.php';
?>
<main class="main-content">
    <link rel="stylesheet" href="style.css">
    <div class="topbar">
        <h1 class="page-title" style="margin:0;">Book Issued / Return</h1>
        <div>
            <a href="borrow_book.php" class="btn btn-primary">+ Issue Book</a>
        </div>
    </div>
    <div class="card">
        <table class="data-table">
            <tr><th>#</th><th>Student</th><th>Book</th><th>Issued</th><th>Due</th><th>Returned</th><th>Status</th><th>Actions</th></tr>
            <?php foreach ($records as $r): ?>
            <tr>
                <td>B<?= str_pad($r['id'], 3, '0', STR_PAD_LEFT) ?></td>
                <td><?= htmlspecialchars($r['member_name']) ?></td>
                <td><?= htmlspecialchars($r['book_title']) ?></td>
                <td><?= htmlspecialchars($r['issue_date']) ?></td>
                <td><?= htmlspecialchars($r['due_date']) ?></td>
                <td><?= htmlspecialchars($r['return_date'] ?? '—') ?></td>
                <td><span class="badge <?= strtolower($r['status']) ?>"><?= htmlspecialchars($r['status']) ?></span></td>
                <td>
                    <?php if ($r['status'] === 'Issued'): ?>
                        <a class="btn btn-primary btn-sm" href="../Return/return_book.php?id=<?= $r['id'] ?>">Return</a>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
            <?php if (!$records): ?><tr><td colspan="8">No records yet.</td></tr><?php endif; ?>
        </table>
    </div>
</main>
<?php require __DIR__ . '/../Includes/footer.php'; ?>
