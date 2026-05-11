<?php
session_start();

require_once "../classes/Product.php";

if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("Invalid product ID");
}

$product_obj = new Product();

$id = $_GET['id'];
$qty = $_GET['qty'] ?? 1;

$product = $product_obj->getProduct($id);

// 合計金額（class使用）
$total_price = $product_obj->calculateTotalPrice($product['price'], $qty);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment</title>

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
    <main class="container">
        <div class="row justify-content-center">
            <div class="col-md-5">     
                <form action="../actions/payment.php" style="max-width: 100%;" method="post">
                    <table class="w-100">
                        <thead>
                            <tr>
                                <th colspan="2" class="text-center pb-4">
                                    <i class="fa-solid fa-hand-holding-dollar text-success fs-1"></i>
                                    <span class="text-success fs-1 mb-0">Payment</span>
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
                                <td colspan="2" class="pb-4 fs-3 fw-bold">
                                    <?= $product['product_name'] ?>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <label for="total_price" class="form-label me-2 mb-0">Total Price</label>
                                </td>
                                <td>
                                    <label for="buy_quantity" class="form-label mb-0">Buy Quantity</label>
                                </td>
                            </tr>
                            <tr>
                                <td class="pb-4 fs-3 fw-bold">
                                $ <?= $total_price ?>
                                </td>
                                <td class="pb-4 fs-3 fw-bold">
                                    <?= $qty ?>
                                </td>
                            </tr>
                            <tr>
                                <td colspan="2">
                                    <label for="payment" class="form-label">Payment</label>
                                </td>
                            </tr>
                            <tr>
                                <td colspan="2">
                                    <!-- for getting id -->
                                    <input type="hidden" name="id" value="<?= $product['id'] ?>">
                                    <!-- for getting quantity -->
                                    <input type="hidden" name="qty" value="<?= $qty ?>">
                                    <div class="input-group">
                                        <span class="input-group-text mb-4">$</span>
                                        <input type="number" name="payment" id="payment" class="form-control mb-4" required autofocus>
                                    </div>
                                    <!-- display error message -->
                                    <?php if (isset($_GET['error']) && $_GET['error'] === 'stock'): ?>
                                        <div class="alert alert-danger">
                                            Value must be greater than or equal to <?= $total_price ?>.
                                        </div>
                                    <?php endif; ?>
                                </td>
                            </tr>

                            <tr>
                                <td colspan="2">
                                    <button type="submit" class="btn btn-success w-100">
                                        Pay
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </form>  
            </div>
        </div>
    </main>        
   


<!-- script cdn -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>