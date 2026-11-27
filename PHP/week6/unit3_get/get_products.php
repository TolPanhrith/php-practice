<?php
// tell browser send data as json
header('content-Type: application/json');

$products=[
    ['id' => 1, 'name'=>'product1','price'=>1000],
    ['id' => 2, 'name'=>'product2','price'=>2000],
    ['id' => 3, 'name'=>'product3','price'=>3000],
    
];
// fromat array to json
// json (javascript object notation) is staard
// format for send data frm server to client

echo json_encode($products);






?>