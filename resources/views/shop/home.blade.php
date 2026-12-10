
@extends('layouts.app')

@section('title', 'CaseKita+ | Custom Casing HP')

@section('content')

{{-- =====================================================
     HERO SECTION
===================================================== --}}
<section class="text-white py-5" style="background-color: #082b49;">
    <div class="container py-lg-5">
        <div class="row align-items-center g-5">

            <div class="col-lg-6">
                <p class="text-warning fw-bold text-uppercase mb-3">
                    Ekspresikan Gayamu Bersama CaseKita+
                </p>

                <h1 class="display-4 fw-bold mb-4">
                    Ciptakan Casing HP Unikmu dengan Live Preview 3D
                </h1>

                <p class="fs-5 text-light mb-4">
                    Buat casing HP sesuai kepribadianmu.
                    Pilih merek HP, desain, dan jenis casing favoritmu,
                    lalu lihat hasilnya sebelum memesan.
                </p>

                <div class="d-flex flex-wrap gap-3">
                    <a href="{{ route('studio', ['design' => 'custom']) }}"
                       class="btn btn-warning btn-lg fw-bold">
                        Mulai Desain Sekarang
                    </a>

                    <a href="{{ route('gallery') }}"
                       class="btn btn-outline-light btn-lg">
                        Lihat Galeri
                    </a>
                </div>

                <p class="text-warning mt-4 mb-0 fs-5">
                    ★★★★★
                    <span class="text-white fs-6">
                        Desain unik, kualitas terbaik!
                    </span>
                </p>
            </div>

            {{-- GAMBAR HERO --}}
            <div class="col-lg-6">
                <div class="row g-3 align-items-center">

                    <div class="col-4">
                        <img src="{{ asset('images/aesthetic_marble (1).jpg') }}"
                             class="img-fluid rounded-4 shadow w-100"
                             alt="Aesthetic Marble">
                    </div>

                    <div class="col-4">
                        <img src="{{ asset('images/floral_pastel (1).jpg') }}"
                             class="img-fluid rounded-4 shadow w-100"
                             alt="Floral Pastel">
                    </div>

                    <div class="col-4">
                        <img src="{{ asset('images/cyber_neon_wave (1).jpg') }}"
                             class="img-fluid rounded-4 shadow w-100"
                             alt="Cyber Neon Wave">
                    </div>

                </div>

                <div class="text-center mt-4">
                    <a href="{{ route('studio', ['design' => 'custom']) }}"
                       class="btn btn-warning btn-lg fw-bold">
                        Design Your Own →
                    </a>
                </div>
            </div>

        </div>
    </div>
</section>


{{-- =====================================================
     FITUR CASEKITA
===================================================== --}}
<section class="container py-5">
    <div class="row g-3">

        <div class="col-6 col-lg-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <span class="fs-1">🎨</span>
                    <div>
                        <h6 class="fw-bold mb-1">Desain Bebas</h6>
                        <p class="small text-secondary mb-0">
                            Buat desain sesuai kreativitasmu.
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-6 col-lg-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <span class="fs-1">✨</span>
                    <div>
                        <h6 class="fw-bold mb-1">Cetak Berkualitas</h6>
                        <p class="small text-secondary mb-0">
                            Hasil cetak tajam dan menarik.
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-6 col-lg-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <span class="fs-1">💎</span>
                    <div>
                        <h6 class="fw-bold mb-1">Desain Personal</h6>
                        <p class="small text-secondary mb-0">
                            Ekspresikan gaya personalmu.
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-6 col-lg-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <span class="fs-1">🚚</span>
                    <div>
                        <h6 class="fw-bold mb-1">Pengiriman Aman</h6>
                        <p class="small text-secondary mb-0">
                            Pesanan dikemas dengan aman.
                        </p>
                    </div>
                </div>
            </div>
        </div>

    </div>
</section>


