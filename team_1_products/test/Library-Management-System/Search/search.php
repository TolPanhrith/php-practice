<?php
require_once __DIR__ . '/../Authentication/auth_check.php';
require_once __DIR__ . '/../Database/database.php';

$pageTitle  = 'Search';
$activePage = 'books';
$q = trim($_GET['q'] ?? '');
$results = [];
if ($q !== '') {
    $stmt = $pdo->prepare("SELECT b.*, a.name AS author_name FROM books b
                            LEFT JOIN authors a ON a.id = b.author_id
                            WHERE b.title LIKE ? OR a.name LIKE ? OR b.isbn LIKE ?");
    $like = "%$q%";
    $stmt->execute([$like, $like, $like]);
    $results = $stmt->fetchAll();
}

require __DIR__ . '/../Includes/header.php';
require __DIR__ . '/../Includes/navbar.php';
?>
<main class="main-content">
    <h1 class="page-title">Search Books</h1>
    <form class="search-box" method="GET" action="search.php" style="max-width:420px;margin-bottom:20px;">
        🔍 <input type="text" name="q" placeholder="Search by title, author, ISBN..." value="<?= htmlspecialchars($q) ?>">
    </form>
    <div class="card">
        <table class="data-table">
            <tr><th>Title</th><th>Author</th><th>ISBN</th><th>Available</th></tr>
            <?php foreach ($results as $b): ?>
            <tr>
                <td><?= htmlspecialchars($b['title']) ?></td>
                <td><?= htmlspecialchars($b['author_name'] ?? '—') ?></td>
                <td><?= htmlspecialchars($b['isbn'] ?? '—') ?></td>
                <td><?= (int)$b['available_copies'] ?></td>
            </tr>
            <?php endforeach; ?>
            <?php if ($q !== '' && !$results): ?><tr><td colspan="4">No results for "<?= htmlspecialchars($q) ?>".</td></tr><?php endif; ?>
        </table>
    </div>
</main>
<?php require __DIR__ . '/../Includes/footer.php'; ?>
