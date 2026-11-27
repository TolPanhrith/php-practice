<?php
    // print_r($_GET);
    // echo $_GET['name'];

    if (isset($_POST['btnsave'])){
        $name = htmlspecialchars(trim($_POST['name']));
        $email = htmlspecialchars(trim($_POST['email']));
        $password = htmlspecialchars(trim($_POST['password']));

        if (empty($name)){
            echo '<script>alert("Invalid name, Please enter again ")</script>';
        };

        if (!filter_var($email,FILTER_VALIDATE_EMAIL)){
           echo '<script>alert("Invalid email, Please enter again ")</script>';
        };

        $hash_password = password_hash($password, PASSWORD_BCRYPT);

        echo "name :".$name."<br>"; 
        echo "email :".$email."<br>";
        echo "password :".$hash_password."<br>";
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <!-- method : get(to URL or get form URL) ,post (for submit data)-->
    <form action="" method="post">
        <input type="text" name="name">
        <input type="text" name="email">
        <input type="text" name="password">
        <button type="submit" name="btnsave">send</button>

    </form>
</body>
</html>