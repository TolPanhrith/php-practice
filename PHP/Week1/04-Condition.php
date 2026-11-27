<?php
    // condition have 3:
    // if statement 
    $x = 10;
    $y = 15;

    if ($x<$y){
        echo "<h1>true</h1>";
    }

    if ($x > $y){
        echo "<h1>ture</h1>";
    }else{
        echo "<h1>false</h1>";
    }

    // if ,elseif ,else
     $num1 = 50;
     $num2 = 100;

    if ($num1<$num2){
        echo "the num2 bigger than num1";
    }elseif($num1>$num2){
        echo "the num1 bigger than num2";
    }else{
        echo "equal";
    }

    // Ternary Operator as short form of if .. else 
    //  ternary : (condition) ? "block True" : ""block False";
    $isLogin = true; 
    $result = $isLogin? "Welcome to user page" : "Please login Bro";
    echo "<h1>".$result."</h1>";






?>