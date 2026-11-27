<?php
    include '../config/db_mysql_2.php';

    $username = "Tol";
    $email = "3edt6yhrith@gmail.com";
    $password = "11111178";

    $sql = "INSERT INTO `user`(`username`, `email`, `password`)
            VALUES ('$username','$email','$password')";

    if(!mysqli_query($conn, $sql)){
        echo "<script>alert('User insert to db Failed !!')</script>";
    }

    echo "<script>alert('User insert to db Successfully !!')</script>";
?>