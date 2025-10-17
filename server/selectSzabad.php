<?php
require_once "db.php";
$autokid = $_GET['autokid'];
$mettol = $_GET['mettol'];

$sql_foglalas = "SELECT * FROM foglalas WHERE autok_id = ${autokid} AND meddig > '${mettol}'";
$sql_szabad = "SELECT meddig FROM foglalas WHERE autok_id = ${autokid}";

$foglalas=$db->query($sql_foglalas);
$szabad=$db->query($sql_szabad);

$szabadT = json_encode($szabad->fetchAll());

$utolsoT = json_decode($szabadT,true);
foreach ($utolsoT as $k){
    $utolso = $k['meddig'];
}

if($foglalas -> rowCount() == 0){
    echo "";
}else{
    echo "Ebben az időpontban már le van foglalva ez az autó!\n(${utolso})-tól/-től szabad ez az autó!";
}

?>