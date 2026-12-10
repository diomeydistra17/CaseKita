
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'CaseKita+ | Custom Your Style')</title>

    <meta name="description" content="CaseKita+ menyediakan casing HP custom dengan desain unik dan berkualitas.">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">

    
<style>
    :root {
        --navy: #101d32;
        --navy-light: #1c2c45;
        --gold: #d6ad60;
        --gold-light: #f0d9a7;
        --cream: #f8f6f1;
        --white: #ffffff;
        --text: #333333;
    }

    * {
        box-sizing: border-box;
    }

    body {
        font-family: 'DM Sans', sans-serif;
        background: var(--cream);
        color: var(--text);
        margin: 0;
        font-size: 20px;
    }

    /* NAVBAR */

    .navbar {
        background: var(--navy);
        padding: 15px 0;
    }

    .navbar-brand {
        color: var(--gold) !important;
        font-family: 'Playfair Display', serif;
        font-size: 60px;
        font-weight: 700;
        letter-spacing: 1px;
    }

    .navbar-brand span {
        color: white;
    }

    .navbar .nav-link {
        color: #ffffff !important;
        font-size: 25px;
        font-weight: 500;
        margin-left: 15px;
        transition: 0.3s;
    }

    .navbar .nav-link:hover,
    .navbar .nav-link.active {
        color: var(--gold) !important;
    }

    .cart-link {
        border: 1px solid var(--gold);
        border-radius: 30px;
        padding: 8px 16px !important;
    }

    .cart-link:hover {
        background: var(--gold);
        color: var(--navy) !important;
    }

    .navbar-toggler {
        border-color: var(--gold);
    }

    .navbar-toggler-icon {
        filter: invert(1);
    }

    /* BUTTON */

    .btn-gold {
        background: var(--gold);
        color: var(--navy);
        border: 1px solid var(--gold);
        border-radius: 30px;
        padding: 11px 25px;
        font-weight: 700;
        font-size: 20px;
        transition: 0.3s;
    }

    .btn-gold:hover {
        background: var(--gold-light);
        color: var(--navy);
        border-color: var(--gold-light);
    }

    .btn-navy {
        background: var(--navy);
        color: white;
        border: 1px solid var(--navy);
        border-radius: 30px;
        padding: 11px 25px;
        font-weight: 600;
        font-size: 20px;
    }

    .btn-navy:hover {
        background: var(--navy-light);
        color: var(--gold);
    }

    /* ALERT */

    .alert {
        border-radius: 10px;
        font-size: 20px;
    }

    /* GENERAL */

    h1 {
        font-size: 36px;
    }

    h2 {
        font-size: 31px;
    }

    h3 {
        font-size: 27px;
    }

    h4 {
        font-size: 23px;
    }

    h5 {
        font-size: 20px;
    }

    h6 {
        font-size: 18px;
    }

    p {
        font-size: 16px;
    }

    .section-title {
        font-family: 'Playfair Display', serif;
        color: var(--navy);
        font-weight: 700;
        font-size: 34px;
    }

    .gold-text {
        color: var(--gold);
    }

    /* FORM */

    .form-control,
    .form-select,
    .form-label {
        font-size: 16px;
    }

    /* TABLE */

    .table {
        font-size: 16px;
    }

    /* FOOTER */

    .main-footer {
        background: var(--navy);
        color: #ffffff;
        padding: 55px 0 20px;
        margin-top: 70px;
    }

    .footer-brand {
        font-family: 'Playfair Display', serif;
        color: var(--gold);
        font-size: 30px;
        font-weight: 700;
    }

    .main-footer h5 {
        color: var(--gold);
        font-weight: 700;
        font-size: 20px;
        margin-bottom: 18px;
    }

    .main-footer p,
    .main-footer a {
        color: #d4d9e1;
        font-size: 16px;
        text-decoration: none;
    }

    .main-footer a:hover {
        color: var(--gold);
    }

    .footer-bottom {
        border-top: 1px solid rgba(255,255,255,0.15);
        margin-top: 35px;
        padding-top: 18px;
        text-align: center;
        color: #b8c0cc;
        font-size: 15px;
    }

    /* RESPONSIVE */

    @media (max-width: 991px) {
        .navbar .nav-link {
            margin-left: 0;
            padding: 10px 0;
        }

        .cart-link {
            display: inline-block;
            margin-top: 8px;
        }
    }
</style>


    @stack('styles')
</head>

<body>

    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg navbar-dark sticky-top">

        <div class="container">

            <a class="navbar-brand" href="{{ route('home') }}">
                CaseKita<span>+</span>
            </a>

            <button
                class="navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#mainNavbar"
                aria-controls="mainNavbar"
                aria-expanded="false"
                aria-label="Toggle navigation"
            >
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="mainNavbar">

                <ul class="navbar-nav ms-auto align-items-lg-center">

                    <li class="nav-item">
                        <a
                            class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}"
                            href="{{ route('home') }}"
                        >
                            Beranda
                        </a>
                    </li>

                    <li class="nav-item">
                        <a
                            class="nav-link {{ request()->routeIs('gallery') ? 'active' : '' }}"
                            href="{{ route('gallery') }}"
                        >
                            Galeri
                        </a>
                    </li>

                    <li class="nav-item">
                        <a
                            class="nav-link {{ request()->routeIs('products') ? 'active' : '' }}"
                            href="{{ route('products') }}"
                        >
                            Produk
                        </a>
                    </li>

                    <li class="nav-item">
                        <a
                            class="nav-link {{ request()->routeIs('studio') ? 'active' : '' }}"
                            href="{{ route('studio', ['design' => 'custom']) }}"
                        >
                            Custom Studio
                        </a>
                    </li>

                    <li class="nav-item">
                        <a
                            class="nav-link cart-link {{ request()->routeIs('cart.*') ? 'active' : '' }}"
                            href="{{ route('cart.index') }}"
                        >
                            🛒 Keranjang
                            ({{ collect(session('cart', []))->sum('quantity') }})
                        </a>
                    </li>

                </ul>

            </div>

        </div>

    </nav>


    <!-- MAIN CONTENT -->
    <main>

        <div class="container mt-3">

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}

                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}

                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger">
                    <strong>Periksa kembali data yang kamu masukkan:</strong>

                    <ul class="mb-0 mt-2">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

        </div>

        @yield('content')

    </main>


    <!-- FOOTER -->
    <footer class="main-footer">

        <div class="container">

            <div class="row g-4">

                <div class="col-md-4">

                    <div class="footer-brand">
                        CaseKita+
                    </div>

                    <p class="mt-3">
                        Express yourself through your phone case.
                        Buat casing HP sesuai gaya dan kepribadianmu.
                    </p>

                </div>

                <div class="col-md-4">

                    <h5>Menu</h5>

                    <p>
                        <a href="{{ route('home') }}">Beranda</a>
                    </p>

                    <p>
                        <a href="{{ route('gallery') }}">Galeri Desain</a>
                    </p>

                    <p>
                        <a href="{{ route('products') }}">Produk</a>
                    </p>

                    <p>
                        <a href="{{ route('cart.index') }}">Keranjang</a>
                    </p>

                </div>

                <div class="col-md-4">

                    <h5>Layanan</h5>

                    <p>Custom Phone Case</p>
                    <p>Desain Personal</p>
                    <p>Pemesanan Online</p>
                    <p>Pelacakan Pesanan</p>

                </div>

            </div>

            <div class="footer-bottom">
                &copy; {{ date('Y') }} CaseKita+. All Rights Reserved.
            </div>

        </div>

    </footer>


    <!-- JAVASCRIPT -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    @stack('scripts')

</body>
</html>