{{-- =====================================================
     GALERI DESAIN POPULER
===================================================== --}}
<section class="bg-body-tertiary py-5">
    <div class="container">

        <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
            <div>
                <p class="text-warning fw-bold text-uppercase small mb-2">
                    Koleksi Pilihan
                </p>

                <h2 class="display-6 fw-bold">
                    Galeri Desain Populer
                </h2>

                <p class="text-secondary mb-0">
                    Temukan inspirasi desain casing favoritmu.
                </p>
            </div>

            <a href="{{ route('gallery') }}"
               class="btn btn-dark">
                Lihat Semua Desain
            </a>
        </div>

        <div class="row g-4">

            {{-- AESTHETIC MARBLE --}}
            <div class="col-6 col-lg-3">
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden h-100">

                    <div class="ratio ratio-4x3">
                        <img src="{{ asset('images/aesthetic_marble (1).jpg') }}"
                             class="w-100 h-100 object-fit-cover"
                             alt="Aesthetic Marble">
                    </div>

                    <div class="card-body">
                        <span class="badge bg-light text-dark mb-2">iPhone</span>

                        <h5 class="fw-bold">Aesthetic Marble</h5>

                        <p class="small text-secondary">
                            Motif marmer elegan dengan tampilan premium.
                        </p>

                        <a href="{{ route('studio', ['design' => 'aesthetic-marble']) }}"
                           class="btn btn-dark w-100">
                            Gunakan Desain Ini
                        </a>
                    </div>
                </div>
            </div>

            {{-- CYBER NEON WAVE --}}
            <div class="col-6 col-lg-3">
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden h-100">

                    <div class="ratio ratio-4x3">
                        <img src="{{ asset('images/cyber_neon_wave (1).jpg') }}"
                             class="w-100 h-100 object-fit-cover"
                             alt="Cyber Neon Wave">
                    </div>

                    <div class="card-body">
                        <span class="badge bg-light text-dark mb-2">iPhone</span>

                        <h5 class="fw-bold">Cyber Neon Wave</h5>

                        <p class="small text-secondary">
                            Perpaduan warna neon yang modern dan futuristik.
                        </p>

                        <a href="{{ route('studio', ['design' => 'cyber-neon-wave']) }}"
                           class="btn btn-dark w-100">
                            Gunakan Desain Ini
                        </a>
                    </div>
                </div>
            </div>

            {{-- MINIMALIST MONOGRAM --}}
            <div class="col-6 col-lg-3">
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden h-100">

                    <div class="ratio ratio-4x3">
                        <img src="{{ asset('images/minimalist_monogram (1).jpg') }}"
                             class="w-100 h-100 object-fit-cover"
                             alt="Minimalist Monogram">
                    </div>

                    <div class="card-body">
                        <span class="badge bg-light text-dark mb-2">iPhone</span>

                        <h5 class="fw-bold">Minimalist Monogram</h5>

                        <p class="small text-secondary">
                            Desain simpel, minimalis, dan berkelas.
                        </p>

                        <a href="{{ route('studio', ['design' => 'minimalist-monogram']) }}"
                           class="btn btn-dark w-100">
                            Gunakan Desain Ini
                        </a>
                    </div>
                </div>
            </div>

            {{-- FLORAL PASTEL --}}
            <div class="col-6 col-lg-3">
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden h-100">

                    <div class="ratio ratio-4x3">
                        <img src="{{ asset('images/floral_pastel (1).jpg') }}"
                             class="w-100 h-100 object-fit-cover"
                             alt="Floral Pastel">
                    </div>

                    <div class="card-body">
                        <span class="badge bg-light text-dark mb-2">iPhone</span>

                        <h5 class="fw-bold">Floral Pastel</h5>

                        <p class="small text-secondary">
                            Motif bunga dengan warna lembut dan manis.
                        </p>

                        <a href="{{ route('studio', ['design' => 'floral-pastel']) }}"
                           class="btn btn-dark w-100">
                            Gunakan Desain Ini
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>


