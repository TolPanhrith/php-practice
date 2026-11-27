<?php
    class Animal{
        public function eat(){
            echo "<h1>This aniaml eat</h1>";
        }
    }

    class Dog extends Animal{};

    class Cat extends Animal{};

    $dog = new Dog();
    $dog->eat();

    $cat = new Cat();
    $cat->eat(); 



?>