<?php
    // single inheritant 
    class person {
        public $id;
        public $name;
        public $gender;


        public function __construct($id,$name,$gender){
            $this->id = $id;
            $this->name = $name;
            $this->gender = $gender;
        }
    }
    class Student extends person{
        public $score;

        // inheritant constuctor
        public function __construct($id,$name,$gender,$score){
            parent::__construct($id,$name,$gender);
            $this->score = $score;
        }

        // public function input($id,$name,$gender,$score){
        //     $this->id = $id;
        //     $this->name = $name;
        //     $this->gender = $gender;
        //     $this->score = $score ;
        // }

        public function output(){
            echo "<h1>id :".$this->id."</h1>";
            echo "<h1>name :".$this->name."</h1>";
            echo "<h1>gender :".$this->gender."</h1>";
            echo "<h1>score  :".$this->score."</h1>";
        }
    }

    // $stu1 = new Student();
    // $stu1->input(1,"rith","male",111);
    // $stu1->output();
    
    // inheritant constuctor
    $stu1 = new Student(1,"rith","male",111);
    $stu1->output();



    // what is inheritant constuctor
?>
