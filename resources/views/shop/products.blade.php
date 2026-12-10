
@extends('layouts.app')

@section('content')

@php
    use Illuminate\Support\Str;

    /*
    |--------------------------------------------------------------------------
    | PEMETAAN GAMBAR PRODUK
    |--------------------------------------------------------------------------
    | Nama gambar diambil dari daftar public/images yang pernah kamu tunjukkan.
    | Ekstensi akan dicari otomatis.
    */

    $findImage = function ($fileNames) {
        $extensions = ['jpg', 'jpeg', 'png', 'webp'];

        foreach ($fileNames as $fileName) {
            foreach ($extensions as $extension) {
                $path = 'images/' . $fileName . '.' . $extension;

                if (file_exists(public_path($path))) {
                    return asset($path);
                }
            }
        }

        return null;
    };

    $getProductImage = function ($product) use ($findImage) {

        $name = Str::lower($product->name ?? '');
        $category = Str::lower($product->category ?? '');
        $search = $name . ' ' . $category;

        $images = [];

        // Desain khusus
        if (Str::contains($search, ['cyber', 'neon'])) {
            $images = ['cyber_neon_wave (1)'];
        }

        elseif (Str::contains($search, ['minimalist', 'monogram'])) {
            $images = ['minimalist_monogram (1)'];
        }

        elseif (Str::contains($search, ['floral', 'flower', 'bunga'])) {
            $images = ['floral_pastel (1)', '02-floral-pink'];
        }

        elseif (Str::contains($search, ['samsung', 'galaxy'])) {
            $images = ['samsung_galaxy_black_gold', '03-navy-gold'];
        }

        elseif (Str::contains($search, ['oppo', 'reno'])) {
            $images = ['oppo_reno_mint_pearl (1)', 'oppo'];
        }

        elseif (Str::contains($search, ['xiaomi', 'redmi'])) {
            $images = ['xiaomi_redmi_techno_orange', 'xiaomi_redmi'];
        }

        elseif (Str::contains($search, ['vivo'])) {
            $images = ['vivo_aurora', 'vivo'];
        }

        // Gambar berdasarkan jenis casing
        elseif (
            Str::contains($search, ['anti-shock', 'antishock', 'anti shock'])
        ) {
            $images = ['anti_shock_case', 'anti_shock_clear (1)'];
        }

        elseif (Str::contains($search, ['glasscase', 'glass case'])) {
            $images = [
                'glasscase_gold_floral (1)',
                '01-marble-gold',
                'glossy_case'
            ];
        }

        elseif (Str::contains($search, ['softcase', 'soft case', 'silicone'])) {
            $images = [
                'softcase_sage',
                'soft_silicone_case',
                'floral_pastel (1)'
            ];
        }

        elseif (Str::contains($search, ['hardcase', 'hard case'])) {
            $images = [
                'hardcase_premium_marble (1)',
                'aesthetic_marble (1)',
                '01-marble-gold',
                'hard_case'
            ];
        }

        else {
            $images = [
                'aesthetic_marble (1)',
                '01-marble-gold',
                '03-navy-gold'
            ];
        }

        // Cari gambar yang benar-benar tersedia
        $matchedImage = $findImage($images);

        if ($matchedImage) {
            return $matchedImage;
        }

        // Gunakan image_url database jika gambar khusus tidak ditemukan
        $databaseImage = $product->image_url;

        if (Str::startsWith($databaseImage ?? '', ['http://', 'https://'])) {
            return $databaseImage;
        }

        if (!empty($databaseImage)) {
            $databasePath = public_path(ltrim($databaseImage, '/'));

            if (file_exists($databasePath)) {
                return asset(ltrim($databaseImage, '/'));
            }
        }

        // Gambar cadangan
        return $findImage([
            'glossy_case',
            'hard_case',
            'soft_silicone_case'
        ]);
    };
@endphp

