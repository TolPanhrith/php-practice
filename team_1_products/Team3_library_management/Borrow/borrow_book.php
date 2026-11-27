<?php
require_once __DIR__ . '/../Authentication/auth_check.php';
require_once __DIR__ . '/borrow_controller.php';

$pageTitle  = 'Issue Book';
$activePage = 'borrow';
$error = '';

$books   = $pdo->query("SELECT id, title, available_copies FROM books WHERE available_copies > 0 ORDER BY title")->fetchAll();
$members = $pdo->query("SELECT id, name FROM members ORDER BY name")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $bookId   = (int)($_POST['book_id'] ?? 0);
    $memberId = (int)($_POST['member_id'] ?? 0);
    $dueDate  = $_POST['due_date'] ?? date('Y-m-d', strtotime('+14 days'));

    if (!$bookId || !$memberId) {
        $error = 'Please select a book and a student.';
    } elseif (!issueBook($pdo, $bookId, $memberId, $dueDate)) {
        $error = 'This book has no available copies.';
    } else {
        header('Location: index.php');
        exit;
    }
}

require __DIR__ . '/../Includes/header.php';
require __DIR__ . '/../Includes/navbar.php';
?>
<main class="main-content">
    <link rel="stylesheet" href="style.css">
    <h1 class="page-title">Issue Book</h1>
    <div class="form-card">
        <?php if ($error): ?><div class="alert alert-error"><?= htmlspecialchars($error) ?></div><?php endif; ?>
        <form method="POST" action="borrow_book.php">
            <div class="form-group">
                <label>Book</label>
                <select name="book_id" required>
                    <option value="">— Select book —</option>
                    <?php foreach ($books as $b): ?>
                        <option value="<?= $b['id'] ?>"><?= htmlspecialchars($b['title']) ?> (<?= $b['available_copies'] ?> available)</option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label>Student</label>
                <select name="member_id" required>
                    <option value="">— Select student —</option>
                    <?php foreach ($members as $m): ?>
                        <option value="<?= $m['id'] ?>"><?= htmlspecialchars($m['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label>Due Date</label>
                <input type="date" name="due_date" value="<?= date('Y-m-d', strtotime('+14 days')) ?>">
            </div>
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Issue Book</button>
                <a href="index.php" class="btn btn-outline">Cancel</a>
            </div>
        </form>
    </div>
</main>
<?php require __DIR__ . '/../Includes/footer.php'; ?>
