<link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.8.1/css/all.css" integrity="sha384-50oBUHEmvpQ+1lW4y57PTFmhCaXp0ML5d60M1M7uH2+nqUivzIebhndOJK28anvf" crossorigin="anonymous">
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/css/bootstrap.min.css" integrity="sha384-B0vP5xmATw1+K9KRQjQERJvTumQW0nPEzvF6L/Z6nronJ3oUOFUFpCjEUQouq2+l" crossorigin="anonymous">
<meta http-equiv="Content-Type" content="text/html;charset=UTF-8">
<style>
    body{
        background-image: url(kepek/hattersav.jpg);
        height: 500px;
        width: 100%;
        background-attachment: fixed;
        background-position: center;
        background-repeat: no-repeat;
        background-size: cover;
    }
    .fa-envelope{
        font-size:50px;
    }
    .container{
        background-color: white;
        opacity: 70%;
    }
</style>
<div class="text-center container p-3">
    <h3>Köszönjük a regisztrációját!</h3>
    <p>Ahhoz, hogy sikeres legyen, kérjük fogadja el a megadott e-mail címre küldött linket! (Ha nem hitelesíti fiókját, regisztrációja aznap éjfélkor törlődik!)</p>
    <p class="font-italic">(Ha nem találja a linket, nézze meg a Spam mappába is!)</p>
    <p><i class="fa fa-envelope" aria-hidden="true"></i></p>
    <input type="button" class="btn btn-primary" id="megerosites" value="Megerősítettem">
</div>

<script>
    var gomb = document.getElementById("megerosites");
	gomb.addEventListener("click", megerosites);

    function megerosites(){
        location = 'http://localhost/Zarodolgozat/client/index.php?oldal=bejelentkezes.php';
    }
    
</script>
