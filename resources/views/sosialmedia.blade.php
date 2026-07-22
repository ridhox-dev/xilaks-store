@extends('layouts.app')

@section('title', 'Sosial Media')

@section('content')
<style>
    .social-header {
        margin-bottom: 30px;
    }

    .social-header h2 {
        font-size: 2rem;
        font-weight: 700;
        color: #ffffff;
        margin-bottom: 5px;
    }

    .social-header h2 i {
        color: #ff0000;
        margin-right: 10px;
    }

    .social-header p {
        color: #888888;
        font-size: 1rem;
    }

    .social-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
        gap: 20px;
        margin-top: 10px;
    }

    .social-card {
        background: #2a2a2a;
        border: 1px solid rgba(255, 0, 0, 0.1);
        border-radius: 15px;
        padding: 30px 20px;
        text-align: center;
        transition: all 0.3s ease;
        text-decoration: none;
        color: #ffffff;
        display: block;
    }

    .social-card:hover {
        transform: translateY(-5px);
        border-color: rgba(255, 0, 0, 0.25);
        box-shadow: 0 8px 30px rgba(0, 0, 0, 0.4);
        background: #333333;
        color: #ffffff;
    }

    .social-icon {
        font-size: 3.5rem;
        margin-bottom: 12px;
        display: block;
        transition: all 0.3s ease;
    }

    .social-card:hover .social-icon {
        transform: scale(1.1);
    }

    .social-name {
        font-size: 1.2rem;
        font-weight: 600;
        margin-bottom: 3px;
        color: #ffffff;
    }

    .social-username {
        color: #888888;
        font-size: 0.9rem;
    }

    .social-card .badge-social {
        display: inline-block;
        margin-top: 12px;
        padding: 4px 16px;
        border-radius: 20px;
        font-size: 0.75rem;
        background: rgba(255, 0, 0, 0.08);
        border: 1px solid rgba(255, 0, 0, 0.12);
        color: #ff4444;
        transition: all 0.3s ease;
    }

    .social-card:hover .badge-social {
        background: rgba(255, 0, 0, 0.15);
        border-color: rgba(255, 0, 0, 0.25);
    }

    /* Warna Icon Sosial Media */
    .social-instagram .social-icon { color: #E4405F; }
    .social-youtube .social-icon { color: #FF0000; }
    .social-tiktok .social-icon { color: #00f2ea; }
    .social-telegram .social-icon { color: #0088CC; }
    .social-whatsapp .social-icon { color: #25D366; }

    .social-footer {
        margin-top: 35px;
        padding: 18px;
        background: #2a2a2a;
        border-radius: 15px;
        border: 1px solid rgba(255, 0, 0, 0.06);
        text-align: center;
    }

    .social-footer p {
        color: #888888;
        margin: 0;
        font-size: 0.95rem;
    }

    .social-footer i {
        color: #ff0000;
        margin-right: 8px;
    }

    /* ========== RESPONSIVE ========== */
    @media (max-width: 768px) {
        .social-header h2 {
            font-size: 1.5rem !important;
        }

        .social-grid {
            grid-template-columns: 1fr 1fr !important;
            gap: 15px !important;
        }

        .social-card {
            padding: 20px 15px !important;
        }

        .social-icon {
            font-size: 2.5rem !important;
        }

        .social-name {
            font-size: 1rem !important;
        }

        .social-username {
            font-size: 0.8rem !important;
        }

        .social-card .badge-social {
            font-size: 0.65rem !important;
            padding: 3px 12px !important;
        }

        .social-footer {
            padding: 15px !important;
        }

        .social-footer p {
            font-size: 0.85rem !important;
        }
    }

    @media (max-width: 480px) {
        .social-grid {
            grid-template-columns: 1fr !important;
            gap: 12px !important;
        }

        .social-header h2 {
            font-size: 1.2rem !important;
        }

        .social-header p {
            font-size: 0.85rem !important;
        }

        .social-card {
            padding: 16px 12px !important;
            border-radius: 12px !important;
        }

        .social-icon {
            font-size: 2rem !important;
        }

        .social-name {
            font-size: 0.9rem !important;
        }

        .social-username {
            font-size: 0.75rem !important;
        }

        .social-card .badge-social {
            font-size: 0.6rem !important;
            padding: 2px 10px !important;
            margin-top: 8px !important;
        }

        .social-footer {
            padding: 12px !important;
            margin-top: 25px !important;
        }

        .social-footer p {
            font-size: 0.8rem !important;
        }
    }
</style>

<div class="social-header">
    <h2><i class="fas fa-share-alt"></i> Sosial Media</h2>
    <p>Terhubung dengan kami melalui platform sosial media resmi XILAKS STORE</p>
</div>

<div class="social-grid">
    <!-- Instagram -->
    <a href="https://instagram.com/rdhovfx" target="_blank" class="social-card social-instagram glow-effect">
        <span class="social-icon"><i class="fab fa-instagram"></i></span>
        <div class="social-name">Instagram</div>
        <div class="social-username">@rdhovfx</div>
        <span class="badge-social"><i class="fas fa-external-link-alt"></i> Kunjungi</span>
    </a>

    <!-- YouTube -->
    <a href="https://youtube.com/@xilaksvrx" target="_blank" class="social-card social-youtube glow-effect">
        <span class="social-icon"><i class="fab fa-youtube"></i></span>
        <div class="social-name">YouTube</div>
        <div class="social-username">xilaksvrx</div>
        <span class="badge-social"><i class="fas fa-external-link-alt"></i> Kunjungi</span>
    </a>

    <!-- TikTok -->
    <a href="https://tiktok.com/@xilaksss" target="_blank" class="social-card social-tiktok glow-effect">
        <span class="social-icon"><i class="fab fa-tiktok"></i></span>
        <div class="social-name">TikTok</div>
        <div class="social-username">@xilaksvrx</div>
        <span class="badge-social"><i class="fas fa-external-link-alt"></i> Kunjungi</span>
    </a>

    <!-- Telegram -->
    <a href="https://t.me/xilaksvfx" target="_blank" class="social-card social-telegram glow-effect">
        <span class="social-icon"><i class="fab fa-telegram"></i></span>
        <div class="social-name">Telegram</div>
        <div class="social-username">@xilakss?</div>
        <span class="badge-social"><i class="fas fa-external-link-alt"></i> Kunjungi</span>
    </a>

    <!-- WhatsApp -->
    <a href="https://wa.me/62895405302700" target="_blank" class="social-card social-whatsapp glow-effect">
        <span class="social-icon"><i class="fab fa-whatsapp"></i></span>
        <div class="social-name">WhatsApp</div>
        <div class="social-username">+0895405302700</div>
        <span class="badge-social"><i class="fas fa-external-link-alt"></i> Hubungi</span>
    </a>
</div>

<div class="social-footer">
    <p>
        <i class="fas fa-clock"></i> 
        Aktif 24/7 - Kami siap membantu Anda kapan saja
    </p>
</div>
@endsection