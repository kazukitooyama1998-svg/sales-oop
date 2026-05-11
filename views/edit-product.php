<?php
    session_start();

    require_once "../classes/Product.php";

    $product_obj = new Product();

    $id = $_GET['id']; 
    $product = $product_obj->getProduct($id);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Product</title>

    <!-- Fontawesome -->
     <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <!-- Bootstrap -->
     <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

</head>
<body class="bg-light">

    <!--  Navbar -->
    <nav class="navbar navbar-dark d-flex align-items-center px-3" style="margin-bottom: 80px;">
        <!-- 左 -->
        <a href="dashboard.php" class="navbar-brand">
            <i class="fa-solid fa-house text-dark fs-2"></i>
        </a>

        <!-- 中央 -->
        <div class="position-absolute start-50 translate-middle-x">
            <span class="navbar-text text-dark">
                Welcome, <?= $_SESSION['full_name'] ?>
            </span>
        </div>

        <!-- 右 -->
        <form action="../actions/logout.php" method="post" class="ms-auto">
            <button type="submit" class="btn btn-link text-danger p-0 d-flex align-items-center">
                <i class="fa-solid fa-user-xmark fs-2"></i>
            </button>
        </form>
    </nav>

    <!-- Form -->
    <main class="row justify-content-center gx-0">
        <div class="col-4">
            <form action="../actions/edit-product.php" style="max-width: 100%;" method="post">
                <table>
                    <thead>
                        <tr>
                            <th colspan="2" class="text-center pb-4">
                                <i class="fa-solid fa-pen-to-square text-warning fs-1 mb-0"></i>
                                <span class="text-warning fs-1 mb-0">Edit Product</span>
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td colspan="2">
                                <label for="product_name" class="form-label">Product Name</label>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="2" class="pb-4">
                                <!-- only for sending id -->
                                <input type="hidden" name="id" value="<?= $product['id'] ?>">
                                <input type="text" name="product_name" id="product_name" class="form-control fw-bold" value="<?= $product['product_name'] ?>" maxlength="20" requir autofocus>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <label for="price" class="form-label me-2 mb-0">Price</label>
                            </td>
                            <td>
                                <label for="quantity" class="form-label mb-0">Quantity</label>
                            </td>
                        </tr>
                        <tr>
                            <td class="pb-4">
                                <div class="input-group">
                                    <span class="input-group-text">$</span>
                                    <input type="number" name="price" id="price" class="form-control" value="<?= $product['price'] ?>" required>
                                </div>
                            </td>
                            <td class="pb-4">
                                <input type="number" name="quantity" id="quantity" class="form-control" value="<?= $product['quantity'] ?>" required>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="2">
                                <button type="submit" class="btn btn-warning w-100">
                                    Edit
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </form>
        </div>
    </main>        
   


<!-- script cdn -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>