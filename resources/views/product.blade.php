@extends('layouts.app')

@section('title', 'Product')

@section('content')
<style>
    .product-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
        padding-bottom: 15px;
        border-bottom: 2px solid rgba(255, 0, 0, 0.1);
        flex-wrap: wrap;
        gap: 10px;
    }

    .product-header h2 {
        font-size: 1.5rem;
        font-weight: 700;
        background: linear-gradient(135deg, #ffffff, #ff4444);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        margin: 0;
    }

    .btn-add-product {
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

    .btn-add-product:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 30px rgba(255, 0, 0, 0.3);
        color: white;
    }

    .product-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
        gap: 20px;
        margin-top: 15px;
    }

    .product-card {
        background: rgba(255, 255, 255, 0.03);
        border: 1px solid rgba(255, 0, 0, 0.15);
        border-radius: 12px;
        overflow: hidden;
        transition: all 0.3s ease;
        position: relative;
    }

    .product-card:hover {
        transform: translateY(-5px);
        border-color: rgba(255, 0, 0, 0.4);
        box-shadow: 0 15px 40px rgba(255, 0, 0, 0.1);
        background: rgba(255, 255, 255, 0.05);
    }

    .product-clickable {
        cursor: pointer;
    }

    /* GAMBAR LEBIH KECIL */
    .product-image-wrapper {
        width: 100%;
        aspect-ratio: 1 / 1;
        overflow: hidden;
        background: #1a0a0a;
        border-bottom: 1px solid rgba(255, 0, 0, 0.1);
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .product-image {
        width: 100%;
        height: 100%;
        object-fit: contain;
        object-position: center;
        background: #0a0a0a;
    }

    .product-image-placeholder {
        width: 100%;
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #1a0a0a;
    }

    .product-image-placeholder i {
        font-size: 3rem;
        color: #333;
    }

    .product-info {
        padding: 12px 15px;
    }

    .product-name {
        font-size: 0.95rem;
        font-weight: 600;
        margin-bottom: 5px;
        color: #ffffff;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .product-price {
        font-size: 1.1rem;
        font-weight: 700;
        color: #ff0000;
        margin-bottom: 5px;
    }

    .product-price::before {
        content: 'Rp ';
    }

    .product-card .badge-product {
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

    .product-actions {
        padding: 8px 15px 15px 15px;
        display: flex;
        gap: 8px;
        border-top: 1px solid rgba(255, 0, 0, 0.1);
    }

    .btn-edit {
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

    .btn-edit:hover {
        background: rgba(255, 165, 0, 0.3);
    }

    .btn-delete {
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

    .btn-delete:hover {
        background: rgba(255, 0, 0, 0.3);
    }

    .btn-delete-form {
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

    /* ========== RESPONSIVE PRODUCT ========== */
    @media (max-width: 768px) {
        .product-grid {
            grid-template-columns: repeat(2, 1fr) !important;
            gap: 12px !important;
        }

        .product-header h2 {
            font-size: 1.2rem !important;
        }

        .btn-add-product {
            font-size: 0.75rem !important;
            padding: 6px 14px !important;
        }

        .product-name {
            font-size: 0.85rem !important;
        }

        .product-price {
            font-size: 0.95rem !important;
        }

        .product-actions {
            flex-direction: column !important;
            gap: 5px !important;
            padding: 8px 12px 12px 12px !important;
        }

        .btn-edit, .btn-delete {
            font-size: 0.7rem !important;
            padding: 5px 8px !important;
        }

        .product-card .badge-product {
            font-size: 0.6rem !important;
            padding: 2px 10px !important;
            top: 8px;
            right: 8px;
        }
    }

    @media (max-width: 480px) {
        .product-grid {
            grid-template-columns: repeat(2, 1fr) !important;
            gap: 10px !important;
        }

        .product-info {
            padding: 8px 10px !important;
        }

        .product-name {
            font-size: 0.75rem !important;
        }

        .product-price {
            font-size: 0.85rem !important;
        }

        .product-actions {
            flex-direction: row !important;
            gap: 5px !important;
            padding: 6px 8px 10px 8px !important;
        }

        .btn-edit, .btn-delete {
            font-size: 0.6rem !important;
            padding: 4px 6px !important;
        }

        .product-header h2 {
            font-size: 1rem !important;
        }

        .btn-add-product {
            font-size: 0.65rem !important;
            padding: 5px 10px !important;
        }

        .btn-add-product i {
            font-size: 0.7rem !important;
        }

        .product-image-placeholder i {
            font-size: 2rem !important;
        }

        .product-card .badge-product {
            font-size: 0.5rem !important;
            padding: 2px 8px !important;
            top: 5px;
            right: 5px;
        }
    }
</style>

<div class="product-header">
    <h2><i class="fas fa-box"></i> Katalog Produk</h2>
    @auth
    <a href="/tambah-produk" class="btn-add-product">
        <i class="fas fa-plus"></i> Tambah Produk
    </a>
    @endauth
</div>

@if(session('success'))
<div class="alert-success">
    <i class="fas fa-check-circle"></i>
    {{ session('success') }}
</div>
@endif

@if(isset($products) && $products->count() > 0)
<div class="product-grid">
    @foreach($products as $product)
    <div class="product-card glow-effect">
        <!-- Bagian yang bisa diklik untuk ke detail -->
        <div class="product-clickable" onclick="window.location='{{ route('detailproduct', $product->id) }}'">
            <!-- GAMBAR KOTAK -->
            <div class="product-image-wrapper">
                @if($product->gambar_product)
                <img src="{{ asset('storage/'.$product->gambar_product) }}" alt="{{ $product->nama_product }}" class="product-image">
                @else
                <div class="product-image-placeholder">
                    <i class="fas fa-image"></i>
                </div>
                @endif
            </div>
            <div class="product-info">
                <div class="product-name">{{ $product->nama_product }}</div>
                <div class="product-price">{{ number_format($product->harga, 0, ',', '.') }}</div>
            </div>
            <span class="badge-product"><i class="fas fa-shopping-cart"></i> Beli</span>
        </div>
        
        <!-- Tombol Edit dan Hapus -->
         @auth
        <div class="product-actions">
            <a href="{{ route('editproduct', $product->id) }}" class="btn-edit">
                <i class="fas fa-edit"></i> Edit
            </a>
            <form action="{{ route('deleteproduct', $product->id) }}" method="POST" class="btn-delete-form" onsubmit="return confirm('Yakin ingin menghapus produk \'{{ $product->nama_product }}\'?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn-delete">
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
    <i class="fas fa-box-open"></i>
    <h3>Belum Ada Produk</h3>
    <p>Mulai tambahkan produk pertama Anda sekarang!</p>
    <a href="{{ route('tambahproduct') }}" class="btn-add-product" style="display: inline-flex; margin-top: 20px;">
        <i class="fas fa-plus"></i> Tambah Produk
    </a>
</div>
@endif
@endsection