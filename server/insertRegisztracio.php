<?php
require_once "db.php";
require 'phpmailer/includes/PHPMailer.php';
require 'phpmailer/includes/SMTP.php';
require 'phpmailer/includes/Exception.php';

$felhasznalonev=mysqli_real_escape_string($conn ,$_GET['felhasznalonev']);
$email=mysqli_real_escape_string($conn ,$_GET['email']);
$jelszo=mysqli_real_escape_string($conn ,$_GET['jelszo']);
$regisztracio=mysqli_real_escape_string($conn ,$_GET['regisztracio']);
$kod = md5(time().$felhasznalonev);

$titkositott_jelszo = password_hash($jelszo, PASSWORD_DEFAULT);

$sql_uj="INSERT INTO `felhasznalok` (`id`, `felhasznalonev`, `email`, `jelszo`, `rang`, `kod`, `regisztracio`)
        VALUES (NULL, '${felhasznalonev}', '${email}', '${titkositott_jelszo}', DEFAULT, '${kod}' ,'${regisztracio}')";
$stmt=$db->exec($sql_uj);

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

$mail = new PHPMailer(); /*<--- Létrehozunk egy új phpmailert. */
$mail->isSMTP(); /*<--- Létrehozunk egy új egyedi SMTP konfigurációt. */
$mail->Host = "smtp.gmail.com"; /*<--- Beállítjuk a szolgáltatónak a gmail-t. */
$mail->SMTPAuth = "true";
$mail->SMTPSecure = "tls";
$mail->Port = "587"; /*<--- Beállítjuk a szolgáltatónak a portját. */
$mail->Username = "kerekimustangok@gmail.com"; /*<--- Megadjuk azt az e-mailt amiről küldjük a leveleket. */
$mail->Password = "*********"; /*<--- Megadjuk az előbb megadott e-mail cím jelszavát.  */
$mail->Subject = "Email cim megerosites"; /*<--- Beállítjuk az üzenet tárgyát.  */
$mail->setFrom("kerekimustangok@gmail.com"); /*<--- Megadjuk azt az e-mailt amiről küldjük a leveleket. */
$mail->isHTML(true); /*<--- Ezt azért kapcsoltam csak be, hogy felismerje a html tag-eket a levelünkben. */
$mail->Body = "<h3>Köszönjük, hogy regisztráltál, az oldalra!</h3><br><a href='http://localhost/kerekimustangok/server/megerosites.php?kod=$kod'>Sikeres regisztrációhoz kattints erre a linkre!</a>";
/*A body-ba megadjuk magát azt az üzenetet, amit szeretnénk kiküldeni. */
$mail->addAddress($email); /*<--- Itt megadjuk azt az e-mail címet, amire szeretnénk az üzenetet küldeni. */

/* Végül elküldjük ezt a Send() paranccsal. */
if($sql_uj){

    if($mail->Send()){
        echo "Sikeresen elküldtük az email-t!";
    }else{
        echo "Sikertelen email küldés!";
    }
    $mail->smtpClose();
    header('location:http://localhost/kerekimustangok/client/index.php?oldal=koszonjuk.php');
}   
?>
