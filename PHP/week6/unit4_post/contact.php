<?php
header('Content-Type: application/json');

$name = $_POST['name'] ?? "";
$email = $_POST['email'] ?? "";
$message = $_POST['message'] ?? "";

$error = [];
if(empty($name)){
    $error['name'] = "Name is required";
}
if(!filter_var($email,FILTER_VALIDATE_EMAIL)){
    $error['email'] = "Email is invalid";
}
if(empty($message)){
    $error['message'] = "Message is required";
}

if(!empty($error)){
    http_response_code(422);
    echo json_encode(
        [
            'success'=> false ,
            'error' => $error
        
        ]
    );

    exit();


    // mean 
    // {
    //     "success": false,
    //     "errors": {
    //         "name": "Name is required",
    //         "email": "Email is invalid"
    //     }
    // }
}

echo json_encode([
    "success" => true,
    "message" => "Message sent successfully."
]);

?>