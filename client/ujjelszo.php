<?php $email = $_GET['email']; ?>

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

<div class="signup-form">
    <form name="regisztracio" action="koszonjuk.php" method="post" onsubmit="return ellenorzes()">
        <h2 class="text-center">Jelszó helyreállítás</h2>
        <div class="form-group">
             <p id="jhiba"></p>
            <div class="input-group">
                <span id="fa-lock" class="input-group-text"><i class="fa fa-lock"></i></span>
                <input type="password" class="form-control" id="jelszo" name="jelszo" onblur="ellenorzesJ1(this)" placeholder="Új jelszó" required="required">
            </div>
        </div>
         <div class="form-group">
             <p id="j2hiba"></p>
            <div class="input-group">
                <span id="fa-check" class="input-group-text"><i class="fa fa-lock"></i><i class="fa fa-check"></i></span>
                <input type="password" class="form-control" id="jelszo_megegyszer" onblur="ellenorzesJ2(this)" name="jelszo_megegyszer" placeholder="Új jelszó megerősítés" required="required">
            </div>
        </div>
        <div class="form-group">
            <input type="button" class="btn btn-primary btn-block" id="ujjelszo" value="Jelszó módosítás">
        </div>
    </form>
</div>

<script>
    let ujjelszo = "";
    let ujjelszo_megegyszer = "";

    let jmezo = document.getElementById("jelszo");
	let jmezo2 = document.getElementById("jelszo_megegyszer");

    function ellenorzesJ1(obj){
		var lowerCaseLetters = /[a-z]/g;
		var upperCaseLetters = /[A-Z]/g;
		var numbers = /[0-9]/g;

		if(obj.value.length != 0){
			if(obj.value.length >= 8 && obj.value.match(lowerCaseLetters) && obj.value.match(numbers) && obj.value.match(upperCaseLetters)) {
				document.getElementById("jhiba").innerHTML="";
				if(obj.value == jmezo2.value){
					document.getElementById("jhiba").innerHTML=""; 
					ujjelszo = document.getElementById('jelszo').value;
					document.getElementById('jelszo').style.borderColor = "lightgray";
					document.getElementById('fa-lock').style.color = "green";
					document.getElementById('jhiba').innerHTML = "";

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

    var gomb = document.getElementById("ujjelszo");
	gomb.addEventListener("click", ellenorzes);

	let email = '<?php echo $email; ?>';

    function ellenorzes() {

        if(ujjelszo == "" || ujjelszo_megegyszer == ""){
            document.getElementById('jhiba').innerHTML= "Nem töltötted ki megfelelően!";
            return false;

        }else{
            document.getElementById('jhiba').innerHTML= "";
            fetch(`../server/updateJelszo.php?&ujjelszo=${ujjelszo}&email=${email}`)
            .then(response=>response.text())
            .then(data=>document.getElementById('jhiba').innerHTML=data ? "" : "Hiba!")

			location='http://localhost/Zarodolgozat/client/index.php?oldal=bejelentkezes.php';

            return true;
        }

            
    }

</script>