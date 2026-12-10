
@extends('layouts.app')

@section('title', 'Galeri Desain | CaseKita+')

@php
    $designs = [
        [
            'name' => 'Softcase Anti-Crack',
            'brand' => 'all',
            'category' => 'Softcase',
            'description' => 'Fleksibel dan melindungi sudut HP.',
            'price' => 65000,
            'image' => 'images/softcase_sage.jpg',
            'slug' => 'softcase-anti-crack',
            'keywords' => 'softcase anti crack silicone fleksibel sage hijau',
        ],
        [
            'name' => 'Aesthetic Marble',
            'brand' => 'iphone',
            'category' => 'iPhone',
            'description' => 'Motif marmer elegan dan premium.',
            'price' => 85000,
            'image' => 'images/aesthetic_marble (1).jpg',
            'slug' => 'aesthetic-marble',
            'keywords' => 'iphone aesthetic marble putih marmer premium',
        ],
        [
            'name' => 'Cyber Neon Wave',
            'brand' => 'iphone',
            'category' => 'iPhone',
            'description' => 'Perpaduan warna neon yang modern.',
            'price' => 85000,
            'image' => 'images/cyber_neon_wave (1).jpg',
            'slug' => 'cyber-neon-wave',
            'keywords' => 'iphone cyber neon wave biru ungu glossy',
        ],
        [
            'name' => 'Minimalist Monogram',
            'brand' => 'iphone',
            'category' => 'iPhone',
            'description' => 'Desain minimalis dan elegan.',
            'price' => 85000,
            'image' => 'images/minimalist_monogram (1).jpg',
            'slug' => 'minimalist-monogram',
            'keywords' => 'iphone minimalist monogram putih matte elegan',
        ],
        [
            'name' => 'Floral Pastel',
            'brand' => 'iphone',
            'category' => 'iPhone',
            'description' => 'Motif bunga dengan warna pastel.',
            'price' => 85000,
            'image' => 'images/floral_pastel (1).jpg',
            'slug' => 'floral-pastel',
            'keywords' => 'iphone floral pastel bunga pink soft',
        ],
        [
            'name' => 'Galaxy Black Gold',
            'brand' => 'samsung',
            'category' => 'Samsung',
            'description' => 'Tampilan hitam dengan sentuhan emas.',
            'price' => 85000,
            'image' => 'images/samsung_galaxy_black_gold.jpg',
            'slug' => 'samsung-black-gold',
            'keywords' => 'samsung galaxy black gold hitam emas',
        ],
        [
            'name' => 'Reno Mint Pearl',
            'brand' => 'oppo',
            'category' => 'OPPO',
            'description' => 'Warna mint yang lembut dan menarik.',
            'price' => 85000,
            'image' => 'images/oppo_reno_mint_pearl (1).jpg',
            'slug' => 'oppo-mint-pearl',
            'keywords' => 'oppo reno mint pearl hijau mint',
        ],
        [
            'name' => 'Redmi Techno Orange',
            'brand' => 'xiaomi',
            'category' => 'Xiaomi',
            'description' => 'Desain berani dengan nuansa orange.',
            'price' => 85000,
            'image' => 'images/xiaomi_redmi_techno_orange.jpg',
            'slug' => 'redmi-techno-orange',
            'keywords' => 'xiaomi redmi techno orange hitam orange poco',
        ],
        [
            'name' => 'Vivo Aurora',
            'brand' => 'vivo',
            'category' => 'Vivo',
            'description' => 'Inspirasi warna aurora yang unik.',
            'price' => 85000,
            'image' => 'images/vivo_aurora.jpg',
            'slug' => 'vivo-aurora',
            'keywords' => 'vivo aurora biru ungu v series',
        ],
    ];
@endphp

@push('styles')
<style>
:root {
    --ck-navy: #101d32;
    --ck-gold: #d6ad60;
    --ck-cream: #f8f6f1;
}

.gallery-section {
    background: #fff;
    padding: 55px 0 75px;
}

.gallery-title {
    font-family: 'Playfair Display', serif;
    color: var(--ck-navy);
    font-weight: 700;
}

.gallery-subtitle {
    color: #737b86;
}

.gallery-search {
    border-radius: 12px;
    padding: 13px 16px;
    border: 1px solid #dedede;
}

.gallery-search:focus {
    border-color: var(--ck-gold);
    box-shadow: 0 0 0 .2rem rgba(214,173,96,.15);
}

.filter-btn {
    border-radius: 30px;
    padding: 8px 19px;
    font-size: 13px;
}

.filter-btn.active {
    background: var(--ck-navy);
    color: #fff;
    border-color: var(--ck-navy);
}

.design-card {
    height: 100%;
    border: 1px solid #eee9df;
    border-radius: 18px;
    overflow: hidden;
    transition: transform .25s ease, box-shadow .25s ease;
}

.design-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 12px 28px rgba(16,29,50,.12);
}

.design-image {
    width: 100%;
    aspect-ratio: 4 / 4.5;
    object-fit: cover;
    background: #f4f1eb;
}

