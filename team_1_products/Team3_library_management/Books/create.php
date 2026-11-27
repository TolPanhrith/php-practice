<?php
require_once __DIR__ . '/../Authentication/auth_check.php';
require_once __DIR__ . '/book_controller.php';

$pageTitle  = 'Add Book';
$activePage = 'books';
$error = '';

// Still fetched to power the datalist suggestions (optional autocomplete).
$authors    = $pdo->query('SELECT id, name FROM authors ORDER BY name')->fetchAll();
$categories = $pdo->query('SELECT id, name FROM categories ORDER BY name')->fetchAll();

/**
 * Find an author by name (case-insensitive), or create one if it doesn't exist.
 * Returns the author id, or null if no name was given.
 */
function findOrCreateAuthor(PDO $pdo, string $name): ?int
{
    $name = trim($name);
    if ($name === '') {
        return null;
    }

    $stmt = $pdo->prepare('SELECT id FROM authors WHERE LOWER(name) = LOWER(?) LIMIT 1');
    $stmt->execute([$name]);
    $id = $stmt->fetchColumn();
    if ($id) {
        return (int)$id;
    }

    $stmt = $pdo->prepare('INSERT INTO authors (name) VALUES (?)');
    $stmt->execute([$name]);
    return (int)$pdo->lastInsertId();
}

/**
 * Find a category by name (case-insensitive), or create one if it doesn't exist.
 * Returns the category id, or null if no name was given.
 */
function findOrCreateCategory(PDO $pdo, string $name): ?int
{
    $name = trim($name);
    if ($name === '') {
        return null;
    }

    $stmt = $pdo->prepare('SELECT id FROM categories WHERE LOWER(name) = LOWER(?) LIMIT 1');
    $stmt->execute([$name]);
    $id = $stmt->fetchColumn();
    if ($id) {
        return (int)$id;
    }

    $stmt = $pdo->prepare('INSERT INTO categories (name) VALUES (?)');
    $stmt->execute([$name]);
    return (int)$pdo->lastInsertId();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    if ($title === '') {
        $error = 'Title is required.';
    } else {
        $authorId   = findOrCreateAuthor($pdo, $_POST['author_name'] ?? '');
        $categoryId = findOrCreateCategory($pdo, $_POST['category_name'] ?? '');

        createBook($pdo, [
            'title'         => $title,
            'author_id'     => $authorId,
            'category_id'   => $categoryId,
            'isbn'          => trim($_POST['isbn'] ?? ''),
            'total_copies'  => max(1, (int)($_POST['total_copies'] ?? 1)),
        ]);
        header('Location: index.php');
        exit;
    }
}

require __DIR__ . '/../Includes/header.php';
require __DIR__ . '/../Includes/navbar.php';
?>
<main class="main-content">
    <link rel="stylesheet" href="style.css">
    <h1 class="page-title">Add Book</h1>
    <p class="page-subtitle">Add a new title to the catalogue.</p>
    <div class="form-card">
        <?php if ($error): ?><div class="alert alert-error"><?= htmlspecialchars($error) ?></div><?php endif; ?>
        <form method="POST" action="create.php">
            <div class="form-group">
                <label>Title</label>
                <input type="text" name="title" required value="<?= htmlspecialchars($_POST['title'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label>Author</label>
                <input type="text" name="author_name" list="authorsList" placeholder="Type author name"
                       value="<?= htmlspecialchars($_POST['author_name'] ?? '') ?>">
                <datalist id="authorsList">
                    <?php foreach ($authors as $a): ?>
                        <option value="<?= htmlspecialchars($a['name']) ?>">
                    <?php endforeach; ?>
                </datalist>
            </div>
            <div class="form-group">
                <label>Category</label>
                <input type="text" name="category_name" list="categoriesList" placeholder="Type category name"
                       value="<?= htmlspecialchars($_POST['category_name'] ?? '') ?>">
                <datalist id="categoriesList">
                    <?php foreach ($categories as $c): ?>
                        <option value="<?= htmlspecialchars($c['name']) ?>">
                    <?php endforeach; ?>
                </datalist>
            </div>
            <div class="form-group">
                <label>ISBN</label>
                <input type="text" name="isbn" value="<?= htmlspecialchars($_POST['isbn'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label>Total Copies</label>
                <input type="number" name="total_copies" min="1" value="<?= htmlspecialchars($_POST['total_copies'] ?? 1) ?>">
            </div>
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Save Book</button>
                <a href="index.php" class="btn btn-outline">Cancel</a>
            </div>
        </form>
    </div>
</main>
<?php require __DIR__ . '/../Includes/footer.php'; ?>