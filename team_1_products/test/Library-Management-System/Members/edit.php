<?php
require_once __DIR__ . '/../Authentication/auth_check.php';
require_once __DIR__ . '/member_controller.php';

$pageTitle  = 'Edit Student';
$activePage = 'members';
$id = (int)($_GET['id'] ?? 0);
$member = getMemberById($pdo, $id);
if (!$member) { header('Location: index.php'); exit; }
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    if ($name === '') {
        $error = 'Name is required.';
    } else {
        updateMember($pdo, $id, [
            'name'   => $name,
            'email'  => trim($_POST['email'] ?? ''),
            'phone'  => trim($_POST['phone'] ?? ''),
            'class'  => trim($_POST['class'] ?? ''),
            'status' => $_POST['status'] ?? 'Active',
        ]);
        header('Location: index.php');
        exit;
    }
    $member = array_merge($member, $_POST);
}

require __DIR__ . '/../Includes/header.php';
require __DIR__ . '/../Includes/navbar.php';
?>
<main class="main-content">
    <h1 class="page-title">Edit Student</h1>
    <div class="form-card">
        <?php if ($error): ?><div class="alert alert-error"><?= htmlspecialchars($error) ?></div><?php endif; ?>
        <form method="POST" action="edit.php?id=<?= $id ?>">
            <div class="form-group"><label>Name</label><input type="text" name="name" required value="<?= htmlspecialchars($member['name']) ?>"></div>
            <div class="form-group"><label>Email</label><input type="email" name="email" value="<?= htmlspecialchars($member['email'] ?? '') ?>"></div>
            <div class="form-group"><label>Phone</label><input type="text" name="phone" value="<?= htmlspecialchars($member['phone'] ?? '') ?>"></div>
            <div class="form-group"><label>Class</label><input type="text" name="class" value="<?= htmlspecialchars($member['class'] ?? '') ?>"></div>
            <div class="form-group">
                <label>Status</label>
                <select name="status">
                    <?php foreach (['Active','Approved','Pending'] as $s): ?>
                        <option value="<?= $s ?>" <?= $member['status'] === $s ? 'selected' : '' ?>><?= $s ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Update</button>
                <a href="index.php" class="btn btn-outline">Cancel</a>
            </div>
        </form>
    </div>
</main>
<?php require __DIR__ . '/../Includes/footer.php'; ?>
