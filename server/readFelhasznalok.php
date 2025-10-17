<?php 
require_once 'db.php';
$sql="select id, felhasznalonev from felhasznalok";
$stmt=$db->query($sql);
echo json_encode($stmt->fetchAll());
?>