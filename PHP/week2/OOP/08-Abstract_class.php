<?php
    abstract class Animal{
        // normal method
        public function eat(){
            echo "<h1>This animal eat.</h1>";
        }
        // abstract class
        abstract public function makesound();
    }

    class Dog extends Animal{
        // methd overriding 
        public function makesound(){
            echo "<h1>Wooof Wooof ...</h1>";
        }
    };
    class Cat extends Animal{
        // methd overriding 
        // public function makesound(){
        //     echo "<h1>Meow Meow ...</h1>";
        // }
        // if dont make function error
    };

    $dog = new Dog();
    $dog->makesound();
    
    $cat = new Cat();
    $cat->makesound();
?>