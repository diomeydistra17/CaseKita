
@extends('layouts.app')

@section('title', 'Checkout | CaseKita+')

@php
    $rupiah = fn ($value) => 'Rp ' . number_format((float) $value, 0, ',', '.');

    $shippingCosts = [
        'regular' => 15000,
        'express' => 25000,
        'pickup' => 0,
    ];

    $selectedShipping = old('shipping_method', 'regular');
    $selectedShippingCost = $shippingCosts[$selectedShipping] ?? 15000;
    $selectedPayment = old('payment_method', 'qris');
@endphp

@push('styles')
<style>
.ck-checkout {
    background: #f8f6f1;
    min-height: 75vh;
    padding: 45px 0 70px;
}

.ck-title {
    color: #101d32;
    font-family: 'Playfair Display', Georgia, serif;
    font-weight: 700;
}

.ck-card {
    background: #fff;
    border: 1px solid #e9e4d9;
    border-radius: 18px;
    box-shadow: 0 8px 26px rgba(16,29,50,.05);
}

.ck-card-body {
    padding: 25px;
}

.ck-section-title {
    color: #101d32;
    font-size: 17px;
    font-weight: 800;
    margin-bottom: 20px;
}

.ck-label {
    color: #26364b;
    font-size: 13px;
    font-weight: 700;
    margin-bottom: 7px;
}

.ck-input {
    border: 1px solid #dfe3e8;
    border-radius: 10px;
    padding: 11px 13px;
    font-size: 13px;
}

.ck-input:focus {
    border-color: #d6ad60;
    box-shadow: 0 0 0 3px rgba(214,173,96,.13);
}

.ck-option {
    display: block;
    border: 1px solid #e2e5e9;
    border-radius: 12px;
    padding: 14px;
    margin-bottom: 10px;
    cursor: pointer;
    transition: .2s;
}

.ck-option:has(input:checked) {
    border: 2px solid #102b49;
    background: #f7f9fb;
}

.ck-option input {
    accent-color: #102b49;
}

.ck-option strong {
    color: #101d32;
    font-size: 13px;
}

.ck-option small {
    color: #737b86;
    display: block;
    font-size: 11px;
    margin: 5px 0 0 24px;
}

.ck-order-item {
    display: flex;
    gap: 13px;
    padding: 15px 0;
    border-bottom: 1px solid #eee9df;
}

.ck-order-item:last-child {
    border-bottom: 0;
}

.ck-order-image {
    width: 76px;
    height: 88px;
    border-radius: 12px;
    object-fit: cover;
    background: #f1eee7;
    flex-shrink: 0;
}

.ck-item-name {
    color: #101d32;
    font-size: 14px;
    font-weight: 800;
}

.ck-item-detail {
    color: #737b86;
    font-size: 11px;
    line-height: 1.7;
}

.ck-summary {
    padding: 23px;
    position: sticky;
    top: 100px;
}

.ck-line {
    display: flex;
    justify-content: space-between;
    gap: 12px;
    color: #68717d;
    font-size: 13px;
    margin: 13px 0;
}

.ck-line strong {
    color: #101d32;
    text-align: right;
}

.ck-total {
    border-top: 1px solid #e9e4d9;
    padding-top: 17px;
    margin-top: 17px;
    font-size: 17px;
    font-weight: 800;
    color: #101d32;
}

.ck-submit {
    background: #d6ad60;
    border: 1px solid #d6ad60;
    border-radius: 30px;
    color: #101d32;
    font-size: 14px;
    font-weight: 800;
    padding: 13px 20px;
    transition: .2s;
}

.ck-submit:hover {
    background: #f0d9a7;
    border-color: #f0d9a7;
    color: #101d32;
}

.ck-payment-info {
    background: #f8f6f1;
    border: 1px solid #e9e4d9;
    border-radius: 12px;
    padding: 15px;
    margin-top: 12px;
    display: none;
}

.ck-payment-info h6 {
    color: #101d32;
    font-weight: 800;
    font-size: 13px;
}

.ck-payment-info p {
    color: #68717d;
    font-size: 12px;
    margin-bottom: 0;
}

@media(max-width:767px) {
    .ck-card-body {
        padding: 18px;
    }

    .ck-summary {
        position: static;
    }
}
</style>
@endpush

@section('content')

