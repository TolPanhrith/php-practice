<?php
    // Arithmetic Operator
    $x=10;
    $y=20;

    echo "x + y : ".$x+$y."<br>";
    echo "x - y : ".$x-$y."<br>";
    echo "x * y : ".$x*$y."<br>";
    echo "x / y : ".$x/$y."<br>";
    echo "y / x : ".$y/$x."<br>";

    // Assignment operator
    echo "<h1> x= x + y :".($x+=$y)." </h1>";
    echo "<h1> x= x - y :".($x-=$y)." </h1>";
    echo "<h1> x= x * y :".($x*=$y)." </h1>";
    echo "<h1> x= x / y :".($x/=$y)." </h1>";

    // comparition Operator  (==,>,=>,<,<=,!=)
    echo "<h1> 20 == 20 :" .(20==20)."</h1>";
    echo "<h1> 20 > 20 :" .(20>20)."</h1>";
    echo "<h1> 20 =< 20 :" .(20>=20)."</h1>";
    echo "<h1> 20 != 20 :" .(20!=20)."</h1>";

    // Increment Operator
    $a=1;
    echo ++$a."<br>";
    // Decrement
    $b=1;
    echo --$b;

    // logical operator (&& , || ,!)
    echo "<h1> (2>1) && (3>1) =".((2>1) && (3>1))."</h1>";
    echo "<h1> (2<1) && (3>1) =".((2<1) && (3>1))."</h1>";






?>