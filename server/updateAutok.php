<?php
require_once "db.php";
$id=$_GET['id'];
$tipus=$_GET['tipus'];
$uzemanyag=$_GET['uzemanyag'];
$valto=$_GET['valto'];
$evjarat=$_GET['evjarat'];
$ulesekszama=$_GET['ulesekszama'];
$ar=$_GET['ar'];

$sql="UPDATE `autok` SET `tipus` = '${tipus}', `valto` = '${valto}', `uzemanyag` = '${uzemanyag}', `evjarat` = '${evjarat}', `ulesekszama` = '${ulesekszama}', `ar` = '${ar}' WHERE `autok`.`id` = ${id};";
$stmt = $db->exec($sql);
if($stmt)
    echo "sikeres módosítás";
else
    echo "nem sikerült a módosítás"
?>