<section class="ck-checkout">
    <div class="container">

        {{-- JUDUL --}}
        <div class="mb-4">
            <div class="text-uppercase small fw-bold mb-2"
                 style="letter-spacing:2px;color:#b28b43">
                CASEKITA+ / CHECKOUT
            </div>

            <h1 class="ck-title mb-2">Checkout</h1>

            <p class="text-secondary mb-0">
                Lengkapi informasi pengiriman dan pembayaran pesananmu.
            </p>
        </div>

        {{-- PESAN VALIDASI --}}
        @if($errors->any())
            <div class="alert alert-danger rounded-3">
                <strong>Periksa kembali data yang kamu masukkan:</strong>
                <ul class="mb-0 mt-2">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- PESAN ERROR --}}
        @if(session('error'))
            <div class="alert alert-danger rounded-3">
                {{ session('error') }}
            </div>
        @endif

        <form action="{{ route('checkout.process') }}"
              method="POST"
              id="checkoutForm">

            @csrf

            <div class="row g-4">

                {{-- KOLOM KIRI --}}
                <div class="col-lg-7">

                    {{-- 1. INFORMASI PENERIMA --}}
                    <div class="ck-card ck-card-body mb-4">

                        <h5 class="ck-section-title">
                            1. Informasi Penerima
                        </h5>

                        <div class="mb-3">
                            <label class="ck-label" for="customer_name">
                                Nama Lengkap *
                            </label>

                            <input
                                type="text"
                                class="form-control ck-input"
                                id="customer_name"
                                name="customer_name"
                                value="{{ old('customer_name') }}"
                                placeholder="Masukkan nama penerima"
                                maxlength="100"
                                required
                            >
                        </div>

                        <div class="row g-3">

                            <div class="col-md-6">
                                <label class="ck-label" for="phone">
                                    Nomor WhatsApp *
                                </label>

                                <input
                                    type="tel"
                                    class="form-control ck-input"
                                    id="phone"
                                    name="phone"
                                    value="{{ old('phone') }}"
                                    placeholder="08xxxxxxxxxx"
                                    maxlength="20"
                                    required
                                >
                            </div>

                            <div class="col-md-6">
                                <label class="ck-label" for="email">
                                    Email *
                                </label>

                                <input
                                    type="email"
                                    class="form-control ck-input"
                                    id="email"
                                    name="email"
                                    value="{{ old('email') }}"
                                    placeholder="nama@email.com"
                                    maxlength="100"
                                    required
                                >
                            </div>

                        </div>

                        <div class="mt-3 mb-3">
                            <label class="ck-label" for="address">
                                Alamat Lengkap *
                            </label>

                            <textarea
                                class="form-control ck-input"
                                id="address"
                                name="address"
                                rows="4"
                                maxlength="1000"
                                placeholder="Masukkan nama jalan, nomor rumah, kelurahan, kecamatan, kota, provinsi, dan kode pos."
                                required
                            >{{ old('address') }}</textarea>

                            <small class="text-secondary">
                                Cantumkan kota dan kode pos agar pengiriman lebih mudah.
                            </small>
                        </div>

                    </div>

                    {{-- 2. PENGIRIMAN --}}
                    <div class="ck-card ck-card-body mb-4">

                        <h5 class="ck-section-title">
                            2. Pilih Pengiriman
                        </h5>

                        <label class="ck-option">
                            <div class="d-flex justify-content-between align-items-center gap-2">
                                <span>
                                    <input
                                        type="radio"
                                        name="shipping_method"
                                        value="regular"
                                        {{ $selectedShipping === 'regular' ? 'checked' : '' }}
                                        required
                                    >
                                    <strong class="ms-2">Reguler</strong>
                                </span>
                                <strong>Rp15.000</strong>
                            </div>
                            <small>Estimasi 2–5 hari kerja</small>
                        </label>

                        <label class="ck-option">
                            <div class="d-flex justify-content-between align-items-center gap-2">
                                <span>
                                    <input
                                        type="radio"
                                        name="shipping_method"
                                        value="express"
                                        {{ $selectedShipping === 'express' ? 'checked' : '' }}
                                    >
                                    <strong class="ms-2">Express</strong>
                                </span>
                                <strong>Rp25.000</strong>
                            </div>
                            <small>Estimasi 1–2 hari kerja</small>
                        </label>

                        <label class="ck-option">
                            <div class="d-flex justify-content-between align-items-center gap-2">
                                <span>
                                    <input
                                        type="radio"
                                        name="shipping_method"
                                        value="pickup"
                                        {{ $selectedShipping === 'pickup' ? 'checked' : '' }}
                                    >
                                    <strong class="ms-2">Ambil di Toko</strong>
                                </span>
                                <strong>Gratis</strong>
                            </div>
                            <small>Ambil pesanan secara langsung</small>
                        </label>

                    </div>

                    {{-- 3. METODE PEMBAYARAN --}}
                    <div class="ck-card ck-card-body">

                        <h5 class="ck-section-title">
                            3. Metode Pembayaran
                        </h5>

                        {{-- QRIS MIDTRANS --}}
                        <label class="ck-option">
                            <input
                                type="radio"
                                name="payment_method"
                                value="qris"
                                {{ $selectedPayment === 'qris' ? 'checked' : '' }}
                                required
                            >

                            <strong class="ms-2">QRIS</strong>

                            <small>
                                Pembayaran melalui QRIS menggunakan Midtrans Sandbox.
                            </small>
                        </label>

                        {{-- TRANSFER MANUAL --}}
                        <label class="ck-option">
                            <input
                                type="radio"
                                name="payment_method"
                                value="bank_transfer"
                                {{ $selectedPayment === 'bank_transfer' ? 'checked' : '' }}
                            >

                            <strong class="ms-2">Transfer Bank</strong>

                            <small>
                                Transfer langsung ke rekening resmi CaseKita+.
                                Bukan melalui Midtrans.
                            </small>
                        </label>

                        {{-- COD --}}
                        <label class="ck-option">
                            <input
                                type="radio"
                                name="payment_method"
                                value="cod"
                                {{ $selectedPayment === 'cod' ? 'checked' : '' }}
                            >

                            <strong class="ms-2">Cash on Delivery (COD)</strong>

                            <small>
                                Bayar ketika pesanan diterima.
                            </small>
                        </label>

                        {{-- INFORMASI QRIS --}}
                        <div id="qrisInfo" class="ck-payment-info">
                            <h6>
                                <i class="bi bi-qr-code me-1"></i>
                                Pembayaran QRIS
                            </h6>
                            <p>
                                Setelah menekan tombol Buat Pesanan, kamu akan
                                diarahkan ke halaman pembayaran Midtrans Sandbox.
                                QRIS akan ditampilkan di halaman tersebut.
                            </p>
                        </div>

                        {{-- INFORMASI TRANSFER --}}
                        <div id="bankInfo" class="ck-payment-info">
                            <h6>Transfer Bank Manual</h6>
                            <p>
                                Setelah pesanan dibuat, kamu akan mendapatkan
                                informasi rekening tujuan dan instruksi transfer.
                                Pembayaran akan diverifikasi oleh admin.
                            </p>
                        </div>

                        {{-- INFORMASI COD --}}
                        <div id="codInfo" class="ck-payment-info">
                            <h6>Cash on Delivery</h6>
                            <p>
                                Pembayaran dilakukan ketika pesanan diterima.
                                Pastikan alamat dan nomor WhatsApp sudah benar.
                            </p>
                        </div>

                        @error('payment_method')
                            <div class="text-danger small mt-2">
                                {{ $message }}
                            </div>
                        @enderror

                        {{-- CATATAN --}}
                        <div class="mt-4">
                            <label class="ck-label" for="notes">
                                Catatan Pesanan (Opsional)
                            </label>

                            <textarea
                                class="form-control ck-input"
                                id="notes"
                                name="notes"
                                rows="3"
                                maxlength="500"
                                placeholder="Tambahkan catatan untuk pesananmu"
                            >{{ old('notes') }}</textarea>
                        </div>

                    </div>

                </div>

                {{-- KOLOM KANAN: RINGKASAN --}}
                <div class="col-lg-5">

                    <div class="ck-card ck-summary">

                        <h5 class="ck-section-title mb-2">
                            Ringkasan Pesanan
                        </h5>

                        <div class="small text-secondary mb-2">
                            {{ count($cart) }} jenis produk
                        </div>

                        {{-- DAFTAR PRODUK --}}
                        @foreach($cart as $id => $item)

                            @php
                                $quantity = max(1, (int) ($item['quantity'] ?? 1));
                                $price = (float) ($item['price'] ?? 0);
                                $image = $item['image'] ?? null;

                                $imageUrl = $image
                                    ? (
                                        \Illuminate\Support\Str::startsWith(
                                            $image,
                                            ['http://', 'https://', 'data:']
                                        )
                                            ? $image
                                            : asset($image)
                                    )
                                    : null;
                            @endphp

                            <div class="ck-order-item">

                                @if($imageUrl)
                                    <img
                                        src="{{ $imageUrl }}"
                                        class="ck-order-image"
                                        alt="{{ $item['name'] ?? 'Produk' }}"
                                    >
                                @else
                                    <div class="ck-order-image d-flex align-items-center justify-content-center">
                                        <span class="small fw-bold">
                                            CaseKita+
                                        </span>
                                    </div>
                                @endif

                                <div class="flex-grow-1">

                                    <div class="ck-item-name">
                                        {{ $item['name'] ?? 'Custom Phone Case' }}
                                    </div>

                                    <div class="ck-item-detail">

                                        HP:
                                        {{ trim(($item['brand'] ?? '') . ' ' . ($item['model'] ?? '')) ?: '-' }}
                                        <br>

                                        Bahan:
                                        {{ $item['material'] ?? '-' }}
                                        <br>

                                        Desain:
                                        {{ $item['design_name'] ?? '-' }}
                                        <br>

                                        @if(!empty($item['custom_text']))
                                            Teks:
                                            {{ $item['custom_text'] }}
                                            <br>
                                        @endif

                                        Jumlah: {{ $quantity }}

                                    </div>

                                    <div class="fw-bold small mt-1"
                                         style="color:#101d32">
                                        {{ $rupiah($price * $quantity) }}
                                    </div>

                                </div>
                            </div>

                        @endforeach

                        {{-- TOTAL --}}
                        <div class="mt-3">

                            <div class="ck-line">
                                <span>Subtotal produk</span>
                                <strong>{{ $rupiah($subtotal) }}</strong>
                            </div>

                            <div class="ck-line">
                                <span>Ongkos kirim</span>
                                <strong id="shippingCost">
                                    {{ $rupiah($selectedShippingCost) }}
                                </strong>
                            </div>

                            <div class="ck-line ck-total">
                                <span>Total Pembayaran</span>
                                <strong id="grandTotal">
                                    {{ $rupiah($subtotal + $selectedShippingCost) }}
                                </strong>
                            </div>

                        </div>

                        {{-- TOMBOL --}}
                        <button
                            type="submit"
                            class="ck-submit w-100 mt-3"
                            id="submitButton"
                        >
                            Buat Pesanan →
                        </button>

                        <a
                            href="{{ route('cart.index') }}"
                            class="btn btn-light rounded-pill w-100 mt-2 py-2 small"
                        >
                            ← Kembali ke Keranjang
                        </a>

                        <p class="text-secondary text-center mt-3 mb-0"
                           style="font-size:11px">
                            Pastikan data penerima dan pesanan sudah benar.
                        </p>

                    </div>

                </div>

            </div>
        </form>
    </div>
