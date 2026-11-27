<?php
// Entry point — redirect to dashboard if logged in, otherwise to login
if (session_status() === PHP_SESSION_NONE) session_start();
if (!empty($_SESSION['user_id'])) {
    header('Location: Dashboard/index.php');
} else {
    header('Location: Authentication/login.php');
}
exit;
