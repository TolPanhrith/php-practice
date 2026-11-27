<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register Form</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container">
    <div class="row justify-content-center align-items-center vh-100">

        <div class="col-md-6 col-lg-5">
            <div class="card shadow border-0">
                <div class="card-header text-center bg-primary text-white">
                    <h3>Register Form</h3>
                </div>

                <div class="card-body">

                    <form action="" method="POST" enctype="multipart/form-data">

                        <!-- Name -->
                        <div class="mb-3">
                            <label class="form-label">
                                Full Name
                            </label>
                            <input
                                type="text"
                                name="name"
                                class="form-control"
                                placeholder="Enter your name">
                        </div>

                        <!-- Email -->
                        <div class="mb-3">
                            <label class="form-label">
                                Email Address
                            </label>
                            <input
                                type="email"
                                name="email"
                                class="form-control"
                                placeholder="Enter your email">
                        </div>

                        <!-- Password -->
                        <div class="mb-3">
                            <label class="form-label">
                                Password
                            </label>
                            <input
                                type="password"
                                name="password"
                                class="form-control"
                                placeholder="Enter your password">
                        </div>

                        <!-- Image -->
                        <div class="mb-3">
                            <label class="form-label">
                                Profile Image
                            </label>
                            <input
                                type="file"
                                name="image"
                                class="form-control">
                        </div>

                        <!-- Button -->
                        <div class="d-grid">
                            <button
                                type="submit"
                                name="btnSave"
                                class="btn btn-primary">
                                Register
                            </button>
                        </div>

                    </form>

                </div>
            </div>
        </div>

    </div>
</div>

</body>
</html>

<?php
    if(isset($_POST['btnSave'])){
        $name = htmlspecialchars(trim($_POST['name']));
        $email = htmlspecialchars(trim($_POST['email']));
        $password = htmlspecialchars(trim($_POST['password']));

        $name = $_FILES['image']['name'];
        $tmp_name = $_FILES['image']['tmp_name'];

        $newName = time()."-".$name;
        $path = "./upload/".$newName;
        move_uploaded_file($tmp_name,$path);

        echo "Upload data success";
    }
?>