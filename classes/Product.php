<?php
    require_once "Database.php";

    #contains the logic, functions (CRUD)
    class Product extends Database {

        # READ ALL 
        public function getAllProducts(){
            $sql = "SELECT id, product_name, price, quantity	
                    FROM products";

            if($result = $this->conn->query($sql)){
                return $result;
            }
            else {
                die("Error retrieving all users: " . $this->conn->error);
            }
        }

        # CREATE
        public function addProduct(){ 
            $product_name     = $_POST['product_name'];
            $price            = $_POST['price'];
            $quantity	      = $_POST['quantity'];

            $sql = "INSERT INTO products (`product_name`,`price`,`quantity`)
                    VALUES ('$product_name','$price','$quantity')";
            
            if($this->conn->query($sql)){
                header('location: ../views/dashboard.php'); 
                exit;
            }
            else {
                die('Error creating the user: ' . $this->conn->error);
            }
        }

        # UPDATE
        public function updateProduct(){ 

            $id               = $_POST['id'];
            $product_name     = $_POST['product_name'];
            $price            = $_POST['price'];
            $quantity         = $_POST['quantity'];

            $sql = "UPDATE products 
                    SET product_name = '$product_name',
                        price = '$price',
                        quantity = '$quantity'
                    WHERE id = '$id'";

            if($this->conn->query($sql)){
                header('location: ../views/dashboard.php'); 
                exit;
            }
            else {
                die('Error updating the product: ' . $this->conn->error);
            }
        }

        # DEFAULT INPUT
        public function getProduct($id){

            $sql = "SELECT * FROM products WHERE id = $id";

            if ($result = $this->conn->query($sql)) {
                return $result->fetch_assoc();
            } else {
                die("Error retrieving the product: " . $this->conn->error);
            }
        }

        #DELETE 
        public function deleteProduct($id){ 

            $id = $_POST['id'];

            $sql = "DELETE FROM products WHERE id = $id";

            if($this->conn->query($sql)){
                header('location: ../views/dashboard.php'); 
            }
            else {
                die("Error deleting your product: " . $this->conn->error);
            }
        }


        public function calculateTotalPrice($price, $qty){
            return $price * $qty;
        }

        public function checkStock($currentQty, $buyQty)
        {
            return $buyQty <= $currentQty;
        }

        public function reduceStock($id, $qty)
        {
            $product = $this->getProduct($id);

            $new_qty = $product['quantity'] - $qty;

            if ($new_qty < 0) {
                return false;
            }

            $sql = "UPDATE products SET quantity = $new_qty WHERE id = $id";

            return $this->conn->query($sql);
        }

    }
?>