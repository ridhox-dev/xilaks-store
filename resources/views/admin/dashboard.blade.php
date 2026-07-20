@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
<style>
    .admin-header {
        margin-bottom: 30px;
    }

    .admin-header h2 {
        font-size: 2rem;
        font-weight: 700;
        background: linear-gradient(135deg, #ffffff, #ff4444);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .admin-header p {
        color: #888888;
    }

    .admin-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
        gap: 20px;
        margin-top: 20px;
    }

    .admin-card {
        background: rgba(255, 255, 255, 0.03);
        border: 1px solid rgba(255, 0, 0, 0.15);
        border-radius: 15px;
        padding: 30px 25px;
        text-align: center;
        transition: all 0.3s ease;
        text-decoration: none;
        color: #ffffff;
        display: block;
    }

    .admin-card:hover {
        transform: translateY(-5px);
        border-color: rgba(255, 0, 0, 0.4);
        background: rgba(255, 255, 255, 0.05);
        color: #ffffff;
    }

    .admin-card .icon {
        font-size: 3rem;
        color: #ff0000;
        margin-bottom: 15px;
    }

    .admin-card h3 {
        font-size: 1.2rem;
        font-weight: 600;
        margin-bottom: 5px;
    }

    .admin-card p {
        color: #888888;
        font-size: 0.9rem;
        margin: 0;
    }

    .admin-card .count {
        font-size: 2rem;
        font-weight: 700;
        color: #ff0000;
        display: block;
        margin-top: 10px;
    }

    .btn-logout {
        background: transparent;
        color: #ff0000;
        border: 1px solid rgba(255, 0, 0, 0.3);
        padding: 10px 25px;
        border-radius: 10px;
        transition: all 0.3s ease;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 10px;
        margin-top: 20px;
        cursor: pointer;
    }

    .btn-logout:hover {
        background: rgba(255, 0, 0, 0.1);
        border-color: #ff0000;
    }

    @media (max-width: 768px) {
        .admin-grid {
            grid-template-columns: 1fr 1fr !important;
            gap: 15px !important;
        }
        .admin-card {
            padding: 20px 15px !important;
        }
        .admin-card .icon {
            font-size: 2rem !important;
        }
        .admin-card h3 {
            font-size: 1rem !important;
        }
        .admin-header h2 {
            font-size: 1.5rem !important;
        }
    }

    @media (max-width: 480px) {
        .admin-grid {
            grid-template-columns: 1fr !important;
        }
    }
</style>

<div class="admin-header">
    <h2><i class="fas fa-user-shield"></i> Dashboard Admin</h2>
    <p>Selamat datang, {{ Auth::user()->name }}! Kelola produk dan preset di sini.</p>
</div>

<div class="admin-grid">
    <!-- Produk -->
    <a href="{{ route('product') }}" class="admin-card glow-effect">
        <div class="icon"><i class="fas fa-box"></i></div>
        <h3>Produk</h3>
        <p>Kelola semua produk</p>
        <span class="count">{{ \App\Models\Product::count() }}</span>
    </a>

    <!-- Preset -->
    <a href="{{ route('preset') }}" class="admin-card glow-effect">
        <div class="icon"><i class="fas fa-palette"></i></div>
        <h3>Preset</h3>
        <p>Kelola semua preset</p>
        <span class="count">{{ \App\Models\Preset::count() }}</span>
    </a>

    <!-- Tambah Produk -->
    <a href="/tambah-produk" class="admin-card glow-effect">
        <div class="icon"><i class="fas fa-plus-circle"></i></div>
        <h3>Tambah Produk</h3>
        <p>Tambahkan produk baru</p>
    </a>

    <!-- Tambah Preset -->
    <a href="/tambah-preset" class="admin-card glow-effect">
        <div class="icon"><i class="fas fa-plus-circle"></i></div>
        <h3>Tambah Preset</h3>
        <p>Tambahkan preset baru</p>
    </a>
</div>

<div style="margin-top: 20px;">
    <form action="{{ route('admin.logout') }}" method="POST" style="display: inline;">
        @csrf
        <button type="submit" class="btn-logout" onclick="return confirm('Yakin ingin logout?')">
            <i class="fas fa-sign-out-alt"></i> Logout
        </button>
    </form>
</div>
@endsection