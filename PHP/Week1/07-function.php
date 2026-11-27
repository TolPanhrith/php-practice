<?php
    // non-return function with non-param
    function output(){
        // block code \
        echo "<h1>hello world</h1>";
        }
        output (); // call function
        output (); // call function
        
        // non-return function with has-param
        function fullname($first,$last){

            echo "<h1>The Full Name :".$first." ".$last." </h1>";
        }
        fullname("Tol","Panharith");

        // return function with non-param
        function Message(){
            return "Hello ";
        }
        // if only use Message it show but not value 
        // Message();
        echo Message();


        echo "<br>";
        function CalculatorTotal($num1,$num2){
            $option = "+";
            switch ($option) {
                case '+':
                    return $num1+$num2;
                    break;
                case '-':
                    return $num1-$num2;
                    break;
                case '*':
                    return $num1*$num2;
                    break;
                case '/':
                    return $num1/$num2;
                    break;
                
                default:
                    # code...
                    return "error";
                    break;
            }
        }
        echo "<h1>Total :".CalculatorTotal(10,9)."</h1>";


?>