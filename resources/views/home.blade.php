@extends('layouts.app')

@section('title', 'Home')

@section('content')
<style>
    .hero-section {
        padding: 40px 0;
        position: relative;
    }

    .hero-poster {
        background: #2a2a2a;
        border-radius: 20px;
        padding: 50px 40px;
        border: 1px solid rgba(255, 0, 0, 0.15);
        position: relative;
        overflow: hidden;
        margin-bottom: 40px;
    }

    .hero-poster::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -20%;
        width: 400px;
        height: 400px;
        background: radial-gradient(circle, rgba(255, 0, 0, 0.05) 0%, transparent 70%);
        border-radius: 50%;
    }

    .hero-poster h1 {
        font-size: 3.5rem;
        font-weight: 800;
        color: #ffffff;
        margin-bottom: 20px;
        position: relative;
        z-index: 1;
    }

    .hero-poster h1 span {
        color: #ff0000;
    }

    .hero-poster p {
        font-size: 1.1rem;
        color: #bbbbbb;
        max-width: 600px;
        position: relative;
        z-index: 1;
        line-height: 1.8;
    }

    .info-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 25px;
        margin-top: 30px;
    }

    .info-card {
        background: #2a2a2a;
        border: 1px solid rgba(255, 0, 0, 0.1);
        border-radius: 15px;
        padding: 25px 20px;
        transition: all 0.3s ease;
    }

    .info-card:hover {
        transform: translateY(-5px);
        border-color: rgba(255, 0, 0, 0.25);
        box-shadow: 0 8px 30px rgba(0, 0, 0, 0.3);
    }

    .info-card .icon {
        font-size: 2.2rem;
        color: #ff0000;
        margin-bottom: 12px;
    }

    .info-card h3 {
        font-size: 1.1rem;
        font-weight: 600;
        margin-bottom: 8px;
        color: #ffffff;
    }

    .info-card p {
        color: #999999;
        font-size: 0.9rem;
        line-height: 1.6;
        margin: 0;
    }

    .stats-section {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
        gap: 20px;
        margin-top: 35px;
        padding: 25px;
        background: #2a2a2a;
        border-radius: 15px;
        border: 1px solid rgba(255, 0, 0, 0.08);
    }

    .stat-item {
        text-align: center;
    }

    .stat-number {
        font-size: 2.2rem;
        font-weight: 700;
        color: #ff0000;
        display: block;
    }

    .stat-label {
        color: #888888;
        font-size: 0.85rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .badge-custom {
        background: linear-gradient(135deg, #ff0000, #cc0000);
        padding: 8px 22px;
        border-radius: 25px;
        display: inline-block;
        color: white;
        font-weight: 600;
        font-size: 0.9rem;
    }

    @media (max-width: 768px) {
        .hero-poster {
            padding: 30px 20px !important;
            margin-bottom: 30px !important;
        }
        .hero-poster h1 {
            font-size: 2.2rem !important;
        }
        .hero-poster p {
            font-size: 0.95rem !important;
        }
        .info-grid {
            grid-template-columns: 1fr 1fr !important;
            gap: 15px !important;
        }
        .info-card {
            padding: 18px 15px !important;
        }
        .info-card .icon {
            font-size: 1.8rem !important;
        }
        .info-card h3 {
            font-size: 0.95rem !important;
        }
        .stats-section {
            grid-template-columns: 1fr 1fr !important;
            padding: 20px !important;
            gap: 15px !important;
        }
        .stat-number {
            font-size: 1.8rem !important;
        }
    }

    @media (max-width: 480px) {
        .hero-poster h1 {
            font-size: 1.6rem !important;
        }
        .info-grid {
            grid-template-columns: 1fr !important;
        }
        .stats-section {
            grid-template-columns: 1fr 1fr !important;
            gap: 10px !important;
        }
        .stat-number {
            font-size: 1.4rem !important;
        }
    }
</style>

<div class="hero-section">
    <div class="hero-poster glow-effect">
        <h1>XILAKS <span>STORE</span></h1>
        <p>
            Selamat datang di XILAKS STORE - Platform digital terpercaya untuk 
            kebutuhan produk premium Anda. Kami menghadirkan pengalaman belanja 
            modern dengan sentuhan teknologi futuristik.
        </p>
        <div style="margin-top: 25px;">
            <span class="badge-custom">
                <i class="fas fa-rocket"></i> Bergabung dengan kami sekarang!
            </span>
        </div>
    </div>

    <div class="info-grid">
        <div class="info-card">
            <div class="icon"><i class="fas fa-shield-alt"></i></div>
            <h3>Keamanan Terjamin</h3>
            <p>Sistem keamanan berlapis untuk melindungi setiap transaksi dan data Anda.</p>
        </div>
        <div class="info-card">
            <div class="icon"><i class="fas fa-bolt"></i></div>
            <h3>Proses Cepat</h3>
            <p>Transaksi instan dengan verifikasi otomatis untuk pengalaman belanja yang efisien.</p>
        </div>
        <div class="info-card">
            <div class="icon"><i class="fas fa-headset"></i></div>
            <h3>Dukungan 24/7</h3>
            <p>Tim support siap membantu Anda kapan saja melalui berbagai platform sosial media.</p>
        </div>
        <div class="info-card">
            <div class="icon"><i class="fas fa-gem"></i></div>
            <h3>Produk Premium</h3>
            <p>Koleksi produk berkualitas dengan harga kompetitif dan informasi lengkap.</p>
        </div>
    </div>

    <div class="stats-section">
        <div class="stat-item">
            <span class="stat-number">100+</span>
            <span class="stat-label">Produk Tersedia</span>
        </div>
        <div class="stat-item">
            <span class="stat-number">500+</span>
            <span class="stat-label">Pelanggan Puas</span>
        </div>
        <div class="stat-item">
            <span class="stat-number">4.9</span>
            <span class="stat-label">Rating Pengguna</span>
        </div>
        <div class="stat-item">
            <span class="stat-number">24/7</span>
            <span class="stat-label">Layanan Support</span>
        </div>
    </div>
</div>
@endsection