<style>
    .catalog-page {
        background: #f8f6f1;
        min-height: 100vh;
        padding: 45px 0 70px;
    }

    .catalog-heading {
        text-align: center;
        margin-bottom: 30px;
    }

    .catalog-heading h1 {
        color: #101d32;
        font-family: 'Playfair Display', serif;
        font-size: 46px;
        font-weight: 700;
        margin-bottom: 12px;
    }

    .catalog-heading p {
        color: #666;
        font-size: 17px;
    }

    .catalog-divider {
        width: 180px;
        height: 2px;
        background: #d6ad60;
        margin: 22px auto 30px;
    }

    /* Filter kategori */
    .category-filters {
        display: flex;
        justify-content: center;
        flex-wrap: wrap;
        gap: 12px;
        margin-bottom: 32px;
    }

    .category-btn {
        border: 1px solid #101d32;
        background: transparent;
        color: #101d32;
        border-radius: 30px;
        padding: 10px 25px;
        font-size: 15px;
        font-weight: 600;
        transition: .3s;
    }

    .category-btn:hover,
    .category-btn.active {
        background: #101d32;
        color: white;
    }

    /* Kartu produk */
    .product-card {
        background: white;
        border: 1px solid #eee8df;
        border-radius: 15px;
        overflow: hidden;
        height: 100%;
        display: flex;
        flex-direction: column;
        box-shadow: 0 4px 12px rgba(16,29,50,.08);
        transition: .3s ease;
    }

    .product-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 9px 22px rgba(16,29,50,.14);
    }

    .product-image-wrapper {
        height: 245px;
        width: 100%;
        position: relative;
        overflow: hidden;
        background: #f0ece5;
    }

    .product-image {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform .4s ease;
    }

    .product-card:hover .product-image {
        transform: scale(1.05);
    }

    .product-category {
        position: absolute;
        top: 13px;
        left: 13px;
        background: #f0d9a7;
        color: #101d32;
        border-radius: 20px;
        padding: 7px 15px;
        font-size: 12px;
        font-weight: 700;
    }

    .product-info {
        padding: 15px;
        display: flex;
        flex-direction: column;
        flex: 1;
    }

    .product-name {
        color: #101d32;
        font-size: 17px;
        font-weight: 700;
        line-height: 1.4;
        min-height: 46px;
        margin-bottom: 5px;
    }

    .product-price {
        color: #a87920;
        font-size: 21px;
        font-weight: 800;
        margin-bottom: 7px;
    }

    .product-stock {
        color: #198044;
        font-size: 13px;
        font-weight: 600;
        margin-bottom: 14px;
    }

    .product-stock.out {
        color: #dc3545;
    }

    .product-actions {
        margin-top: auto;
    }

    .btn-custom {
        width: 100%;
        border: 1px solid #101d32;
        background: transparent;
        color: #101d32;
        border-radius: 9px;
        padding: 9px 10px;
        font-size: 14px;
        font-weight: 700;
        margin-bottom: 8px;
        transition: .3s;
        text-decoration: none;
        display: block;
        text-align: center;
    }

    .btn-custom:hover {
        background: #f0d9a7;
        color: #101d32;
    }

    .btn-cart {
        width: 100%;
        border: 1px solid #101d32;
        background: #101d32;
        color: white;
        border-radius: 9px;
        padding: 10px;
        font-size: 14px;
        font-weight: 700;
        transition: .3s;
    }

    .btn-cart:hover {
        background: #d6ad60;
        border-color: #d6ad60;
        color: #101d32;
    }

    .btn-cart:disabled {
        background: #999;
        border-color: #999;
        cursor: not-allowed;
    }

    .empty-products {
        text-align: center;
        padding: 55px 15px;
        color: #777;
        background: white;
        border-radius: 15px;
    }

    @media (max-width: 1199px) {
        .product-image-wrapper {
            height: 220px;
        }
    }

    @media (max-width: 767px) {
        .catalog-page {
            padding: 30px 0 50px;
        }

        .catalog-heading h1 {
            font-size: 34px;
        }

        .catalog-heading p {
            font-size: 15px;
        }

        .product-image-wrapper {
            height: 190px;
        }

        .product-info {
            padding: 11px;
        }

        .product-name {
            font-size: 15px;
        }

        .product-price {
            font-size: 18px;
        }

        .category-btn {
            padding: 8px 16px;
            font-size: 13px;
        }

        .btn-custom,
        .btn-cart {
            font-size: 12px;
        }
    }
</style>