{{-- =====================================================
     PILIHAN MEREK HP
===================================================== --}}
<section class="container py-5">

    <div class="mb-4">
        <p class="text-warning fw-bold text-uppercase small mb-2">
            Pilih Perangkatmu
        </p>

        <h2 class="display-6 fw-bold">
            Desain untuk Berbagai Merek HP
        </h2>

        <p class="text-secondary">
            Pilih merek HP agar tipe perangkatmu bisa disesuaikan di Studio.
        </p>
    </div>

    <div class="row g-4">

        {{-- IPHONE --}}
        <div class="col-6 col-lg">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden h-100">

                <div class="ratio ratio-4x3">
                    <img src="{{ asset('images/aesthetic_marble (1).jpg') }}"
                         class="w-100 h-100 object-fit-cover"
                         alt="Apple iPhone">
                </div>

                <div class="card-body">
                    <h5 class="fw-bold">Apple iPhone</h5>

                    <p class="small text-secondary">
                        Casing untuk berbagai seri iPhone.
                    </p>

                    <div class="mb-3">
                        <span class="badge bg-light text-dark">iPhone 11</span>
                        <span class="badge bg-light text-dark">iPhone 12</span>
                        <span class="badge bg-light text-dark">iPhone 13</span>
                        <span class="badge bg-light text-dark">iPhone 14–16</span>
                    </div>

                    <a href="{{ route('studio', ['design' => 'iphone']) }}"
                       class="btn btn-dark w-100">
                        Pilih iPhone
                    </a>
                </div>
            </div>
        </div>

        {{-- SAMSUNG --}}
        <div class="col-6 col-lg">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden h-100">

                <div class="ratio ratio-4x3">
                    <img src="{{ asset('images/samsung_galaxy_black_gold.jpg') }}"
                         class="w-100 h-100 object-fit-cover"
                         alt="Samsung Galaxy">
                </div>

                <div class="card-body">
                    <h5 class="fw-bold">Samsung</h5>

                    <p class="small text-secondary">
                        Casing untuk seri Samsung Galaxy.
                    </p>

                    <div class="mb-3">
                        <span class="badge bg-light text-dark">Galaxy S</span>
                        <span class="badge bg-light text-dark">Galaxy A</span>
                        <span class="badge bg-light text-dark">Galaxy Z</span>
                    </div>

                    <a href="{{ route('studio', ['design' => 'samsung']) }}"
                       class="btn btn-dark w-100">
                        Pilih Samsung
                    </a>
                </div>
            </div>
        </div>

        {{-- OPPO --}}
        <div class="col-6 col-lg">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden h-100">

                <div class="ratio ratio-4x3">
                    <img src="{{ asset('images/oppo_reno_mint_pearl (1).jpg') }}"
                         class="w-100 h-100 object-fit-cover"
                         alt="OPPO">
                </div>

                <div class="card-body">
                    <h5 class="fw-bold">OPPO</h5>

                    <p class="small text-secondary">
                        Casing untuk berbagai seri OPPO.
                    </p>

                    <div class="mb-3">
                        <span class="badge bg-light text-dark">OPPO A</span>
                        <span class="badge bg-light text-dark">Reno</span>
                        <span class="badge bg-light text-dark">Find</span>
                    </div>

                    <a href="{{ route('studio', ['design' => 'oppo']) }}"
                       class="btn btn-dark w-100">
                        Pilih OPPO
                    </a>
                </div>
            </div>
        </div>

        {{-- XIAOMI --}}
        <div class="col-6 col-lg">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden h-100">

                <div class="ratio ratio-4x3">
                    <img src="{{ asset('images/xiaomi_redmi_techno_orange.jpg') }}"
                         class="w-100 h-100 object-fit-cover"
                         alt="Xiaomi Redmi">
                </div>

                <div class="card-body">
                    <h5 class="fw-bold">Xiaomi / Redmi</h5>

                    <p class="small text-secondary">
                        Casing untuk berbagai seri Xiaomi dan Redmi.
                    </p>

                    <div class="mb-3">
                        <span class="badge bg-light text-dark">Redmi</span>
                        <span class="badge bg-light text-dark">Redmi Note</span>
                        <span class="badge bg-light text-dark">POCO</span>
                    </div>

                    <a href="{{ route('studio', ['design' => 'xiaomi']) }}"
                       class="btn btn-dark w-100">
                        Pilih Xiaomi
                    </a>
                </div>
            </div>
        </div>

        {{-- VIVO --}}
        <div class="col-6 col-lg">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden h-100">

                <div class="ratio ratio-4x3">
                    <img src="{{ asset('images/vivo_aurora.jpg') }}"
                         class="w-100 h-100 object-fit-cover"
                         alt="Vivo">
                </div>

                <div class="card-body">
                    <h5 class="fw-bold">Vivo</h5>

                    <p class="small text-secondary">
                        Casing untuk berbagai seri Vivo.
                    </p>

                    <div class="mb-3">
                        <span class="badge bg-light text-dark">V Series</span>
                        <span class="badge bg-light text-dark">Y Series</span>
                        <span class="badge bg-light text-dark">X Series</span>
                    </div>

                    <a href="{{ route('studio', ['design' => 'vivo']) }}"
                       class="btn btn-dark w-100">
                        Pilih Vivo
                    </a>
                </div>
            </div>
        </div>

    </div>
</section>


