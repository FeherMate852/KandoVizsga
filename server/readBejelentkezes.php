<?php
require_once "db.php";
session_start();
$felhasznalonev=mysqli_real_escape_string($conn ,$_GET['felhasznalonev']);
$jelszo=mysqli_real_escape_string($conn ,$_GET['jelszo']);

$sql_rang = "SELECT rang FROM felhasznalok WHERE felhasznalonev='${felhasznalonev}'";
$rangStmt = $db -> query($sql_rang);

$sql_hitelesitett = "SELECT hitelesitett FROM felhasznalok WHERE felhasznalonev = '${felhasznalonev}'";
$hitelesitettStmt = $db -> query($sql_hitelesitett);
$ht = json_encode($hitelesitettStmt->fetch());

$sql_felhasznalo="SELECT id as user_id, felhasznalonev, jelszo FROM felhasznalok WHERE felhasznalonev='${felhasznalonev}'";
$felhasznaloStmt=$db->query($sql_felhasznalo);
$felhasznalokT = $felhasznaloStmt->fetch();

if($felhasznaloStmt -> rowCount() == 1){
    if(password_verify($jelszo,$felhasznalokT['jelszo'])){
        $rg = json_encode($rangStmt->fetch());
        if($rg == "false"){
            echo "Hibás felhasználónév vagy jelszó!";
            return false;
        }else{
            if($rg[9] == "a"){
                $rang = "admin";
                
            }else if($rg[9] == "f"){
                $rang = "felhasznalo";
            }
        }
        
        if($ht[16] == 0){
            echo "Ez a fiók még nincs hitelesítve!";
            return false;
        }else{
            $user_id = $felhasznalokT['user_id'];
            $_SESSION['felhasznalonev']=$felhasznalonev;
            $_SESSION['rang']=$rang;
            $_SESSION['user_id']=$user_id;
            echo "";
            return true;
        }
    }else{
        echo "Hibás felhasználónév vagy jelszó!";
        return false;
    }
}else{
    echo "Hibás felhasználónév vagy jelszó!";
    return false;
}



?>