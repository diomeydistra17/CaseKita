
@extends('layouts.app')

@section('title', 'Keranjang Belanja | CaseKita+')

@php
    $cartItems = session('cart', []);

    if (!is_array($cartItems)) {
        $cartItems = [];
    }

    $subtotal = collect($cartItems)->sum(function ($item) {
        $price = (float) data_get($item, 'price', 0);
        $quantity = max(1, (int) data_get($item, 'quantity', 1));

        return $price * $quantity;
    });

    $totalQty = collect($cartItems)->sum(function ($item) {
        return max(1, (int) data_get($item, 'quantity', 1));
    });

    $rupiah = fn ($value) => 'Rp ' . number_format((float) $value, 0, ',', '.');
@endphp

@push('styles')
<style>
:root {
    --ck-navy: #101d32;
    --ck-gold: #d6ad60;
    --ck-cream: #f8f6f1;
}

.ck-cart {
    background: var(--ck-cream);
    padding: 48px 0 72px;
    min-height: 60vh;
}

.ck-title {
    font-family: 'Playfair Display', serif;
    color: var(--ck-navy);
    font-weight: 700;
}

.ck-panel {
    background: #fff;
    border: 1px solid #e9e4d9;
    border-radius: 20px;
    box-shadow: 0 8px 26px rgba(16, 29, 50, .05);
}

.ck-item {
    padding: 22px;
    border-bottom: 1px solid #eee9df;
}

.ck-item:last-child {
    border-bottom: 0;
}

