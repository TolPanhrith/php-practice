<?php
include '../config/db_mysql_1.php';

$usSername = "panha";
$email = "rit4rfy7uhh@gmail.com";
$password = "111111111111";

// SQL query (FIXED variable name)
$sql = "INSERT INTO `user`(`username`, `email`, `password`)
        VALUES ('$username', '$email', '$password')";

if ($conn->query($sql) === TRUE) {
    echo "<script>alert('User inserted successfully')</script>";
} else {
    echo "<script>alert('User insert to DB failed !!')</script>";
}
?>