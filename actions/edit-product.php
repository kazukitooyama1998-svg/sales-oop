<?php
require_once "../classes/Product.php";

$product_obj = new Product();

$id = $_POST['id'];

$product_obj->updateProduct();
?>