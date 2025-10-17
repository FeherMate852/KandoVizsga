<?php
require_once "db.php";
$tipus=mysqli_real_escape_string($conn ,$_GET['tipus']);
$valto=mysqli_real_escape_string($conn ,$_GET['valto']);
$uzemanyag=mysqli_real_escape_string($conn ,$_GET['uzemanyag']);
$evjarat=mysqli_real_escape_string($conn ,$_GET['evjarat']);
$ulesekszama=mysqli_real_escape_string($conn ,$_GET['ulesekszama']);
$ar=mysqli_real_escape_string($conn ,$_GET['ar']);
$kep=mysqli_real_escape_string($conn ,$_GET['kep']);
$regisztracio=mysqli_real_escape_string($conn ,$_GET['regisztracio']);


$sql_uj="INSERT INTO autok (`id`, `tipus`, `valto`, `uzemanyag`, `evjarat`, `ulesekszama`, `ar`, `kep1`, `regisztracio`) VALUES (NULL, '${tipus}', '${valto}', '${uzemanyag}', '${evjarat}', '${ulesekszama}', '${ar}','<img src=\"feltoltott/${kep}\" class=\"card-img-top\">', '${regisztracio}')";
$stmt=$db->exec($sql_uj);
?>