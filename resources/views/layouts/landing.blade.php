<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'TripMate — Premium Automotive Rental & Rekomendasi Perjalanan')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Manrope:wght@600;700;800&display=swap" rel="stylesheet"/>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"/>
    <link href="{{ asset('landing/css/bootstrap.min.css') }}" rel="stylesheet"/>
    <link href="{{ asset('landing/css/aos.css') }}" rel="stylesheet"/>
    <link href="{{ asset('landing/css/swiper-bundle.min.css') }}" rel="stylesheet"/>
    <link rel="stylesheet" href="{{ asset('landing/css/all.min.css') }}"/>
    <link rel="stylesheet" href="{{ asset('landing/css/magnific-popup.css') }}"/>
    <link rel="stylesheet" href="{{ asset('landing/css/style.css') }}"/>
    <style>
        body {
            background: var(--surface);
            color: var(--on-surface);
            font-family: var(--font-body);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        /* Stitch Landing Fixed Glass Navbar */
        .tm-land-header {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1030;
            height: 80px;
            background: rgba(255, 255, 255, 0.92);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-bottom: 1px solid rgba(190, 201, 194, 0.35);
            box-shadow: 0 1px 8px rgba(0, 0, 0, 0.04);
        }
        .tm-land-header-inner {
            max-width: 1280px;
            height: 100%;
            margin: 0 auto;
            padding: 0 1.5rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
        }
        .tm-land-brand-box {
            width: 40px;
            height: 40px;
            border-radius: 8px;
            background: var(--primary-container);
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .tm-land-nav-link {
            font-size: 14px;
            font-weight: 500;
            color: var(--on-surface-variant);
            text-decoration: none;
            white-space: nowrap;
            transition: color 0.15s ease;
        }
        .tm-land-nav-link:hover {
            color: var(--on-surface);
        }
        .tm-land-nav-link.active {
            color: var(--primary);
            font-weight: 600;
        }
        .tm-land-search-btn {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            border: 1px solid rgba(190, 201, 194, 0.5);
            background: var(--surface-container-low);
            color: var(--on-surface-variant);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: all 0.15s ease;
        }
        .tm-land-search-btn:hover {
            background: var(--surface-container);
            color: var(--primary);
            border-color: var(--primary);
        }
        .tm-land-main {
            padding-top: 80px;
            flex: 1 0 auto;
        }
        .tm-land-footer {
            background: var(--surface-container-lowest);
            border-top: 1px solid rgba(190, 201, 194, 0.35);
            box-shadow: 0 -1px 8px rgba(0, 0, 0, 0.03);
            padding: 3rem 0 2rem;
        }
        .tm-land-footer-inner {
            max-width: 1280px;
            margin: 0 auto;
            padding: 0 1.5rem;
        }
    </style>
    @stack('styles')
</head>
<body>
    <!-- STITCH LANDING NAVBAR -->
    <header class="tm-land-header">
        <div class="tm-land-header-inner">
            <!-- Brand -->
            <a href="{{ route('home') }}" class="d-flex align-items-center gap-2 text-decoration-none flex-shrink-0">
                <div class="tm-land-brand-box">
                    <span class="material-symbols-outlined" style="font-size: 22px;">directions_car</span>
                </div>
                <div class="d-flex flex-column">
                    <span style="font-family: var(--font-heading); font-size: 20px; font-weight: 700; color: var(--on-surface); letter-spacing: -0.02em; line-height: 1.05;">TRIPMATE</span>
                    <span style="font-size: 10.5px; font-weight: 600; color: var(--secondary); letter-spacing: 0.1em; text-transform: uppercase; margin-top: 2px;">Automotive Rental</span>
                </div>
            </a>

            <!-- Center Navigation Links (Desktop) -->
            <nav class="d-none lg-nav d-lg-flex align-items-center gap-4" aria-label="Navigasi Landing">
                <a href="{{ url('/#hero') }}" class="tm-land-nav-link {{ request()->routeIs('home') ? 'active' : '' }}" aria-current="page">Beranda</a>
                <a href="{{ route('customer.vehicles.index') }}" class="tm-land-nav-link {{ request()->routeIs('customer.vehicles.*') ? 'active' : '' }}">Jelajahi Mobil</a>
                <a href="{{ url('/#about') }}" class="tm-land-nav-link">Tentang Kami</a>
                <a href="{{ url('/#cara-kerja') }}" class="tm-land-nav-link">Cara Kerja</a>
                <a href="{{ route('customer.destinations.index') }}" class="tm-land-nav-link {{ request()->routeIs('customer.destinations.*') ? 'active' : '' }}">Destinasi</a>
                <a href="{{ url('/#testimonials') }}" class="tm-land-nav-link">Testimoni</a>
                @auth
                    <a href="{{ route('customer.dashboard') }}" class="tm-land-nav-link">Dashboard</a>
                    <a href="{{ route('customer.bookings.index') }}" class="tm-land-nav-link">Pesanan</a>
                @endauth
            </nav>

            <!-- Right Actions -->
            <div class="d-flex align-items-center gap-2 gap-md-3 flex-shrink-0">
                <button id="navSearchBtn" type="button" title="Cari Armada" class="tm-land-search-btn">
                    <span class="material-symbols-outlined" style="font-size: 19px;">search</span>
                </button>

                @guest
                    <a href="{{ route('login') }}" class="text-decoration-none fw-semibold px-2 py-1" style="font-size: 14px; color: var(--on-surface-variant);">
                        Masuk
                    </a>
                    <a href="{{ route('register') }}" class="btn text-white fw-semibold d-inline-flex align-items-center justify-content-center shadow-sm"
                       style="height: 44px; padding: 0 22px; border-radius: 8px; background: var(--primary-container); font-size: 14px;">
                        Daftar
                    </a>
                    <a href="{{ route('login') }}" title="Akun Pelanggan"
                       class="d-none d-sm-inline-flex align-items-center justify-content-center rounded-circle text-white text-decoration-none"
                       style="width: 34px; height: 34px; background: var(--primary);">
                        <span class="material-symbols-outlined" style="font-size: 18px;">person</span>
                    </a>
                @else
                    @if(auth()->user()->isAdmin() || auth()->user()->isStaff())
                        <a href="{{ route('admin.dashboard') }}" class="d-none d-sm-inline-flex align-items-center gap-1 text-decoration-none fw-semibold px-2" style="color: var(--secondary); font-size: 13.5px;">
                            Admin
                        </a>
                    @else
                        <a href="{{ route('customer.dashboard') }}" class="d-none d-sm-inline-flex align-items-center gap-1 text-decoration-none fw-semibold px-2" style="color: var(--primary); font-size: 13.5px;">
                            <span class="material-symbols-outlined" style="font-size: 18px;">dashboard</span>
                            Dashboard
                        </a>
                    @endif
                    <a href="{{ route('customer.vacation-plans.create') }}" class="btn text-white fw-semibold d-inline-flex align-items-center gap-1 shadow-sm"
                       style="height: 40px; padding: 0 16px; border-radius: 8px; background: var(--primary-container); font-size: 13.5px;">
                        <span class="material-symbols-outlined" style="font-size: 17px;">auto_awesome</span>
                        <span class="d-none d-md-inline">Rekomendasi</span>
                    </a>
                    <form action="{{ route('logout') }}" method="POST" class="d-inline m-0">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-outline-danger rounded-2 px-3 fw-semibold" style="height: 40px;">Keluar</button>
                    </form>
                @endguest

                <!-- Mobile Toggler -->
                <button class="tm-land-search-btn d-lg-none" type="button" data-bs-toggle="collapse" data-bs-target="#mobileLandingNav" aria-label="Menu">
                    <span class="material-symbols-outlined" style="font-size: 20px;">menu</span>
                </button>
            </div>
        </div>

        <!-- Mobile Menu Drawer -->
        <div class="collapse d-lg-none bg-white border-top shadow-sm" id="mobileLandingNav">
            <div class="p-3 d-flex flex-column gap-2" style="max-width: 1280px; margin: 0 auto;">
                <a href="{{ url('/#hero') }}" class="tm-land-nav-link py-1 active">Beranda</a>
                <a href="{{ route('customer.vehicles.index') }}" class="tm-land-nav-link py-1">Jelajahi Mobil</a>
                <a href="{{ url('/#about') }}" class="tm-land-nav-link py-1">Tentang Kami</a>
                <a href="{{ url('/#cara-kerja') }}" class="tm-land-nav-link py-1">Cara Kerja</a>
                <a href="{{ route('customer.destinations.index') }}" class="tm-land-nav-link py-1">Destinasi</a>
                <a href="{{ url('/#testimonials') }}" class="tm-land-nav-link py-1">Testimoni</a>
                @auth
                    <a href="{{ route('customer.dashboard') }}" class="tm-land-nav-link py-1">Dashboard</a>
                    <a href="{{ route('customer.bookings.index') }}" class="tm-land-nav-link py-1">Pesanan</a>
                @endauth
            </div>
        </div>
    </header>

    <!-- SEARCH OVERLAY -->
    <div id="searchOv">
        <button class="sovclose" id="searchClose"><i class="fas fa-times"></i></button>
        <div class="sovbox">
            <h4>Mau cari mobil apa untuk liburan?</h4>
            <form action="{{ route('customer.vehicles.index') }}" method="GET" class="sovinput">
                <input type="text" name="search" id="searchInput" placeholder="Cari Avanza, Innova, SUV, Brio..." autocomplete="off"/>
                <button type="submit"><i class="fas fa-search"></i></button>
            </form>
            <div class="sovtrend mt-3">
                <p><i class="fas fa-fire me-1" style="color:var(--secondary);"></i>Pencarian Populer</p>
                <a href="{{ route('customer.vehicles.index', ['category' => 'suv']) }}" class="ttag text-decoration-none">SUV Pegunungan</a>
                <a href="{{ route('customer.vehicles.index', ['category' => 'mpv']) }}" class="ttag text-decoration-none">MPV Keluarga</a>
                <a href="{{ route('customer.vehicles.index', ['category' => 'city_car']) }}" class="ttag text-decoration-none">City Car</a>
                <a href="{{ route('customer.destinations.index') }}" class="ttag text-decoration-none">Destinasi Wisata</a>
            </div>
        </div>
    </div>

    <main class="tm-land-main">
        @yield('content')
    </main>

    <!-- STITCH LANDING FOOTER -->
    <footer class="tm-land-footer">
        <div class="tm-land-footer-inner">
            <div class="row g-4 pb-4 border-bottom" style="border-color: rgba(190, 201, 194, 0.35) !important;">
                <div class="col-12 col-md-6 col-lg-4 d-flex flex-column gap-3">
                    <div class="d-flex align-items-center gap-2">
                        <div class="rounded-2 d-flex align-items-center justify-content-center text-white" style="width: 36px; height: 36px; background: var(--primary-container);">
                            <span class="material-symbols-outlined" style="font-size: 20px;">directions_car</span>
                        </div>
                        <span style="font-family: var(--font-heading); font-size: 20px; font-weight: 700; color: var(--on-surface);">TRIPMATE</span>
                    </div>
                    <p class="mb-0" style="font-size: 14px; color: var(--on-surface-variant); max-width: 360px; line-height: 1.65;">
                        Platform rental mobil berbasis rekomendasi perjalanan cerdas. Menyediakan opsi sewa lepas kunci serta penyesuaian armada berdasarkan medan destinasi, kapasitas penumpang, dan anggaran liburanmu.
                    </p>
                    <div class="d-flex align-items-center gap-2" style="color: var(--on-surface-variant);">
                        <span class="material-symbols-outlined" style="font-size: 20px; color: var(--primary-container);">verified_user</span>
                        <span style="font-size: 12px; font-weight: 600;">Armada Terawat, Berasuransi Penuh &amp; Higienis</span>
                    </div>
                </div>

                <div class="col-6 col-md-3 col-lg-2 d-flex flex-column gap-2">
                    <span class="fw-semibold mb-1" style="font-size: 14px; color: var(--on-surface);">Layanan Kami</span>
                    <ul class="list-unstyled d-flex flex-column gap-2 mb-0" style="font-size: 13px; color: var(--on-surface-variant);">
                        <li><a href="{{ route('customer.vehicles.index') }}" class="text-decoration-none" style="color: inherit;">Semua Armada</a></li>
                        <li><a href="{{ route('customer.vehicles.index', ['category' => 'suv']) }}" class="text-decoration-none" style="color: inherit;">SUV Pegunungan</a></li>
                        <li><a href="{{ route('customer.vehicles.index', ['category' => 'mpv']) }}" class="text-decoration-none" style="color: inherit;">MPV Keluarga</a></li>
                        <li><a href="{{ route('customer.vehicles.index', ['category' => 'city_car']) }}" class="text-decoration-none" style="color: inherit;">City Car</a></li>
                        <li><a href="{{ route('customer.vacation-plans.create') }}" class="text-decoration-none" style="color: inherit;">Rekomendasi Cerdas</a></li>
                    </ul>
                </div>

                <div class="col-6 col-md-3 col-lg-3 d-flex flex-column gap-2">
                    <span class="fw-semibold mb-1" style="font-size: 14px; color: var(--on-surface);">Navigasi &amp; Ketentuan</span>
                    <ul class="list-unstyled d-flex flex-column gap-2 mb-0" style="font-size: 13px; color: var(--on-surface-variant);">
                        <li><a href="{{ url('/#hero') }}" class="text-decoration-none" style="color: inherit;">Beranda</a></li>
                        <li><a href="{{ url('/#about') }}" class="text-decoration-none" style="color: inherit;">Tentang Kami</a></li>
                        <li><a href="{{ url('/#cara-kerja') }}" class="text-decoration-none" style="color: inherit;">Cara Kerja Layanan</a></li>
                        <li><a href="{{ route('customer.destinations.index') }}" class="text-decoration-none" style="color: inherit;">Destinasi Wisata</a></li>
                        <li><a href="{{ url('/#testimonials') }}" class="text-decoration-none" style="color: inherit;">Testimoni Pelanggan</a></li>
                    </ul>
                </div>

                <div class="col-12 col-lg-3 d-flex flex-column gap-2">
                    <span class="fw-semibold mb-1" style="font-size: 14px; color: var(--on-surface);">Dukungan Pelanggan</span>
                    <div class="d-flex flex-column gap-2" style="font-size: 13px; color: var(--on-surface-variant);">
                        <div class="d-flex align-items-center gap-2">
                            <span class="material-symbols-outlined" style="font-size: 18px; color: var(--primary-container);">schedule</span>
                            <span>Jam Operasional: <strong>07.00 – 22.00 WIB</strong></span>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <span class="material-symbols-outlined" style="font-size: 18px; color: var(--primary-container);">call</span>
                            <span>+62 812-3456-7890</span>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <span class="material-symbols-outlined" style="font-size: 18px; color: var(--primary-container);">mail</span>
                            <span>halo@tripmate.id</span>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <span class="material-symbols-outlined" style="font-size: 18px; color: var(--primary-container);">location_on</span>
                            <span>Depok &amp; Jabodetabek, Indonesia</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="pt-4 d-flex flex-column flex-md-row align-items-center justify-content-between gap-2" style="font-size: 13px; color: var(--secondary);">
                <p class="mb-0">&copy; {{ date('Y') }} TripMate Automotive Platform. Seluruh hak cipta dilindungi undang-undang.</p>
                <div class="d-flex align-items-center gap-4" style="font-size: 12px; font-weight: 500;">
                    <a href="{{ route('customer.vehicles.index') }}" class="text-decoration-none" style="color: inherit;">Armada</a>
                    <a href="{{ route('customer.destinations.index') }}" class="text-decoration-none" style="color: inherit;">Destinasi</a>
                    <a href="{{ url('/#cara-kerja') }}" class="text-decoration-none" style="color: inherit;">Cara Kerja</a>
                </div>
            </div>
        </div>
    </footer>

    <button id="btt" onclick="window.scrollTo({top:0,behavior:'smooth'})"><i class="fas fa-chevron-up"></i></button>

    <script src="{{ asset('landing/js/jquery-3.7.1.min.js') }}"></script>
    <script src="{{ asset('landing/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('landing/js/aos.js') }}"></script>
    <script src="{{ asset('landing/js/swiper-bundle.min.js') }}"></script>
    <script src="{{ asset('landing/js/jquery.magnific-popup.min.js') }}"></script>
    <script src="{{ asset('landing/js/main.js') }}"></script>
    @stack('scripts')
</body>
</html>
