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
	.signup-form p{
		color: red;
		text-align: center;
		background-color: rgba(255,0,0,0.2);
	}
</style>

<div class="signup-form">
    <form name="regisztracio" action="koszonjuk.php" method="post" onsubmit="return ellenorzes()">
		<h2 class="text-center">Jelszó helyreállítás</h2>
		<p id="hiba"></p>
        <div class="form-group">
			<div class="input-group">
				<span id="fa-paper-plane" class="input-group-text"><i class="fa fa-paper-plane"></i></span>
				<input type="email" class="form-control" id="email" name="email" onblur="ellenorzesE(this)"  placeholder="E-mail cím" required="required">
			</div>
        </div>
		<div class="form-group">
            <input type="button" class="btn btn-primary btn-block" id="helyreallitas" value="Helyreállítás">
        </div>
    </form>
</div>

<script>
    let ujemail = "";
    

    function ellenorzesE(obj){
		var forma = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
		if(obj.value.length != 0){
			if(forma.test(obj.value) == true){

				fetch(`../server/letezoE.php?email=${obj.value}`)
				.then(response=>response.text())
				.then(data=>fe(data))

				function fe(adat){
					if(adat == "Ez az email cím már foglalt!"){
						ujemail = document.getElementById('email').value;
						document.getElementById('email').style.borderColor = "lightgray";
						document.getElementById('fa-paper-plane').style.color = "green";
						document.getElementById('hiba').innerHTML = "";
					}else{
						document.getElementById('hiba').innerHTML = "Nincs regisztrálva ilyen e-mail cím!";
						document.getElementById('email').style.borderColor = "red";
						document.getElementById('fa-paper-plane').style.color = "red";
					}
				}

			}else{
				document.getElementById('hiba').innerHTML = "Nem megfelelő e-mail cím formátum!"
				document.getElementById('email').style.borderColor = "red";
				document.getElementById('fa-paper-plane').style.color = "red";
			}
		}else{
			document.getElementById('hiba').innerHTML = "Ne hagyd üresen a mezőt!"
			document.getElementById('email').style.borderColor = "red";
			document.getElementById('fa-paper-plane').style.color = "red";
		}

    }

    var gomb = document.getElementById("helyreallitas");
	gomb.addEventListener("click", ellenorzes);

    function ellenorzes() {

        if(ujemail == ""){
            document.getElementById('hiba').innerHTML= "Nem töltötted ki megfelelően!";
            return false;

        }else{
            document.getElementById('hiba').innerHTML= "";
            fetch(`../server/selectEmail.php?email=${ujemail}`)
            .then(response=>response.text())
            .then(data=>kiir(data))

			function kiir(data){
				if(data == "Sikeresen elküldtük az email-t!"){
					document.getElementById('hiba').style.backgroundColor = "white";
					document.getElementById('hiba').style.color = "green";
					document.getElementById('hiba').innerHTML= "Sikeresen elküldtük a kérelmet az email címedre!";
					return true;
				}else{
					document.getElementById('hiba').innerHTML= "Nincs ilyen e-mail cím regisztrálva!";
					return false;

				}
			}

        }

            
    }



</script>