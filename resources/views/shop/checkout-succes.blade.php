
@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="mx-auto" style="max-width:750px;">

        <div class="bg-white rounded-4 shadow-sm p-4 p-md-5">

            {{-- STATUS PEMBAYARAN --}}
            <div class="text-center mb-4">
                @if($order->payment_status === 'paid')
                    <div style="font-size:55px;color:#198754;">✓</div>
                    <h2 class="fw-bold text-success">Pembayaran Berhasil</h2>
                    <p class="text-muted">
                        Terima kasih sudah berbelanja di CaseKita+.
                    </p>
                @elseif($order->payment_status === 'failed')
                    <div style="font-size:55px;color:#dc3545;">!</div>
                    <h2 class="fw-bold text-danger">Pembayaran Gagal</h2>
                    <p class="text-muted">
                        Silakan coba lakukan pembayaran kembali.
                    </p>
                @else
                    <div style="font-size:55px;color:#d6ad60;">◷</div>
                    <h2 class="fw-bold" style="color:#d6ad60;">
                        Menunggu Pembayaran
                    </h2>
                    <p class="text-muted">
                        Status pembayaran masih menunggu konfirmasi dari Midtrans.
                    </p>
                @endif
            </div>

            {{-- INFORMASI PESANAN --}}
            <div class="rounded-3 p-3 mb-4" style="background:#f8f6f1;">

                <div class="text-muted small">Nomor Pesanan</div>
                <strong>{{ $order->order_number }}</strong>

                <hr>

                <div class="text-muted small">Status Pembayaran</div>
                <strong>{{ strtoupper($order->payment_status) }}</strong>

                <hr>

                <div class="text-muted small">Total Pembayaran</div>
                <h3 class="fw-bold" style="color:#101d32;">
                    Rp{{ number_format($order->total, 0, ',', '.') }}
                </h3>
            </div>

            {{-- INFORMASI PENERIMA --}}
            <h5 class="fw-bold mb-3">Informasi Penerima</h5>

            <p class="mb-1">
                <strong>{{ data_get($order->customer, 'name', '-') }}</strong>
            </p>

            <p class="mb-1">
                {{ data_get($order->customer, 'phone', '-') }}
            </p>

            <p class="mb-4">
                {{ data_get($order->customer, 'address', '-') }}
            </p>

            {{-- DETAIL PRODUK --}}
            <h5 class="fw-bold mb-3">Detail Produk</h5>

            @foreach($order->items ?? [] as $item)
                <div class="d-flex justify-content-between gap-3 mb-3">

                    <div>
                        <strong>{{ $item['name'] ?? 'Produk' }}</strong>

                        <div class="text-muted small">
                            {{ $item['quantity'] ?? 1 }} ×
                            Rp{{ number_format($item['price'] ?? 0, 0, ',', '.') }}
                        </div>

                        @if(!empty($item['brand']) || !empty($item['model']))
                            <div class="text-muted small">
                                {{ $item['brand'] ?? '' }}
                                {{ $item['model'] ?? '' }}
                            </div>
                        @endif

                        @if(!empty($item['material']))
                            <div class="text-muted small">
                                Bahan: {{ $item['material'] }}
                            </div>
                        @endif

                        @if(!empty($item['custom_text']))
                            <div class="text-muted small">
                                Tulisan custom: {{ $item['custom_text'] }}
                            </div>
                        @endif
                    </div>

                    <strong class="text-nowrap">
                        Rp{{ number_format(
                            ($item['price'] ?? 0) * ($item['quantity'] ?? 1),
                            0, ',', '.'
                        ) }}
                    </strong>

                </div>
            @endforeach

            <hr>

            {{-- RINCIAN PEMBAYARAN --}}
            <div class="d-flex justify-content-between mb-2">
                <span>Subtotal</span>
                <strong>
                    Rp{{ number_format($order->subtotal, 0, ',', '.') }}
                </strong>
            </div>

            <div class="d-flex justify-content-between mb-2">
                <span>Pengiriman ({{ $order->shipping_method }})</span>
                <strong>
                    Rp{{ number_format($order->shipping_cost, 0, ',', '.') }}
                </strong>
            </div>

            <div class="d-flex justify-content-between fs-5 fw-bold mt-3">
                <span>Total</span>
                <span>
                    Rp{{ number_format($order->total, 0, ',', '.') }}
                </span>
            </div>

            {{-- TOMBOL PEMBAYARAN --}}
            @if($order->payment_status !== 'paid')
                <a href="{{ route('checkout.payment', $order->order_number) }}"
                   class="btn w-100 mt-4 py-3 fw-bold"
                   style="background:#d6ad60;color:#101d32;">
                    Kembali ke Pembayaran
                </a>
            @endif

            {{-- KEMBALI KE BERANDA --}}
            <a href="{{ route('home') }}"
               class="btn btn-outline-dark w-100 mt-3">
                Kembali ke Beranda
            </a>

        </div>
    </div>
</div>
@endsection
