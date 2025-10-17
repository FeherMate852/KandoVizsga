<?php
require_once 'db.php';
$sql = "DELETE FROM felhasznalok WHERE regisztracio <= CURRENT_DATE - INTERVAL 1 DAY AND hitelesitett = 0";
$stmt = $db -> exec($sql);
?>