<?php
$host = "localhost";
$username = "root";
$password = "";
$db_name = "php_db";
$port = 3306;

$conn = new mysqli($host, $username, $password, $db_name, $port);

if ($conn->connect_error) {
    die("Database connection Failed!! " . $conn->connect_error);
}

echo "Database connection successfully";
?>