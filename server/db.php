<?php

$host = 'localhost';
$db_name = 'kerekimustangok';
$db_username = 'kerekimustangok'; 
$db_password = 'Lacikaki1';
$options = [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC];     
try{
    $db = new PDO("mysql:host=$host;dbname=$db_name; charset=utf8",$db_username,$db_password,$options);
    $conn = mysqli_connect($host, $db_username, $db_password, $db_name);
}catch(PDOException $e)	{
    echo "hiba: az adatbazis kapcsolodas sikertelen !!!".$e->getMessage();
    exit;
}		
?>