<?php
    include './connection.php';

    $conn = new Database();

    if($conn){
        echo "Database connection success";
    }


?>