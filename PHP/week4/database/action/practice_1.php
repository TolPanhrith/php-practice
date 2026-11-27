<?php
include "../config/db_pdo.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    try {

        $sql = "INSERT INTO user (username, email, password)
        VALUES (:username, :email, :password)";

            $stmt = $conn->prepare($sql);

            $stmt->execute([
                ':username' => $name,
                ':email' => $email,
                ':password' => $password
            ]);

        echo "<div class='alert alert-success text-center'>Insert Success</div>";

    } catch (PDOException $e) {

        echo "<div class='alert alert-danger text-center'>Error: "
             . $e->getMessage() .
             "</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Form</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">

                <!-- Header -->
                <div class="card-header bg-gradient bg-primary text-white text-center py-3 rounded-top-4">
                    <h4 class="mb-0">Student Registration</h4>
                </div>

                <!-- Body -->
                <div class="card-body p-4">

                    <form method="POST">

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Name</label>
                            <input type="text" name="name" class="form-control form-control-lg rounded-3" placeholder="Enter your name" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Email</label>
                            <input type="email" name="email" class="form-control form-control-lg rounded-3" placeholder="Enter your email" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Password</label>
                            <input type="password" name="password" class="form-control form-control-lg rounded-3" placeholder="Enter password" required>
                        </div>

                        <button type="submit" class="btn btn-success btn-lg w-100 rounded-3 shadow-sm">
                            Save Data
                        </button>

                    </form>

                </div>

        </div>
    </div>
</div>

</body>
</html>