<?php
    class car{
        // data member
        private $brand;
        private $color;
        private $price;

        
        // setter propety
        public function setBrand($brand){
            $this->brand = $brand ;
        }
        public function setColor($color){
            $this->color = $color ;
        }
        public function setPrice($price){
            $this->price = $price ;
        }
        // getter propety 
        public function getBrand(){
            return $this->brand;
        }
        public function getColor(){
            return $this->color;
        }
        public function getPrice(){
            return $this->price;
        }
        
        };
        $car1 = new Car();
        $car1->setBrand("tesla");
        $car1->setColor("white");
        $car1->setPrice(102333);
        
        echo "<h1>Brand :".$car1->getBrand()."</h1>";
        echo "<h1>Color :".$car1->getColor()."</h1>";
        echo "<h1>Price :".$car1->getPrice()."</h1>";

?>