<!-- <?php
session_start();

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
?> -->