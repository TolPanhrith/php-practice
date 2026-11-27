<?php
// use mysqli (function) for connection to db
    $host = "localhost"; // server name
    $username = "root";
    $password = "";
    $db_naame = "php_db";
    $port = 3306; // optional

$conn = mysqli_connect($host,$username,$password,$db_naame,$port);

    if(!$conn){
        die("Connection Failed : ".mysqli_connect_error());
    }

    echo "Database connection successfully";
?>