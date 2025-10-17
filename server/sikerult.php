<?php
require_once "db.php";
session_start();
$felhasznalonev=$_GET['felhasznalonev'];
$jelszo=$_GET['jelszo'];

    $_SESSION['felhasznalonev']=$felhasznalonev;
    $_SESSION['rang']=$rang;
    echo "";
    //echo $rang;
    header('Location:../client/index.php');
    return true;



?>