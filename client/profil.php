<style>
    table{
        max-width: 1200px;
        margin: auto;
    }
    body{
        background-image: url(kepek/hattersav.jpg);
        height: 500px;
        width: 100%;
        background-attachment: fixed;
        background-position: center;
        background-repeat: no-repeat;
        background-size: cover;
    }
    .halvany{
        background-color: white;
        opacity: 90%;
    }
    h1, h4{
        max-width: 800px;
        margin: auto;
    }
</style>
<h1 class="text-center pb-5 halvany">Üdvözöllek <span class="text-info"><?=$_SESSION['felhasznalonev']?></span> a profilodon!</h1>

<?php if($_SESSION['rang'] == "admin") : ?>

<h4 class="text-center halvany">Feldolgozandó kölcsönzések:</h4>
<table class="table table-striped text-center border halvany">
    <thead class="bg-dark text-white">
    
        <th>Felhasználó</th>
        <th>Autó</th>
        <th>Mettől</th>
        <th>Meddig</th>
        <th>Megjegyzés</th>
        <th>Feldolgozás</th>

    </thead>
    <tbody id="tableFoglalas"></tbody>
</table>

<?php elseif($_SESSION['rang'] == "felhasznalo") : ?>  
<h4 class="text-center halvany">Kölcsönzéseid:</h4>
<table class="table table-striped text-center border halvany">
    <thead class="bg-dark text-white">
        
        <th>Autó</th>
        <th>Mettől</th>
        <th>Meddig</th>
        <th>Megjegyzés</th>
        <th>Állapot</th>
        <th>Törlés</th>

    </thead>
    <tbody id="tableFoglalas"></tbody>
</table>
<?php endif?>

<script>

    fetch('../server/selectFoglalas.php?nev="<?=$_SESSION['felhasznalonev']?>"')
    .then(response=>response.json())
    .then(data=>kilistaz(data))

        function kilistaz(data){
            let allapot = "";
            
            let str = '';
            for(let obj of data){
                if(obj.allapot == 1) allapot = "Kölcsönzés elfogadva!";
                else if(obj.allapot == -1) allapot = "Kölcsönzés elutasítva!"
                else allapot = "Feldolgozás alatt!";

                <?php if($_SESSION['rang'] == "admin") : ?>

                str+=`<tr><td class="border">${obj.felhasznalonev}</td><td class="border">${obj.auto}</td><td class="border">${obj.mettol}</td><td class="border">${obj.meddig}</td><td class="border">${obj.megjegyzes}</td><td class="border"><i class="fa fa-remove btn btn-block btn-danger" aria-hidden="true" id="${obj.fog_id}" onclick="elutasit(this);"></i><i class="fa fa-check btn btn-block btn-success" aria-hidden="true" id="${obj.fog_id}" onclick="elfogad(this);"></i></td></tr>`;
                
                <?php elseif($_SESSION['rang'] == "felhasznalo") : ?> 

                if(obj.allapot == 0) str+=`<tr><td class="border">${obj.auto}</td><td class="border">${obj.mettol}</td><td class="border">${obj.meddig}</td><td class="border">${obj.megjegyzes}</td><td class="border">${allapot}</td><td class="border"><i class="fa fa-remove btn btn-block btn-danger" aria-hidden="true" id="${obj.fog_id}" onclick="torles(this);" value="X"></i></td></tr>`;
                else str+=`<tr><td class="border">${obj.auto}</td><td class="border">${obj.mettol}</td><td class="border">${obj.meddig}</td><td class="border">${obj.megjegyzes}</td><td class="border">${allapot}</td><td class="border"><i class="fa fa-remove btn btn-block btn-danger disabled" aria-hidden="true" id="${obj.fog_id}" value="X"></i></td></tr>`;

                <?php endif?>
            }
            document.getElementById("tableFoglalas").innerHTML = str;
            
            if(str == ''){
                document.getElementById("tableFoglalas").innerHTML = `<tr><td class="border">-</td><td class="border">-</td><td class="border">-</td><td class="border">-</td><td class="border">-</td></tr>`;
            }
        }
    function elutasit(obj){
        fetch(`../server/updateAllapot.php?id=${obj.id}&allapot=-1`)
        .then(response=>response.text())
        .then(data=>alert(data))

        document.location.reload();
    }

    function elfogad(obj){
        fetch(`../server/updateAllapot.php?id=${obj.id}&allapot=1`)
        .then(response=>response.text())
        .then(data=>alert(data))

        document.location.reload();
    }

    function torles(obj){
        fetch(`../server/deleteFoglalas.php?id=${obj.id}`)
        .then(response=>response.text())
        .then(data=>alert(data))

        document.location.reload();
    }

    
</script>