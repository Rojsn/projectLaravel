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
    <title>Region</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
    <link rel="stylesheet" type="text/css" href="{{ asset('css/style.css') }}">
    <script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    

    <style>
        body {
            background-color: #f0f0f0;
        }

        .chart-container {
            display: flex;
            justify-content: center;
            height: 50vh;
        }

        .slo_text{
            padding: 7% 10%;
            text-align: center;
        }

        .container h3{
            font-size: 22px;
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

        h1{
            font-family: 'Archivo Black', sans-serif;
        }

    </style>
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
                        <a class="nav-link" href="home">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="Zemljevidi">Map</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="Igrifikacija">Game</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="Contact">Contact</a>
                    </li>
                </ul>
                <a href="#" class="btn btn-outline-light action_btn">Login</a>
            </div>
        </div>
    </nav>

    <div class="info_container">
        <div class="slo_text">
            <div>
                <h1>{{ $region->name }}</h1>
                <p>{{ $region->info }}</p>
                <p>Total points: {{$region->points}}</p>
            </div>
        </div>

        <canvas id="myChart" style="width: 60%; height: 60%; margin: auto;"></canvas>

        @php
            $totalSchools = count($schoolData);
            $columns = 2;
            $rows = ceil($totalSchools / $columns);
            $index = 0;
        @endphp
        
        <div class="container mt-4 mb-4">
            <div class="rounded bg-light p-3 border d-flex">
                <div class="col-md-3 border-end">
                    <svg id="existingSVG" baseprofile="full" height="100%" stroke="#333333" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" version="1.2" viewbox="310 300 150 150" width="100%">
                    </svg>
                </div>
                
                <div class="col-md-9 ps-3">
                    <div class="row row-cols-1 row-cols-md-2 g-4">
                        @for ($i = 0; $i < $rows; $i++)
                            @for ($j = 0; $j < $columns; $j++)
                                @if($index < $totalSchools)
                                    <div class="col mb-2">
                                        <div class="rounded bg-light p-3 border" style="width: 100%;">
                                            <h3>{{ $schoolData[$index]->name }}</h3>
                                            <p>{{ $schoolData[$index]->address }}</p>
                                            <p>{{ $schoolData[$index]->points }}</p>
                                        </div>
                                    </div>
                                    @php
                                        $index++;
                                    @endphp
                                @endif
                            @endfor
                        @endfor
                    </div>
                </div>
            </div>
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
    

    <script src="/assets/jquery.js"></script>
        <script type="text/javascript">

    /*CHART JS*/
        var agricultureTotal = 0;
        var domesticTotal = 0;
        var industrialTotal = 0;

        @foreach ($chartData as $usage)
            agricultureTotal += {{ $usage['agriculture_usage'] }};
            domesticTotal += {{ $usage['domestic_usage'] }};
            industrialTotal += {{ $usage['industrial_usage'] }};
        @endforeach

        var chartData = {
            labels: ['Agriculture Usage', 'Domestic Usage', 'Industrial Usage'],
            datasets: [{
                data: [agricultureTotal, domesticTotal, industrialTotal],
                backgroundColor: [
                    '#51AFF7',
                    '#FF7F50',
                    '#216652'
                ],
                borderColor: 'rgba(255, 255, 255, 0)',
                borderWidth: 0 
            }]
        };

        var options = {
            responsive: true,
            title: {
                display: true,
                text: 'Water Consumption by Usage'
            },
            layout: {
                padding: 10
            }
        };

        var ctx = document.getElementById('myChart').getContext('2d');
        var myPieChart = new Chart(ctx, {
            type: 'polarArea',
            data: chartData,
            options: options
        });


    const params = new URLSearchParams(window.location.search);
        const regionName = params.get("region");
        const pathData = params.get("path");

        const svgElement = document.createElementNS("http://www.w3.org/2000/svg", "svg");
        const pathElement = document.createElementNS("http://www.w3.org/2000/svg", "path");

        pathElement.setAttribute("d", decodeURIComponent(pathData));
        svgElement.appendChild(pathElement);

        svgElement.setAttribute("baseprofile", "full");
        svgElement.setAttribute("height", "661");
        svgElement.setAttribute("stroke", "#333333");
        svgElement.setAttribute("stroke-linecap", "round");
        svgElement.setAttribute("stroke-linejoin", "round");
        svgElement.setAttribute("stroke-width", "2");
        svgElement.setAttribute("version", "1.2");
        svgElement.setAttribute("viewBox", "0 0 1000 661");
        svgElement.setAttribute("width", "1000");
        svgElement.setAttribute("fill", "#216652");
        svgElement.setAttribute("xmlns", "http://www.w3.org/2000/svg");

        const existingSVG = document.getElementById("existingSVG"); 

        existingSVG.innerHTML = '';
        existingSVG.appendChild(svgElement);
    </script>
</body>
</html>

