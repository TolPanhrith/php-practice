<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="./css/style.css">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
</head>

<body>
    <div class="form-container">
        <form id="form" action="" method="POST">
            <h2>Login</h2>

            <div id="alertBox"></div>

            <div class="input-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" required>
            </div>

            <div class="input-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
            </div>

            <button type="submit" class="login-btn">Login</button>

            <p>Don't have an account? <a href="register.php">Register</a></p>
        </form>
    </div>
</body>
<script>
    $(document).ready(function(){
        $('#form').submit(function(e){
            e.preventDefault();

            $.ajax({
                url: 'api/auth_handler.php',
                method: 'POST',
                dataType: 'json',
                data: {
                    action: 'login',
                    email: $('#email').val(),
                    password: $('#password').val()
                },
                success: function(res){
                    if(res.success){
                        $('#alertBox').html(`
                            <div class="alert alert-success">${res.message}</div>
                        `)
                        window.location.href = 'client/index.php';
                    }else{
                        $('#alertBox').html(`
                            <div class="alert alert-danger">${res.message}</div>
                        `)
                    }
                }
            });
        });
    })
</script>
</html>