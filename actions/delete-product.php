<?php
    require_once "../classes/Product.php";

    $product = new Product;

    $id = $_POST['id'];
    
    $product->deleteProduct($id);
?>