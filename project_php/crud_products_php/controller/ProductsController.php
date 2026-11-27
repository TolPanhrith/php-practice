<?php
    include "../model/Products.php";

    class ProductsController{
        private Product $product;

        public function __construct()
        {
            $this->product = new Product();
        }

        // get all product
        public function index(){
            return $this->product->getAllProduct();

        }
        
        // create product
        public function create(){

            $name = trim($_POST['name']);
            $description = trim($_POST['description']);
            $price = trim($_POST['price']);
            $stock = trim($_POST['stock']);

            if(empty($name) || empty($description) || empty($price)
                || empty($stock)){

                header("Location: ../view/CreateForm.php");
                exit;
            }

            $result = $this->product
                ->insertProduct($name,$description,$price,$stock);

            if($result){
                header("Location: ../view/ProductList.php");
                exit;
            }else{
                header("Location: ../view/CreateForm.php");
                exit;
            }
        }


        // edit form
        public function edit($id){
            return $this->product->getProductByID($id);
        }





        // delete product
        public function deleteProduct($id){

            $result = $this->product->deleteProduct($id);

            if($result){
                header("Location: ../view/ProductList.php");
                exit;
            }else{
                header("Location: ../view/ProductList.php");
                exit;
            }
        }

        // Update product
        public function update(){
            $id=trim($_POST['id']);
            $name= trim($_POST['name']);
            $description = trim($_POST['description']);
            $price = trim($_POST['price']);
            $stock= trim($_POST['stock']);
            $status=trim($_POST['status']);

            if(empty($name) || empty($description) || empty($price)
                || empty($stock) || empty($status)){

            header("Location: ../view/CreateForm.php");
            }

            $result = $this->product
            ->updateProduct($id,$name,$description,$price,$stock,$status);
            
            if($result){
                header("Location: ../view/ProductList.php");
            }else{
                header("location: ../view/EditForm.php");
            }


        }



    }

    $product = new ProductsController();

    //create route 
    if(isset($_POST['save'])){
        $product->create();
    }

    // delete route
    if(isset($_GET['delete'])){
        $id = $_GET['delete'];
        $product->deleteProduct($id);
    }

    // Update route
    if(isset($_POST['update'])){
    $product->update();
}
    

?>