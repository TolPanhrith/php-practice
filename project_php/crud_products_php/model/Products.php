<?php
    include '../database/connection.php';

    class Product extends Database{

        public function __construct(){
            parent :: __construct();
        }

        // Read or Select 
        public function getAllProduct(){
            $sql = "SELECT * FROM products ORDER BY pro_id ASC";
            return $this->conn->query($sql);
        }

        // GET PRODUCT BY ID 
        public function getProductBYID($id){
            $sql = "SELECT * FROM products WHERE pro_id = ?";

            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("i", $id);
            $stmt->execute();

            $result = $stmt->get_result();
            return $result;
        }

        // create products 
        public function insertProduct($name,$des,$price,$stock){
            $sql = "INSERT INTO `products`(`name`,`description`,`price`,`stock`) 
                    VALUES (?,?,?,?)";
            
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("ssdi",$name,$des,$price,$stock);

            return $stmt->execute();
        }

        // update product
        public function updateProduct($id,$name,$des,$price,$stock){
            $sql = "UPDATE `products` 
                    SET `name`=?, `description`=?, `price`=?, `stock`=? 
                    WHERE pro_id = ?";

            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("ssdii",$name,$des,$price,$stock,$id);

            return $stmt->execute();
        }

        // delete 
        public function deleteProduct($id){
            $sql = "DELETE FROM `products` WHERE pro_id=?";

            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param('i',$id);

            return $stmt->execute();
        }
    }

?>