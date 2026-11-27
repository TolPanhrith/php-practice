<?php
    // Mutilevel Inheritant
    class Person{
        public function output(){
            echo "<h1>This is person</h1>";
        }

    }
    class Student extends Person{
        public function message(){
            echo "<h1>This Student</h1>";
        } 
    }

    class ITStudent extends Student{
        private $name;
        private $score;
        private $skill;

        public function Major(){
            echo "<h1>Web Developer</h1>";
        }
        public function input($name,$score,$skill){
            $this->name=$name;
            $this->score=$score;
            $this->skill=$skill;
        }
        public function result(){
            echo "<h1>Name : ".$this->name."</h1>";
            echo "<h1>Score : ".$this->score."</h1>";
            echo "<h1>Skill : ".$this->skill."</h1>";
        }
    }


    $stu1 = new ITStudent();
    $stu1->output();
    $stu1->message();
    $stu1->Major();

    $stu2 = new ITStudent();
    $stu2->input("rith",100,"sleep");
    $stu2->result();



?>