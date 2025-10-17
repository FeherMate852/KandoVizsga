<?php
require_once "db.php";
$email=$_GET['email'];

$sql_email = "SELECT * FROM felhasznalok WHERE email='{$email}'";

$e=$db->query($sql_email);

if(strlen($email) > 5 && $e -> rowCount() == 0){
    echo "";
    return true;
}else{
     echo "Ez az email cím már foglalt!";   
     return false;
}


?>