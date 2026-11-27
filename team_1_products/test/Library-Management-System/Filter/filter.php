<?php
require_once __DIR__ . '/../Authentication/auth_check.php';
require_once __DIR__ . '/../Database/database.php';

$pageTitle  = 'Filter Books';
$activePage = 'books';
$categoryId = (int)($_GET['category_id'] ?? 0);
$categories = $pdo->query("SELECT id, name FROM categories ORDER BY name")->fetchAll();

$sql = "SELECT b.*, a.name AS author_name, c.name AS category_name
        FROM books b
        LEFT JOIN authors a ON a.id = b.author_id
        LEFT JOIN categories c ON c.id = b.category_id";
$params = [];
if ($categoryId) {
    $sql .= " WHERE b.category_id = ?";
    $params[] = $categoryId;
}
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$books = $stmt->fetchAll();

require __DIR__ . '/../Includes/header.php';
require __DIR__ . '/../Includes/navbar.php';
?>
<main class="main-content">
    <h1 class="page-title">Filter Books</h1>
    <form method="GET" action="filter.php" class="form-group" style="max-width:280px;">
        <label>Category</label>
        <select name="category_id" onchange="this.form.submit()">
            <option value="0">All Categories</option>
            <?php foreach ($categories as $c): ?>
                <option value="<?= $c['id'] ?>" <?= $categoryId === (int)$c['id'] ? 'selected' : '' ?>><?= htmlspecialchars($c['name']) ?></option>
            <?php endforeach; ?>
        </select>
    </form>
    <div class="card">
        <table class="data-table">
            <tr><th>Title</th><th>Author</th><th>Category</th><th>Available</th></tr>
            <?php foreach ($books as $b): ?>
            <tr>
                <td><?= htmlspecialchars($b['title']) ?></td>
                <td><?= htmlspecialchars($b['author_name'] ?? '—') ?></td>
                <td><?= htmlspecialchars($b['category_name'] ?? '—') ?></td>
                <td><?= (int)$b['available_copies'] ?></td>
            </tr>
            <?php endforeach; ?>
            <?php if (!$books): ?><tr><td colspan="4">No books in this category.</td></tr><?php endif; ?>
        </table>
    </div>
</main>
<?php require __DIR__ . '/../Includes/footer.php'; ?>
