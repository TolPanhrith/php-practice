<?php
// index.php - public landing page / redirect to client or admin
require_once __DIR__ . '/middleware/auth.php';

if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin') {
    header("Location: admin/dashboard.php");
} else {
    header("Location: client/index.php");
}
exit();
