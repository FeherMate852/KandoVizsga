<?php
require_once "db.php";
$allapot=$_GET['allapot'];
$id = $_GET['id'];
$sql="UPDATE `foglalas` SET `allapot` = '${allapot}' WHERE `foglalas`.`id` = ${id};";
$stmt = $db->exec($sql);
if($stmt)
    echo "sikeres módosítás";
else
    echo "nem sikerült a módosítás"
?>