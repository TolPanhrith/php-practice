<?php
require_once __DIR__ . '/../Authentication/auth_check.php';
require_once __DIR__ . '/member_controller.php';

$pageTitle  = 'Add Student';
$activePage = 'members';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    if ($name === '') {
        $error = 'Name is required.';
    } else {
        createMember($pdo, [
            'name'   => $name,
            'email'  => trim($_POST['email'] ?? ''),
            'phone'  => trim($_POST['phone'] ?? ''),
            'class'  => trim($_POST['class'] ?? ''),
            'status' => $_POST['status'] ?? 'Active',
        ]);
        header('Location: index.php');
        exit;
    }
}

require __DIR__ . '/../Includes/header.php';
require __DIR__ . '/../Includes/navbar.php';
?>
<main class="main-content">
    <h1 class="page-title">Add Student</h1>
    <div class="form-card">
        <?php if ($error): ?><div class="alert alert-error"><?= htmlspecialchars($error) ?></div><?php endif; ?>
        <form method="POST" action="create.php">
            <div class="form-group"><label>Name</label><input type="text" name="name" required value="<?= htmlspecialchars($_POST['name'] ?? '') ?>"></div>
            <div class="form-group"><label>Email</label><input type="email" name="email" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"></div>
            <div class="form-group"><label>Phone</label><input type="text" name="phone" value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>"></div>
            <div class="form-group"><label>Class</label><input type="text" name="class" value="<?= htmlspecialchars($_POST['class'] ?? '') ?>"></div>
            <div class="form-group">
                <label>Status</label>
                <select name="status">
                    <option value="Active">Active</option>
                    <option value="Approved">Approved</option>
                    <option value="Pending">Pending</option>
                </select>
            </div>
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Save</button>
                <a href="index.php" class="btn btn-outline">Cancel</a>
            </div>
        </form>
    </div>
</main>
<?php require __DIR__ . '/../Includes/footer.php'; ?>
