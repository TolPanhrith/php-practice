<?php
require_once __DIR__ . '/../Authentication/auth_check.php';
require_once __DIR__ . '/../Database/database.php';

$pageTitle  = 'Dashboard';
$activePage = 'dashboard';

// ---- Stats ----
$totalStudents = (int) $pdo->query('SELECT COUNT(*) c FROM members')->fetch()['c'];
$booksAvailable = (int) $pdo->query('SELECT COALESCE(SUM(available_copies),0) c FROM books')->fetch()['c'];
$booksIssued   = (int) $pdo->query("SELECT COUNT(*) c FROM borrowings WHERE status = 'Issued'")->fetch()['c'];
$totalCopies   = (int) $pdo->query('SELECT COALESCE(SUM(total_copies),0) c FROM books')->fetch()['c'];

// ---- Recent borrow/return records ----
$recent = $pdo->query("
    SELECT br.id, m.name AS student_name, bk.title AS book_name, br.issue_date, br.due_date, br.status
    FROM borrowings br
    JOIN members m ON m.id = br.member_id
    JOIN books bk ON bk.id = br.book_id
    ORDER BY br.id DESC LIMIT 5
")->fetchAll();

// ---- Recently added books (wishlist-style panel) ----
$recentBooks = $pdo->query("SELECT title FROM books ORDER BY id DESC LIMIT 3")->fetchAll();

require __DIR__ . '/../Includes/header.php';
require __DIR__ . '/../Includes/navbar.php';
?>
<main class="main-content">
    <div class="topbar">
        <div class="search-box">🔍 <input type="text" placeholder="Search..."></div>
        <div class="date-range">📅 Apr 14 - May 18, 2023 ▾</div>
        <div class="profile">
            <div class="avatar"><?= strtoupper(substr($_SESSION['user_name'] ?? 'U', 0, 1)) ?></div>
        </div>
    </div>

    <h1 class="page-title welcome-banner"><span class="emoji">👋</span> Welcome <?= htmlspecialchars($_SESSION['user_name'] ?? 'Admin') ?>!</h1>
    <p class="page-subtitle">A new book can be added to your library. <a href="../Books/create.php" style="color:var(--purple);font-weight:600;">Learn More</a></p>

    <div class="stat-grid">
        <div class="stat-card">
            <div class="stat-top">
                <div class="icon-badge">🎓</div>
                <span class="delta up">+2.5%</span>
            </div>
            <div class="stat-value"><?= number_format($totalStudents) ?></div>
            <div class="stat-label">Total Students</div>
        </div>
        <div class="stat-card">
            <div class="stat-top">
                <div class="icon-badge">📗</div>
                <span class="delta up">+2.5%</span>
            </div>
            <div class="stat-value"><?= number_format($booksAvailable) ?></div>
            <div class="stat-label">Books available</div>
        </div>
        <div class="stat-card">
            <div class="stat-top">
                <div class="icon-badge">🔖</div>
                <span class="delta down">-2.5%</span>
            </div>
            <div class="stat-value"><?= number_format($booksIssued) ?></div>
            <div class="stat-label">Book Issued</div>
        </div>
        <div class="stat-card">
            <div class="stat-top">
                <div class="icon-badge">📘</div>
                <span class="delta up">+2.5%</span>
            </div>
            <div class="stat-value"><?= number_format($totalCopies) ?></div>
            <div class="stat-label">Book due for Return</div>
        </div>
    </div>

    <div class="panel-grid">
        <div class="card" style="grid-column: span 1;">
            <div class="card-header"><h3>Fees Pending</h3><a class="view-all" href="../Members/index.php">View All</a></div>
            <table class="data-table">
                <tr><th>Students</th><th>Amount</th><th>Status</th></tr>
                <tr>
                    <td class="person-cell"><span class="avatar-sm">A</span> Alany Haust</td>
                    <td>$31.48</td><td><span class="badge pending">Pending</span></td>
                </tr>
                <tr>
                    <td class="person-cell"><span class="avatar-sm">J</span> Jimmy Feron</td>
                    <td>$58.18</td><td><span class="badge pending">Pending</span></td>
                </tr>
            </table>
        </div>

        <div class="card" style="grid-column: span 1;">
            <div class="card-header"><h3>Student Profile</h3><a class="view-all" href="../Members/index.php">View All</a></div>
            <table class="data-table">
                <tr><th>Student</th><th>Class</th><th>Status</th></tr>
                <?php foreach ($recent as $r): ?>
                <tr>
                    <td class="person-cell"><span class="avatar-sm"><?= strtoupper(substr($r['student_name'],0,1)) ?></span> <?= htmlspecialchars($r['student_name']) ?></td>
                    <td><?= htmlspecialchars($r['due_date']) ?></td>
                    <td><span class="badge <?= strtolower($r['status']) ?>"><?= htmlspecialchars($r['status']) ?></span></td>
                </tr>
                <?php endforeach; ?>
                <?php if (!$recent): ?><tr><td colspan="3">No records yet.</td></tr><?php endif; ?>
            </table>
        </div>

        <div class="card" style="grid-column: span 1;">
            <button class="wishlist-btn">🔖 Wishlist</button>
            <?php foreach ($recentBooks as $b): ?>
            <div class="book-row">
                <div class="book-cover">Cover</div>
                <div>
                    <div class="b-title"><?= htmlspecialchars($b['title']) ?></div>
                    <div class="b-author">Added recently</div>
                </div>
            </div>
            <?php endforeach; ?>
            <?php if (!$recentBooks): ?><p style="color:var(--text-muted);font-size:13px;">No books yet.</p><?php endif; ?>
        </div>
    </div>

    <div class="card">
        <div class="card-header"><h3>Book Issued / Returned</h3><a class="view-all" href="../Borrow/index.php">View All</a></div>
        <table class="data-table">
            <tr><th>#</th><th>Student Name</th><th>Book Name</th><th>Issued Date</th><th>Return Date</th><th>Status</th></tr>
            <?php foreach ($recent as $r): ?>
            <tr>
                <td>B<?= str_pad($r['id'], 2, '0', STR_PAD_LEFT) ?></td>
                <td class="person-cell"><span class="avatar-sm"><?= strtoupper(substr($r['student_name'],0,1)) ?></span> <?= htmlspecialchars($r['student_name']) ?></td>
                <td><?= htmlspecialchars($r['book_name']) ?></td>
                <td><?= htmlspecialchars($r['issue_date']) ?></td>
                <td><?= htmlspecialchars($r['due_date']) ?></td>
                <td><span class="badge <?= strtolower($r['status']) ?>"><?= htmlspecialchars($r['status']) ?></span></td>
            </tr>
            <?php endforeach; ?>
            <?php if (!$recent): ?><tr><td colspan="6">No borrow records yet.</td></tr><?php endif; ?>
        </table>
    </div>
</main>
<?php require __DIR__ . '/../Includes/footer.php'; ?>
