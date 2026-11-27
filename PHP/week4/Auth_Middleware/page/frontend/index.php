<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <!-- <h1>Welcome<?=  isset($_SESSION['name']) ? $_SESSION['name'] : 'Guest'?></h1> -->

    <h1>welcome to username :
        <?=  $_SESSION['name'] ?>
    </h1>
    <h1><?=  $_SESSION['role'] ?></h1>
</body>
</html>