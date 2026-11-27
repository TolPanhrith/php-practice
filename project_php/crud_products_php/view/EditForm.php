<?php

include '../include/header.php';
?>
<?php 
    include '../controller/ProductsController.php';


    $product = new ProductsController();

    if(isset($_GET['id'])){

        $id= $_GET['id'];

        $result = $product ->edit($id);

        $pro = $result->fetch_assoc();
        

    }

?>

<!-- form ui -->
<div class="container mt-5">

    <div class="card shadow">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">Update New Product</h4>
        </div>

        <div class="card-body">
            <form action="../controller/ProductsController.php" method="POST">
                <!-- id products -->
                 <input type="hidden" name="id"
                 value="<?= $pro['pro_id']; ?>">

                <!-- Name -->
                <div class="mb-3">
                    <label class="form-label">Product Name</label>
                    <input type="text" name="name" class="form-control" placeholder="Enter product name" required 
                    value="<?= $pro['name']; ?>"
                    >
                </div>

                <!-- Description -->
                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control" rows="3" placeholder="Enter description">
                    <?= $pro['description']; ?>
                    </textarea>
                </div>

                <!-- Price -->
                <div class="mb-3">
                    <label class="form-label">Price</label>
                    <input type="number" name="price" class="form-control" step="0.01" placeholder="0.00" required
                    value="<?= $pro['price'] ?>"
                    >
                </div>

                <!-- Stock -->
                <div class="mb-3">
                    <label class="form-label">Stock</label>
                    <input type="number" name="stock" class="form-control" placeholder="0" required
                    value="<?= $pro['stock'] ?>"
                    >
                </div>

                <!-- Buttons -->
                 <a href="../view/ProductList.php" class="btn btn-secondary">&larr;Back</a>
                <button type="submit" name="update" class="btn btn-success">Save Product</button>
                <button type="reset" class="btn btn-secondary">Reset</button>

            </form>
        </div>
    </div>

</div>



<?php include '../include/footer.php'?>