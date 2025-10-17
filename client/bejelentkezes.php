<head>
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
    .login-form {
        width: 340px;
        margin: 50px auto;
        font-size: 15px;
    }
    .login-form form {
        margin-bottom: 15px;
        background: #f7f7f7;
        box-shadow: 0px 2px 2px rgba(0, 0, 0, 0.3);
        padding: 30px;
        opacity: 92%;
    }
    .login-form h2 {
        font-weight: bold;
        margin: 0 0 15px;
    }
    .form-control, .btn {
        min-height: 38px;
        border-radius: 2px;
    }
    .login-form .fa {
        font-size: 21px;
    }
    .login-form .fa-paper-plane {
        font-size: 18px;
    }
    .login-form .fa-check {
        color: #fff;
        left: 16px;
        top: 17px;
        font-size: 7px;
        position: absolute;
    }
    .login-form p{
		color: red;
		text-align: center;
		background-color: rgba(255,0,0,0.3);
	}
    .btn {        
        font-size: 15px;
        font-weight: bold;
    }
    </style>
</head>

<div class="login-form">
    <form action="index.php"  method="post" onsubmit="return bejelentkezes()">
        <h2 class="text-center">Bejelentkezés</h2>  
        <p id="hiba"></p>     
        <div class="form-group">
            <p id="fhiba"></p>
            <div class="input-group">
				<span id="fa-user" class="input-group-text"><i class="fa fa-user"></i></span>
				<input type="text" class="form-control" id="felhasznalonev" name="felhasznalonev" onkeyup="ellenorzesF(this)" placeholder="Felhasználónév" required="required">
			</div>
        </div>
        <div class="form-group">
            <p id="jhiba"></p>
            <div class="input-group">
				<span id="fa-lock" class="input-group-text"><i class="fa fa-lock"></i></span>
				<input type="password" class="form-control" id="jelszo" name="jelszo" onkeyup="ellenorzesJ(this)" placeholder="Jelszó" required="required">
			</div>
        </div>
        <div class="form-group">
            <input type="button" class="btn btn-primary btn-block" id="bejelentkezes" value="Bejelentkezés">
        </div>
        <div class="clearfix text-center">
            <a href="index.php?oldal=elfelejtettjelszo.php">Elfelejtett jelszó</a>
        </div>   
    </form>
    <div class="text-center text-white">Még nincs fiókod? <a href="index.php?oldal=regisztracio.php" class="text-decoration-none">Regisztráció</a></div>
</div>


<script>

var fmezo = document.getElementById("felhasznalonev");
fmezo.addEventListener("keyup", function(event) {
  if (event.keyCode === 13) {
   event.preventDefault();
   document.getElementById("bejelentkezes").click();
  }
});

var jmezo = document.getElementById("jelszo");
jmezo.addEventListener("keyup", function(event) {
  if (event.keyCode === 13) {
   event.preventDefault();
   document.getElementById("bejelentkezes").click();
  }
});

    let fnev = "";
    let jszo = "";

    function ellenorzesF(obj){
        if(obj.value.length == 0){
            document.getElementById("fhiba").innerHTML = "Ne hagyd üresen a mezőt!"
            document.getElementById('felhasznalonev').style.borderColor = "red";
            document.getElementById('fa-user').style.color = "red";
        }else{
            document.getElementById("fhiba").innerHTML = ""
            document.getElementById('hiba').innerHTML= "";
            document.getElementById('felhasznalonev').style.borderColor = "lightgray";
            document.getElementById('fa-user').style.color = "green";
            fnev = document.getElementById("felhasznalonev").value;
            
        }
        
    }

    function ellenorzesJ(obj){
        if(obj.value.length == 0){
            document.getElementById("jhiba").innerHTML = "Ne hagyd üresen a mezőt!"
            document.getElementById('jelszo').style.borderColor = "red";
            document.getElementById('fa-lock').style.color = "red";
        }else{
            document.getElementById("jhiba").innerHTML = ""
            document.getElementById('hiba').innerHTML= "";
            document.getElementById('jelszo').style.borderColor = "lightgray";
            document.getElementById('fa-lock').style.color = "green";
            jszo = document.getElementById("jelszo").value;
        }
    }





    var gomb = document.getElementById("bejelentkezes");
	gomb.addEventListener("click", bejelentkezes);

    function bejelentkezes(){
        if(fnev == "" || jszo == ""){
            document.getElementById('hiba').innerHTML= "Nem töltötted ki megfelelően!";
			return false;
        }else{
            fetch(`../server/readBejelentkezes.php?felhasznalonev=${fnev}&jelszo=${jszo}`)
                .then(response=>response.text())
                .then(data=>egyezik(data))

                function egyezik(adat){
                if(adat == ""){
                    document.getElementById('hiba').innerHTML=adat
                    window.location.href = "index.php";
                    return true;
                }
                else{
                    document.getElementById('hiba').innerHTML=adat
                    return false;
                    
                }
                }

            }
    }

</script>
