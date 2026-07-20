@extends('layouts.app')

@section('title', 'Pembayaran Preset')

@section('content')
<style>
    .payment-container {
        max-width: 600px;
        margin: 0 auto;
        background: rgba(255, 255, 255, 0.03);
        border: 1px solid rgba(255, 0, 0, 0.15);
        border-radius: 20px;
        padding: 40px;
        text-align: center;
    }

    .payment-container h2 {
        font-size: 2rem;
        font-weight: 700;
        margin-bottom: 10px;
        background: linear-gradient(135deg, #ffffff, #ff4444);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .payment-container .subtitle {
        color: #888888;
        margin-bottom: 30px;
    }

    .product-info-payment {
        background: rgba(255, 0, 0, 0.05);
        border: 1px solid rgba(255, 0, 0, 0.1);
        border-radius: 10px;
        padding: 15px;
        margin-bottom: 30px;
    }

    .product-info-payment strong {
        color: #ffffff;
    }

    .product-info-payment span {
        color: #ff0000;
        font-weight: 700;
    }

    .qris-container {
        background: white;
        border-radius: 15px;
        padding: 30px;
        margin: 30px 0;
        display: inline-block;
    }

    .qris-container img {
        max-width: 250px;
        height: auto;
    }

    .qris-placeholder {
        width: 250px;
        height: 250px;
        background: #f0f0f0;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 10px;
        color: #333;
        font-weight: 600;
        flex-direction: column;
    }

    .qris-placeholder i {
        font-size: 4rem;
        color: #333;
        margin-bottom: 10px;
    }

    .btn-verify {
        background: linear-gradient(135deg, #25D366, #128C7E);
        color: white;
        border: none;
        padding: 18px 50px;
        border-radius: 12px;
        font-weight: 700;
        font-size: 1.2rem;
        transition: all 0.3s ease;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 15px;
        margin-top: 20px;
    }

    .btn-verify:hover {
        transform: translateY(-3px);
        box-shadow: 0 15px 50px rgba(37, 211, 102, 0.3);
        color: white;
    }

    .btn-back-payment {
        background: transparent;
        color: #888888;
        border: 1px solid #333333;
        padding: 12px 30px;
        border-radius: 10px;
        transition: all 0.3s ease;
        text-decoration: none;
        display: inline-block;
        margin-top: 20px;
    }

    .btn-back-payment:hover {
        border-color: #ff0000;
        color: #ff0000;
    }

    .payment-note {
        color: #666666;
        font-size: 0.9rem;
        margin-top: 20px;
        padding: 15px;
        background: rgba(255, 0, 0, 0.05);
        border-radius: 10px;
        border: 1px solid rgba(255, 0, 0, 0.1);
    }

    .payment-note i {
        color: #ff0000;
        margin-right: 5px;
    }

    /* ========== RESPONSIVE ========== */
    @media (max-width: 768px) {
        .payment-container {
            padding: 25px 20px !important;
        }

        .payment-container h2 {
            font-size: 1.5rem !important;
        }

        .qris-container img,
        .qris-placeholder {
            max-width: 200px !important;
            height: 200px !important;
        }

        .qris-placeholder i {
            font-size: 3rem !important;
        }

        .btn-verify {
            padding: 14px 30px !important;
            font-size: 1rem !important;
            width: 100% !important;
            justify-content: center !important;
        }

        .btn-back-payment {
            width: 100% !important;
            text-align: center !important;
        }

        .product-info-payment {
            font-size: 0.9rem !important;
            padding: 12px !important;
        }

        .payment-note {
            font-size: 0.8rem !important;
            padding: 12px !important;
        }
    }

    @media (max-width: 480px) {
        .payment-container {
            padding: 15px !important;
        }

        .payment-container h2 {
            font-size: 1.2rem !important;
        }

        .qris-container img,
        .qris-placeholder {
            max-width: 150px !important;
            height: 150px !important;
        }

        .qris-placeholder i {
            font-size: 2.5rem !important;
        }

        .btn-verify {
            font-size: 0.85rem !important;
            padding: 12px 20px !important;
        }

        .product-info-payment {
            font-size: 0.8rem !important;
        }

        .product-info-payment span {
            font-size: 1rem !important;
        }
    }
</style>

<div class="payment-container glow-effect">
    <h2><i class="fas fa-credit-card"></i> Pembayaran</h2>
    <p class="subtitle">Selesaikan transaksi preset Anda dengan mudah</p>

    <div class="product-info-payment">
        <strong>{{ $preset->nama_preset }}</strong><br>
        Total Pembayaran: <span>Rp {{ number_format($preset->harga, 0, ',', '.') }}</span>
    </div>

    <div class="qris-container">
        <div class="qris-placeholder">
            <i class="fas fa-qrcode"></i>
            <span>QRIS Code</span>
        </div>
    </div>

    <a href="https://wa.me/6281234567890?text=Saya%20sudah%20bayar%20untuk%20preset%3A%20{{ urlencode($preset->nama_preset) }}%20dengan%20total%20Rp%20{{ number_format($preset->harga, 0, ',', '.') }}" 
       target="_blank" 
       class="btn-verify">
        <i class="fab fa-whatsapp"></i> Verifikasi via WhatsApp
    </a>

    <div class="payment-note">
        <i class="fas fa-info-circle"></i> 
        Scan QRIS di atas, lakukan pembayaran, lalu klik tombol Verifikasi untuk konfirmasi melalui WhatsApp
    </div>

    <a href="{{ route('detailpreset', $preset->id) }}" class="btn-back-payment">
        <i class="fas fa-arrow-left"></i> Kembali ke Detail Preset
    </a>
</div>
@endsection