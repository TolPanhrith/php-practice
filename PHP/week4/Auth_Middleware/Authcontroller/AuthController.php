<?php
include '../db/db.php';
session_start();

function register(){

    global $conn;

    $username = trim($_POST['username'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $rawPassword = trim($_POST['password'] ?? '');

    // ✅ Validate FIRST before doing anything
    if(empty($username) || empty($email) || empty($rawPassword)){
        $_SESSION['ERROR'] = "Some Field is Missing.";
        header("Location: ../page/auth/register.php");
        exit();
    }

    if(!filter_var($email, FILTER_VALIDATE_EMAIL)){
        $_SESSION['ERROR'] = "Invalid Email.";
        header("Location: ../page/auth/register.php");
        exit();
    }

    // ✅ Fixed: removed space in ":email" → was ": email"
    $stmt = $conn->prepare("SELECT * FROM users WHERE email = :email");

    $stmt->execute([
        'email' => $email
    ]);

    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    // ✅ If email already exists, redirect back to register
    if($user){
        $_SESSION['ERROR'] = "Email already registered.";
        header("Location: ../page/auth/register.php");
        exit();
    }

    try {

        $password = password_hash($rawPassword, PASSWORD_DEFAULT);

        $sql = "INSERT INTO users (name, email, password)
                VALUES (:name, :email, :password)";

        $stmt = $conn->prepare($sql);

        $stmt->execute([
            'name'     => $username,
            'email'    => $email,
            'password' => $password
        ]);

        echo "
        <script>
            alert('User register success');
            window.location.href='../page/auth/login.php';
        </script>
        ";

    } catch(PDOException $e){
        die('Error: ' . $e->getMessage());
    }
}

function login(){

    global $conn;

    $email       = trim($_POST['email'] ?? '');
    $password    = trim($_POST['password'] ?? '');

    if(empty($email) || empty($password)){
        $_SESSION['ERROR'] = "Some Field is Missing.";
        header("Location: ../page/auth/login.php");
        exit();
    }

    // ✅ Fixed: removed space in ": email" → :email
    $stmt = $conn->prepare("SELECT * FROM users WHERE email = :email");

    $stmt->execute([
        'email' => $email
    ]);

    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    // ✅ Fixed: if NO user found, redirect to login (not register)
    if(!$user){
        $_SESSION['ERROR'] = "Email not found.";
        header("Location: ../page/auth/login.php");
        exit();
    }

    // ✅ Fixed: removed space in "Location :" → "Location:"
    // Save user name,passwork,role into session
    if(password_verify($password, $user['password'])){
        $_SESSION['name'] = $user['name'];
        $_SESSION['role'] = $user['role'];
        header("Location: ../page/frontend/index.php");
        exit();
    } else {
        $_SESSION['ERROR'] = "Wrong password.";
        header("Location: ../page/auth/login.php");
        exit();
    }
}

if(isset($_POST['btnregister'])){
    register();
}

if(isset($_POST['btnlogin'])){
    login();
}