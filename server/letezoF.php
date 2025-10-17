<?php
require_once "db.php";
$felhasznalonev=$_GET['felhasznalonev'];

$sql_fnev = "SELECT * FROM felhasznalok WHERE felhasznalonev='{$felhasznalonev}'";

$f=$db->query($sql_fnev);


    if(strlen($felhasznalonev) > 0 && $f -> rowCount() == 0){
        echo "";
        return true;

    }else{
        echo "Ez a felhasználónév már foglalt!";
        return false;
    }

?>
    