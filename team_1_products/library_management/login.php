<!DOCTYPE html>
<html lang="km">
<head>
    <meta charset="UTF-8">
    <title>Login - Library Management System</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <h2>Login</h2>
    <form id="loginForm">
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit">Login</button>
    </form>
    <script src="jquery/jquery-3.7.1.min.js"></script>
    <script>
    $('#loginForm').on('submit', function(e){
        e.preventDefault();
        $.post('api/auth_handler.php', $(this).serialize() + '&action=login', function(res){
            console.log(res);
        }, 'json');
    });
    </script>
</body>
</html>
