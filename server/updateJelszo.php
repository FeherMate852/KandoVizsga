<?php
require_once "db.php";
$ujjelszo=$_GET['ujjelszo'];
$email=$_GET['email'];

$titkositott_jelszo = password_hash($ujjelszo, PASSWORD_DEFAULT);

$sql="UPDATE `felhasznalok` SET `jelszo` = '${titkositott_jelszo}' WHERE `felhasznalok`.`email` = '${email}';";
$stmt = $db->query($sql);
if($stmt){
    echo "Sikeres módosítás";
    header('location:http://localhost/kerekimustangok/client/index.php?oldal=bejelentkezes.php');
}  
else echo "Nem sikerült a módosítás";
?>