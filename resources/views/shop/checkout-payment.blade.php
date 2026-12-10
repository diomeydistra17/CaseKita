@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="mx-auto text-center" style="max-width:650px;">
        <div class="checkout-card bg-white rounded-4 shadow-sm p-4 p-md-5">
            <div style="font-size:55px;">▦</div>

            <h2 class="fw-bold mt-3" style="color:#101d32;">
                Pembayaran QRIS
            </h2>

            <p class="text-muted">
                Pesanan kamu berhasil dibuat. Lanjutkan pembayaran melalui Midtrans.
            </p>

            <div class="rounded-3 p-3 my-4" style="background:#f8f6f1;">
                <div class="text-muted small">Nomor Pesanan</div>
                <strong>{{ $order->order_number }}</strong>

                <hr>

                <div class="text-muted small">Total Pembayaran</div>
                <h3 class="fw-bold" style="color:#101d32;">
                    Rp{{ number_format($order->total, 0, ',', '.') }}
                </h3>

                <div class="text-muted small">Metode Pembayaran</div>
                <strong>QRIS</strong>
            </div>

            @if($order->payment_status === 'paid')
                <div class="alert alert-success">
                    Pembayaran pesanan ini sudah berhasil.
                </div>

                <a href="{{ route('checkout.success', $order->order_number) }}"
                   class="btn btn-success w-100">
                    Lihat Pesanan
                </a>
            @else
                <button type="button"
                        id="pay-button"
                        class="btn w-100 py-3 fw-bold"
                        style="background:#d6ad60;color:#101d32;">
                    Bayar Sekarang
                </button>

                <p id="payment-message" class="small text-muted mt-3">
                    Klik tombol di atas untuk menampilkan QRIS.
                </p>
            @endif

            <a href="{{ route('home') }}"
               class="d-inline-block mt-4 text-decoration-none">
                Kembali ke Beranda
            </a>
        </div>
    </div>
</div>

@if($order->payment_status !== 'paid')
    <script
        src="{{ config('services.midtrans.is_production')
            ? 'https://app.midtrans.com/snap/snap.js'
            : 'https://app.sandbox.midtrans.com/snap/snap.js' }}"
        data-client-key="{{ config('services.midtrans.client_key') }}">
    </script>

    <script>
        document.getElementById('pay-button').addEventListener('click', function () {
            const message = document.getElementById('payment-message');

            if (typeof window.snap === 'undefined') {
                message.textContent = 'Layanan pembayaran belum berhasil dimuat. Silakan muat ulang halaman.';
                return;
            }

            window.snap.pay(@json($order->snap_token), {
                onSuccess: function () {
                    window.location.href = @json(route('checkout.success', $order->order_number));
                },
                onPending: function () {
                    window.location.href = @json(route('checkout.success', $order->order_number));
                },
                onError: function () {
                    message.textContent = 'Pembayaran mengalami kendala. Silakan coba kembali.';
                },
                onClose: function () {
                    message.textContent = 'Jendela pembayaran ditutup. Kamu masih bisa melanjutkan pembayaran dengan menekan tombol Bayar Sekarang.';
                }
            });
        });
    </script>
@endif
@endsection