<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Display Antrian BPR Gresik</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #06172d;
            color: white;
            font-family: 'Segoe UI', sans-serif;
        }
        h1, h2 {
            text-align: center;
        }
        .box {
            background: #0d2039;
            padding: 40px;
            border-radius: 20px;
            text-align: center;
            box-shadow: 0 0 20px rgba(0,255,255,0.1);
        }
        .number {
            font-size: 150px;
            font-weight: 900;
            color: #29e7ff;
            text-shadow: 0 0 20px #29e7ff;
        }
        #runningText {
            background: #0a1a30;
            padding: 15px;
            font-size: 22px;
            color: #fff;
            white-space: nowrap;
            overflow: hidden;
        }
        #runningText span {
            display: inline-block;
            padding-left: 100%;
            animation: scroll 18s linear infinite;
        }
        @keyframes scroll {
            0% { transform: translate(0, 0); }
            100% { transform: translate(-100%, 0); }
        }
    </style>
</head>
<body>

    <h1 class="mt-4">📺 Display Antrian <b>BPR Gresik</b></h1>

    <div class="container mt-5">

        <div class="row text-center">

            <!-- CS -->
            <div class="col-md-6 mb-4">
                <div class="box">
                    <h2>Customer Service</h2>
                    <div id="csNumber" class="number">-</div>
                </div>
            </div>

            <!-- Teller -->
            <div class="col-md-6 mb-4">
                <div class="box">
                    <h2>Teller</h2>
                    <div id="tellerNumber" class="number">-</div>
                </div>
            </div>

        </div>

    </div>

    <!-- Running Text -->
    <div id="runningText">
        <span>
            Selamat datang di BPR Gresik — Layanan Cepat • Aman • Terpercaya • Pembiayaan • Deposito • Tabungan • Promo Menarik Setiap Bulan! &nbsp;&nbsp;&nbsp;
        </span>
    </div>


    <!-- AJAX AUTO REFRESH -->
    <script>
        function loadDisplay() {
            fetch('/display-data')
                .then(res => res.json())
                .then(data => {
                    document.getElementById("csNumber").innerHTML = data.cs ?? '-';
                    document.getElementById("tellerNumber").innerHTML = data.teller ?? '-';
                });
        }

        // refresh tiap 2 detik
        setInterval(loadDisplay, 2000);
        loadDisplay();
    </script>

</body>
</html>
