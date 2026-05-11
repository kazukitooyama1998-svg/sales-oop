<?php
session_start();

require_once "../classes/Product.php";

$product_obj = new Product();

$id = $_POST['id'] ?? null;
$qty = $_POST['qty'] ?? null;
$payment = $_POST['payment'] ?? 0;

if (!$id || !$qty) {
    die("Invalid request");
}

// 商品取得
$product = $product_obj->getProduct($id);

// 合計金額
$total_price = $product_obj->calculateTotalPrice($product['price'], $qty);

// 支払いチェック
if ($payment < $total_price) {
    header("Location: ../views/payment.php?id=$id&qty=$qty&error=stock");
    exit;
}

// 在庫削減
$product_obj->reduceStock($id, $qty);

header("Location: ../views/dashboard.php");
exit;
?>