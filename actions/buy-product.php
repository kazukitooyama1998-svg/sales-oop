<?php
require_once "../classes/Product.php";

$product_obj = new Product();

// フォームから受け取る（名前はそのまま）
$id = $_POST['id'];
$buy_quantity = $_POST['buy_quantity'];

// 現在の在庫を取得
$product = $product_obj->getProduct($id);
$current_quantity = $product['quantity'];

// ❗ 在庫チェック（ここが重要）
if ($buy_quantity > $current_quantity) {

    // 支払い画面に戻してエラー表示
    header("Location: ../views/buy-product.php?id=" . urlencode($id) . "&error=stock");
    exit;
}

// 在庫はまだ減らさない（支払い前なので）
header("Location: ../views/payment.php?id=$id&qty=$buy_quantity");
exit;
?>