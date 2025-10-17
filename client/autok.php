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
    .container{
        margin-top:100px;
    }
    .card img{
        transition: all 0.4s ease-in-out;
    }
    .card img:hover{
        transform: scale(1.1);
        transition: 0.3s ease;
    }
    input[type=text] {
        width: 90px;
    }
    input[type=number] {
        width: 90px;
    }
    input[type=date] {
        width: 150px;
    }
    .hide {
    display: none;
    }
    .halvany {
        background: #f7f7f7;
        opacity: 92% ;
    }
</style>

<div class="container" id="container">
    <div class="halvany p-2">
        <h3>Kölcsönzés feltételei:</h3>
        <ul>
            <li>Érvényes Kereki Mustangok fiók a weboldalon.</li>
            <li>Betöltött 21. életév és 3 éves B-kategóriás jogosítvány.</li>
            <li>Érvényes személyi igazolvány és lakcímkártya vagy útlevél.</li>
            <li>Autó kölcsönzés esetében minden alkalommal szükséges 500.000,- Ft kaució letétele. A kauciót legkésőbb az autó átadásakor kell letétbe helyezni és a gépkocsi épségben, szerződésnek megfelelő állapotban történő visszaadásakor fizetjük vissza.</li>
        </ul>

        <div class="text-center">
            <label for="search">Autó kereső:</label>
            <input type="search" id="search" onkeyup="kereses(this)">
        </div>
    </div>

    

    <p class="text-center" id="hiba"></p>
    <div class="row mt-5 halvany pb-3" id="sor">

    </div>
</div>

<footer class="mt-3 pt-2" id="elerhetoseg">
  <div class="container text-white">
  <div class="row">

    <div class="col-md-4">
      <div class="title"><h1>Menü</h1><hr></div>
      <div class="d-flex flex-column">
        <a href="index.php">Főoldal</a>
        <a href="index.php?oldal=autok.php">Autók</a>
        <a href="index.php?oldal=bejelentkezes.php">Bejelentkezés</a>
      </div>
    </div>

    <div class="col-md-4">
      <div class="title"><h1>Elérhetőségek</h1><hr></div>
      <div class="d-flex flex-column">
        <a href="#"><i class="fa fa-facebook-square" aria-hidden="true"></i><span class="pl-2">facebook.com</span></a>
        <a href="#"><i class="fa fa-twitter" aria-hidden="true"></i><span class="pl-2">twitter.com</span></a>
        <a href="#"><i class="fa fa-instagram" aria-hidden="true"></i><span class="pl-2">instagram.com</span></a>
        <a href="mailto:kerekimustangok@gmail.com"><i class="fa fa-envelope" aria-hidden="true"></i><span class="pl-2">kerekimustangok@gmail.com</span></a>
      </div>
    </div>

    <div class="col-md-4">
      <div class="title"><h1>Térkép</h1><hr></div>
      <div class="d-flex flex-column">
        <div class="map"><iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2724.1888829590107!2d19.48369731560744!3d46.93832667914603!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x4743d36aa0d73fd3%3A0x9d1a47c20db3e3ea!2sKerekegyh%C3%A1za%2C%20Klapka%20Gy%C3%B6rgy%20u.%2016%2C%206041!5e0!3m2!1shu!2shu!4v1649443038336!5m2!1shu!2shu" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe></div>
      </div>
    </div>

  </div>
  </div>

