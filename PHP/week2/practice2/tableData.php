<?php
    $name          = '';
    $email         = '';
    $password      = '';
    $newName       = '';
    $hash_password = '';

    if(isset($_POST['btnsave'])){
        $name     = htmlspecialchars(trim($_POST['name']));
        $email    = htmlspecialchars(trim($_POST['email']));
        $password = htmlspecialchars(trim($_POST['password']));

        $imgName  = $_FILES['image']['name'];
        $tmp_name = $_FILES['image']['tmp_name'];
        $newName  = time()."-".$imgName;
        $path     = "./upload/".$newName;

        if(empty($name)){
            echo '<script>alert("Invalid name, please enter again")</script>';
        } elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)){
            echo '<script>alert("Invalid email, please enter again")</script>';
        } else {
            move_uploaded_file($tmp_name, $path);
            $hash_password = password_hash($password, PASSWORD_BCRYPT);
            echo "Uploaded data success";
        }
    }

    function displayList($name, $email, $hash_password, $image){
        echo '
        <tr>
            <td><img style="width:50px;height:50px;object-fit:contain;" src="./upload/'.$image.'"></td>
            <td>'.$name.'</td>
            <td>'.$email.'</td>
            <td>'.substr($hash_password, 0, 10).'...</td>
            <td>
                <button class="btn edit">Update</button>
                <button class="btn delete">Delete</button>
            </td>
        </tr>';
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>User List</title>

<style>
    body{
        font-family: Arial, sans-serif;
        background: #f4f6f9;
        margin: 0;
        padding: 40px;
    }

    .container{
        max-width: 900px;
        margin: auto;
        background: white;
        padding: 20px;
        border-radius: 10px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }

    h2{
        margin-bottom: 20px;
    }

    .top-bar{
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 15px;
    }

    .btn-add{
        background: #007bff;
        color: white;
        padding: 10px 15px;
        border: none;
        border-radius: 6px;
        cursor: pointer;
    }

    .btn-add:hover{
        background: #0056b3;
    }

    table{
        width: 100%;
        border-collapse: collapse;
        overflow: hidden;
        border-radius: 10px;
    }

    th, td{
        padding: 12px;
        text-align: center;
        border-bottom: 1px solid #ddd;
    }

    th{
        background: #333;
        color: white;
        width: 10000px;
    }

    tr:hover{
        background: #f1f1f1;
    }

    img{
        width: 45px;
        height: 45px;
        border-radius: 50%;
        object-fit: cover;
    }

    .btn{
        padding: 6px 10px;
        border: none;
        border-radius: 5px;
        cursor: pointer;
        margin: 2px;
        color: white;
    }

    .edit{
        background: #ffc107;
    }

    .delete{
        background: #dc3545;
    }

    .edit:hover{
        background: #e0a800;
    }

    .delete:hover{
        background: #c82333;
    }
</style>

</head>
<body>

<div class="container">
    <div class="top-bar">
        <h2>User List</h2>
        <button class="btn-add">+ Add User</button>
    </div>

    <table>
        <thead >
            <tr>
                <th>Image</th>
                <th>Name</th>
                <th>Email</th>
                <th>Password</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
             <?php
                if(!empty($newName)){
                    displayList($name, $email, $hash_password, $newName);
                } else {
                    echo '<tr><td colspan="6">No users yet.</td></tr>'; 
                }
            ?>
        </tbody>

    </table>

</div>

</body>
</html>