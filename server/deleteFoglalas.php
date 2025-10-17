<?php 
require_once 'db.php';
$id = $_GET['id'];
$sql = "DELETE FROM foglalas WHERE id={$id}";
$stmt = $db -> exec($sql);
if($stmt){
    echo "Sikeres törlés!";
}else echo "Sikertelen törlés!";
?>