<div class="catalog-page">

    <div class="container-fluid px-4 px-lg-5">

        {{-- HEADER --}}
        <div class="catalog-heading">

            <h1>Katalog CaseKita+</h1>

            <p>
                Temukan casing HP favoritmu dengan berbagai pilihan desain,
                bahan, dan tampilan yang menarik.
            </p>

            <div class="catalog-divider"></div>

        </div>

        {{-- FILTER KATEGORI --}}
        <div class="category-filters">

            <button type="button"
                class="category-btn active"
                data-filter="all">
                Semua Produk
            </button>

            <button type="button"
                class="category-btn"
                data-filter="hardcase">
                Hardcase
            </button>

            <button type="button"
                class="category-btn"
                data-filter="softcase">
                Softcase
            </button>

            <button type="button"
                class="category-btn"
                data-filter="anti-shock">
                Anti-Shock
            </button>

            <button type="button"
                class="category-btn"
                data-filter="glasscase">
                Glasscase
            </button>

        </div>

        {{-- PRODUK --}}
        <div class="row g-4" id="productGrid">

            @forelse($products as $product)

                @php
                    $category = Str::lower($product->category ?? '');

                    if (Str::contains($category, 'hardcase')) {
                        $categoryKey = 'hardcase';
                    } elseif (Str::contains($category, 'softcase')) {
                        $categoryKey = 'softcase';
                    } elseif (
                        Str::contains($category, ['anti-shock', 'antishock', 'anti shock'])
                    ) {
                        $categoryKey = 'anti-shock';
                    } elseif (Str::contains($category, 'glasscase')) {
                        $categoryKey = 'glasscase';
                    } else {
                        $categoryKey = 'other';
                    }

                    $productImage = $getProductImage($product);
                @endphp

                <div
                    class="col-6 col-md-4 col-lg-3 product-item"
                    data-category="{{ $categoryKey }}"
                >

                    <div class="product-card">

                        {{-- GAMBAR --}}
                        <div class="product-image-wrapper">

                            @if($productImage)
                                <img
                                    src="{{ $productImage }}"
                                    alt="Casing {{ $product->name }}"
                                    class="product-image"
                                    loading="lazy"
                                >
                            @else
                                <div class="w-100 h-100 d-flex align-items-center justify-content-center text-muted">
                                    Gambar belum tersedia
                                </div>
                            @endif

                            <span class="product-category">
                                {{ $product->category }}
                            </span>

                        </div>

                        {{-- DETAIL --}}
                        <div class="product-info">

                            <h5 class="product-name">
                                {{ $product->name }}
                            </h5>

                            <div class="product-price">
                                Rp {{ number_format($product->price, 0, ',', '.') }}
                            </div>

                            @if($product->stock > 0)
                                <div class="product-stock">
                                    ✓ Stok tersedia: {{ $product->stock }}
                                </div>
                            @else
                                <div class="product-stock out">
                                    Stok habis
                                </div>
                            @endif

                            {{-- TOMBOL --}}
                            <div class="product-actions">

                                <a
                                    href="{{ route('studio', $product->slug) }}"
                                    class="btn-custom"
                                >
                                    ◉ Custom Desain
                                </a>

                                <form
                                    action="{{ route('cart.add', $product->id) }}"
                                    method="POST"
                                >
                                    @csrf

                                    <input
                                        type="hidden"
                                        name="quantity"
                                        value="1"
                                    >

                                    <button
                                        type="submit"
                                        class="btn-cart"
                                        {{ $product->stock <= 0 ? 'disabled' : '' }}
                                    >
                                        🛒 Tambah ke Keranjang
                                    </button>

                                </form>

                            </div>

                        </div>

                    </div>

                </div>

            @empty

                <div class="col-12">
                    <div class="empty-products">
                        <h5>Belum ada produk tersedia.</h5>
                        <p class="mb-0">
                            Silakan kunjungi kembali katalog kami nanti.
                        </p>
                    </div>
                </div>

            @endforelse

        </div>

        {{-- PESAN FILTER KOSONG --}}
        <div id="filterEmpty"
             class="empty-products mt-4"
             style="display:none;">

            <h5>Produk belum tersedia.</h5>

            <p class="mb-0">
                Belum ada produk untuk kategori ini.
            </p>

        </div>

    </div>

</div>

{{-- SCRIPT FILTER --}}
<script>
document.addEventListener('DOMContentLoaded', function () {

    const filterButtons = document.querySelectorAll('.category-btn');
    const productItems = document.querySelectorAll('.product-item');
    const filterEmpty = document.getElementById('filterEmpty');

    filterButtons.forEach(button => {

        button.addEventListener('click', function () {

            const selectedCategory = this.dataset.filter;
            let visibleProducts = 0;

            filterButtons.forEach(btn => {
                btn.classList.remove('active');
            });

            this.classList.add('active');

            productItems.forEach(item => {

                const category = item.dataset.category;

                const show =
                    selectedCategory === 'all' ||
                    category === selectedCategory;

                item.style.display = show ? '' : 'none';

                if (show) {
                    visibleProducts++;
                }

            });

            filterEmpty.style.display =
                visibleProducts === 0 ? 'block' : 'none';

        });

    });

});
</script>

@endsection
