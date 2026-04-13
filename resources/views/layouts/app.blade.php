<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>@yield('title')</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            min-height: 100vh;
            background: linear-gradient(135deg, #e0f7fa, #f8fafc);
        }

        /* NAVBAR */
        .navbar-modern {
            background: rgba(6, 182, 212, 0.9);
            backdrop-filter: blur(10px);
            padding: 12px 0;
            box-shadow: 0 6px 20px rgba(0,0,0,0.1);
        }

        /* BRAND */
        .navbar-brand {
            font-weight: 600;
            font-size: 18px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        /* NAV BUTTON */
        .nav-btn {
            color: white;
            text-decoration: none;
            padding: 8px 16px;
            border-radius: 12px;
            font-size: 14px;
            margin-left: 6px;
            transition: all 0.25s ease;
            border: 1px solid rgba(255,255,255,0.2);
            background: rgba(255,255,255,0.08);
        }

        .nav-btn:hover {
            background: white;
            color: #06b6d4;
            transform: translateY(-2px);
        }

        .nav-active {
            background: white;
            color: #06b6d4;
            font-weight: 500;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        }

        /* PAGE AREA */
        .page-container {
            margin-top: 50px;
        }

        /* CARD */
        .content-card {
            background: white;
            border-radius: 20px;
            padding: 35px;
            box-shadow: 0 15px 40px rgba(0,0,0,0.08);
            transition: transform 0.2s ease;
        }

        .content-card:hover {
            transform: translateY(-3px);
        }

        /* TITLE */
        .page-title {
            font-size: 24px;
            font-weight: 600;
            margin-bottom: 20px;
            color: #06b6d4;
        }

        /* FOOTER */
        .footer {
            margin-top: 40px;
            text-align: center;
            font-size: 13px;
            color: #888;
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg navbar-dark navbar-modern">
        <div class="container">

            <a class="navbar-brand" href="/">
                <i class="bi bi-car-front-fill"></i>
                DKP3 Kota Tasikmalaya
            </a>

            <div>
                <a href="/"
                   class="nav-btn {{ request()->is('/') ? 'nav-active' : '' }}">
                    <i class="bi bi-speedometer2"></i>
                    Dashboard
                </a>

                <a href="/peminjaman"
                   class="nav-btn {{ request()->is('peminjaman') ? 'nav-active' : '' }}">
                    <i class="bi bi-pencil-square"></i>
                    Ajukan Pinjaman
                </a>

                <a href="/riwayat"
                   class="nav-btn {{ request()->is('riwayat') ? 'nav-active' : '' }}">
                    <i class="bi bi-clock-history"></i>
                    Riwayat Pinjaman
                </a>
            </div>

        </div>
    </nav>

    <!-- CONTENT -->
    <div class="container page-container">

        <div class="content-card">
            @yield('content')
        </div>

        <div class="footer">
            Sistem Peminjaman Kendaraan Dinas Ketahanan Pangan, Pertanian dan Perikanan Kota Tasikmalaya
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>