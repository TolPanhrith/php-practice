<?php
// middleware/auth.php
// Include this at the top of any protected page (session-based auth check)

session_start();

function require_login()
{
    if (!isset($_SESSION['user_id'])) {
        header("Location: /login.php");
        exit();
    }
}

function require_admin()
{
    require_login();
    if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
        header("Location: /index.php");
        exit();
    }
}
