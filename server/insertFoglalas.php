<?php
require_once "db.php";
session_start();
$autokid = mysqli_real_escape_string($conn ,$_GET['autokid']);
$mettol = mysqli_real_escape_string($conn ,$_GET['mettol']);
$meddig = mysqli_real_escape_string($conn ,$_GET['meddig']);
$megjegyzes = mysqli_real_escape_string($conn ,$_GET['megjegyzes']);
$user_id = $_SESSION['user_id'];


$sql_uj="INSERT INTO `foglalas` (`id`, `felhasznalok_id`, `autok_id`, `mettol`, `meddig`, `megjegyzes`, `allapot`) VALUES (NULL, '${user_id}', '${autokid}', '${mettol}', '${meddig}', '${megjegyzes}', '0')";
$stmt=$db->exec($sql_uj);
echo "Sikeres kölcsönzés!\nA profilodon megtudod nézni a folyamat állapotát!";

?>