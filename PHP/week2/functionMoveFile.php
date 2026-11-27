<?php
    if(isset($_POST['btnSave'])){
        // print_r($_FILES);

        // echo $_FILES['image']['name']."<br>";
        // echo $_FILES['image']['tmp_name']."<br>";
        // echo $_FILES['image']['type']."<br>";
        // echo $_FILES['image']['size']."<br>";

        $name = $_FILES['image']['name'];
        $tmp_name = $_FILES['image']['tmp_name'];

        $newName = time() . "-" . $name;

        $imagePath = "./upload/" . $newName;

        move_uploaded_file($tmp_name, $imagePath);

        echo "Upload successful!";
    }
?>