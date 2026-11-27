<?php
    class student{
        // data member
        private $code;
        private $name;
        private $price;

        // default constructor
        // public function __construct(){
        //     $this->code=0;
        //     $this->name="null";
        //     $this->price=0;
        // }
        // default constructor and constuctor with paramter
        public function __construct($code=0,$name="null",$price=0){
            $this->code = $code;
            $this->name = $name;
            $this->price = $price;
        }


        public function show(){
            echo "<h1>code :".$this->code."</h1>";
            echo "<h1>name :".$this->name."</h1>";
            echo "<h1>cprice :".$this->price."</h1>";
        }
        
        
        }
        $product = new student();
        $product-> show();
        
        echo "<hr>";

        $product2 = new student(101,"hhhww",828282);
        $product2-> show();


?>