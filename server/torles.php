<?php 
require_once 'db.php';
$id = $_GET['id'];
if(isset($id)){
    $sql = "delete from autok where id={$id}";
    $stmt = $db -> exec($sql);
    if($stmt){
        echo "Sikeres törlés!";
    }else echo "Sikertelen törlés!";
}else{
    echo "nincs megadva id";
}
?>