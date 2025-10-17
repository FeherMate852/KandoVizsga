<?php
require_once "db.php";
session_start();
if($_SESSION['rang'] == "admin"){
    $sql = "SELECT foglalas.id as fog_id, felhasznalonev, tipus AS auto, mettol, meddig, megjegyzes, allapot FROM foglalas INNER JOIN autok ON foglalas.autok_id = autok.id INNER JOIN felhasznalok ON foglalas.felhasznalok_id = felhasznalok.id WHERE allapot=0";
    $stmt = $db -> query($sql);
    echo json_encode($stmt->fetchAll());
}
elseif($_SESSION['rang'] == "felhasznalo"){
$nev=$_GET['nev'];
$sql = "SELECT foglalas.id as fog_id, autok.tipus AS auto, mettol, meddig, megjegyzes, allapot FROM foglalas INNER JOIN autok ON foglalas.autok_id = autok.id INNER JOIN felhasznalok ON foglalas.felhasznalok_id = felhasznalok.id WHERE felhasznalok.felhasznalonev = ${nev}";
$stmt = $db -> query($sql);
echo json_encode($stmt->fetchAll());
}
?>