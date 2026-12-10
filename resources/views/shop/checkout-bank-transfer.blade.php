
@extends('layouts.app')

@section('title', 'Instruksi Transfer | CaseKita+')

@section('content')
<section class="py-5" style="background:#f8f6f1;min-height:75vh">
    <div class="container" style="max-width:700px">

        <div class="bg-white rounded-4 shadow-sm p-4 p-md-5">

            <div class="text-center mb-4">
                <h2 style="color:#101d32;font-family:'Playfair Display',serif">
                    Instruksi Transfer Bank
                </h2>

                <p class="text-secondary">
                    Silakan lakukan pembayaran ke rekening CaseKita+.
                </p>
            </div>

            <div class="alert alert-warning">
                <strong>Status:</strong> Menunggu pembayaran
            </div>

            <p class="small text-secondary mb-1">Nomor Pesanan</p>
            <h5 class="fw-bold">{{ $order->order_number }}</h5>

            <hr>

            <p class="small text-secondary mb-1">Bank Tujuan</p>
            <h6 class="fw-bold">GANTI DENGAN NAMA BANK</h6>

            <p class="small text-secondary mb-1 mt-3">Nomor Rekening</p>
            <h5 class="fw-bold">GANTI DENGAN NOMOR REKENING</h5>

            <p class="small text-secondary mb-1 mt-3">Atas Nama</p>
            <h6 class="fw-bold">GANTI DENGAN NAMA PEMILIK REKENING</h6>

            <hr>

            <div class="d-flex justify-content-between">
                <span>Total Pembayaran</span>
                <strong style="color:#101d32">
                    Rp {{ number_format($order->total, 0, ',', '.') }}
                </strong>
            </div>

            <div class="alert alert-info mt-4 small">
                Setelah melakukan transfer, simpan bukti pembayaran
                dan hubungi admin CaseKita+ untuk proses verifikasi.
                Pesanan akan diproses setelah pembayaran dikonfirmasi.
            </div>

            <a href="{{ route('home') }}"
               class="btn w-100 rounded-pill mt-2"
               style="background:#d6ad60;color:#101d32;font-weight:700">
                Kembali ke Beranda
            </a>

        </div>
    </div>
</section>
@endsection
