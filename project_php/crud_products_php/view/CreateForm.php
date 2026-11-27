<?php include '../include/header.php' ?>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-dark text-white py-3">
                    <h5 class="mb-0"><i class="bi bi-plus-circle me-2"></i>Add New Product</h5>
                </div>
                <div class="card-body p-4">
                    <form action="process_product.php" method="POST" enctype="multipart/form-data">
                        
                        <div class="mb-3">
                            <label for="product_name" class="form-label fw-bold">Product Name</label>
                            <input type="text" class="form-control" id="product_name" name="name" required placeholder="e.g., Wireless Mechanical Keyboard">
                        </div>

                        <div class="mb-3">
                            <label for="product_description" class="form-label fw-bold">Description</label>
                            <textarea class="form-control" id="product_description" name="description" rows="4" required placeholder="Provide a detailed description of the product..."></textarea>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="product_price" class="form-label fw-bold">Price ($)</label>
                                <div class="input-group">
                                    <span class="input-group-text">$</span>
                                    <input type="number" class="form-control" id="product_price" name="price" step="0.01" min="0" required placeholder="0.00">
                                </div>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="product_stock" class="form-label fw-bold">Stock Quantity</label>
                                <input type="number" class="form-control" id="product_stock" name="stock" min="0" required placeholder="0">
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="product_status" class="form-label fw-bold">Status</label>
                            <select class="form-select" id="product_status" name="status" required>
                                <option value="" selected disabled>Select product status</option>
                                <option value="active">Active (Visible on Store)</option>
                                <option value="inactive">Inactive (Hidden)</option>
                                <option value="draft">Draft</option>
                            </select>
                        </div>

                        <hr class="text-muted">

                        <div class="d-flex justify-content-end gap-2 mt-3">
                            <button type="button" class="btn btn-light border px-4">Cancel</button>
                            <button type="submit" class="btn btn-dark px-4">Save Product</button>
                        </div>
                        
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../include/footer.php' ?>