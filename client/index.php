<?php session_start();?>
<!doctype html>
<html lang="hu">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.8.1/css/all.css"
        integrity="sha384-50oBUHEmvpQ+1lW4y57PTFmhCaXp0ML5d60M1M7uH2+nqUivzIebhndOJK28anvf" crossorigin="anonymous">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/css/bootstrap.min.css"
        integrity="sha384-B0vP5xmATw1+K9KRQjQERJvTumQW0nPEzvF6L/Z6nronJ3oUOFUFpCjEUQouq2+l" crossorigin="anonymous">
    <link rel="icon" href="kepek/Icon.png" type="image/icon type">

    <title>Kereki Mustangok</title>
    <style>
    html {
        scroll-behavior: smooth;
    }

    .tartalom {
        margin-top: 66px;
    }

    .nav-link {
        color: blue;
        -webkit-text-stroke: 0.6px lightblue;
    }

    .lenyilo {
        position: relative;
        display: inline-block;
        z-index: 1;
        padding: 0;
        margin: 0;
        outline: 0;
        text-align: right;
        color: blue;
        -webkit-text-stroke: 0.6px lightblue;
    }

    .lenyilo:before {
        content: "<?=$_SESSION['felhasznalonev']?>";
        cursor: pointer;
    }

    .lenyilo:focus {
        pointer-events: none;
    }

    .lenyilo:focus .lenyiloelem {
        opacity: 1;
        visibility: visible;
    }

    .lenyiloelem {
        background-color: #364656;
        margin: 3px 0 0 0;
        padding: 10px;
        pointer-events: auto;
        position: absolute;
        z-index: 1;
        opacity: 0;
        visibility: hidden;
        transition: visibility 1s;
    }

    .lenyiloelem a {
        color: white;
        text-decoration: none;
        width: 100px;
    }

    footer {
        position: relative;
        font-size: 20px;
        background-color: rgb(33, 37, 46);
        min-height: 200px;
        width: 100%;
        bottom: 0;
    }

    hr {
        border: 1px solid white;
    }

    iframe {
        width: 100%;
        height: 200px;
    }

    footer a {
        text-decoration: none;
        color: white;
    }

    footer a:hover {
        text-decoration: none;
    }
    </style>

</head>

<body>
    <nav class="navbar navbar-expand-md fixed-top navbar-dark bg-dark" role="navigation">
        <span class="navbar-brand"><img src="kepek/Icon.png" alt="Logo" title="Logo"></span>
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
        </button>
        <div class="navbar-collapse collapse" id="navbarNav">
            <ul class="navbar-nav mr-auto">
                <li class="nav-item"><a class="nav-link" href="index.php">Főoldal</a></li>
                <li class="nav-item"><a class="nav-link" href="index.php?oldal=autok.php">Autók</a></li>
                <li class="nav-item"><a class="nav-link" href="index.php?oldal=elerhetoseg.php">Elérhetőségek</a></li>
            </ul>
            <ul class="navbar-nav">
                <?php
                    if(isset($_SESSION['felhasznalonev'])) : ?>
                <div style="width:100px;" tabindex="0" class="lenyilo">
                    <div class="lenyiloelem">
                        <a class="nav-item" href="index.php?oldal=profil.php">Profil</a>
                        <a class="nav-item" href="../server/kilepes.php">Kijelentkezés</a>
                    </div>
                </div>
                <?php else: ?>
                <li class="nav-item"><a class="nav-link" href="index.php?oldal=bejelentkezes.php">Bejelentkezés</a></li>
                <?php endif?>
            </ul>
        </div>
    </nav>

    <div class="tartalom">
        <?php
          if (isset($_GET["oldal"])) {
            $oldal = $_GET["oldal"];
            include($oldal);
          }else include("fooldal.php");
        ?>

    </div>

    <script>
    for (let obj of document.links) {
        if (obj.href == document.URL) {
            obj.style.borderTop = "1px solid white";
            obj.style.borderBottom = "1px solid white";
            obj.style.color = "white";
        }
    }
    
    fetch('../server/deleteFelhasznalok.php');

    </script>


    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"
        integrity="sha384-DfXdz2htPH0lsSSs5nCTpuj/zy4C+OGpamoFVy38MVBnE+IbbVYUew+OrCXaRkfj" crossorigin="anonymous">
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-Piv4xVNRyMGpqkS2by6br4gNJ7DXjqk09RmUpJ8jgGtD7zP9yug3goQfGII0yAns" crossorigin="anonymous">
    </script>

</body>

</html>