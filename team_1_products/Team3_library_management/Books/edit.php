<?php
require_once __DIR__ . '/../Authentication/auth_check.php';
require_once __DIR__ . '/book_controller.php';

$pageTitle  = 'Edit Book';
$activePage = 'books';
$id = (int)($_GET['id'] ?? 0);
$book = getBookById($pdo, $id);
if (!$book) { header('Location: index.php'); exit; }

$error = '';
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

// Current author/category names, used to pre-fill the text inputs on first load.
$currentAuthorName = '';
if (!empty($book['author_id'])) {
    $stmt = $pdo->prepare('SELECT name FROM authors WHERE id = ?');
    $stmt->execute([$book['author_id']]);
    $currentAuthorName = (string)$stmt->fetchColumn();
}

$currentCategoryName = '';
if (!empty($book['category_id'])) {
    $stmt = $pdo->prepare('SELECT name FROM categories WHERE id = ?');
    $stmt->execute([$book['category_id']]);
    $currentCategoryName = (string)$stmt->fetchColumn();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    if ($title === '') {
        $error = 'Title is required.';
    } else {
        $authorId   = findOrCreateAuthor($pdo, $_POST['author_name'] ?? '');
        $categoryId = findOrCreateCategory($pdo, $_POST['category_name'] ?? '');

        updateBook($pdo, $id, [
            'title'         => $title,
            'author_id'     => $authorId,
            'category_id'   => $categoryId,
            'isbn'          => trim($_POST['isbn'] ?? ''),
            'total_copies'  => max(1, (int)($_POST['total_copies'] ?? 1)),
        ]);
        header('Location: index.php');
        exit;
    }
    // Keep the submitted values on screen if validation failed.
    $book = array_merge($book, $_POST);
    $currentAuthorName   = $_POST['author_name'] ?? $currentAuthorName;
    $currentCategoryName = $_POST['category_name'] ?? $currentCategoryName;
}

require __DIR__ . '/../Includes/header.php';
require __DIR__ . '/../Includes/navbar.php';
?>
<main class="main-content">
    <link rel="stylesheet" href="style.css">
    <h1 class="page-title">Edit Book</h1>
    <div class="form-card">
        <?php if ($error): ?><div class="alert alert-error"><?= htmlspecialchars($error) ?></div><?php endif; ?>
        <form method="POST" action="edit.php?id=<?= $id ?>">
            <div class="form-group">
                <label>Title</label>
                <input type="text" name="title" required value="<?= htmlspecialchars($book['title']) ?>">
            </div>
            <div class="form-group">
                <label>Author</label>
                <input type="text" name="author_name" list="authorsList" placeholder="Type author name"
                       value="<?= htmlspecialchars($currentAuthorName) ?>">
                <datalist id="authorsList">
                    <?php foreach ($authors as $a): ?>
                        <option value="<?= htmlspecialchars($a['name']) ?>">
                    <?php endforeach; ?>
                </datalist>
            </div>
            <div class="form-group">
                <label>Category</label>
                <input type="text" name="category_name" list="categoriesList" placeholder="Type category name"
                       value="<?= htmlspecialchars($currentCategoryName) ?>">
                <datalist id="categoriesList">
                    <?php foreach ($categories as $c): ?>
                        <option value="<?= htmlspecialchars($c['name']) ?>">
                    <?php endforeach; ?>
                </datalist>
            </div>
            <div class="form-group">
                <label>ISBN</label>
                <input type="text" name="isbn" value="<?= htmlspecialchars($book['isbn'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label>Total Copies</label>
                <input type="number" name="total_copies" min="1" value="<?= htmlspecialchars($book['total_copies']) ?>">
            </div>
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Update Book</button>
                <a href="index.php" class="btn btn-outline">Cancel</a>
            </div>
        </form>
    </div>
</main>
<?php require __DIR__ . '/../Includes/footer.php'; ?>