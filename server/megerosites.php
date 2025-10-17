<?php
require_once "db.php";
if(isset($_GET['kod'])){
    $kod = $_GET['kod'];
    $resultSet = $db->query("SELECT kod, hitelesitett FROM felhasznalok WHERE hitelesitett = 0 AND kod='$kod' LIMIT 1");

    if($resultSet->rowCount() == 1){
        $update = $db->query("UPDATE felhasznalok SET hitelesitett = 1 WHERE kod='$kod' LIMIT 1");
        if($update){
            echo "Sikeresen hitelesítetted a fiókod! Mostmár bejelentkezhetsz!";
            header('location:http://localhost/kerekimustangok/client/index.php?oldal=bejelentkezes.php');
        }else{
            echo $db->error;
        }
    }else{
        echo "Ez a fiók már hitelesítve van!";
        header('location:http://localhost/kerekimustangok/client/index.php?oldal=bejelentkezes.php');
    }
}else{
    die("Valami hiba!");
}

?>