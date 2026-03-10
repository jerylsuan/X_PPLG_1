<?php

$user = $_POST['user'];
$pass = $_POST['pass'];

if ($user == "jeryl"){
    if ($pass == "1234567"){
        header(header: "location:user.php");
    }else{
        header(header: "location: index.php");
    }
}else{
    header(header: "location:index.php");
}


?>