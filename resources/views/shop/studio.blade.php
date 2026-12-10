
@extends('layouts.app')

@section('title', 'Studio Custom | CaseKita+')

@section('content')

@php
    $designs = [
        'marble' => [
            'name' => 'Aesthetic Marble',
            'image' => 'aesthetic_marble (1).jpg',
        ],
        'minimal' => [
            'name' => 'Minimal Mono',
            'image' => 'minimalist_monogram (1).jpg',
        ],
        'floral' => [
            'name' => 'Floral Pastel',
            'image' => 'floral_pastel (1).jpg',
        ],
        'neon' => [
            'name' => 'Neon Wave',
            'image' => 'cyber_neon_wave (1).jpg',
        ],
        'samsung' => [
            'name' => 'Galaxy Black Gold',
            'image' => 'samsung_galaxy_black_gold.jpg',
        ],
        'oppo' => [
            'name' => 'OPPO Mint Pearl',
            'image' => 'oppo_reno_mint_pearl (1).jpg',
        ],
        'xiaomi' => [
            'name' => 'Redmi Techno Orange',
            'image' => 'xiaomi_redmi_techno_orange.jpg',
        ],
        'vivo' => [
            'name' => 'Vivo Aurora',
            'image' => 'vivo_aurora.jpg',
        ],
    ];

    $designData = [];
    foreach ($designs as $key => $item) {
        $designData[$key] = [
            'name' => $item['name'],
            'image' => asset('images/' . $item['image']),
        ];
    }

    $brandDesigns = [
        'Apple' => ['marble', 'minimal', 'floral', 'neon'],
        'Samsung' => ['samsung', 'marble', 'minimal', 'neon'],
        'Xiaomi' => ['xiaomi', 'marble', 'minimal', 'floral'],
        'OPPO' => ['oppo', 'marble', 'minimal', 'floral'],
        'Vivo' => ['vivo', 'marble', 'floral', 'neon'],
        'Lainnya' => ['marble', 'minimal', 'floral', 'neon'],
    ];
@endphp

<style>
    .studio-page {
        background: #f4f6f8;
        min-height: 100vh;
        padding: 28px 0;
    }

    .studio-title {
        color: #101d32;
        font-family: Georgia, serif;
        font-size: 38px;
    }

    .studio-panel {
        background: #fff;
        border-radius: 18px;
        box-shadow: 0 8px 28px rgba(16, 29, 50, .07);
    }

    .studio-preview {
        min-height: 530px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        padding: 25px;
        overflow: hidden;
    }

    .preview-case-wrap {
        width: 100%;
        height: 390px;
        display: flex;
        justify-content: center;
        align-items: center;
        position: relative;
        border-radius: 20px;
        transition: .25s ease;
    }

    #previewCase {
        max-width: 90%;
        max-height: 360px;
        object-fit: contain;
        border-radius: 22px;
        transition: .25s ease;
        filter: drop-shadow(0 12px 15px rgba(0,0,0,.12));
    }

    .preview-hardcase #previewCase {
        border: 5px solid #d9e1e4;
        border-radius: 25px;
    }

    .preview-softcase #previewCase {
        border: 8px solid #d4dedb;
        border-radius: 32px;
    }

    .preview-glasscase #previewCase {
        border: 4px solid #e7d7b4;
        border-radius: 24px;
        box-shadow: 0 0 18px rgba(214,173,96,.35);
    }

    #previewCustomText {
        position: absolute;
        bottom: 12px;
        left: 50%;
        transform: translateX(-50%);
        font-family: Georgia, serif;
        font-weight: bold;
        font-size: 20px;
        text-align: center;
        max-width: 80%;
        overflow-wrap: anywhere;
        text-shadow: 0 1px 4px rgba(255,255,255,.8);
        pointer-events: none;
    }

    .brand-choice {
        border: 1px solid #e5e8ed;
        background: #fff;
        color: #172334;
        border-radius: 10px;
        padding: 10px 5px;
        font-size: 13px;
        font-weight: 600;
        width: 100%;
        transition: .2s;
    }

    .brand-choice.active {
        background: #102b49;
        color: #fff;
        border-color: #102b49;
    }

    .material-choice {
        display: flex;
        align-items: center;
        justify-content: space-between;
        border: 1px solid #e5e8ed;
        border-radius: 10px;
        padding: 12px;
        margin-bottom: 9px;
        cursor: pointer;
        font-size: 13px;
    }

    .material-choice.active {
        border: 2px solid #102b49;
        background: #f7f9fb;
    }

    .design-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 9px;
    }

    .design-option {
        border: 1px solid #e5e8ed;
        background: #fff;
        padding: 5px;
        border-radius: 10px;
        text-align: left;
        width: 100%;
        min-width: 0;
    }

    .design-option.active {
        border: 2px solid #d6ad60;
        background: #fffaf0;
    }

    .design-option img {
        width: 100%;
        height: 75px;
        object-fit: cover;
        border-radius: 7px;
    }

    .design-option span {
        display: block;
        font-size: 10px;
        font-weight: 700;
        color: #172334;
        margin-top: 5px;
        line-height: 1.25;
    }

    .studio-label {
        font-size: 14px;
        font-weight: 700;
        color: #172334;
        margin-bottom: 9px;
    }

    .studio-input {
        border-radius: 10px;
        font-size: 13px;
        padding: 10px 12px;
    }

    .summary-box {
        background: #f4f6f8;
        border-radius: 12px;
        padding: 14px;
        font-size: 12px;
    }

    .summary-row {
        display: flex;
        justify-content: space-between;
        gap: 12px;
        padding: 4px 0;
    }

    .summary-row strong {
        text-align: right;
    }

    .btn-studio {
        background: #102b49;
        color: #fff;
        border: 0;
        border-radius: 9px;
        font-size: 13px;
        font-weight: 700;
        padding: 11px 16px;
    }

    .btn-studio:hover {
        background: #1c4267;
        color: #fff;
    }

    .btn-back-studio {
        background: #edf1f4;
        color: #172334;
        border: 0;
        border-radius: 9px;
        font-size: 13px;
        padding: 11px 16px;
    }

    @media (max-width: 767px) {
        .studio-title { font-size: 30px; }
        .studio-preview { min-height: 390px; }
        .preview-case-wrap { height: 290px; }
        #previewCase { max-height: 260px; }
        .design-option img { height: 65px; }
        .design-option span { font-size: 9px; }
    }
