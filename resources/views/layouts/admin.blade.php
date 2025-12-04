<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Admin BPR Gresik</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #e8ecf1 100%);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            min-height: 100vh;
        }

        .sidebar {
            width: 260px;
            height: 100vh;
            background: linear-gradient(180deg, #1e3a8a 0%, #1e40af 100%);
            color: #fff;
            position: fixed;
            left: 0;
            top: 0;
            padding: 0;
            box-shadow: 4px 0 20px rgba(0, 0, 0, 0.1);
            overflow-y: auto;
        }

        .sidebar-header {
            background: rgba(255, 255, 255, 0.1);
            padding: 28px 25px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
        }

        .sidebar-header h3 {
            font-size: 22px;
            font-weight: 700;
            margin: 0;
            color: #fef08a;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
            letter-spacing: 0.5px;
        }

        .sidebar-header p {
            font-size: 13px;
            margin: 5px 0 0 0;
            color: rgba(255, 255, 255, 0.8);
            font-weight: 300;
        }

        .sidebar-menu {
            padding: 20px 0;
        }

        .sidebar a {
            color: #fff;
            display: flex;
            align-items: center;
            text-decoration: none;
            padding: 14px 25px;
            font-size: 15px;
            font-weight: 500;
            transition: all 0.3s ease;
            border-left: 4px solid transparent;
            margin: 4px 0;
        }

        .sidebar a:hover {
            background: rgba(254, 240, 138, 0.15);
            border-left-color: #fef08a;
            padding-left: 30px;
        }

        .sidebar a.active {
            background: rgba(254, 240, 138, 0.2);
            border-left-color: #fef08a;
            color: #fef08a;
        }

        .sidebar a i {
            width: 24px;
            font-size: 18px;
            margin-right: 15px;
            text-align: center;
        }

        .content {
            margin-left: 260px;
            padding: 35px 40px;
            min-height: 100vh;
        }

        .content-header {
            background: white;
            padding: 25px 30px;
            border-radius: 12px;
            box-shadow: 0 2px 12px rgba(0, 0, 0, 0.06);
            margin-bottom: 30px;
            border-left: 4px solid #3b82f6;
        }

        .content-header h1 {
            font-size: 26px;
            font-weight: 700;
            color: #1e3a8a;
            margin: 0;
        }

        .content-body {
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 2px 12px rgba(0, 0, 0, 0.06);
        }

        /* Scrollbar styling */
        .sidebar::-webkit-scrollbar {
            width: 6px;
        }

        .sidebar::-webkit-scrollbar-track {
            background: rgba(255, 255, 255, 0.05);
        }

        .sidebar::-webkit-scrollbar-thumb {
            background: rgba(254, 240, 138, 0.3);
            border-radius: 3px;
        }

        .sidebar::-webkit-scrollbar-thumb:hover {
            background: rgba(254, 240, 138, 0.5);
        }

        /* Responsive */
        @media (max-width: 768px) {
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
            }
            
            .content {
                margin-left: 0;
                padding: 20px;
            }
        }
    </style>
</head>

<body>

    <div class="sidebar">
        <div class="sidebar-header">
            <h3>BPR GRESIK</h3>
            <p>Panel Administrator</p>
        </div>

        <div class="sidebar-menu">
            <a href="/admin/dashboard" class="{{ request()->is('admin/dashboard') ? 'active' : '' }}">
                <i class="fas fa-home"></i>
                <span>Dashboard</span>
            </a>
            <a href="/admin/cs" class="{{ request()->is('admin/cs') ? 'active' : '' }}">
                <i class="fas fa-headset"></i>
                <span>Customer Service</span>
            </a>
            <a href="/admin/teller" class="{{ request()->is('admin/teller') ? 'active' : '' }}">
                <i class="fas fa-cash-register"></i>
                <span>Teller</span>
            </a>
            <a href="/admin/logout">
                <i class="fas fa-sign-out-alt"></i>
                <span>Logout</span>
            </a>
        </div>
    </div>

    <div class="content">
        @yield('content')
    </div>

    <!-- AUDIO ADA DI SINI (YANG BENAR) -->
    <audio id="tingSound" src="/sound/ting.mp3"></audio>

    <script>
        function playTing() {
            var audio = document.getElementById("tingSound");
            audio.volume = 1.0;  
            audio.play();
        }
    </script>

</body>
</html>