<script>
fetch('../server/readAutok.php')
    .then(response=>response.json())
    .then(data=>renderAdatok(data))

    function renderAdatok(data){
        
        let kocsik=''

        <?php if(isset($_SESSION['rang']) && $_SESSION['rang'] == "admin") : ?>
        kocsik+=`
        <div class="col-md-4 pt-3">
                    <div class="card text-center shadow">


                            <input type="file" name="file" id="file" onchange="eredeti(this)">
                            <input type="submit" value="Fájl feltöltés" name="submit" onclick="getFileData();">
                            
                            

                        <div class="card-body">
                            
                            <h5 class="card-title bg-dark text-white"><input type="text" class="bg-dark text-white text-center" id="ujcim" name="cim" onblur="ellenorzesC(this)" placeholder="Cím" required="required"></h5>

                            <div class="row">
                                <div class="col-md-6">
                                    <p class="card-text text-left mb-2"><i class="fas fa-gas-pump"></i> <input type="text" class="text-center" id="ujuzemanyag" onblur="ellenorzesUz(this)" placeholder="Üzemanyag" required="required"></p>
                                </div>
                                <div class="col-md-6">
                                    <p class="card-text text-left mb-2"><i class="fa fa-tachometer"></i> <input type="text" class="text-center" id="ujvalto" onblur="ellenorzesV(this)" placeholder="Váltó" required="required"></p>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <p class="card-text text-left mb-2"><i class="fa fa-calendar"></i> <input type="number" class="text-center" id="ujevjarat" onblur="ellenorzesE(this)" placeholder="Évjárat" required="required"></p>
                                </div>
                                <div class="col-md-6">
                                    <p class="card-text text-left mb-2"><i class="fa fa-users"></i> <input type="number" class="text-center" id="ujulesekszama"onblur="ellenorzesUl(this)" placeholder="Ülések száma" required="required"></p>
                                </div>
                            </div>
                            <div class="row mt-2">
                                <div class="col-md-12">
                                    <p class="card-text text-center mb-2"><input type="number" class="text-center" id="ujar" onblur="ellenorzesA(this)" placeholder="Ár" required="required">Ft /nap</p>
                                </div>
                            </div>
                                <a class="btn btn-success btn-block" onclick="ellenorzes()"">Hozzáadás</a>
                                </form>
                        </div>
                    </div>
                </div>
                `
            <?php endif?>
            
        for(let obj of data){
            
            kocsik+=`
    
                <div class="col-md-4 pt-3" id="${obj.id}">
                    <div class="card text-center shadow">
                        <?php if(isset($_SESSION['rang']) && $_SESSION['rang'] == "admin") : ?>
                            <button type="button" class="close text-right" aria-label="Close" id="${obj.id}" onclick="torles(this)">
                            <span class="p-2 text-danger" aria-hidden="true">&times;</span>
                        <?php endif?>

                            </button>
                        ${obj.kep1}
                        <div class="card-body">
                        <?php if(isset($_SESSION['rang']) && $_SESSION['rang'] == "admin") : ?>
                            <h5 class="card-title bg-dark text-white p-1"><input type="text" class="bg-dark text-white text-center" id="cim" value="${obj.tipus}"></h5>
                        <?php else: ?>
                            <h5 class="card-title bg-dark text-white p-1">${obj.tipus}</h5>
                        <?php endif?>

                            <div class="row">
                                <div class="col-md-6">
                                    <?php if(isset($_SESSION['rang']) && $_SESSION['rang'] == "admin") : ?>
                                    <p class="card-text text-left mb-2"><i class="fas fa-gas-pump"></i><input type="text" class="text-center" id="uzemanyag" value="${obj.uzemanyag}"></p>
                                    <?php else: ?>
                                    <p class="card-text text-left mb-2"><i class="fas fa-gas-pump"></i> ${obj.uzemanyag}</p>
                                    <?php endif?>
                                </div>
                                <div class="col-md-6">
                                    <?php if(isset($_SESSION['rang']) && $_SESSION['rang'] == "admin") : ?>
                                    <p class="card-text text-left mb-2"><i class="fa fa-tachometer"></i> <input type="text" class="text-center" id="valto" value="${obj.valto}"></p>
                                    <?php else: ?>
                                    <p class="card-text text-left mb-2"><i class="fa fa-tachometer"></i> ${obj.valto}</p>
                                    <?php endif?>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <?php if(isset($_SESSION['rang']) && $_SESSION['rang'] == "admin") : ?>
                                    <p class="card-text text-left mb-2"><i class="fa fa-calendar"></i> <input type="number" class="text-center" id="evjarat" value="${obj.evjarat}"></p>
                                    <?php else: ?>
                                    <p class="card-text text-left mb-2"><i class="fa fa-calendar"></i> ${obj.evjarat}</p>
                                    <?php endif?>
                                </div>
                                <div class="col-md-6">
                                    <?php if(isset($_SESSION['rang']) && $_SESSION['rang'] == "admin") : ?>
                                    <p class="card-text text-left mb-2"><i class="fa fa-users"></i> <input type="number" class="text-center" id="ulesekszama" value="${obj.ulesekszama}"></p>
                                    <?php else: ?>
                                    <p class="card-text text-left mb-2"><i class="fa fa-users"></i> ${obj.ulesekszama}</p>
                                    <?php endif?>
                                </div>
                            </div>
                            <?php if(isset($_SESSION['rang']) && $_SESSION['rang'] == "felhasznalo") : ?> 
                            <div class="row">
                                <div class="col-md-6 text-left">
                                    <label for="mettol">Mettől:</label>
                                    <input type="date" id="${obj.id}" name="mettol"  onchange="ellenorzesMet(this)">
                                </div>
                                <div class="col-md-6 text-left">
                                    <label for="meddig">Meddig:</label>
                                    <input type="date" id="meddig" name="meddig" onchange="ellenorzesMed(this)">
                                </div>
                            </div>
                            
                            <div class="row mt-2">
                                <div class="col-md-12">
                                    <label for="mettol">Megjegyzés a kölcsönzéshez:</label>
                                    <textarea rows="4" cols="40" id="${obj.id}meg" placeholder="Megjegyzés a kölcsönzéshez!\nNem kötelező!"></textarea>
                                </div>
                            </div>
                            <?php endif?>
                            <div class="row mt-2">
                                <div class="col-md-12">
                                    <?php if(isset($_SESSION['rang']) && $_SESSION['rang'] == "admin") : ?>
                                    <p class="card-text text-center mb-2"><input type="number" class="text-center" id="ar" value="${obj.ar}">Ft /nap</p>
                                    <?php else: ?>
                                    <p class="card-text text-center mb-2">${obj.ar}Ft /nap</p>
                                    <?php endif?>
                                </div>
                            </div>
                            <?php if(isset($_SESSION['rang']) && $_SESSION['rang'] == "admin") : ?>
                                <a class="btn btn-info btn-block" id="${obj.id}" onclick="modositas(this)">Módosítás</a>
                            <?php elseif(isset($_SESSION['rang']) && $_SESSION['rang'] == "felhasznalo") : ?>
                                <a class="btn btn-dark btn-block" name="${obj.tipus}" id="${obj.id}" onclick="kolcsonzes(this)">Kölcsönzés</a>
                            <?php elseif(!isset($_SESSION['rang'])) : ?>
                                <p class="text-danger">A kölcsönzéshez jelentkezz be a fiókodba!</p>
                            <?php endif?>

                                
                            
                        </div>
                    </div>
                </div>
                
                `
                
        }

        document.getElementById('sor').innerHTML=kocsik
    }

    function kereses(obj){

    fetch('../server/readAutok.php')
    .then(response=>response.json())
    .then(data=>keres(data))

        function keres(e){
            let i;
            let ertek = obj.value.toUpperCase();
            let kartya;
            let elrejtett = 0;
            for(i=0; i<e.length; i++){
                document.getElementById('sor').value = "";
                if(e[i].tipus.toUpperCase().indexOf(ertek) > -1){
                    kartya = document.getElementById(i+1).style.display = "";
                }else if(document.getElementById('sor').value != "Nincs ilyen találat!"){
                    kartya = document.getElementById(i+1).style.display = "none";
                    elrejtett++;
                    if(elrejtett == e.length) {document.getElementById('sor').innerHTML = "Nincs ilyen találat!"; document.getElementById('sor').value = "Nincs ilyen találat!";}
                }
            }
        }
    }

    function modositas(obj){
        let mod_id = obj.id;
        let mod_tipus = document.getElementById('cim').value;
        let mod_uzemanyag = document.getElementById('uzemanyag').value;
        let mod_valto = document.getElementById('valto').value;
        let mod_evjarat = document.getElementById('evjarat').value;
        let mod_ulesekszama = document.getElementById('ulesekszama').value;
        let mod_ar = document.getElementById('ar').value;

        fetch(`../server/updateAutok.php?id=${mod_id}&tipus=${mod_tipus}&uzemanyag=${mod_uzemanyag}&valto=${mod_valto}&evjarat=${mod_evjarat}&ulesekszama=${mod_ulesekszama}&ar=${mod_ar}`)
            .then(response=>response.text())
            .then(data=>alert(data))

    }

    function torles(obj){
        var biztos = confirm("Biztos ki szeretnéd törölni ezt az adatot? ("+obj.id+". elem)");
        if (biztos) {
            fetch(`../server/torles.php?id=${obj.id}`)
            .then(response=>response.text())
            .then(data=>vizsgalTorles(data))
        
            function vizsgalTorles(adat){
                if(adat == "Sikeres törlés!"){
                    document.location.reload()
                }else{
                 console.log(adat)
                }
            }
        }
        
    }

    let tipus = "";
    function ellenorzesC(obj){
        if(obj.value.length == 0){
            alert("Kérlek töltsd ki a cím mezőt!");
            
        }
        else{
            tipus = obj.value;
        }
    }

    let uzemanyag = "";
    function ellenorzesUz(obj){
        if(obj.value.length == 0){
            alert("Kérlek töltsd ki az üzemanyag mezőt!");
            
        }
        else{
            uzemanyag = obj.value;
        }
    }

    let valto = "";
    function ellenorzesV(obj){
        if(obj.value.length == 0){
            alert("Kérlek töltsd ki a váltó mezőt!");
            
        }
        else{
            valto = obj.value;
        }
    }

    let evjarat = "";
    function ellenorzesE(obj){
        if(obj.value.length == 0){
            alert("Kérlek töltsd ki az évjárat mezőt!");
            
        }
        else{
            evjarat = obj.value;
        }
    }

    let ulesekszama = "";
    function ellenorzesUl(obj){
        if(obj.value.length == 0){
            alert("Kérlek töltsd ki az ülések száma mezőt!");
            
        }
        else{
            ulesekszama = obj.value;
        }
    }

    let ar = "";
    function ellenorzesA(obj){
        if(obj.value.length == 0){
            alert("Kérlek töltsd ki az ár mezőt!");
            
        }
        else{
            ar = obj.value;
        }
    }

    var ma = new Date();
    let regisztracio = (ma.getFullYear())+"-"+('0' + (ma.getMonth()+1).toString()).slice(-2)+"-"+('0' + ma.getDate().toString()).slice(-2);

    let mettol = "";
    function ellenorzesMet(obj){
        var met = new Date(obj.value);
        let mett = met.getFullYear()+"-"+('0' + (met.getMonth()+1).toString()).slice(-2)+"-"+('0' + met.getDate().toString()).slice(-2);
        autokid = obj.id;
        fetch(`../server/selectSzabad.php?autokid=${autokid}&mettol=${mett}`)
            .then(response=>response.text())
            .then(data=>szabad(data))

        function szabad(data){
            if(mett >= regisztracio){
                if(data==""){
                    mettol = mett;
                }else{
                    alert(data);
                }
            }else alert("Ebben az időpontban nem foglalhatsz!");
        }
        
    }

    let meddig = "";
    function ellenorzesMed(obj){

        var med = new Date(obj.value);
        let medd = med.getFullYear()+"-"+('0' + (med.getMonth()+1).toString()).slice(-2)+"-"+('0' + med.getDate().toString()).slice(-2);
        if(mettol!=""){
            if(medd >= regisztracio & medd >= mettol){
                meddig = medd;
            }else alert("Ebben az időpontban nem foglalhatsz!");
        }else alert("Először a kezdő dátumot add meg!")
        
    }

    let megjegyzes = "";
    let kep="";

    function eredeti(mezo){
        mezo.style.color="black";
    }

    function getFileData(){
        var files = document.getElementById("file").files;       
        if(files.length > 0 ){
            var formData = new FormData();
            formData.append("file", files[0]);
            var xhttp = new XMLHttpRequest();

            // Set POST method and ajax file path
            xhttp.open("POST", "../server/upload.php", true);

            // call on request changes state
            xhttp.onreadystatechange = function() {
            if (this.readyState == 4 && this.status == 200) {
                var response = this.responseText;
                if(response != ""){
                    alert("Kép sikeresen feltöltve!");
                    document.getElementById("file").style.color="green";
                    kep = response;
                }else{
                    alert("Sikertelen feltöltés!");
                    document.getElementById("file").style.color="red";
                }
            }
        };

        // Send request with data
        xhttp.send(formData);

        }else{
        alert("Kérlek válassz ki egy fájlt!");
        }
    }

    function ellenorzes(){
        if(tipus == "" || uzemanyag == "" || valto == "" || evjarat == "" || ulesekszama == "" || ar == "" || kep == ""){
            alert("Kérlek tölts ki minden adatot!")
            return false;
        }else{
			fetch(`../server/insertAutok.php?tipus=${tipus}&valto=${valto}&uzemanyag=${uzemanyag}&evjarat=${evjarat}&ulesekszama=${ulesekszama}&ar=${ar}&kep=${kep}&regisztracio=${regisztracio}`)
			.then(response=>response.text())
			.then(data=>console.log(data))

            document.location.reload();

			return true;

        }
    }

    function kolcsonzes(obj){
        
        if(document.getElementById(obj.id+"meg").value == ""){
            megjegyzes = "-";
        }else{
            megjegyzes = document.getElementById(obj.id+"meg").value;
        }
        autokid = obj.id;
        autoknev = obj.name;
        if(mettol == "" || meddig == ""){
            alert("Kérlek érvényes dátumokat adj meg!");
        }else{
            let kerdes = "Biztos leszeretnéd foglalni ezt az autót ("+autoknev+"),\nEbben az időpontban ("+mettol+")-("+meddig+")?";
            if(confirm(kerdes) == true){
                fetch(`../server/insertFoglalas.php?autokid=${autokid}&mettol=${mettol}&meddig=${meddig}&megjegyzes=${megjegyzes}`)
                .then(response=>response.text())
                .then(data=>alert(data))
            }
           
        }
    }

</script>