</style>

<div class="studio-page">
    <div class="container">

        {{-- HEADER --}}
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3">
            <div>
                <h1 class="studio-title mb-1">Studio Custom</h1>
                <p class="text-secondary small mb-0">
                    Device picker lengkap untuk iPhone, Samsung, OPPO, Xiaomi, dan Vivo.
                </p>
            </div>

            <div class="bg-white shadow-sm rounded-4 px-3 py-2">
                <small class="fw-semibold">
                    Estimasi total ·
                    <strong id="topTotal">Rp85.000</strong>
                </small>
            </div>
        </div>

        {{-- TAHAP --}}
        <div class="row g-0 rounded-3 overflow-hidden shadow-sm mb-3 text-center">
            <div class="col-3"><div class="p-2 small fw-semibold text-white" style="background:#102b49">1. HP & Bahan</div></div>
            <div class="col-3"><div class="p-2 small fw-semibold text-white" style="background:#102b49">2. Desain</div></div>
            <div class="col-3"><div class="p-2 small fw-semibold text-white" style="background:#102b49">3. Teks</div></div>
            <div class="col-3"><div class="p-2 small fw-semibold bg-white">4. Preview</div></div>
        </div>

        <div class="row g-3">

            {{-- PREVIEW KIRI --}}
            <div class="col-lg-5">
                <div class="studio-panel studio-preview h-100">
                    <div class="preview-case-wrap preview-hardcase" id="previewWrap">
                        <img
                            id="previewCase"
                            src="{{ $designData['marble']['image'] }}"
                            alt="Preview desain casing"
                        >
                        <div id="previewCustomText">Nama Kamu</div>
                    </div>

                    <div class="bg-white shadow-sm rounded-pill px-4 py-2 mt-3">
                        <span class="fw-bold" id="previewDesignName">Aesthetic Marble</span>
                    </div>
                    <p class="text-secondary small mt-2 mb-0" id="previewPhoneName">
                        Apple · Pilih tipe HP
                    </p>
                </div>
            </div>

            {{-- PILIHAN KANAN --}}
            <div class="col-lg-7">
                <div class="studio-panel p-3 p-md-4">

                    {{-- MEREK --}}
                    <h6 class="studio-label">Pilih Merek HP</h6>
                    <div class="row g-2 mb-3" id="brandChoices">
                        @foreach(['Apple', 'Samsung', 'Xiaomi', 'OPPO', 'Vivo', 'Lainnya'] as $brand)
                            <div class="col-4">
                                <button
                                    type="button"
                                    class="brand-choice {{ $brand === 'Apple' ? 'active' : '' }}"
                                    data-brand="{{ $brand }}">
                                    {{ $brand }}
                                </button>
                            </div>
                        @endforeach
                    </div>

                    <input type="hidden" id="phoneBrand" value="Apple">

                    {{-- MODEL --}}
                    <h6 class="studio-label">Pilih Tipe HP</h6>
                    <select class="form-select studio-input mb-3" id="phoneModel">
                        <option value="">Pilih tipe HP</option>
                    </select>
                    <input
                        type="text"
                        class="form-control studio-input mb-3"
                        id="otherModel"
                        placeholder="Masukkan tipe HP"
                        hidden
                    >

                    {{-- BAHAN --}}
                    <h6 class="studio-label">Pilih Bahan Casing</h6>

                    <label class="material-choice active" data-material-label="hardcase">
                        <span>
                            <input type="radio" name="material" value="Hardcase Premium"
                                   data-key="hardcase" data-price="85000" checked>
                            Hardcase Premium
                        </span>
                        <strong>Rp85.000</strong>
                    </label>

                    <label class="material-choice" data-material-label="softcase">
                        <span>
                            <input type="radio" name="material" value="Softcase Anti-Crack"
                                   data-key="softcase" data-price="65000">
                            Softcase Anti-Crack
                        </span>
                        <strong>Rp65.000</strong>
                    </label>

                    <label class="material-choice mb-3" data-material-label="glasscase">
                        <span>
                            <input type="radio" name="material" value="Glasscase Luxury"
                                   data-key="glasscase" data-price="110000">
                            Glasscase Luxury
                        </span>
                        <strong>Rp110.000</strong>
                    </label>

                    {{-- DESAIN --}}
                    <h6 class="studio-label">Pilih Desain <span id="designBrandLabel">Apple</span></h6>
                    <div class="design-grid mb-3" id="designChoices"></div>

                    {{-- TEKS --}}
                    <h6 class="studio-label">Tambahkan Teks</h6>
                    <div class="row g-2 mb-2">
                        <div class="col-6">
                            <label class="form-label small" for="customText">Tulisan</label>
                            <input type="text" class="form-control studio-input"
                                   id="customText" maxlength="25" placeholder="Nama kamu">
                        </div>
                        <div class="col-6">
                            <label class="form-label small" for="customFont">Font</label>
                            <select class="form-select studio-input" id="customFont">
                                <option value="Georgia">Elegant Serif</option>
                                <option value="Arial">Modern Sans</option>
                                <option value="cursive">Handwriting</option>
                                <option value="monospace">Classic</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small" for="customTextColor">Warna tulisan</label>
                        <input type="color" class="form-control form-control-color"
                               id="customTextColor" value="#172334">
                    </div>

                    {{-- RINGKASAN --}}
                    <div class="summary-box mb-3">
                        <div class="summary-row"><span>Tipe HP</span><strong id="summaryPhone">Belum dipilih</strong></div>
                        <div class="summary-row"><span>Bahan</span><strong id="summaryMaterial">Hardcase Premium</strong></div>
                        <div class="summary-row"><span>Desain</span><strong id="summaryDesign">Aesthetic Marble</strong></div>
                        <div class="summary-row"><span>Custom Teks</span><strong id="summaryText">Nama Kamu</strong></div>
                        <hr class="my-2">
                        <div class="summary-row fs-6"><strong>Total</strong><strong id="summaryTotal">Rp85.000</strong></div>
                    </div>

                    {{-- FORM KERANJANG --}}
                    <form method="POST" action="{{ route('cart.add.custom') }}" id="customCartForm">
                        @csrf
                        <input type="hidden" name="phone_brand" id="cartPhoneBrand">
                        <input type="hidden" name="phone_model" id="cartPhoneModel">
                        <input type="hidden" name="material" id="cartMaterial">
                        <input type="hidden" name="custom_text" id="cartCustomText">
                        <input type="hidden" name="custom_text_color" id="cartCustomTextColor">
                        <input type="hidden" name="design" id="cartDesign">
                        <input type="hidden" name="design_name" id="cartDesignName">
                        <input type="hidden" name="image" id="cartImage">

                        <div class="row g-2">
                            <div class="col-4">
                                <button type="button" class="btn-back-studio w-100" id="resetButton">
                                    ← Kembali
                                </button>
                            </div>
                            <div class="col-8">
                                <button type="submit" class="btn-studio w-100">
                                    Tambah ke Keranjang
                                </button>
                            </div>
                        </div>
                    </form>

                    <div id="studioMessage" class="alert alert-danger mt-3 d-none"></div>

                </div>
            </div>
        </div>
    </div>
</div>

<script>
    window.caseKitaDesigns = @json($designData);
    window.caseKitaBrandDesigns = @json($brandDesigns);
</script>
<script src="{{ asset('js/studio.js') }}" defer></script>

@endsection
