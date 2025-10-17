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
    .form-control, .btn {        
        border-radius: 3px;
    }
	.signup-form {
		width: 340px;
    	margin: 50px auto;
  		font-size: 15px;
	}
    .signup-form form {
		margin-bottom: 15px;
    	background: #f7f7f7;
    	box-shadow: 0px 2px 2px rgba(0, 0, 0, 0.3);
    	padding: 30px;
		opacity: 92%;
    }
	.signup-form h2 {
		font-weight: bold;
    	margin: 0 0 15px;
    }
    .btn {        
    	font-size: 15px;
    	font-weight: bold;
	}
	.signup-form .fa {
		font-size: 21px;
	}
	.signup-form .fa-paper-plane {
		font-size: 15px;
	}
	.signup-form .fa-check {
		color: #fff;
		left: 16px;
		top: 18px;
		font-size: 7px;
		position: absolute;
	}
	.signup-form p{
		color: red;
		text-align: center;
		background-color: rgba(255,0,0,0.2);
	}
</style>
</head>
<body>
<div class="signup-form">
    <form name="regisztracio" action="koszonjuk.php" method="post" onsubmit="return ellenorzes()">
		<h2 class="text-center">Regisztráció</h2>
		<p id="hiba"></p>
        <div class="form-group">
			<p id="fhiba"></p>
			<div class="input-group">
				<span id="fa-user" class="input-group-text"><i class="fa fa-user"></i></span>
				<input type="text" class="form-control" id="felhasznalonev" name="felhasznalonev" onblur="ellenorzesF(this)" placeholder="Felhasználónév" required="required">
			</div>
        </div>
        <div class="form-group">
			<p id="ehiba"></p>
			<div class="input-group">
				<span id="fa-paper-plane" class="input-group-text"><i class="fa fa-paper-plane"></i></span>
				<input type="email" class="form-control" id="email" name="email" onblur="ellenorzesE(this)"  placeholder="E-mail cím" required="required">
			</div>
        </div>
		<div class="form-group">
			<p id="jhiba"></p>
			<div class="input-group">
				<span id="fa-lock" class="input-group-text"><i class="fa fa-lock"></i></span>
				<input type="password" class="form-control" id="jelszo" name="jelszo" onblur="ellenorzesJ1(this)" placeholder="Jelszó" required="required">
			</div>
        </div>
		<div class="form-group">
			<p id="j2hiba"></p>
			<div class="input-group">
				<span id="fa-check" class="input-group-text"><i class="fa fa-lock"></i><i class="fa fa-check"></i></span>
				<input type="password" class="form-control" id="jelszo_megegyszer" onblur="ellenorzesJ2(this)" name="jelszo_megegyszer" placeholder="Jelszó Megerősítés" required="required">
			</div>
        </div>
		<div class="form-group">
            <button type="submit" class="btn btn-primary btn-block" id="regisztracio">Regisztráció</button>
			<div class="msg"></div>
        </div>
    </form>
	<div class="text-center text-white">Már van egy fiókod? <a href="index.php?oldal=bejelentkezes.php" class="text-decoration-none">Bejelentkezés</a></div>
</div>

