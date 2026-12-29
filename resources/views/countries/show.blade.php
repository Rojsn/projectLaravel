<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" integrity="sha512-z3gLpd7yknf1YoNbCzqRKc4qyor8gaKU1qmn+CShxbuBusANI9QpRohGBreCFkKxLhei6S9CQXFEbbKuqLg0DA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    
    <link rel="stylesheet"
    href="https://unpkg.com/boxicons@latest/css/boxicons.min.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Archivo+Black&family=Poppins:wght@100;200;300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <title>Country</title>
    <link href="/bootstrap-5.3.2-dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="/bootstrap-5.3.2-dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" type="text/css" href="{{ asset('css/style.css') }}">
    <script src="/assets/chart.umd.js"></script>
    

<style>
    body {
        background-color: #f0f0f0;
    }

    .chart-container {
        display: flex;
        justify-content: center;
        max-height: 1080px;
        overflow: auto;
    }

    #waterUsageChart {
        width: 80%;
        height: 80%;
        margin: auto;
    }


    .info_container{
            position: relative;
            margin: auto;
            background-color: #ebedec;
            width: calc(97%);
            top: 10%;
            max-width: 1920px;
            padding: 20px 25px;
            border-radius: 9px;
            box-shadow: 0px 2px 5px rgba(0, 0, 0, 0.3);
            height: fit-content ;
            margin-bottom: 5%;
        }
    
        .navbar {
            position: relative;
            top: 2.9%;
            left: 50%;
            transform: translateX(-50%);
            background-color: #216652;
            z-index: 3;
            width: calc(97%);
            max-width: 1920px;
            padding: 20px 25px;
            border-radius: 9px;
            box-shadow: 0px 2px 5px rgba(0, 0, 0, 0.3);
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
        }

        #contact {
            margin-top: 15%;
        }


        .slo_text{
            padding: 3% 5%;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: center;
            gap: 1.5rem 3rem;
            text-align: center;
        }

    .container h3{
        font-size: 22px;
    }

    h1{
        font-family: 'Archivo Black', sans-serif;
    }

</style>

</head>
<body>
    {{--HEADER--}}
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
    <div class="info_container">
        <div class="slo_text">
            <svg id="country-outline" role="img" aria-label="{{ $country->name }}"
                 width="180" height="150" fill="#216652" style="display:none">
                <path></path>
            </svg>
            <div>
                <h1>{{ $country->name }}</h1>
                <p>{{ $country->info }}</p>
            </div>
        </div>
    
        <script>
            (async () => {
                const outline = document.getElementById('country-outline');
                const response = await fetch("{{ asset('images/europeSVG.svg') }}");
                if (!response.ok) return;

                const map = new DOMParser().parseFromString(await response.text(), 'image/svg+xml');
                const country = Array.from(map.querySelectorAll('path[name]')).find(
                    path => path.getAttribute('name') === outline.getAttribute('aria-label')
                );
                if (!country) return;

                const shape = outline.querySelector('path');
                shape.setAttribute('d', country.getAttribute('d'));
                outline.style.display = 'block';
                const { x, y, width, height } = shape.getBBox();
                const pad = Math.max(width, height) * 0.04;
                outline.setAttribute('viewBox', `${x - pad} ${y - pad} ${width + 2 * pad} ${height + 2 * pad}`);
            })().catch(console.error);
        </script>

        <div class="chart-container">
            <canvas id="waterUsageChart"></canvas>
        </div>
    </div>

    <section id="contact">
        <div class="footer">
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
        </div>
    
        <div class="end-text">
            <p>Copyright 2023 All rights reserved | Made by Roj & Ziga</p>
        </div>
    </section>


    <script type="text/javascript">
        // Data for water usage
        var data = {
            labels: ['Agriculture', 'Domestic', 'Industrial'],
            datasets: [{
                data: [
                    {{ $country->agriculture_usage }},
                    {{ $country->domestic_usage }},
                    {{ $country->industrial_usage }}
                ],
                backgroundColor: [
                    '#51AFF7',
                    '#FF7F50',
                    '#216652']
            }]
        };

        // Chart configuration
        var options = {
            responsive: true,
            maintainAspectRatio: false,
            title: {
                display: true,
                text: 'Water Usage Distribution'
            },
            scale: {
                ticks: {
                    beginAtZero: true
                }
            }
        };

        // Create the polar area chart
        var ctx = document.getElementById('waterUsageChart').getContext('2d');
        new Chart(ctx, {
            type: 'polarArea',
            data: data,
            options: options
        });
    </script>


@include("demo-note")
</body>
</html>
