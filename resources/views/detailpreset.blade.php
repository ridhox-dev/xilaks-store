@extends('layouts.app')

@section('title', 'Detail Preset')

@section('content')
<style>
    .detail-container {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 40px;
        background: rgba(255, 255, 255, 0.03);
        border: 1px solid rgba(255, 0, 0, 0.15);
        border-radius: 20px;
        padding: 40px;
    }

    .detail-image-wrapper {
        width: 100%;
        aspect-ratio: 1 / 1;
        overflow: hidden;
        border-radius: 15px;
        background: #1a0a0a;
        border: 1px solid rgba(255, 0, 0, 0.1);
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .detail-image {
        width: 100%;
        height: 100%;
        object-fit: contain;
        object-position: center;
        background: #0a0a0a;
    }

    .detail-image-placeholder {
        width: 100%;
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #1a0a0a;
    }

    .detail-image-placeholder i {
        font-size: 4rem;
        color: #333;
    }

    .detail-info h2 {
        font-size: 2.5rem;
        font-weight: 700;
        margin-bottom: 15px;
        color: #ffffff;
    }

    .detail-price {
        font-size: 2.5rem;
        font-weight: 800;
        color: #ff0000;
        margin-bottom: 20px;
    }

    .detail-price::before {
        content: 'Rp ';
    }

    .detail-description {
        color: #cccccc;
        line-height: 1.8;
        margin-bottom: 30px;
        padding: 20px;
        background: rgba(255, 255, 255, 0.03);
        border-radius: 10px;
        border-left: 3px solid #ff0000;
    }

    .btn-buy {
        background: linear-gradient(135deg, #ff0000, #cc0000);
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
    }

    .btn-buy:hover {
        transform: translateY(-3px);
        box-shadow: 0 15px 50px rgba(255, 0, 0, 0.4);
        color: white;
    }

    .btn-back-detail {
        background: transparent;
        color: #888888;
        border: 1px solid #333333;
        padding: 12px 30px;
        border-radius: 10px;
        transition: all 0.3s ease;
        text-decoration: none;
        display: inline-block;
        margin-right: 15px;
    }

    .btn-back-detail:hover {
        border-color: #ff0000;
        color: #ff0000;
    }

    /* ========== RESPONSIVE ========== */
    @media (max-width: 768px) {
        .detail-container {
            grid-template-columns: 1fr !important;
            padding: 20px !important;
            gap: 20px !important;
        }

        .detail-image-wrapper {
            aspect-ratio: 1 / 1 !important;
            max-height: none !important;
            width: 100% !important;
        }

        .detail-info h2 {
            font-size: 1.5rem !important;
        }

        .detail-price {
            font-size: 1.8rem !important;
        }

        .detail-description {
            font-size: 0.9rem !important;
            padding: 15px !important;
        }

        .btn-buy {
            padding: 14px 30px !important;
            font-size: 1rem !important;
            width: 100% !important;
            justify-content: center !important;
        }

        .btn-back-detail {
            font-size: 0.85rem !important;
            padding: 8px 20px !important;
        }
    }

    @media (max-width: 480px) {
        .detail-container {
            padding: 15px !important;
        }

        .detail-image-wrapper {
            aspect-ratio: 1 / 1 !important;
            max-height: none !important;
        }

        .detail-info h2 {
            font-size: 1.2rem !important;
        }

        .detail-price {
            font-size: 1.4rem !important;
        }

        .detail-description {
            font-size: 0.8rem !important;
            padding: 12px !important;
        }

        .btn-buy {
            padding: 12px 20px !important;
            font-size: 0.9rem !important;
        }

        .detail-image-placeholder i {
            font-size: 2.5rem !important;
        }
        .btn-wa {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    background: linear-gradient(135deg, #25D366, #128C7E);
    color: white;
    border: none;
    padding: 14px 30px;
    border-radius: 12px;
    font-weight: 700;
    font-size: 1rem;
    transition: all 0.3s ease;
    text-decoration: none;
    margin-top: 10px;
}

.btn-wa:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 40px rgba(37, 211, 102, 0.3);
    color: white;
}

/* ========== RESPONSIVE ========== */
@media (max-width: 768px) {
    .btn-wa {
        width: 100% !important;
        justify-content: center !important;
        padding: 12px 20px !important;
        font-size: 0.9rem !important;
    }
}
    }
</style>

<div>
    <div style="margin-bottom: 20px;">
        <a href="{{ route('preset') }}" class="btn-back-detail">
            <i class="fas fa-arrow-left"></i> Kembali ke Preset
        </a>
    </div>

    <div class="detail-container glow-effect">
        <!-- GAMBAR - KOTAK DAN FULL -->
        <div class="detail-image-wrapper">
            @if($preset->gambar_preset)
            <img src="{{ asset('storage/'.$preset->gambar_preset) }}" alt="{{ $preset->nama_preset }}" class="detail-image">
            @else
            <div class="detail-image-placeholder">
                <i class="fas fa-image"></i>
            </div>
            @endif
        </div>

        <div class="detail-info">
            <h2>{{ $preset->nama_preset }}</h2>
            <div class="detail-price">{{ number_format($preset->harga, 0, ',', '.') }}</div>
            
            <div class="detail-description">
                <i class="fas fa-info-circle" style="color: #ff0000; margin-right: 10px;"></i>
                {{ $preset->informasi_preset }}
            </div>

            <a href="{{ route('pembayaranpreset', $preset->id) }}" class="btn-buy">
                <i class="fas fa-credit-card"></i> Lakukan Pembayaran
            </a>

            <a href="https://wa.me/62895405302700?text=Apakah%20preset%20{{ urlencode($preset->nama_preset) }}%20masih%20ada?" 
   target="_blank" 
   class="btn-wa" 
   style="display: inline-flex; align-items: center; gap: 10px; background: linear-gradient(135deg, #25D366, #128C7E); color: white; border: none; padding: 14px 30px; border-radius: 12px; font-weight: 700; font-size: 1rem; transition: all 0.3s ease; text-decoration: none; margin-top: 10px;">
    <i class="fab fa-whatsapp"></i> Tanyakan Stok Preset Ini
</a>

        </div>
    </div>
</div>
@endsection