.design-image-wrap {
    position: relative;
    overflow: hidden;
    background: #f4f1eb;
}

.design-badge {
    position: absolute;
    top: 12px;
    left: 12px;
    background: #fff;
    color: var(--ck-navy);
    padding: 7px 12px;
    border-radius: 30px;
    font-size: 11px;
    font-weight: 700;
}

.favorite-btn {
    position: absolute;
    top: 10px;
    right: 10px;
    width: 36px;
    height: 36px;
    border: 0;
    border-radius: 50%;
    background: #fff;
    color: #333;
    font-size: 21px;
    line-height: 1;
    display: flex;
    justify-content: center;
    align-items: center;
    cursor: pointer;
}

.favorite-btn.active {
    color: #dc3545;
}

.design-name {
    color: var(--ck-navy);
    font-weight: 700;
    font-size: 16px;
}

.design-description {
    color: #777;
    font-size: 12px;
}

.design-price {
    color: var(--ck-navy);
    font-size: 14px;
    font-weight: 700;
    white-space: nowrap;
}

.design-button {
    background: var(--ck-navy);
    color: #fff;
    border-radius: 30px;
    padding: 10px 14px;
    font-size: 13px;
    font-weight: 600;
    text-decoration: none;
    display: block;
    text-align: center;
    transition: .2s;
}

.design-button:hover {
    background: var(--ck-gold);
    color: var(--ck-navy);
}

.gallery-cta {
    background: linear-gradient(110deg, #101d32, #234b6b);
    border-radius: 22px;
    color: #fff;
    padding: 40px;
}

.gallery-cta .btn {
    border-radius: 30px;
    padding: 12px 24px;
}

#emptyResult {
    padding: 60px 15px;
}

@media (max-width: 575px) {
    .gallery-section {
        padding: 35px 0 55px;
    }

    .gallery-title {
        font-size: 32px;
    }

    .gallery-cta {
        padding: 25px;
    }

    .design-name {
        font-size: 14px;
    }

    .design-description {
        font-size: 11px;
    }

    .design-price {
        font-size: 12px;
    }
}
</style>
@endpush

@section('content')

<section class="gallery-section">
    <div class="container">

        {{-- HEADER --}}
        <div class="mb-4">
            <div class="text-uppercase small fw-bold mb-2"
                 style="letter-spacing: 2px; color: #b28b43;">
                CASEKITA+ / COLLECTION
            </div>

            <h1 class="gallery-title display-4 mb-2">
                Galeri Desain
            </h1>

            <p class="gallery-subtitle mb-0">
                Temukan inspirasi casing untuk iPhone, Samsung, OPPO,
                Xiaomi, dan Vivo.
            </p>
        </div>

        {{-- PENCARIAN --}}
        <div class="row g-2 mb-4">
            <div class="col-md-10">
                <input
                    type="text"
                    id="searchDesign"
                    class="form-control gallery-search"
                    placeholder="Cari desain, warna, merek, atau tema..."
                >
            </div>

            <div class="col-md-2 d-grid">
                <button
                    type="button"
                    class="btn btn-dark rounded-pill"
                    id="searchButton"
                >
                    Cari Desain
                </button>
            </div>
        </div>

        {{-- FILTER MEREK --}}
        <div class="d-flex flex-wrap gap-2 mb-4" id="filterButtons">

            <button type="button"
                    class="btn btn-dark btn-sm filter-btn active"
                    data-filter="all">
                Semua
            </button>

            <button type="button"
                    class="btn btn-outline-dark btn-sm filter-btn"
                    data-filter="iphone">
                iPhone
            </button>

            <button type="button"
                    class="btn btn-outline-dark btn-sm filter-btn"
                    data-filter="samsung">
                Samsung
            </button>

            <button type="button"
                    class="btn btn-outline-dark btn-sm filter-btn"
                    data-filter="oppo">
                OPPO
            </button>

            <button type="button"
                    class="btn btn-outline-dark btn-sm filter-btn"
                    data-filter="xiaomi">
                Xiaomi
            </button>

            <button type="button"
                    class="btn btn-outline-dark btn-sm filter-btn"
                    data-filter="vivo">
                Vivo
            </button>

        </div>

        {{-- JUMLAH HASIL --}}
        <div class="small text-secondary mb-3" id="resultCount">
            Menampilkan {{ count($designs) }} desain
        </div>

        {{-- DAFTAR DESAIN --}}
        <div class="row g-4" id="designList">

            @foreach($designs as $design)

                <div
                    class="col-6 col-lg-3 design-item"
                    data-brand="{{ $design['brand'] }}"
                    data-search="{{ strtolower($design['name'] . ' ' . $design['category'] . ' ' . $design['description'] . ' ' . $design['keywords']) }}"
                >

                    <div class="card design-card">

                        {{-- GAMBAR --}}
                        <div class="design-image-wrap">

                            <img
                                src="{{ asset($design['image']) }}"
                                class="design-image"
                                alt="{{ $design['name'] }}"
                                loading="lazy"
                                onerror="this.onerror=null; this.src='{{ asset('images/softcase_sage.jpg') }}';"
                            >

                            <span class="design-badge">
                                {{ $design['category'] }}
                            </span>

                            <button
                                type="button"
                                class="favorite-btn"
                                aria-label="Tambahkan ke favorit"
                                aria-pressed="false"
                                title="Favorit"
                            >
                                ♡
                            </button>

                        </div>

                        {{-- INFORMASI DESAIN --}}
                        <div class="card-body p-3">

                            <h6 class="design-name mb-1">
                                {{ $design['name'] }}
                            </h6>

                            <div class="d-flex justify-content-between align-items-start gap-2 mb-3">

                                <small class="design-description">
                                    {{ $design['description'] }}
                                </small>

                                <span class="design-price">
                                    Rp{{ number_format($design['price'], 0, ',', '.') }}
                                </span>

                            </div>

                            <a
                                href="{{ route('studio', ['design' => $design['slug']]) }}"
                                class="design-button"
                            >
                                Gunakan Desain Ini
                            </a>

                        </div>

                    </div>

                </div>

            @endforeach

        </div>

        {{-- HASIL KOSONG --}}
        <div id="emptyResult" class="text-center d-none">

            <div style="font-size: 48px;">🔍</div>

            <h4 class="fw-bold mt-3" style="color: var(--ck-navy);">
                Desain tidak ditemukan
            </h4>

            <p class="text-secondary">
                Coba gunakan kata kunci atau pilih merek HP lainnya.
            </p>

            <button
                type="button"
                class="btn btn-outline-dark rounded-pill"
                id="resetFilter"
            >
                Tampilkan Semua Desain
            </button>

        </div>

        {{-- CTA STUDIO CUSTOM --}}
        <div class="gallery-cta mt-5">

            <div class="row align-items-center">

                <div class="col-lg-9">

                    <h2 class="fw-semibold mb-2">
                        Punya Ide Desain Sendiri?
                    </h2>

                    <p class="text-light mb-0">
                        Buat casing sesuai keinginanmu melalui Studio Custom
                        dan lihat preview desain secara langsung.
                    </p>

                </div>

                <div class="col-lg-3 text-lg-end mt-3 mt-lg-0">

                    <a
                        href="{{ route('studio') }}"
                        class="btn btn-warning fw-bold"
                    >
                        Buka Studio →
                    </a>

                </div>

            </div>

        </div>

    </div>
