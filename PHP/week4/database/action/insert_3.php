<?php
include '../config/db_pdo.php';

try{

    $username = "Thiv Coding";
    $email = "ing@etec.com";
    $password = password_hash("123456789", PASSWORD_DEFAULT);

    $sql = "INSERT INTO user(username,email,password)
            VALUES(:name,:email,:password)";

    $stm = $conn->prepare($sql);

    $stm->execute([
        'name' => $username,
        'email' => $email,
        'password' => $password
    ]);

    echo "Insert Success";

}catch(PDOException $e){
    echo "Error : " . $e->getMessage();
}

?>