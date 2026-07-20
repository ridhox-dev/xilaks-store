<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>XILAKS STORE - @yield('title')</title>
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
            background: #0a0a0a;
            color: #ffffff;
            min-height: 100vh;
        }

        .futuristic-bg {
            background: linear-gradient(135deg, #0a0a0a 0%, #1a0505 40%, #2a0a0a 80%, #0a0a0a 100%);
            position: relative;
            overflow: hidden;
            min-height: 100vh;
        }

        .futuristic-bg::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: 
                radial-gradient(circle at 20% 50%, rgba(255, 0, 0, 0.05) 0%, transparent 50%),
                radial-gradient(circle at 80% 50%, rgba(255, 0, 0, 0.05) 0%, transparent 50%);
            pointer-events: none;
            z-index: 0;
        }

        .navbar-custom {
            background: rgba(10, 10, 10, 0.95);
            border-bottom: 2px solid rgba(255, 0, 0, 0.3);
            padding: 15px 0;
            backdrop-filter: blur(10px);
            position: relative;
            z-index: 1000;
        }

        .navbar-custom .nav-link {
            color: #ffffff !important;
            font-weight: 600;
            font-size: 1.1rem;
            padding: 10px 25px;
            margin: 0 5px;
            border-radius: 8px;
            transition: all 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 1px;
            position: relative;
        }

        .navbar-custom .nav-link i {
            margin-right: 10px;
            color: #ff0000;
        }

        .navbar-custom .nav-link:hover {
            background: linear-gradient(135deg, rgba(255, 0, 0, 0.2), rgba(255, 0, 0, 0.05));
            color: #ff3333 !important;
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(255, 0, 0, 0.2);
        }

        .navbar-custom .nav-link::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            width: 0;
            height: 2px;
            background: linear-gradient(90deg, #ff0000, #ff3333);
            transition: all 0.3s ease;
            transform: translateX(-50%);
        }

        .navbar-custom .nav-link:hover::after {
            width: 80%;
        }

        .navbar-custom .nav-link.active {
            background: linear-gradient(135deg, rgba(255, 0, 0, 0.3), rgba(255, 0, 0, 0.1));
            color: #ff3333 !important;
            border: 1px solid rgba(255, 0, 0, 0.3);
        }

        .brand-text {
            font-size: 1.8rem;
            font-weight: 800;
            background: linear-gradient(135deg, #ff0000, #ff4444, #ff0000);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            text-transform: uppercase;
            letter-spacing: 3px;
            text-shadow: 0 0 30px rgba(255, 0, 0, 0.3);
        }

        .main-content {
            position: relative;
            z-index: 1;
            min-height: calc(100vh - 80px);
            padding: 30px 0;
        }

        .glow-effect {
            box-shadow: 0 0 30px rgba(255, 0, 0, 0.1);
            border: 1px solid rgba(255, 0, 0, 0.1);
            transition: all 0.3s ease;
        }

        .glow-effect:hover {
            box-shadow: 0 0 50px rgba(255, 0, 0, 0.2);
            border-color: rgba(255, 0, 0, 0.3);
        }

        ::-webkit-scrollbar {
            width: 10px;
        }

        ::-webkit-scrollbar-track {
            background: #0a0a0a;
        }

        ::-webkit-scrollbar-thumb {
            background: linear-gradient(180deg, #ff0000, #660000);
            border-radius: 5px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #ff0000;
        }

        @keyframes pulseGlow {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.5; }
        }

        .pulse-glow {
            animation: pulseGlow 2s ease-in-out infinite;
        }

        @media (max-width: 768px) {
            .navbar-custom .nav-link {
                padding: 8px 15px;
                font-size: 0.9rem;
            }
            .brand-text {
                font-size: 1.2rem;
            }
        }
        /* ========== RESPONSIVE MOBILE ========== */
@media (max-width: 768px) {
    /* Navbar */
    .navbar-custom {
        padding: 10px 0 !important;
    }

    .brand-text {
        font-size: 1.2rem !important;
        letter-spacing: 1px !important;
    }

    .navbar-custom .nav-link {
        font-size: 0.85rem !important;
        padding: 8px 12px !important;
        margin: 2px 0 !important;
        text-align: center;
    }

    .navbar-custom .nav-link i {
        margin-right: 5px !important;
        font-size: 0.9rem;
    }

    /* Main Content */
    .main-content {
        padding: 15px 0 !important;
        margin-top: 70px !important;
    }

    .container {
        padding-left: 12px !important;
        padding-right: 12px !important;
    }
}

@media (max-width: 480px) {
    /* HP kecil */
    .brand-text {
        font-size: 1rem !important;
    }

    .navbar-custom .nav-link {
        font-size: 0.75rem !important;
        padding: 6px 8px !important;
    }

    .main-content {
        margin-top: 60px !important;
    }
}
    </style>
</head>
<body>
    <div class="futuristic-bg">
        <!-- Navigation -->
        <nav class="navbar navbar-expand-lg navbar-custom fixed-top">
            <div class="container">
                <a class="navbar-brand brand-text" href="{{ route('home') }}">
                    <i class="fas fa-store"></i> XILAKS STORE
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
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
        <i class="fas fa-box"></i> PRODUCT
    </a>
</li>
<li class="nav-item">
    <a class="nav-link {{ request()->routeIs('preset*') ? 'active' : '' }}" href="{{ route('preset') }}">
        <i class="fas fa-palette"></i> PRESET
    </a>
</li>
<li class="nav-item">
    <a class="nav-link {{ request()->routeIs('social') ? 'active' : '' }}" href="{{ route('social') }}">
        <i class="fas fa-share-alt"></i> SOSIAL MEDIA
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