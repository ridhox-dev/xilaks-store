<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>XILAKS STORE - @yield('title')</title>
    <link rel="icon" type="image/png" href="{{ asset('images/iconx.png') }}">
    <link rel="shortcut icon" href="{{ asset('images/iconx.png') }}">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #1a1a1a;
            color: #ffffff;
            min-height: 100vh;
        }

        /* Background utama - abu-abu gelap */
        .dark-bg {
            background: #1a1a1a;
            position: relative;
            overflow: hidden;
            min-height: 100vh;
        }

        /* Efek redup - tidak terlalu terang */
        .dark-bg::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: 
                radial-gradient(circle at 20% 50%, rgba(255, 0, 0, 0.03) 0%, transparent 50%),
                radial-gradient(circle at 80% 50%, rgba(255, 0, 0, 0.03) 0%, transparent 50%);
            pointer-events: none;
            z-index: 0;
        }

        /* ========== NAVBAR ========== */
        .navbar-custom {
            background: rgba(18, 18, 18, 0.95);
            border-bottom: 2px solid rgba(255, 0, 0, 0.3);
            padding: 5px 0;
            backdrop-filter: blur(10px);
            position: relative;
            z-index: 1000;
        }

        .navbar-custom .nav-link {
            color: #cccccc !important;
            font-weight: 600;
            font-size: 1rem;
            padding: 10px 20px;
            margin: 0 3px;
            border-radius: 8px;
            transition: all 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            position: relative;
        }

        .navbar-custom .nav-link i {
            margin-right: 8px;
            color: #ff0000;
            font-size: 0.95rem;
        }

        .navbar-custom .nav-link:hover {
            background: rgba(255, 0, 0, 0.08);
            color: #ffffff !important;
            transform: translateY(-2px);
        }

        .navbar-custom .nav-link.active {
            background: rgba(255, 0, 0, 0.12);
            color: #ff3333 !important;
            border: 1px solid rgba(255, 0, 0, 0.2);
        }

        .brand-text {
            font-size: 1.6rem;
            font-weight: 800;
            color: #ffffff !important;
            text-transform: uppercase;
            letter-spacing: 2px;
            text-decoration: none;
        }

        .brand-text i {
            color: #ff0000;
            margin-right: 10px;
        }

        /* ========== HAMBURGER MENU - PUTIH TERANG ========== */
        .navbar-toggler {
            border: 1px solid rgba(255, 255, 255, 0) !important;
            padding: 8px 12px !important;
            border-radius: 8px !important;
            transition: all 0.3s ease;
        }

        .navbar-toggler:focus {
            box-shadow: 0 0 15px rgba(255, 255, 255, 0.08) !important;
            outline: none !important;
        }

        .navbar-toggler:hover {
            border-color: rgba(255, 255, 255, 0) !important;
            background: rgba(255, 255, 255, 0) !important;
        }

        /* 3 garis jadi PUTIH */
        .navbar-toggler-icon {
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 30 30'%3e%3cpath stroke='rgba(255,255,255,1)' stroke-linecap='round' stroke-miterlimit='10' stroke-width='2' d='M4 7h22M4 15h22M4 23h22'/%3e%3c/svg%3e") !important;
        }

        /* ========== DROPDOWN/MENU MOBILE ========== */
        .navbar-collapse {
            background: rgba(18, 18, 18, 0.95);
            padding: 15px 20px;
            border-radius: 12px;
            margin-top: 10px;
            border: 0px solid rgba(255, 0, 0, 0.08);
        }

        /* ========== MAIN CONTENT ========== */
        .main-content {
            position: relative;
            z-index: 1;
            min-height: calc(100vh - 80px);
            padding: 1px 0;
        }

        /* ========== CARD STYLE ========== */
        .card-custom {
            background: #2a2a2a;
            border: 1px solid rgba(255, 0, 0, 0.15);
            border-radius: 15px;
            padding: 25px;
            transition: all 0.3s ease;
        }

        .card-custom:hover {
            border-color: rgba(255, 0, 0, 0.4);
            box-shadow: 0 8px 30px rgba(255, 0, 0, 0.05);
            transform: translateY(-3px);
        }

        .card-custom .card-title {
            color: #ff0000;
            font-weight: 700;
            font-size: 1.2rem;
        }

        .card-custom .card-text {
            color: #bbbbbb;
            font-size: 0.95rem;
            line-height: 1.6;
        }

        /* ========== BUTTON STYLE ========== */
        .btn-primary-custom {
            background: linear-gradient(135deg, #ff0000, #cc0000);
            color: white;
            border: none;
            padding: 12px 30px;
            border-radius: 10px;
            font-weight: 700;
            font-size: 1rem;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 10px;
        }

        .btn-primary-custom:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(255, 0, 0, 0.25);
            color: white;
        }

        .btn-outline-custom {
            background: transparent;
            color: #cccccc;
            border: 1px solid #444444;
            padding: 10px 25px;
            border-radius: 10px;
            font-weight: 600;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-outline-custom:hover {
            border-color: #ff0000;
            color: #ff0000;
            background: rgba(255, 0, 0, 0.05);
        }

        /* ========== GLOW EFFECT (REDUCED) ========== */
        .glow-effect {
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
            border: 1px solid rgba(255, 0, 0, 0.1);
            transition: all 0.3s ease;
        }

        .glow-effect:hover {
            box-shadow: 0 8px 30px rgba(255, 0, 0, 0.08);
            border-color: rgba(255, 0, 0, 0.2);
        }

        /* ========== TEXT COLORS ========== */
        .text-red {
            color: #ff0000;
        }

        .text-grey {
            color: #bbbbbb;
        }

        .text-dark-grey {
            color: #888888;
        }

        /* ========== SCROLLBAR ========== */
        ::-webkit-scrollbar {
            width: 8px;
        }

        ::-webkit-scrollbar-track {
            background: #1a1a1a;
        }

        ::-webkit-scrollbar-thumb {
            background: #444444;
            border-radius: 4px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #ff0000;
        }

        /* ========== RESPONSIVE ========== */
        @media (max-width: 768px) {
            .navbar-custom {
                padding: 10px 0 !important;
            }

            .brand-text {
                font-size: 1.2rem !important;
                letter-spacing: 1px !important;
            }

            .navbar-custom .nav-link {
                font-size: 0.85rem !important;
                padding: 10px 15px !important;
                margin: 2px 0 !important;
                text-align: left !important;
                border-bottom: 1px solid rgba(255, 255, 255, 0.05);
            }

            .navbar-custom .nav-link:last-child {
                border-bottom: none;
            }

            .navbar-collapse {
                background: #222222 !important;
                padding: 15px 18px !important;
                border-radius: 12px !important;
                margin-top: 10px !important;
                border: 1px solid rgba(255, 0, 0, 0.08) !important;
            }

            .main-content {
                padding: 10px 0 !important;
                margin-top: 70px !important;
            }

            .container {
                padding-left: 12px !important;
                padding-right: 12px !important;
            }

            .card-custom {
                padding: 18px !important;
            }

            .navbar-toggler {
                padding: 6px 10px !important;
            }
        }

        @media (max-width: 480px) {
            .brand-text {
                font-size: 1rem !important;
            }

            .navbar-custom .nav-link {
                font-size: 0.8rem !important;
                padding: 8px 12px !important;
            }

            .card-custom {
                padding: 14px !important;
            }

            .btn-primary-custom {
                padding: 10px 20px !important;
                font-size: 0.85rem !important;
                width: 100% !important;
                justify-content: center !important;
            }

            .btn-outline-custom {
                padding: 8px 16px !important;
                font-size: 0.8rem !important;
                width: 100% !important;
                justify-content: center !important;
            }

            .navbar-toggler {
                padding: 4px 8px !important;
            }

            .navbar-toggler-icon {
                width: 22px !important;
                height: 22px !important;
            }
        }
    </style>
</head>
<body>
    <div class="dark-bg">
        <!-- Navigation -->
        <nav class="navbar navbar-expand-lg navbar-custom fixed-top">
            <div class="container">
                <a class="navbar-brand brand-text" href="{{ route('home') }}">
                    <i class="fas fa-store"></i> XILAKS STORE
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav ms-auto">
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">
                                <i class="fas fa-home"></i> HOME
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('product') ? 'active' : '' }}" href="{{ route('product') }}">
                                <i class="fas fa-box"></i> APLIKASI
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('preset*') ? 'active' : '' }}" href="{{ route('preset') }}">
                                <i class="fas fa-palette"></i> PRESET
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('social') ? 'active' : '' }}" href="{{ route('social') }}">
                                <i class="fas fa-share-alt"></i> CONTACT
                            </a>
                        </li>
                        @auth
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
                                <i class="fas fa-user-shield"></i> ADMIN
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                <i class="fas fa-sign-out-alt"></i> LOGOUT
                            </a>
                            <form id="logout-form" action="{{ route('admin.logout') }}" method="POST" style="display: none;">
                                @csrf
                            </form>
                        </li>
                        @endauth
                    </ul>
                </div>
            </div>
        </nav>

        <!-- Content -->
        <div class="main-content" style="margin-top: 80px;">
            <div class="container">
                @yield('content')
            </div>
        </div>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    </div>
</body>
</html>