<?php
    session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete Product</title>

    <!-- Fontawesome -->
     <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <!-- Bootstrap -->
     <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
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

    <!-- Display text -->
    <main class="row justify-content-center gx-0">
        <div class="col-4 text-center">
            <!-- どうしてdisplay-4が効かない？　→→　styleで変更しました  style="font-size: 60px;"　-->
            <!-- fa-5xに変更して対処しました -->
            <i class="fa-solid fa-triangle-exclamation text-warning d-block fa-5x mb-3 mx-auto"></i>
            <h2 class="text-danger mb-5">DELETE PRODUCT</h2>

            <p class="fw-bold">Are you sure you want to delete the product?</p>

            <div class="row">
                <div class="col">
                    <a href="../views/dashboard.php" class="btn btn-secondary w-100">Cancel</a>
                </div>
                <div class="col">
                    <form action="../actions/delete-product.php" method="post">
                        <!-- Put id for deleteing a product -->
                        <input type="hidden" name="id" value="<?= $_GET['id'] ?>">
                        <button type="submit" class="btn btn-outline-danger w-100">Delete</button>
                    </form>
                </div>
            </div>
        </div>
    </main>
</body>
</html>