<script>
	var ma = new Date();

	let ujnev = "";
	let ujemail = "";
	let ujjelszo = "";
	let ujjelszo_megegyszer = " ";
	let regnap = ma.getFullYear()+"-"+(ma.getMonth()+1)+"-"+ma.getDate();

	function ellenorzesF(obj){
		let format = /[ `!@#$%^&*()_+\-=\[\]{};':"\\|,.<>\/?~]/;
		if(obj.value.length != 0){
			if(obj.value.length >= 4){
				if(format.test(document.getElementById('felhasznalonev').value) == false){
				
					fetch(`../server/letezoF.php?felhasznalonev=${obj.value}`)
					.then(response=>response.text())
					.then(data=>ff(data))

					function ff(adat){
						if(adat == ""){
							document.getElementById("fhiba").innerHTML=adat;
							ujnev = document.getElementById('felhasznalonev').value;
							document.getElementById('felhasznalonev').style.borderColor = "lightgray";
							document.getElementById('fa-user').style.color = "green";
							document.getElementById('hiba').innerHTML = "";
						}else{
							document.getElementById('fhiba').innerHTML = adat;
							document.getElementById('felhasznalonev').style.borderColor = "red";
							document.getElementById('fa-user').style.color = "red";
						}
					}
				}else{
					document.getElementById('fhiba').innerHTML = "Nem használhatsz speciális karaktert! (Szóközt sem!)";
					document.getElementById('felhasznalonev').style.borderColor = "red";
					document.getElementById('fa-user').style.color = "red";
				}		
			}else{
				document.getElementById('fhiba').innerHTML = "Nem megfelelő felhasználónév!";
				document.getElementById('felhasznalonev').style.borderColor = "red";
				document.getElementById('fa-user').style.color = "red";
			}
		}else{
			document.getElementById('fhiba').innerHTML = "Ne hagyd üresen a mezőt!"
			document.getElementById('felhasznalonev').style.borderColor = "red";
			document.getElementById('fa-user').style.color = "red";
		}
	}

	


	function ellenorzesE(obj){
		var forma = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
		if(obj.value.length != 0){
			if(forma.test(obj.value) == true){

				fetch(`../server/letezoE.php?email=${obj.value}`)
				.then(response=>response.text())
				.then(data=>fe(data))

				function fe(adat){
					if(adat == ""){
						document.getElementById("ehiba").innerHTML=adat;
						ujemail = document.getElementById('email').value;
						document.getElementById('email').style.borderColor = "lightgray";
						document.getElementById('fa-paper-plane').style.color = "green";
						document.getElementById('hiba').innerHTML = "";
					}else{
						document.getElementById('ehiba').innerHTML = adat;
						document.getElementById('email').style.borderColor = "red";
						document.getElementById('fa-paper-plane').style.color = "red";
					}
				}
			}else{
				document.getElementById('ehiba').innerHTML = "Nem megfelelő e-mail cím!";
				document.getElementById('email').style.borderColor = "red";
				document.getElementById('fa-paper-plane').style.color = "red";
			}
		}else{
			document.getElementById('ehiba').innerHTML = "Ne hagyd üresen a mezőt!"
			document.getElementById('email').style.borderColor = "red";
			document.getElementById('fa-paper-plane').style.color = "red";
		}
	}

	let jmezo = document.getElementById("jelszo");
	let jmezo2 = document.getElementById("jelszo_megegyszer");

	function ellenorzesJ1(obj){
		var kisbetus = /[a-z]/g;
		var nagybetus = /[A-Z]/g;
		var szam = /[0-9]/g;

		if(obj.value.length != 0){
			if(obj.value.length >= 8 && obj.value.match(kisbetus) && obj.value.match(szam) && obj.value.match(nagybetus)) {
				document.getElementById("jhiba").innerHTML="";
				if(obj.value == jmezo2.value){
					document.getElementById("jhiba").innerHTML=""; 
					ujjelszo = document.getElementById('jelszo').value;
					document.getElementById('jelszo').style.borderColor = "lightgray";
					document.getElementById('fa-lock').style.color = "green";
					document.getElementById('hiba').innerHTML = "";
				}else{
					document.getElementById('j2hiba').innerHTML = "A két jelszó nem egyezik!";
					document.getElementById('jelszo').style.borderColor = "lightgray";
					document.getElementById('fa-lock').style.color = "green";
					document.getElementById('jelszo_megegyszer').style.borderColor = "red";
					document.getElementById('fa-check').style.color = "red";
				}
			}else{
				document.getElementById('jhiba').innerHTML = "Nem megfelelő jelszó!";
				document.getElementById('jelszo').style.borderColor = "red";
				document.getElementById('fa-lock').style.color = "red";
			}
		}else{
			document.getElementById('jhiba').innerHTML = "Ne hagyd üresen a mezőt!";
			document.getElementById('jelszo').style.borderColor = "red";
			document.getElementById('fa-lock').style.color = "red";
		}	

	}


	function ellenorzesJ2(obj){
		if(obj.value.length != 0){
			if(jmezo.value == obj.value){
				document.getElementById("j2hiba").innerHTML="";
				ujjelszo_megegyszer = document.getElementById('jelszo_megegyszer').value;
				document.getElementById('jelszo_megegyszer').style.borderColor = "lightgray";
				document.getElementById('fa-check').style.color = "green";
				document.getElementById('hiba').innerHTML = "";
			}else{
				document.getElementById('j2hiba').innerHTML = "A két jelszó nem egyezik!"
				document.getElementById('jelszo_megegyszer').style.borderColor = "red";
				document.getElementById('fa-check').style.color = "red";
			}
		}else{
			document.getElementById('j2hiba').innerHTML = "Ne hagyd üresen a mezőt!"
			document.getElementById('jelszo_megegyszer').style.borderColor = "red";
			document.getElementById('fa-check').style.color = "red";
		}



	}

	var gomb = document.getElementById("regisztracio");
	gomb.addEventListener("click", ellenorzes);

	function ellenorzes() {

		if(ujnev == ""  || ujemail == "" ||  ujjelszo == "" || ujjelszo_megegyszer == ""){
			document.getElementById('hiba').innerHTML= "Nem töltötted ki megfelelően!";
			return false;
		
		}else{
			document.getElementById('hiba').innerHTML= "Sikeres Regisztráció!";
			fetch(`../server/insertRegisztracio.php?felhasznalonev=${ujnev}&email=${ujemail}&jelszo=${ujjelszo}&regisztracio=${regnap}`)
			.then(response=>response.text())
			.then(data=>document.getElementById('hiba').innerHTML=data ? "" : "Hiba!")
			return true;
			
		}

			
		}

</script>

</body>