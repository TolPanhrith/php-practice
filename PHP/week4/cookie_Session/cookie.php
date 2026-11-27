<?php
// setcookie("name", "panharith", time() + 3600, "/");

// echo "Cookie set!";



setcookie("name", "rith", time() + 3600, "/");

// read cookie (ONLY works after refresh)
if (isset($_COOKIE['name'])) {
    echo "<h1>welcome to home page : " . $_COOKIE['name'] . "</h1>";
}

// delete cookie (only when you want, NOT always)
// setcookie("name","",time()-3600,"/");


?>