{{-- =====================================================
     PILIHAN JENIS CASE
===================================================== --}}
<section class="bg-body-tertiary py-5">
    <div class="container">

        <div class="mb-4">
            <p class="text-warning fw-bold text-uppercase small mb-2">
                Pilihan Material
            </p>

            <h2 class="display-6 fw-bold">
                Pilih Jenis Casing Favoritmu
            </h2>

            <p class="text-secondary">
                Temukan bahan casing yang sesuai dengan kebutuhanmu.
            </p>
        </div>

        <div class="row g-4">

            {{-- HARDCASE --}}
            <div class="col-6 col-lg">
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden h-100">

                    <div class="ratio ratio-4x3">
                        <img src="{{ asset('images/hard_case.jpg') }}"
                             class="w-100 h-100 object-fit-cover"
                             alt="Hardcase">
                    </div>

                    <div class="card-body">
                        <h5 class="fw-bold">Hardcase Premium</h5>
                        <h6 class="text-warning fw-bold">Rp85.000</h6>

                        <p class="small text-secondary">
                            Bahan keras dengan bentuk kokoh dan kuat.
                        </p>

                        <a href="{{ route('studio', ['design' => 'custom']) }}"
                           class="btn btn-dark w-100">
                            Pilih Hardcase
                        </a>
                    </div>
                </div>
            </div>

            {{-- SOFTCASE --}}
            <div class="col-6 col-lg">
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden h-100">

                    <div class="ratio ratio-4x3">
                        <img src="{{ asset('images/softcase_sage.jpg') }}"
                             class="w-100 h-100 object-fit-cover"
                             alt="Softcase Anti-Crack">
                    </div>

                    <div class="card-body">
                        <h5 class="fw-bold">Softcase Anti-Crack</h5>
                        <h6 class="text-warning fw-bold">Rp65.000</h6>

                        <p class="small text-secondary">
                            Bahan fleksibel dengan sudut pelindung untuk membantu mengurangi risiko retak akibat benturan.
                        </p>

                        <a href="{{ route('studio', ['design' => 'custom']) }}"
                           class="btn btn-dark w-100">
                            Pilih Softcase
                        </a>
                    </div>
                </div>
            </div>

            {{-- ANTI SHOCK --}}
            <div class="col-6 col-lg">
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden h-100">

                    <div class="ratio ratio-4x3">
                        <img src="{{ asset('images/anti_shock_case.jpg') }}"
                             class="w-100 h-100 object-fit-cover"
                             alt="Anti Shock Case">
                    </div>

                    <div class="card-body">
                        <h5 class="fw-bold">Anti-Shock Case</h5>
                        <h6 class="text-warning fw-bold">Lihat di Studio</h6>

                        <p class="small text-secondary">
                            Perlindungan tambahan pada bagian sudut HP.
                        </p>

                        <a href="{{ route('studio', ['design' => 'custom']) }}"
                           class="btn btn-dark w-100">
                            Pilih Anti-Shock
                        </a>
                    </div>
                </div>
            </div>

            {{-- MATTE --}}
            <div class="col-6 col-lg">
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden h-100">

                    <div class="ratio ratio-4x3">
                        <img src="{{ asset('images/matte_case.jpg') }}"
                             class="w-100 h-100 object-fit-cover"
                             alt="Matte Case">
                    </div>

                    <div class="card-body">
                        <h5 class="fw-bold">Matte Case</h5>
                        <h6 class="text-warning fw-bold">Lihat di Studio</h6>

                        <p class="small text-secondary">
                            Permukaan doff dengan gaya minimalis.
                        </p>

                        <a href="{{ route('studio', ['design' => 'custom']) }}"
                           class="btn btn-dark w-100">
                            Pilih Matte
                        </a>
                    </div>
                </div>
            </div>

            {{-- GLASSCASE --}}
            <div class="col-6 col-lg">
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden h-100">

                    <div class="ratio ratio-4x3">
                        <img src="{{ asset('images/glossy_case.jpg') }}"
                             class="w-100 h-100 object-fit-cover"
                             alt="Glossy Case">
                    </div>

                    <div class="card-body">
                        <h5 class="fw-bold">Glossy Case</h5>
                        <h6 class="text-warning fw-bold">Lihat di Studio</h6>

                        <p class="small text-secondary">
                            Tampilan mengilap dengan kesan mewah.
                        </p>

                        <a href="{{ route('studio', ['design' => 'custom']) }}"
                           class="btn btn-dark w-100">
                            Pilih Glossy
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>