</section>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    // ==================================
    // 1. PERHITUNGAN ONGKOS KIRIM
    // ==================================

    const subtotal = {{ (float) $subtotal }};

    const costs = {
        regular: 15000,
        express: 25000,
        pickup: 0
    };

    const shippingCost = document.getElementById('shippingCost');
    const grandTotal = document.getElementById('grandTotal');

    function formatRupiah(value) {
        return 'Rp ' + Number(value).toLocaleString('id-ID');
    }

    function updateTotal() {
        const selected = document.querySelector(
            'input[name="shipping_method"]:checked'
        );

        const cost = selected
            ? costs[selected.value]
            : costs.regular;

        shippingCost.textContent = formatRupiah(cost);
        grandTotal.textContent = formatRupiah(subtotal + cost);
    }

    document.querySelectorAll('input[name="shipping_method"]').forEach(function (radio) {
        radio.addEventListener('change', updateTotal);
    });

    updateTotal();


    // ==================================
    // 2. INFORMASI METODE PEMBAYARAN
    // ==================================

    const qrisInfo = document.getElementById('qrisInfo');
    const bankInfo = document.getElementById('bankInfo');
    const codInfo = document.getElementById('codInfo');

    function updatePayment() {

        const selected = document.querySelector(
            'input[name="payment_method"]:checked'
        );

        qrisInfo.style.display = 'none';
        bankInfo.style.display = 'none';
        codInfo.style.display = 'none';

        if (!selected) return;

        if (selected.value === 'qris') {
            qrisInfo.style.display = 'block';
        }

        if (selected.value === 'bank_transfer') {
            bankInfo.style.display = 'block';
        }

        if (selected.value === 'cod') {
            codInfo.style.display = 'block';
        }
    }

    document.querySelectorAll('input[name="payment_method"]').forEach(function (radio) {
        radio.addEventListener('change', updatePayment);
    });

    updatePayment();


    // ==================================
    // 3. VALIDASI FORM
    // ==================================

    const checkoutForm = document.getElementById('checkoutForm');
    const submitButton = document.getElementById('submitButton');

    checkoutForm.addEventListener('submit', function (event) {

        const payment = document.querySelector(
            'input[name="payment_method"]:checked'
        );

        const shipping = document.querySelector(
            'input[name="shipping_method"]:checked'
        );

        if (!payment) {
            event.preventDefault();
            alert('Silakan pilih metode pembayaran.');
            return;
        }

        if (!shipping) {
            event.preventDefault();
            alert('Silakan pilih metode pengiriman.');
            return;
        }

        submitButton.disabled = true;
        submitButton.textContent = 'Memproses Pesanan...';

    });

});
</script>
@endpush