</section>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const searchInput = document.getElementById('searchDesign');
    const searchButton = document.getElementById('searchButton');
    const filterButtons = document.querySelectorAll('.filter-btn');
    const cards = document.querySelectorAll('.design-item');
    const emptyResult = document.getElementById('emptyResult');
    const resultCount = document.getElementById('resultCount');
    const resetButton = document.getElementById('resetFilter');

    let selectedBrand = 'all';

    function filterDesign() {

        const keyword = searchInput.value.toLowerCase().trim();
        let visibleCount = 0;

        cards.forEach(function (card) {

            const brand = card.dataset.brand;
            const searchText = card.dataset.search.toLowerCase();

            const matchBrand =
                selectedBrand === 'all' ||
                brand === selectedBrand ||
                brand === 'all';

            const matchSearch =
                searchText.includes(keyword);

            const isVisible = matchBrand && matchSearch;

            card.classList.toggle('d-none', !isVisible);

            if (isVisible) {
                visibleCount++;
            }

        });

        emptyResult.classList.toggle('d-none', visibleCount !== 0);

        resultCount.textContent =
            'Menampilkan ' + visibleCount + ' desain';

    }

    // Pencarian langsung
    searchInput.addEventListener('input', filterDesign);

    searchButton.addEventListener('click', filterDesign);

    searchInput.addEventListener('keydown', function (event) {
        if (event.key === 'Enter') {
            filterDesign();
        }
    });

    // Filter merek
    filterButtons.forEach(function (button) {

        button.addEventListener('click', function () {

            selectedBrand = this.dataset.filter;

            filterButtons.forEach(function (btn) {
                btn.classList.remove('btn-dark', 'active');
                btn.classList.add('btn-outline-dark');
            });

            this.classList.remove('btn-outline-dark');
            this.classList.add('btn-dark', 'active');

            filterDesign();

        });

    });

    // Tombol favorit
    document.querySelectorAll('.favorite-btn').forEach(function (button) {

        button.addEventListener('click', function () {

            const isFavorite = this.classList.toggle('active');

            this.innerHTML = isFavorite ? '♥' : '♡';

            this.setAttribute('aria-pressed', isFavorite ? 'true' : 'false');

        });

    });

    // Reset filter
    resetButton.addEventListener('click', function () {

        searchInput.value = '';
        selectedBrand = 'all';

        filterButtons.forEach(function (btn) {

            btn.classList.remove('btn-dark', 'active');
            btn.classList.add('btn-outline-dark');

            if (btn.dataset.filter === 'all') {
                btn.classList.remove('btn-outline-dark');
                btn.classList.add('btn-dark', 'active');
            }

        });

        filterDesign();

    });

});
</script>
@endpush
