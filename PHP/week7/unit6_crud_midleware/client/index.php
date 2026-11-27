<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ETEC Middleware</title>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <style>
        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:Arial, Helvetica, sans-serif;
        }

        body{
            min-height:100vh;
            display:flex;
            justify-content:center;
            align-items:center;
            background:linear-gradient(135deg,#4f46e5,#9333ea);
        }

        .card{
            width:430px;
            background:#fff;
            border-radius:18px;
            padding:35px;
            text-align:center;
            box-shadow:0 15px 40px rgba(0,0,0,.2);
        }

        .logo{
            width:90px;
            height:90px;
            margin:auto;
            border-radius:50%;
            background:#4f46e5;
            color:#fff;
            display:flex;
            align-items:center;
            justify-content:center;
            font-size:40px;
            margin-bottom:20px;
        }

        h1{
            color:#4f46e5;
            margin-bottom:10px;
        }

        .welcome{
            color:#777;
            margin-bottom:25px;
        }

        .user-box{
            background:#f4f6fb;
            border-radius:12px;
            padding:18px;
            text-align:left;
            margin-bottom:25px;
        }

        .user-box p{
            margin:10px 0;
            color:#555;
        }

        .user-box strong{
            color:#4f46e5;
        }

        .btn{
            width:100%;
            padding:14px;
            border:none;
            border-radius:10px;
            color:#fff;
            font-size:16px;
            cursor:pointer;
            transition:.3s;
        }

        .login{
            background:#4f46e5;
        }

        .login:hover{
            background:#4338ca;
        }

        .logout{
            background:#ef4444;
        }

        .logout:hover{
            background:#dc2626;
        }

        a{
            text-decoration:none;
        }
    </style>
</head>
<body>

<div class="card">

    <div class="logo">👤</div>

    <h1>ETEC Middleware</h1>
    <p class="welcome">Welcome to the Authentication System</p>

    <div class="user-box">
        <p>
            <strong>Name:</strong>
            <?php
            if(isset($_SESSION['user_id'])){
                echo $_SESSION['user_name'];
            }else{
                echo "Guest";
            }
            ?>
        </p>

        <p>
            <strong>Email:</strong>
            <?php
            if(isset($_SESSION['user_id'])){
                echo $_SESSION['user_email'];
            }else{
                echo "-";
            }
            ?>
        </p>
    </div>

    <?php if(!isset($_SESSION['user_id'])){ ?>

        <a href="../login.php">
            <button class="btn login">🔑 Login</button>
        </a>

    <?php }else{ ?>

        <button class="btn logout" id="logout">🚪 Logout</button>

    <?php } ?>

</div>

<script>
$(function(){

    $("#logout").click(function(){

        $.ajax({
            url:"../api/auth_handler.php",
            type:"POST",
            dataType:"json",
            data:{
                action:"logout"
            },
            success:function(res){

                alert(res.message);

                if(res.success){
                    window.location.href="../login.php";
                }

            },
            error:function(){
                alert("Logout failed.");
            }
        });

    });

});
</script>

</body>
</html>