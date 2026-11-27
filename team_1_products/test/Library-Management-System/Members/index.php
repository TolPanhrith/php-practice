<?php
require_once __DIR__ . '/../Authentication/auth_check.php';
require_once __DIR__ . '/member_controller.php';

$pageTitle  = 'Students';
$activePage = 'members';
$members = getAllMembers($pdo);

require __DIR__ . '/../Includes/header.php';
require __DIR__ . '/../Includes/navbar.php';
?>
<main class="main-content">
    <div class="topbar">
        <h1 class="page-title" style="margin:0;">Students</h1>
        <a href="create.php" class="btn btn-primary">+ Add Student</a>
    </div>
    <div class="card">
        <table class="data-table">
            <tr><th>ID</th><th>Name</th><th>Class</th><th>Email</th><th>Phone</th><th>Status</th><th>Actions</th></tr>
            <?php foreach ($members as $m): ?>
            <tr>
                <td>S<?= str_pad($m['id'], 3, '0', STR_PAD_LEFT) ?></td>
                <td class="person-cell"><span class="avatar-sm"><?= strtoupper(substr($m['name'],0,1)) ?></span> <?= htmlspecialchars($m['name']) ?></td>
                <td><?= htmlspecialchars($m['class'] ?? '—') ?></td>
                <td><?= htmlspecialchars($m['email'] ?? '—') ?></td>
                <td><?= htmlspecialchars($m['phone'] ?? '—') ?></td>
                <td><span class="badge <?= strtolower($m['status']) ?>"><?= htmlspecialchars($m['status']) ?></span></td>
                <td>
                    <a class="btn btn-outline btn-sm" href="edit.php?id=<?= $m['id'] ?>">Edit</a>
                    <a class="btn btn-danger btn-sm" href="delete.php?id=<?= $m['id'] ?>" onclick="return confirm('Delete this student?');">Delete</a>
                </td>
            </tr>
            <?php endforeach; ?>
            <?php if (!$members): ?><tr><td colspan="7">No students found.</td></tr><?php endif; ?>
        </table>
    </div>
</main>
<?php require __DIR__ . '/../Includes/footer.php'; ?>
