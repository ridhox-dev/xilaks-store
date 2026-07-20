@extends('layouts.app')

@section('title', 'Preset')

@section('content')
<style>
    .preset-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
        padding-bottom: 15px;
        border-bottom: 2px solid rgba(255, 0, 0, 0.1);
        flex-wrap: wrap;
        gap: 10px;
    }

    .preset-header h2 {
        font-size: 1.5rem;
        font-weight: 700;
        background: linear-gradient(135deg, #ffffff, #ff4444);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        margin: 0;
    }

    .btn-add-preset {
        background: linear-gradient(135deg, #ff0000, #cc0000);
        color: white;
        border: none;
        padding: 8px 18px;
        border-radius: 8px;
        font-weight: 600;
        font-size: 0.85rem;
        transition: all 0.3s ease;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .btn-add-preset:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 30px rgba(255, 0, 0, 0.3);
        color: white;
    }

    .preset-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
        gap: 20px;
        margin-top: 15px;
    }

    .preset-card {
        background: rgba(255, 255, 255, 0.03);
        border: 1px solid rgba(255, 0, 0, 0.15);
        border-radius: 12px;
        overflow: hidden;
        transition: all 0.3s ease;
        position: relative;
    }

    .preset-card:hover {
        transform: translateY(-5px);
        border-color: rgba(255, 0, 0, 0.4);
        box-shadow: 0 15px 40px rgba(255, 0, 0, 0.1);
        background: rgba(255, 255, 255, 0.05);
    }

    .preset-clickable {
        cursor: pointer;
    }

    .preset-image-wrapper {
        width: 100%;
        aspect-ratio: 1 / 1;
        overflow: hidden;
        background: #1a0a0a;
        border-bottom: 1px solid rgba(255, 0, 0, 0.1);
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .preset-image {
        width: 100%;
        height: 100%;
        object-fit: contain;
        object-position: center;
        background: #0a0a0a;
    }

    .preset-image-placeholder {
        width: 100%;
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #1a0a0a;
    }

    .preset-image-placeholder i {
        font-size: 3rem;
        color: #333;
    }

    .preset-info {
        padding: 12px 15px;
    }

    .preset-name {
        font-size: 0.95rem;
        font-weight: 600;
        margin-bottom: 5px;
        color: #ffffff;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .preset-price {
        font-size: 1.1rem;
        font-weight: 700;
        color: #ff0000;
        margin-bottom: 5px;
    }

    .preset-price::before {
        content: 'Rp ';
    }

    .preset-card .badge-preset {
        position: absolute;
        top: 10px;
        right: 10px;
        background: linear-gradient(135deg, #ff0000, #cc0000);
        padding: 3px 12px;
        border-radius: 15px;
        font-size: 0.7rem;
        color: white;
        z-index: 2;
    }

    .preset-actions {
        padding: 8px 15px 15px 15px;
        display: flex;
        gap: 8px;
        border-top: 1px solid rgba(255, 0, 0, 0.1);
    }

    .btn-edit-preset {
        flex: 1;
        text-align: center;
        padding: 6px 10px;
        background: rgba(255, 165, 0, 0.15);
        color: #ffa500;
        border-radius: 6px;
        text-decoration: none;
        font-weight: 600;
        font-size: 0.75rem;
        transition: all 0.3s ease;
        border: 1px solid rgba(255, 165, 0, 0.2);
    }

    .btn-edit-preset:hover {
        background: rgba(255, 165, 0, 0.3);
    }

    .btn-delete-preset {
        flex: 1;
        text-align: center;
        padding: 6px 10px;
        background: rgba(255, 0, 0, 0.15);
        color: #ff0000;
        border-radius: 6px;
        font-weight: 600;
        font-size: 0.75rem;
        transition: all 0.3s ease;
        border: 1px solid rgba(255, 0, 0, 0.2);
        cursor: pointer;
        width: 100%;
    }

    .btn-delete-preset:hover {
        background: rgba(255, 0, 0, 0.3);
    }

    .btn-delete-form-preset {
        flex: 1;
        margin: 0;
    }

    .empty-state {
        text-align: center;
        padding: 50px 20px;
        color: #666666;
    }

    .empty-state i {
        font-size: 3rem;
        color: #333333;
        margin-bottom: 15px;
    }

    .empty-state h3 {
        color: #ffffff;
        margin-bottom: 10px;
        font-size: 1.2rem;
    }

    .alert-success {
        background: rgba(0, 255, 0, 0.1);
        border: 1px solid rgba(0, 255, 0, 0.2);
        color: #00ff00;
        border-radius: 10px;
        padding: 12px 18px;
        margin-bottom: 15px;
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 0.9rem;
    }

    /* ========== RESPONSIVE PRESET ========== */
    @media (max-width: 768px) {
        .preset-grid {
            grid-template-columns: repeat(2, 1fr) !important;
            gap: 12px !important;
        }

        .preset-header h2 {
            font-size: 1.2rem !important;
        }

        .btn-add-preset {
            font-size: 0.75rem !important;
            padding: 6px 14px !important;
        }

        .preset-name {
            font-size: 0.85rem !important;
        }

        .preset-price {
            font-size: 0.95rem !important;
        }

        .preset-actions {
            flex-direction: column !important;
            gap: 5px !important;
            padding: 8px 12px 12px 12px !important;
        }

        .btn-edit-preset,
        .btn-delete-preset {
            font-size: 0.7rem !important;
            padding: 5px 8px !important;
        }

        .preset-card .badge-preset {
            font-size: 0.6rem !important;
            padding: 2px 10px !important;
            top: 8px;
            right: 8px;
        }
    }

    @media (max-width: 480px) {
        .preset-grid {
            grid-template-columns: repeat(2, 1fr) !important;
            gap: 10px !important;
        }

        .preset-info {
            padding: 8px 10px !important;
        }

        .preset-name {
            font-size: 0.75rem !important;
        }

        .preset-price {
            font-size: 0.85rem !important;
        }

        .preset-actions {
            flex-direction: row !important;
            gap: 5px !important;
            padding: 6px 8px 10px 8px !important;
        }

        .btn-edit-preset,
        .btn-delete-preset {
            font-size: 0.6rem !important;
            padding: 4px 6px !important;
        }

        .preset-header h2 {
            font-size: 1rem !important;
        }

        .btn-add-preset {
            font-size: 0.65rem !important;
            padding: 5px 10px !important;
        }

        .btn-add-preset i {
            font-size: 0.7rem !important;
        }

        .preset-image-placeholder i {
            font-size: 2rem !important;
        }

        .preset-card .badge-preset {
            font-size: 0.5rem !important;
            padding: 2px 8px !important;
            top: 5px;
            right: 5px;
        }
    }
</style>

<div class="preset-header">
    <h2><i class="fas fa-palette"></i> Katalog Preset</h2>
    @auth
    <a href="/tambah-preset" class="btn-add-preset">
        <i class="fas fa-plus"></i> Tambah Preset
    </a>
    @endauth
</div>

@if(session('success'))
<div class="alert-success">
    <i class="fas fa-check-circle"></i>
    {{ session('success') }}
</div>
@endif

@if(isset($presets) && $presets->count() > 0)
<div class="preset-grid">
    @foreach($presets as $preset)
    <div class="preset-card glow-effect">
        <!-- Bagian yang bisa diklik untuk ke detail -->
        <div class="preset-clickable" onclick="window.location='{{ route('detailpreset', $preset->id) }}'">
            <div class="preset-image-wrapper">
                @if($preset->gambar_preset)
                <img src="{{ asset('storage/'.$preset->gambar_preset) }}" alt="{{ $preset->nama_preset }}" class="preset-image">
                @else
                <div class="preset-image-placeholder">
                    <i class="fas fa-image"></i>
                </div>
                @endif
            </div>
            <div class="preset-info">
                <div class="preset-name">{{ $preset->nama_preset }}</div>
                <div class="preset-price">{{ number_format($preset->harga, 0, ',', '.') }}</div>
            </div>
            <span class="badge-preset"><i class="fas fa-shopping-cart"></i> Beli</span>
        </div>

        <!-- Tombol Edit dan Hapus -->
         @auth
        <div class="preset-actions">
            <a href="{{ route('editpreset', $preset->id) }}" class="btn-edit-preset">
                <i class="fas fa-edit"></i> Edit
            </a>
            <form action="{{ route('deletepreset', $preset->id) }}" method="POST" class="btn-delete-form-preset" onsubmit="return confirm('Yakin ingin menghapus preset \'{{ $preset->nama_preset }}\'?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn-delete-preset">
                    <i class="fas fa-trash"></i> Hapus
                </button>
            </form>
        </div>
        @endauth
    </div>
    @endforeach
</div>
@else
<div class="empty-state">
    <i class="fas fa-palette"></i>
    <h3>Belum Ada Preset</h3>
    <p>Mulai tambahkan preset pertama Anda sekarang!</p>
    <a href="{{ route('tambahpreset') }}" class="btn-add-preset" style="display: inline-flex; margin-top: 20px;">
        <i class="fas fa-plus"></i> Tambah Preset
    </a>
</div>
@endif
@endsection
