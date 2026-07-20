@extends('layouts.app')

@section('title', 'Tambah Produk')

@section('content')
<style>
    .form-container {
        max-width: 700px;
        margin: 0 auto;
        background: rgba(255, 255, 255, 0.03);
        border: 1px solid rgba(255, 0, 0, 0.15);
        border-radius: 20px;
        padding: 40px;
    }

    .form-container h2 {
        font-size: 2rem;
        font-weight: 700;
        margin-bottom: 10px;
        background: linear-gradient(135deg, #ffffff, #ff4444);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .form-container .subtitle {
        color: #888888;
        margin-bottom: 30px;
    }

    .form-group {
        margin-bottom: 25px;
    }

    .form-group label {
        font-weight: 600;
        color: #cccccc;
        margin-bottom: 8px;
        display: block;
    }

    .form-group label i {
        color: #ff0000;
        margin-right: 8px;
    }

    .form-control {
        background: rgba(255, 255, 255, 0.05);
        border: 1px solid rgba(255, 0, 0, 0.2);
        border-radius: 10px;
        padding: 12px 18px;
        color: #ffffff;
        transition: all 0.3s ease;
        width: 100%;
    }

    .form-control:focus {
        background: rgba(255, 255, 255, 0.08);
        border-color: #ff0000;
        box-shadow: 0 0 20px rgba(255, 0, 0, 0.1);
        color: #ffffff;
        outline: none;
    }

    .form-control::placeholder {
        color: #666666;
    }

    .form-control-file {
        background: rgba(255, 255, 255, 0.05);
        border: 2px dashed rgba(255, 0, 0, 0.2);
        border-radius: 10px;
        padding: 30px;
        text-align: center;
        cursor: pointer;
        transition: all 0.3s ease;
        color: #888888;
    }

    .form-control-file:hover {
        border-color: #ff0000;
        background: rgba(255, 0, 0, 0.05);
    }

    .btn-submit {
        background: linear-gradient(135deg, #ff0000, #cc0000);
        color: white;
        border: none;
        padding: 15px 40px;
        border-radius: 10px;
        font-weight: 700;
        font-size: 1.1rem;
        width: 100%;
        transition: all 0.3s ease;
    }

    .btn-submit:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 40px rgba(255, 0, 0, 0.3);
        color: white;
    }

    .btn-back {
        background: transparent;
        color: #888888;
        border: 1px solid #333333;
        padding: 12px 30px;
        border-radius: 10px;
        transition: all 0.3s ease;
        text-decoration: none;
        display: inline-block;
    }

    .btn-back:hover {
        border-color: #ff0000;
        color: #ff0000;
    }

    .alert-danger {
        background: rgba(255, 0, 0, 0.1);
        border: 1px solid rgba(255, 0, 0, 0.3);
        color: #ff4444;
        border-radius: 10px;
        padding: 15px;
        margin-bottom: 20px;
    }
    /* ========== RESPONSIVE TAMBAH ========== */
@media (max-width: 768px) {
    .form-container {
        padding: 25px 20px !important;
    }

    .form-container h2 {
        font-size: 1.5rem !important;
    }

    .form-group {
        margin-bottom: 18px !important;
    }

    .form-control {
        padding: 10px 14px !important;
        font-size: 0.9rem !important;
    }

    .form-control-file {
        padding: 20px !important;
    }

    .form-control-file i {
        font-size: 1.5rem !important;
    }

    .btn-submit {
        padding: 12px 30px !important;
        font-size: 1rem !important;
    }

    .btn-back {
        font-size: 0.85rem !important;
        padding: 8px 18px !important;
    }
}

@media (max-width: 480px) {
    .form-container {
        padding: 15px !important;
    }

    .form-container h2 {
        font-size: 1.2rem !important;
    }

    .form-container .subtitle {
        font-size: 0.85rem !important;
    }

    .form-control {
        font-size: 0.85rem !important;
        padding: 8px 12px !important;
    }

    .btn-submit {
        font-size: 0.9rem !important;
        padding: 10px 20px !important;
    }
}
</style>

<div class="form-container glow-effect">
    <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 20px;">
        <div>
            <h2><i class="fas fa-plus-circle"></i> Tambah Produk</h2>
            <p class="subtitle">Isi informasi produk dengan lengkap</p>
        </div>
        <a href="{{ route('product') }}" class="btn-back">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>

    @if($errors->any())
    <div class="alert-danger">
        <ul style="margin: 0; padding-left: 20px;">
            @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <form action="{{ route('storeproduct') }}" method="POST" enctype="multipart/form-data">
        @csrf
        
        <div class="form-group">
            <label for="nama_product"><i class="fas fa-tag"></i> Nama Produk</label>
            <input type="text" class="form-control" id="nama_product" name="nama_product" placeholder="Masukkan nama produk" required>
        </div>

        <div class="form-group">
            <label for="harga"><i class="fas fa-money-bill-wave"></i> Harga Produk</label>
            <input type="number" class="form-control" id="harga" name="harga" placeholder="Masukkan harga produk" required min="0">
        </div>

        <div class="form-group">
            <label for="informasi_product"><i class="fas fa-info-circle"></i> Informasi Produk</label>
            <textarea class="form-control" id="informasi_product" name="informasi_product" rows="5" placeholder="Deskripsikan produk secara detail" required></textarea>
        </div>

        <div class="form-group">
            <label for="gambar_product"><i class="fas fa-image"></i> Gambar Produk</label>
            <div class="form-control-file" onclick="document.getElementById('gambar_product').click()">
                <i class="fas fa-cloud-upload-alt" style="font-size: 2rem; display: block; margin-bottom: 10px;"></i>
                <span>Klik untuk upload gambar</span>
                <input type="file" class="form-control" id="gambar_product" name="gambar_product" style="display: none;" accept="image/*">
            </div>
        </div>

        <button type="submit" class="btn-submit">
            <i class="fas fa-save"></i> Simpan Produk
        </button>
    </form>
</div>

<script>
    document.getElementById('gambar_product').addEventListener('change', function(e) {
        const fileName = e.target.files[0]?.name || 'Tidak ada file dipilih';
        const label = document.querySelector('.form-control-file span');
        if (label) {
            label.textContent = fileName;
        }
    });
</script>
@endsection