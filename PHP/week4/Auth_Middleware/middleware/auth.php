<?php


    if(!isset($_SESSION['islogin'])){
        header("Location : ../page/auth/login.php");
        exit();
    }


?>