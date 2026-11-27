<?php
    session_start();

    if(!isset($_SESSION['islogin'])){
        header("Location: ../page/auth/login.php");
        exit();
    }

    if($_SESSION['role'] != "admin"){
        header("Location: ../page/frontend/index.php");
        exit();
    }

// ❌ Not logged in
if (!isset($_SESSION['islogin'])) {
    header("Location: ../auth/login.php");
    exit();
}

// ❌ Not admin
if ($_SESSION['role'] !== "admin") {
    header("Location: ../index.php"); // or show "Access Denied"
    exit();
}

// ✅ Admin allowed
header("Location: ../Admin/Dashboard.php");
exit();


?>