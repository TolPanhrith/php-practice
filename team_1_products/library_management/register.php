<!DOCTYPE html>
<html lang="km">
<head>
    <meta charset="UTF-8">
    <title>Register - Library Management System</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <h2>Register</h2>
    <form id="registerForm">
        <input type="text" name="name" placeholder="Full Name" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit">Register</button>
    </form>
    <script src="jquery/jquery-3.7.1.min.js"></script>
    <script>
    $('#registerForm').on('submit', function(e){
        e.preventDefault();
        $.post('api/auth_handler.php', $(this).serialize() + '&action=register', function(res){
            console.log(res);
        }, 'json');
    });
    </script>
</body>
</html>
