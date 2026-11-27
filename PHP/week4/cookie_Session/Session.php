<?php
    session_start();

    // create session id or key
    $_SESSION['email'] = "Thiv@gmail.com";
    $_SESSION['role'] = "Admin";

    // read session by id or key
    if (isset($_SESSION['email'])) {
        echo "<h1>Welcome to home page : ".$_SESSION['email']."</h1>";
        echo "<h1>Welcome to home page : ".$_SESSION['role']."</h1>";
    }

    // delete single session id
    unset($_SESSION['role']);

    // delete all session
    session_destroy();
?>