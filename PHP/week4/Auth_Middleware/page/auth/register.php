<?php
session_start();

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: sans-serif;
            min-height: 100vh;
            background: #f9f9f7;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .card {
            background: #fff;
            border: 1px solid #e0dfd8;
            border-radius: 16px;
            padding: 2rem;
            width: 100%;
            max-width: 360px;
        }
        .header { text-align: center; margin-bottom: 1.75rem; }
        .icon-wrap {
            width: 48px; height: 48px;
            border-radius: 50%;
            background: #f1f0ea;
            border: 1px solid #e0dfd8;
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 1rem;
        }
        .icon-wrap i { font-size: 22px; color: #888; }
        h1 { font-size: 20px; font-weight: 500; color: #1a1a1a; margin-bottom: 0.25rem; }
        .sub { font-size: 13px; color: #666; }
        .field { margin-bottom: 1rem; }
        label { font-size: 13px; color: #666; display: block; margin-bottom: 6px; }
        .input-wrap { position: relative; }
        .input-wrap .icon {
            position: absolute; left: 10px;
            top: 50%; transform: translateY(-50%);
            font-size: 16px; color: #bbb;
            pointer-events: none;
        }
        .input-wrap .toggle {
            position: absolute; right: 10px;
            top: 50%; transform: translateY(-50%);
            font-size: 16px; color: #bbb;
            cursor: pointer;
        }
        input[type="text"],
        input[type="email"],
        input[type="password"] {
            width: 100%;
            padding: 9px 36px 9px 34px;
            font-size: 14px;
            border: 1px solid #e0dfd8;
            border-radius: 8px;
            outline: none;
            color: #1a1a1a;
            background: #fff;
        }
        input:focus { border-color: #aaa; }
        .btn-register {
            width: 100%; padding: 10px;
            font-size: 14px; font-weight: 500;
            background: #1a1a1a; color: #fff;
            border: none; border-radius: 8px; cursor: pointer;
            margin-top: 0.5rem;
        }
        .btn-register:hover { background: #333; }
        .footer { text-align: center; font-size: 13px; color: #666; margin-top: 1.25rem; }
        .footer a { color: #1a1a1a; font-weight: 500; text-decoration: none; }
    </style>
</head>
<body>
    <H1><?php
if(isset($_SESSION['ERROR'])){
    echo "<h1>{$_SESSION['ERROR']}</h1>";
    unset($_SESSION['ERROR']);
}
?></H1>
    
<div class="card">
    <div class="header">
        <div class="icon-wrap">
            <i class="ti ti-user-plus"></i>
        </div>
        <h1>Create an account</h1>
        <p class="sub">Fill in the details below to get started</p>
    </div>

    <form action="../../Authcontroller/AuthController.php" method="post">
        <div class="field">
            <label for="username">Username</label>
            <div class="input-wrap">
                <i class="ti ti-user icon"></i>
                <input type="text" id="username" name="username" placeholder="Enter your username" required />
            </div>
        </div>

        <div class="field">
            <label for="email">Email address</label>
            <div class="input-wrap">
                <i class="ti ti-mail icon"></i>
                <input type="email" id="email" name="email" placeholder="you@example.com" required />
            </div>
        </div>

        <div class="field">
            <label for="password">Password</label>
            <div class="input-wrap">
                <i class="ti ti-lock icon"></i>
                <input type="password" id="password" name="password" placeholder="••••••••" required />
                <i class="ti ti-eye toggle" id="eye" onclick="togglePwd()"></i>
            </div>
        </div>

        <button type="submit" name="btnregister" class="btn-register">Register</button>
    </form>

    <p class="footer">Already have an account? <a href="./login.php">Sign in</a></p>
</div>

<script>
    function togglePwd() {
        const p = document.getElementById('password');
        const e = document.getElementById('eye');
        if (p.type === 'password') {
            p.type = 'text';
            e.classList.replace('ti-eye', 'ti-eye-off');
        } else {
            p.type = 'password';
            e.classList.replace('ti-eye-off', 'ti-eye');
        }
    }
</script>
</body>
</html>