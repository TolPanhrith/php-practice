<?php
    // Array 1D
    $array1 = array(1,2,3,4); 
    echo $array1[0]."<br>";
    echo print_r($array1);
    echo "<br>";
    $num = [10,20,30];
    echo print_r($num);
    echo "<hr>";
    
    
    for($i=0;$i<3;$i++){
        echo "<h1>Value :".$num[$i]."</h1>";
    }    
        
    echo "<hr>"; 
    
    for($i=0;$i<count($num);$i++){
        echo "<h1>Value :".$num[$i]."</h1>";
    }    
     
    echo "<hr>"; 
    
    foreach ($num as $item){
        echo "<h1>Value :".$item."</h1>";
    }
    echo "<hr>"; 
    
    //Array 2D
    $arr2D = [
        [1,2,3,4,5],
        [6,7,8,9,10]
        ];
    echo $arr2D[0][1];
    echo $arr2D[1][1];
        
        
    echo "<hr>"; 


    for ($i=0; $i <2 ; $i++) { 
        for ($j=0; $j <5; $j++) { 
            echo"<h1>Value :".$arr2D[$i][$j]."</h1>";
        }
    }


    // Array key or Associate Array or object key
    // in js 
    // obj ={
    //     id: 1,
    //     name:"Doma"
    // }

    $student = [
        "id" => 1 ,
        "name" => "Panharith",
        "major" => "IT"

    ];
    echo $student["id"];

    foreach ($student as $key => $value) {
            echo "<h1>".$key." => ".$value."</h1>";
    }

    // array Associte Array or Array object (js)
    $products = [
        [
            "code" => 1,
            "name" => "iphone 20",
            "price" => "$500",
            "qty" => 51
        ],
        [
            "code" => 2,
            "name" => "iphone 21",
            "price" => "$600",
            "qty" => 52
        ],
        [
            "code" => 3,
            "name" => "iphone 22",
            "price" =>"$999",
            "qty" => 53
        ]
    ];
    echo $products[2]["name"];

    foreach ($products as $value) {
        echo "<hr/>";
        echo "<h1>Products list</h1>";
        echo "<h1>code : ".$value["code"]."</h1>";
        echo "<h1>name : ".$value["name"]."</h1>";
        echo "<h1>price : ".$value["price"]."</h1>";
        echo "<h1>qty : ".$value["qty"]."</h1>";
    }
    
    
?>