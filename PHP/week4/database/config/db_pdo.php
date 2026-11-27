<?php
// use PDO (PHP DATA OBJECT ) for connection to db
$host = "localhost"; // server name
$username = "root";
$password = "";
$db_name = "php_db";
$port = 3306; // optional

// $dsn (Data source name) = "Typedbms,hostNmae,db_name";
$dsn = "mysql:host=$host;dbname=$db_name;charset=utf8mb4";

try {
    $conn = new PDO(
        $dsn,
        $username,
        $password,
    );

    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    echo "Database connection successfully";

} catch (PDOException $e) {
    die("Erorr : " . $e->getMessage());
}