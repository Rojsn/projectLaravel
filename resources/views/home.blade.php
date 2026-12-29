<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" integrity="sha512-z3gLpd7yknf1YoNbCzqRKc4qyor8gaKU1qmn+CShxbuBusANI9QpRohGBreCFkKxLhei6S9CQXFEbbKuqLg0DA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    
    <link rel="stylesheet"
    href="https://unpkg.com/boxicons@latest/css/boxicons.min.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Archivo+Black&family=Poppins:wght@100;200;300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    <link href="/bootstrap-5.3.2-dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="/bootstrap-5.3.2-dist/js/bootstrap.bundle.min.js"></script> 

    <title>Floating Navigation Bar</title>
    <link rel="stylesheet" type="text/css" href="{{ asset('css/style.css') }}">
    
    

</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark navbar-custom">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">MySITE</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse justify-content-center" id="navbarNav">
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link" href="/home">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/home#maps">Map</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/home#game">Game</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/home#contact">Contact</a>
                    </li>
                </ul>
                <a href="#" class="btn btn-outline-light action_btn">Login</a>
            </div>
        </div>
    </nav>
    {{-- HEADER 
        <div class="navbar">
            <div class="logo"><a href="#">MySITE</a></div>
            <ul class="links">
                <li><a href="/home">Home</a></li>
                <li><a href="/home#maps">Map</a></li>
                <li><a href="/home#game">Game</a></li>
                <li><a href="/home#contact">Contact</a></li>
            </ul>
            <a href="#" class="action_btn">Login</a>  
            <div class="toggle_btn">
                <i class="fa-solid fa-bars"></i>
            </div> 
        </div>

        <div class="dropdown_menu">
            <li><a href="/home">Home</a></li>
            <li><a href="/home#maps">Zemljevidi</a></li>
            <li><a href="/home#game">Igrifikacija</a></li>
            <li><a href="/home#contact">Contact</a></li>
            <li><a href="#" class="action_btn">Login</a></li>
        </div>
    --}}
    {{-- HOME SECTION --}}
    <header>
        <div class="home-content">
            <div class="text">
                <h1>Raziskujte Porabo Vode v Evropi in Sloveniji</h1>
                <div class="combined-square">
                    <div class="text-content">
                        <h2>SLOVENIJA</h2>
                        <p>Poraba vode v Sloveniji v zadnjih nekaj letih se je zaradi inovativnih prizadevanj za varčevanje bistveno zmanjšala. Kliknite spodaj, da izveste več!</p>
                    </div>
                    <div class="text-content">
                        <h2>EVROPA</h2>
                        <p>Ali ste vedeli, da je povprečna poraba vode na prebivalca v Evropi skoraj dvakrat večja od svetovnega povprečja? Poglejte zanimiva dejstva o porabi vode tukaj!</p>
                    </div>
                </div>
            </div>
            <div>
            <a href="{{ route('map_slo') }}" class="map-button1">SLOVENIJA</a>
            <a id="scrollBtn" class="explore_btn"><img src="images/mapICON.png" alt="mapicon" id="map_icon"></a>
            <a href="{{ route('map_eu') }}" class="map-button2">EVROPA</a>
        </div>
        <div class="wave">
            <svg data-name="Layer 1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 120" preserveAspectRatio="none">
                <path d="M985.66,92.83C906.67,72,823.78,31,743.84,14.19c-82.26-17.34-168.06-16.33-250.45.39-57.84,11.73-114,31.07-172,41.86A600.21,600.21,0,0,1,0,27.35V120H1200V95.8C1132.19,118.92,1055.71,111.31,985.66,92.83Z" class="shape-fill"></path>
            </svg>
        </div>
    </div>
    </header>

    {{-- CONTAINER --}}

    <section class="container1">
        <div class="text">
            <h2>Voda je pomemben vir, ki jo ne cenimo dosti,<br> pomagaj ohranjati ta pomemben vir!</h2>
        </div>
    
        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-4 g-4">
            <div class="col mb-4">
                <div class="container-box">
                    <center>
                    <div id="first">
                        <img src="images/sea.svg">
                    </div>
                    <h4>Ne meči odpadkov v morje</h4>
                    <p>Vrzi jih v smeti</p>
                    </center>
                </div>
            </div>
    
            <div class="col mb-4">
                <div class="container-box">
                    <center>
                    <div class="container-img">
                        <img src="images/waterDrop.svg">
                    </div>
                    <h4>Varčuj z vodo v stanovanju</h4>
                    <p>Vrzi jih v smeti</p>
                    </center>
                </div>
            </div>
    
            <div class="col mb-4">
                <div class="container-box">
                    <center>
                    <div class="container-img">
                        <img src="images/ecology.svg">
                    </div>
                    <h4>Recikliraj!</h4>
                    <p>Vrzi jih v smeti</p>
                    </center>
                </div>
            </div>
    
            <div class="col mb-4">
                <div class="container-box">
                    <center>
                    <div class="container-img">
                        <img src="images/save.svg">
                    </div>
                    <h4>Ne osnažuj</h4>
                    <p>Vrzi jih v smeti</p>
                    </center>
                </div>
            </div>
            
        </div>
    </section>

    <div class="spacer1 layer1"></div>

    <section class="map-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <div class="character">
                        <img src="images/Cmap2.svg" alt="Character pointing to map" class="character-img">
                    </div>
                </div>
                <div class="col-md-6">
                    <div id="maps" class="summary">
                        <div class="slovenia-summary">
                            <p>Poraba vode v Sloveniji se je zaradi inovativnih prizadevanj za varčevanje bistveno zmanjšala. Kliknite spodaj, da izveste več!</p>
                            <a href="{{ route('map_slo') }}" class="btn btn-custom">Slovenija</a>
                        </div>
                        <div class="europe-summary">
                            <p>Povprečna poraba vode na prebivalca v Evropi je skoraj dvakrat večja od svetovnega povprečja. Poglejte zanimiva dejstva o porabi vode tukaj!</p>
                            <a href="{{ route('map_eu') }}" class="btn btn-custom">Evropa</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="spacer layer2"></div>

    <div id="game" class="container game-section">
        <div class="row align-items-center">
            <div class="col-md-6">
                <div class="content-left text-center">
                    <p>Postanite vodni junak! Kliknite in začnite zmanjševati porabo vode s to interaktivno igro.</p>
                    <a href="#" class="btn">Igraj zdaj</a>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="layer3">
                <img src="images/Cgame.svg" alt="game image" class="blob-image">
            </div>
        </div>
    </div>

    <section class="container3">

        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <h2 style="text-align: center; color: #216652; font-family: Archivo Black, sans-serif">Top 3 Šole</h2>
                        </div>
                        <div class="card-body">
                            <div class="list-group">
                                @foreach($topSchool as $school)
                                    <a href="#" class="list-group-item list-group-item-action">
                                        <h4 class="list-group-item-heading" style="color: #216652;">{{ $school->name }}</h4>
                                        <p class="list-group-item-text" style="color: #216652;">Points: {{ $school->points }}</p>
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
    </section>
    
 
    {{-- FOOTER --}}
    <section id="contact">

            <div class="main">
                <div class="list">
                    <h4>Quick Links</h4>
                    <ul>
                        <li><a href="#">O nas</a></li>
                        <li><a href="#">Pogoji uporabe</a></li>
                        <li><a href="#">Privacy policy</a></li>
                        <li><a href="#">Pomoc</a></li>
                    </ul>
                </div>

                <div class="list">
                    <h4>Support</h4>
                    <ul>
                        <li><a href="#">O nas</a></li>
                        <li><a href="#">Pogoji uporabe</a></li>
                        <li><a href="#">Privacy policy</a></li>
                        <li><a href="#">Pomoc</a></li>
                    </ul>
                </div>

                <div class="list">
                    <h4>Contact info</h4>
                    <ul>
                        <li><a href="#">Šuštarjeva 17a</a></li>
                        <li><a href="#">Slovenija, 1420 Trbovlje</a></li>
                        <li><a href="#">+386 03 56 87 887</a></li>
                        <li><a href="#">info@mydomain.com</a></li>
                    </ul>
                </div>

                <div class="list">
                    <div class="social">
                        <a href="#"><i class='bx bxs-graduation'></i></a>
                    </div>
                </div>
            </div>

        <div class="end-text">
            <p>Copyright 2023 All rights reserved | Made by Roj & Ziga</p>
        </div>
    </section>

    <script>

        const header = document.querySelector("header");

        window.addEventListener("scroll", function(){
            header.classList.toggle("sticky", window.scrollY > 0);
        });

        document.addEventListener("DOMContentLoaded", function () {
            const scrollButton = document.getElementById("scrollBtn");
            const mapSection = document.querySelector(".map-section");

            scrollButton.addEventListener("click", function () {
                mapSection.scrollIntoView({ behavior: "smooth" });
            });
        });

    </script>
@include("demo-note")
</body>
</html>


