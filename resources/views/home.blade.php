@extends('layouts.app')

@section('title', 'Home')

@section('content')
<style>
    .hero-section {
        padding: 40px 0;
        position: relative;
    }

    .hero-poster {
        background: linear-gradient(135deg, rgba(255, 0, 0, 0.1), rgba(255, 0, 0, 0.05));
        border-radius: 20px;
        padding: 60px 40px;
        border: 1px solid rgba(255, 0, 0, 0.2);
        position: relative;
        overflow: hidden;
        margin-bottom: 50px;
    }

    .hero-poster::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -20%;
        width: 500px;
        height: 500px;
        background: radial-gradient(circle, rgba(255, 0, 0, 0.1) 0%, transparent 70%);
        border-radius: 50%;
    }

    .hero-poster h1 {
        font-size: 4rem;
        font-weight: 800;
        background: linear-gradient(135deg, #ffffff, #ff4444);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        margin-bottom: 20px;
        position: relative;
        z-index: 1;
    }

    .hero-poster p {
        font-size: 1.2rem;
        color: #cccccc;
        max-width: 600px;
        position: relative;
        z-index: 1;
        line-height: 1.8;
    }

    .info-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 30px;
        margin-top: 30px;
    }

    .info-card {
        background: rgba(255, 255, 255, 0.03);
        border: 1px solid rgba(255, 0, 0, 0.15);
        border-radius: 15px;
        padding: 30px 25px;
        transition: all 0.3s ease;
    }

    .info-card:hover {
        transform: translateY(-5px);
        background: rgba(255, 255, 255, 0.05);
        border-color: rgba(255, 0, 0, 0.3);
        box-shadow: 0 10px 40px rgba(255, 0, 0, 0.1);
    }

    .info-card .icon {
        font-size: 2.5rem;
        color: #ff0000;
        margin-bottom: 15px;
    }

    .info-card h3 {
        font-size: 1.3rem;
        font-weight: 600;
        margin-bottom: 10px;
    }

    .info-card p {
        color: #999999;
        font-size: 0.95rem;
        line-height: 1.6;
    }

    .stats-section {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
        gap: 20px;
        margin-top: 40px;
        padding: 30px;
        background: rgba(255, 0, 0, 0.05);
        border-radius: 15px;
        border: 1px solid rgba(255, 0, 0, 0.1);
    }

    .stat-item {
        text-align: center;
    }

    .stat-number {
        font-size: 2.5rem;
        font-weight: 700;
        color: #ff0000;
        display: block;
    }

    .stat-label {
        color: #888888;
        font-size: 0.9rem;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .badge-custom {
        background: linear-gradient(135deg, #ff0000, #cc0000);
        padding: 10px 25px;
        border-radius: 30px;
        display: inline-block;
        color: white;
        font-weight: 600;
    }

    @media (max-width: 768px) {
        .hero-poster h1 {
            font-size: 2.5rem;
        }
        .hero-poster {
            padding: 30px 20px;
        }
    }
    /* ========== RESPONSIVE HOME ========== */
@media (max-width: 768px) {
    .hero-poster {
        padding: 30px 20px !important;
        margin-bottom: 30px !important;
    }

    .hero-poster h1 {
        font-size: 2rem !important;
    }

    .hero-poster p {
        font-size: 0.95rem !important;
    }

    .info-grid {
        grid-template-columns: 1fr 1fr !important;
        gap: 15px !important;
    }

    .info-card {
        padding: 20px 15px !important;
    }

    .info-card .icon {
        font-size: 1.8rem !important;
    }

    .info-card h3 {
        font-size: 1rem !important;
    }

    .info-card p {
        font-size: 0.85rem !important;
    }

    .stats-section {
        grid-template-columns: 1fr 1fr !important;
        padding: 20px !important;
        gap: 15px !important;
    }

    .stat-number {
        font-size: 1.8rem !important;
    }

    .stat-label {
        font-size: 0.75rem !important;
    }

    .badge-custom {
        font-size: 0.85rem !important;
        padding: 8px 18px !important;
    }
}

@media (max-width: 480px) {
    .hero-poster h1 {
        font-size: 1.5rem !important;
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
    <!-- Poster Section -->
    <div class="hero-poster glow-effect">
        <h1>XILAKS STORE</h1>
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

    <!-- Info Grid -->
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

    <!-- Statistics -->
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