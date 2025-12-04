<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Antrian Online - Bank Gresik</title>

    <!-- Bootstrap -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">

    <!-- Bootstrap ICONS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

    <style>
        /* HEADER */
        .navbar-custom {
            background: #ffffff;
            border-bottom: 1px solid #e3e3e3;
            padding: 12px 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 999;
        }

        .navbar-logo {
            font-weight: 700;
            font-size: 20px;
            color: #0d6efd;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .navbar-menu a {
            margin-left: 18px;
            font-size: 16px;
            text-decoration: none;
            font-weight: 500;
            color: #333;
        }

        .navbar-menu a:hover {
            color: #0d6efd;
        }

        /* WRAPPER */
        .content-wrapper {
            max-width: 1200px;
            margin: 30px auto;
            padding: 20px;
        }
    </style>
</head>

<body>

    <!-- HEADER -->
    <div class="navbar-custom">

        <!-- LOGO -->
        <div class="navbar-logo">
            <img src="/images/logo-bpr.png" 
                alt="Logo Bank Gresik" 
                style="height:32px; width:auto;">
            <span>Bank Gresik</span>
        </div>

        <!-- MENU -->
        <div class="navbar-menu">
            <a href="/"><i class="bi bi-house-door"></i> Beranda</a>
            <a href="/ambil-antrian"><i class="bi bi-people"></i> Ambil Antrian</a>
            <a href="/cek-status"><i class="bi bi-search"></i> Cek Status</a>
        </div>

    </div>

    <!-- KONTEN -->
    <div class="content-wrapper">
        @yield('content')
    </div>

</body>
</html>
