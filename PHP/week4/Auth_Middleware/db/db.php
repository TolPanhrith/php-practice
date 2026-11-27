<?php

    $dsn = "mysql:host=localhost;dbname=db_auth_php;charset=utf8mb4";

    try {
        $conn = new PDO($dsn, "root", "");

        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        echo "Database connection successfully";
    } catch (PDOException $e) {
        die("Error : " . $e->getMessage());
    }

?>