.ck-preview {
    width: 112px;
    height: 140px;
    border-radius: 16px;
    background: linear-gradient(145deg, #f5f0e6, #e6dfd1);
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
    position: relative;
}

.ck-preview img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.ck-phone {
    width: 65px;
    height: 118px;
    border: 4px solid #26364b;
    border-radius: 17px;
    background: linear-gradient(145deg, #d9c08b, #f7f0df);
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 5px 12px #0002;
    padding: 6px;
    text-align: center;
    overflow: hidden;
}

.ck-phone span {
    font-size: 10px;
    font-weight: 700;
    overflow-wrap: anywhere;
    color: #172334;
}

.ck-name {
    color: var(--ck-navy);
    font-weight: 700;
    font-size: 17px;
}

.ck-meta {
    font-size: 13px;
    color: #737b86;
    line-height: 1.8;
}

.ck-price {
    color: var(--ck-navy);
    font-weight: 700;
}

.ck-qty {
    width: 70px;
    border: 1px solid #ddd;
    border-radius: 9px;
    padding: 7px;
    text-align: center;
}

.ck-gold {
    background: var(--ck-gold);
    border: 1px solid var(--ck-gold);
    color: var(--ck-navy);
    font-weight: 700;
    border-radius: 30px;
    padding: 12px 20px;
    text-decoration: none;
    display: inline-block;
    text-align: center;
    transition: .2s;
}

.ck-gold:hover {
    background: #f0d9a7;
    color: var(--ck-navy);
}

.ck-outline {
    border: 1px solid var(--ck-navy);
    color: var(--ck-navy);
    border-radius: 30px;
    padding: 10px 18px;
    text-decoration: none;
    display: inline-block;
    transition: .2s;
}

.ck-outline:hover {
    background: var(--ck-navy);
    color: #fff;
}

.ck-summary {
    padding: 24px;
    position: sticky;
    top: 100px;
}

.ck-line {
    display: flex;
    justify-content: space-between;
    gap: 12px;
    margin: 13px 0;
    color: #68717d;
}

.ck-total {
    border-top: 1px solid #e9e4d9;
    padding-top: 16px;
    margin-top: 16px;
    color: var(--ck-navy);
    font-size: 18px;
    font-weight: 800;
}

.ck-empty-icon {
    font-size: 52px;
}

@media (max-width: 767px) {
    .ck-item {
        padding: 15px;
    }

    .ck-preview {
        width: 86px;
        height: 112px;
    }

    .ck-summary {
        position: static;
        margin-top: 18px;
    }
}
</style>
@endpush

@section('content')
<section class="ck-cart">
    <div class="container">

        {{-- Judul halaman --}}
        <div class="mb-4">
            <div class="text-uppercase small fw-bold mb-2"
                 style="letter-spacing: 2px; color: #b28b43;">
                CASEKITA+ / YOUR ORDER
            </div>

            <h1 class="ck-title mb-2">Keranjang Belanja</h1>

            <p class="text-secondary mb-0">
                Periksa kembali detail casing custom yang sudah kamu buat.
            </p>
        </div>

        {{-- Notifikasi --}}
        @if(session('success'))
            <div class="alert alert-success rounded-3">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger rounded-3">
                {{ $errors->first() }}
            </div>
        @endif

        @if(count($cartItems) > 0)

            <div class="row g-4">

                {{-- Daftar produk --}}
                <div class="col-lg-8">
                    <div class="ck-panel">

                        @foreach($cartItems as $id => $item)

                            @php
                                $name = data_get($item, 'name', 'Custom Phone Case');
                                $price = (float) data_get($item, 'price', 0);
                                $qty = max(1, (int) data_get($item, 'quantity', 1));

                                $image = data_get($item, 'image');

                                $brand = data_get(
                                    $item,
                                    'brand',
                                    data_get($item, 'phone_brand', '')
                                );

                                $model = data_get(
                                    $item,
                                    'model',
                                    data_get($item, 'phone_model', '')
                                );

                                $material = data_get($item, 'material', '');

                                $customText = data_get($item, 'custom_text', '');

                                $designName = data_get(
                                    $item,
                                    'design_name',
                                    'Desain custom'
                                );

                                $textColor = data_get(
                                    $item,
                                    'custom_text_color',
                                    '#172334'
                                );

                                // Menentukan alamat gambar
                                $imageUrl = null;

                                if (is_string($image) && trim($image) !== '') {
                                    if (
                                        \Illuminate\Support\Str::startsWith(
                                            $image,
                                            ['http://', 'https://', 'data:image/']
                                        )
                                    ) {
                                        $imageUrl = $image;
                                    } else {
                                        $imageUrl = asset(ltrim($image, '/'));
                                    }
                                }

                                // Memastikan warna teks berupa kode HEX
                                if (!preg_match('/^#[0-9a-fA-F]{6}$/', $textColor)) {
                                    $textColor = '#172334';
                                }
                            @endphp

                            <div class="ck-item">
                                <div class="row align-items-center g-3">

                                    {{-- Gambar casing --}}
                                    <div class="col-auto">
                                        <div class="ck-preview">

                                            @if($imageUrl)
                                                <img
                                                    src="{{ $imageUrl }}"
                                                    alt="{{ $name }}"
                                                >
                                            @else
                                                <div class="ck-phone">
                                                    <span style="color: {{ $textColor }};">
                                                        {{ $customText ?: 'CaseKita+' }}
                                                    </span>
                                                </div>
                                            @endif

                                        </div>
                                    </div>

                                    {{-- Detail produk --}}
                                    <div class="col">
                                        <div class="ck-name">
                                            {{ $name }}
                                        </div>

                                        <div class="ck-meta">

                                            <div>
                                                <strong>HP:</strong>
                                                {{ trim($brand . ' ' . $model) ?: '-' }}
                                            </div>

                                            <div>
                                                <strong>Bahan:</strong>
                                                {{ $material ?: '-' }}
                                            </div>

                                            <div>
                                                <strong>Desain:</strong>
                                                {{ $designName ?: 'Desain custom' }}
                                            </div>

                                            @if($customText)
                                                <div>
                                                    <strong>Teks pada casing:</strong>
                                                    <span style="color: {{ $textColor }};">
                                                        {{ $customText }}
                                                    </span>
                                                </div>
                                            @endif

                                        </div>

                                        <div class="ck-price mt-2">
                                            {{ $rupiah($price) }}
                                        </div>
                                    </div>

                                    {{-- Jumlah dan hapus --}}
                                    <div class="col-12 col-md-auto">

                                        <div class="d-flex flex-wrap align-items-center gap-2 justify-content-md-end">

                                            {{-- Update jumlah --}}
                                            <form
                                                action="{{ route('cart.update', $id) }}"
                                                method="POST"
                                                class="d-flex align-items-center gap-2"
                                            >
                                                @csrf
                                                @method('PATCH')

                                                <label
                                                    class="small text-muted"
                                                    for="qty-{{ $loop->index }}"
                                                >
                                                    Jumlah
                                                </label>

                                                <input
                                                    id="qty-{{ $loop->index }}"
                                                    class="ck-qty"
                                                    type="number"
                                                    name="quantity"
                                                    min="1"
                                                    max="99"
                                                    value="{{ $qty }}"
                                                    required
                                                >

                                                <button
                                                    class="btn btn-sm btn-outline-secondary rounded-pill"
                                                    type="submit"
                                                >
                                                    Ubah
                                                </button>
                                            </form>

                                            {{-- Hapus produk --}}
                                            <form
                                                action="{{ route('cart.remove', $id) }}"
                                                method="POST"
                                                onsubmit="return confirm('Hapus casing ini dari keranjang?')"
                                            >
                                                @csrf
                                                @method('DELETE')

                                                <button
                                                    class="btn btn-sm btn-link text-danger text-decoration-none"
                                                    type="submit"
                                                >
                                                    Hapus
                                                </button>
                                            </form>

                                        </div>

                                        <div class="text-md-end small mt-2">
                                            <span class="text-muted">Subtotal:</span>
                                            <strong>
                                                {{ $rupiah($price * $qty) }}
                                            </strong>
                                        </div>

                                    </div>

                                </div>
                            </div>

                        @endforeach

                    </div>

                    {{-- Kembali ke studio --}}
                    <div class="mt-3">
                        <a href="{{ route('studio') }}" class="ck-outline">
                            ← Kembali ke Studio Custom
                        </a>
                    </div>
                </div>

                {{-- Ringkasan pesanan --}}
                <div class="col-lg-4">
                    <div class="ck-panel ck-summary">

                        <h5 class="fw-bold mb-3" style="color: var(--ck-navy);">
                            Ringkasan Pesanan
                        </h5>

                        <div class="ck-line">
                            <span>Total produk</span>
                            <strong>{{ $totalQty }} item</strong>
                        </div>

                        <div class="ck-line">
                            <span>Subtotal casing</span>
                            <strong>{{ $rupiah($subtotal) }}</strong>
                        </div>

                        <div class="ck-line">
                            <span>Ongkos kirim</span>
                            <span>Dihitung saat checkout</span>
                        </div>

                        <div class="ck-line ck-total">
                            <span>Total sementara</span>
                            <span>{{ $rupiah($subtotal) }}</span>
                        </div>

                        <a href="{{ route('checkout') }}" class="ck-gold w-100 mt-3">
                            Lanjutkan Checkout →
                        </a>

                        <p class="small text-muted text-center mt-3 mb-0">
                            Pastikan merek, tipe HP, bahan, dan teks custom
                            sudah benar.
                        </p>

                    </div>
                </div>

            </div>

        @else

            {{-- Tampilan keranjang kosong --}}
            <div class="ck-panel text-center p-5">

                <div class="ck-empty-icon">🛒</div>

                <h4 class="fw-bold mt-2" style="color: var(--ck-navy);">
                    Keranjang masih kosong
                </h4>

                <p class="text-secondary">
                    Produk yang kamu tambahkan dari Studio Custom
                    akan tampil di sini.
                </p>

                <a href="{{ route('studio') }}" class="ck-gold">
                    Buat Casing Custom
                </a>

            </div>

        @endif

    </div>
</section>
@endsection
