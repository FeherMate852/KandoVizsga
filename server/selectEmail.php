<?php
require_once "db.php";
require 'phpmailer/includes/PHPMailer.php';
require 'phpmailer/includes/SMTP.php';
require 'phpmailer/includes/Exception.php';

$email=$_GET['email'];

$sql_email="SELECT * FROM felhasznalok WHERE email = '${email}'";
$stmt=$db->query($sql_email);

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

$mail = new PHPMailer();
$mail->isSMTP();
$mail->Host = "smtp.gmail.com";
$mail->SMTPAuth = "true";
$mail->SMTPSecure = "tls";
$mail->Port = "587";
$mail->Username = "kerekimustangok@gmail.com";
$mail->Password = "Lacikaki1";
$mail->Subject = "Jelszo modositas";
$mail->setFrom("kerekimustangok@gmail.com");
$mail->isHTML(true);
$mail->Body = "<h3>A jelszó módosításához kattintson az alábbi szövegre!</h3><br><a href='http://localhost/kerekimustangok/client/index.php?oldal=ujjelszo.php&email=${email}'>link</a>";
$mail->addAddress($email);



if($stmt->rowCount() == 1){

    if($mail->Send()){
        echo "Sikeresen elküldtük az email-t!";
    }else{
        echo "Sikertelen email küldés!";
    }
    $mail->smtpClose();
   
}   

?>
