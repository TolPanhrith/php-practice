<?php

include "../include/header.php";

?>

<?php 
    include '../controller/ProductsController.php'; 


    $product = new ProductsController(); 
    $result = $product->index(); 
    //  $row = $result ->fetch_assoc(); 
    // print_r($row); 
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Products CRUD</title>

<!-- Bootstrap 5 -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="fw-bold">📦 Products CRUD System</h2>
        <a href="./CreateForm.php" class="btn btn-success">➕ Add Product</a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body p-0">

            <table class="table table-hover table-striped mb-0 text-center">

                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Description</th>
                        <th>Price</th>
                        <th>Stock</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                <?php while ($row = $result->fetch_assoc()) { ?>
                    <tr>
                        <td><?= $row['pro_id'] ?></td>
                        <td><?= $row['name'] ?></td>
                        <td><?= $row['description'] ?></td>
                        <td>$<?= $row['price'] ?></td>
                        <td><?= $row['stock'] ?></td>

                        <td>
                            <?php if($row['status'] == 'Available') { ?>
                                <span class="badge bg-success">Available</span>
                            <?php } else { ?>
                                <span class="badge bg-danger">Out</span>
                            <?php } ?>
                        </td>

                        <td>
                            <a href="./EditForm.php?id<?= $row['pro_id'] ?>" class="btn btn-primary btn-sm">Edit</a>
                            <a href="../controller/ProductsController.php?delete=<?= $row['pro_id']; ?>"
                                class="btn btn-danger btn-sm"
                                onclick="return confirm('Are you sure?')">
                                Delete
                            </a>
                        </td>
                    </tr>
                <?php } ?>
                </tbody>

            </table>

        </div>
    </div>

</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>

<?php 
include '../include/footer.php'

?>