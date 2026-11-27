<?php
    class person {
        // data 
        private $id;
        private $name;
        private $gender;

        // method number
        public function input($id,$name,$gender){
            $this->id=$id;
            $this->name=$name;
            $this->gender=$gender;
        }
        public function output(){
            // 
            echo "id : ".$this->id."<br>";
            echo "name : ".$this->name."<br>";
            echo "gender : ".$this->gender."<br>";
        }

    }
    // create object = new class();
    $p1 = new person();
    $p1->input(1,"rith","male");
    $p1->output()




?>