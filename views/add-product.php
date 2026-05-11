<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>

    <!-- Bootstrap -->
     <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<body class="bg-light">

<!-- Register Modal -->
<div class="modal fade" id="addProductModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog" style="max-width: 35%;">

        <form class="modal-content" action="../actions/add-product.php" method="post">

            <!-- Header -->
            <div class="modal-header bg-white border-0 position-relative d-flex align-items-center justify-content-center">
                <i class="fa-solid fa-user-plus text-info fs-3 me-2"></i>
                <span class="modal-title text-info fs-3 mb-0">Add Product</span>
                <button type="button" class="btn-close position-absolute end-0 me-3" data-bs-dismiss="modal"></button>
            </div>

            <!-- Body -->
            <div class="modal-body">

                <div class="mb-3">
                    <label for="produc_tname" class="form-label">Product Name</label>
                    <input type="text" name="product_name" id="product_name" class="form-control fw-bold" maxlength="20" requir autofocus>
                </div>

                <div class="row mb-3 d-flex">
                    <div class="col">
                        <label for="price" class="form-label me-2 mb-0">Price</label>
                    </div>
                    <div class="col">
                        <label for="quantity" class="form-label mb-0">Quantity</label>
                    </div>
                </div>

                <div class="row mb-3 d-flex">
                    <div class="col">
                        <div class="input-group">
                            <span class="input-group-text">$</span>
                            <input type="number" name="price" id="price" class="form-control" required>
                        </div>
                    </div>
                    <div class="col">
                        <input type="number" name="quantity" id="quantity" class="form-control" required>
                    </div>
                </div>

                <div class="mb-5">
                    <button type="submit" class="btn btn-info w-100">
                        Add
                    </button>
                </div>
            </div>

        </form>

    </div>
</div>

<!-- script cdn -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>