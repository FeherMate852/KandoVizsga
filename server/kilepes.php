<?php
    session_start();
    unset($_SESSION['felhasznalonev']);
    session_destroy();
    header('Location:../client/index.php');

?>