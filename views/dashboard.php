<?php
session_start();

require_once "../classes/Product.php";
require_once "../views/add-product.php";

// Display all products
$product_obj = new Product;
$all_products = $product_obj->getAllProducts();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <title>Dashboard</title>

    <!-- Fontawesome -->
     <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <!-- Bootstrap -->
     <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
     <!-- Custom css -->
     <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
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

    <!-- Display all users -->
    <main class="row justify-content-center gx-0">
        <div class="col-6"> 
            <div class="d-flex justify-content-between align-items-center">     
                <h1>Product List</h1>
                <!-- Modals -->
                <button type="button" class="btn" data-bs-toggle="modal" data-bs-target="#addProductModal">
                    <i class="fa-solid fa-plus text-info fs-1"></i>
                </button>           
            </div>   
            <?php if($all_products->num_rows == 0): ?>
                <div class="bg-dark text-danger text-center w-100" style="width: 100%;">
                    <h1 class="pt-5">No Records Found</h1>
                    <i class="fa-regular fa-circle-xmark fs-1 pb-5"></i>
                </div>
            <?php else: ?>
            <table class="table table-hover align-middle">
                             
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Product Name</th>
                        <th>Price</th>
                        <th>Quantity</th>
                        <th><!-- This space is for edit and delete buttons --></th>
                        <th><!-- This space is for payment bottons --></th>
                    </tr>
                </thead>
                <tbody>
                <?php while($product = $all_products->fetch_assoc()): ?>
                    <tr>
                        <td><?= $product['id'] ?></td>
                        <td><?= $product['product_name'] ?></td>
                        <td><?= $product['price'] ?></td>
                        <td><?= $product['quantity'] ?></td>
                        <td>
                            <a href="edit-product.php?id=<?= $product['id'] ?>" class="btn btn-outline-warning" title="Edit">
                                <i class="fa-solid fa-pen-to-square"></i>
                            </a>
                            <a href="delete-product.php?id=<?= $product['id'] ?>" class="btn btn-outline-danger" title="Delete">
                                <i class="fa-solid fa-trash-can"></i>
                            </a>                       
                        </td>
                        <td>
                            <?php if($product['quantity'] > 0): ?>
                                <a href="buy-product.php?id=<?= $product['id'] ?>" class="btn btn-outline-success" title="Buy">
                                    <i class="fa-solid fa-cash-register"></i>
                                </a>
                            <?php endif ?>
                        </td>
                    </tr>
                <?php endwhile ?>
                </tbody>
            <?php endif ?>

            </table>
        </div>
    </main>
</body>
</html>
