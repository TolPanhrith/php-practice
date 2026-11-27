<?php
// Sidebar navigation — active link highlighted via $activePage set by the calling page
$activePage = $activePage ?? '';
$userName = $_SESSION['user_name'] ?? 'Guest';
$userRole = $_SESSION['user_role'] ?? 'Admin';
$initial  = strtoupper(substr($userName, 0, 1));

function navLink($href, $icon, $label, $key, $activePage) {
    $cls = $activePage === $key ? 'active' : '';
    echo "<a class=\"$cls\" href=\"$href\"><span>$icon</span><span>$label</span></a>";
}
?>
<aside class="sidebar">
    <div class="brand"><span class="icon">📚</span> Library Pro</div>
    <nav>
        <?php
        navLink('../Dashboard/index.php', '🏠', 'Dashboard', 'dashboard', $activePage);
        navLink('../Members/index.php', '🎓', 'Students', 'members', $activePage);
        navLink('../Books/index.php', '📗', 'Books Available', 'books', $activePage);
        navLink('../Borrow/index.php', '🔁', 'Book Issued/Return', 'borrow', $activePage);
        navLink('../Categories/index.php', '🏷️', 'Categories', 'categories', $activePage);
        navLink('../Authors/index.php', '✍️', 'Authors', 'authors', $activePage);
        ?>
    </nav>
    <div class="upgrade-box">
        Want to upgrade?
        <br><button type="button">Upgrade now</button>
    </div>
    <div class="user-box">
        <div class="avatar"><?= $initial ?></div>
        <div>
            <div class="u-name"><?= htmlspecialchars($userName) ?></div>
            <div class="u-role"><?= htmlspecialchars($userRole) ?></div>
        </div>
        <a class="logout" href="../Authentication/logout.php" title="Logout">⎋</a>
    </div>
</aside>