{{-- =====================================================
     TESTIMONI
===================================================== --}}
<section class="py-5" style="background-color: #fff9eb;">
    <div class="container">

        <p class="text-warning fw-bold text-uppercase small mb-2">
            Apa Kata Mereka?
        </p>

        <h2 class="display-6 fw-bold mb-2">
            Testimoni Konsumen
        </h2>

        <p class="text-secondary mb-4">
            Cerita pelanggan yang sudah membuat casing impiannya.
        </p>

        <div class="row g-4">

            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body p-4">
                        <div class="text-warning fs-4 mb-3">★★★★★</div>

                        <p class="text-secondary">
                            "Hasilnya sesuai dengan yang saya inginkan.
                            Desainnya cantik dan kualitas casingnya bagus."
                        </p>

                        <h6 class="fw-bold mb-1">Nadia Amelia</h6>
                        <span class="badge bg-success">Pelanggan</span>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body p-4">
                        <div class="text-warning fs-4 mb-3">★★★★★</div>

                        <p class="text-secondary">
                            "Suka banget karena bisa memilih desain sendiri.
                            Pilihan merek HP-nya juga memudahkan."
                        </p>

                        <h6 class="fw-bold mb-1">Michael Andrew</h6>
                        <span class="badge bg-success">Pelanggan</span>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body p-4">
                        <div class="text-warning fs-4 mb-3">★★★★★</div>

                        <p class="text-secondary">
                            "Banyak pilihan desain dan jenis casing.
                            Proses memilihnya juga mudah."
                        </p>

                        <h6 class="fw-bold mb-1">Clara Nathania</h6>
                        <span class="badge bg-success">Pelanggan</span>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>


{{-- =====================================================
     FAQ
===================================================== --}}
<section class="bg-body-tertiary py-5">
    <div class="container">

        <p class="text-warning fw-bold text-uppercase small mb-2">
            Butuh Bantuan?
        </p>

        <h2 class="display-6 fw-bold mb-4">
            Frequently Asked Questions
        </h2>

        <div class="row g-3">

            <div class="col-md-6">
                <div class="accordion" id="faqLeft">

                    <div class="accordion-item border-0 shadow-sm mb-3">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed fw-semibold"
                                    type="button"
                                    data-bs-toggle="collapse"
                                    data-bs-target="#faq1">
                                Apakah bisa membuat desain sendiri?
                            </button>
                        </h2>

                        <div id="faq1"
                             class="accordion-collapse collapse"
                             data-bs-parent="#faqLeft">
                            <div class="accordion-body text-secondary">
                                Tentu! Kamu dapat memilih desain, warna,
                                dan menambahkan teks melalui fitur Studio Desain.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item border-0 shadow-sm mb-3">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed fw-semibold"
                                    type="button"
                                    data-bs-toggle="collapse"
                                    data-bs-target="#faq2">
                                Apa saja jenis casing yang tersedia?
                            </button>
                        </h2>

                        <div id="faq2"
                             class="accordion-collapse collapse"
                             data-bs-parent="#faqLeft">
                            <div class="accordion-body text-secondary">
                                Tersedia pilihan Hardcase Premium,
                                Softcase Anti-Crack, Anti-Shock, Matte,
                                dan Glossy Case.
                            </div>
                        </div>
                    </div>

                </div>
            </div>

            <div class="col-md-6">
                <div class="accordion" id="faqRight">

                    <div class="accordion-item border-0 shadow-sm mb-3">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed fw-semibold"
                                    type="button"
                                    data-bs-toggle="collapse"
                                    data-bs-target="#faq3">
                                Apakah tersedia untuk semua merek HP?
                            </button>
                        </h2>

                        <div id="faq3"
                             class="accordion-collapse collapse"
                             data-bs-parent="#faqRight">
                            <div class="accordion-body text-secondary">
                                Kami menyediakan pilihan Apple iPhone,
                                Samsung, OPPO, Xiaomi, dan Vivo.
                                Ketersediaan tipe mengikuti pilihan di Studio.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item border-0 shadow-sm mb-3">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed fw-semibold"
                                    type="button"
                                    data-bs-toggle="collapse"
                                    data-bs-target="#faq4">
                                Bagaimana cara memesan casing?
                            </button>
                        </h2>

                        <div id="faq4"
                             class="accordion-collapse collapse"
                             data-bs-parent="#faqRight">
                            <div class="accordion-body text-secondary">
                                Pilih merek dan tipe HP, tentukan desain
                                serta bahan casing di Studio, kemudian
                                lanjutkan pemesanan.
                            </div>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>
</section>


{{-- =====================================================
     CALL TO ACTION
===================================================== --}}
<section class="py-5 text-center text-white"
         style="background-color: #082b49;">

    <div class="container py-4">

        <h2 class="display-5 fw-bold mb-3">
            Wujudkan Casing Impianmu!
        </h2>

        <p class="fs-5 text-light mb-4">
            Mulai berkreasi dan buat casing HP yang mencerminkan
            kepribadianmu sendiri.
        </p>

        <a href="{{ route('studio', ['design' => 'custom']) }}"
           class="btn btn-warning btn-lg fw-bold">
            Mulai Desain Sekarang →
        </a>

    </div>
</section>

@endsection
