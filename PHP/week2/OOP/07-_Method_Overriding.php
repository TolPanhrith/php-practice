<?php
    // Method Overriding 
    class Animal{
        public function makeSound(){
            echo "<h1>This is Sound Aniaml.</h1>";

        }

    }
    class Dog extends Animal{
        // method Overriding
        public function makeSound(){
            echo "<h1>This is Sound :wooof Woof...</h1>";
        }
    }
    class Cat extends Animal{
        // method Overriding
        public function makeSound(){
            echo "<h1>This is Sound :Meow Meow....</h1>";
        }
    }
    $dog = new Dog();
    $dog->makeSound();

    $cat = new Cat();
    $cat->makeSound(); 


?>