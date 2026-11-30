<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'TripMate – Rental Mobil & Rekomendasi Perjalanan')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet"/>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"/>
    <link href="{{ asset('landing/css/bootstrap.min.css') }}" rel="stylesheet"/>
    <link href="{{ asset('landing/css/aos.css') }}" rel="stylesheet"/>
    <link href="{{ asset('landing/css/swiper-bundle.min.css') }}" rel="stylesheet"/>
    <link rel="stylesheet" href="{{ asset('landing/css/all.min.css') }}"/>
    <link rel="stylesheet" href="{{ asset('landing/css/magnific-popup.css') }}"/>
    <link rel="stylesheet" href="{{ asset('landing/css/style.css') }}"/>
    <style>
        /* Customer page overrides – memberi ruang atas setelah navbar fixed */
        .customer-main {
            padding-top: 90px;
            padding-bottom: 60px;
            min-height: 70vh;
        }
        /* Alert Bootstrap sesuai palet landing */
        .alert-tripmate-success {
            background: #d1fae5;
            border-left: 4px solid #10b981;
            color: #065f46;
            border-radius: 0 8px 8px 0;
        }
        .alert-tripmate-error {
            background: #fee2e2;
            border-left: 4px solid #ef4444;
            color: #991b1b;
            border-radius: 0 8px 8px 0;
        }
    </style>
    @stack('styles')
</head>
<body>
    <!-- TOP BAR -->
    <div id="topbar">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                <div class="top-contact d-flex flex-wrap">
                    <span><i class="fas fa-phone-alt"></i>+62 812-3456-7890</span>
                    <span><i class="fas fa-envelope"></i>halo@tripmate.id</span>
                    <span><i class="fas fa-map-marker-alt"></i>Depok &amp; Jabodetabek</span>
                </div>
                <div class="d-flex align-items-center gap-3">
                    <span class="ttag"><i class="fas fa-car me-1"></i>Rekomendasi Mobil Cerdas!</span>
                    <div class="tsoc">
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-tiktok"></i></a>
                        <a href="#"><i class="fab fa-whatsapp"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg" id="nav">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">
                <div class="blogo">
                    <div class="bico"><i class="fas fa-car-side"></i></div>
                    <div>
                        <div class="bname">Trip<span>Mate</span></div>
                        <div class="bsub">Smart Car Rental</div>
                    </div>
                </div>
            </a>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navmenu">
                <i class="fas fa-bars" style="color:var(--primary);font-size:1.35rem;"></i>
            </button>
            <div class="collapse navbar-collapse" id="navmenu">
                <ul class="navbar-nav mx-auto">
                    <li class="nav-item"><a class="nav-link" href="{{ url('/#hero') }}">Beranda</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('customer.vehicles.index') }}">Armada</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('customer.destinations.index') }}">Destinasi</a></li>
                    @auth
                        <li class="nav-item"><a class="nav-link {{ request()->routeIs('customer.dashboard') ? 'active' : '' }}" href="{{ route('customer.dashboard') }}">Dashboard</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('customer.vacation-plans.index') }}">Rencana Saya</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('customer.bookings.index') }}">Pesanan</a></li>
                    @endauth
                </ul>
                <div class="d-flex align-items-center gap-2 flex-wrap">
                    @guest
                        <a href="{{ route('login') }}" class="nav-link" style="font-weight:600;">Masuk</a>
                        <a href="{{ route('register') }}" class="nav-link nav-cta"><i class="fas fa-user-plus me-1"></i>Daftar</a>
                    @else
                        @if(auth()->user()->isAdmin() || auth()->user()->isStaff())
                            <a href="{{ route('admin.dashboard') }}" class="nav-link" style="font-weight:600;color:var(--secondary);">
                                <i class="fas fa-cog me-1"></i>Panel Admin
                            </a>
                        @endif
                        <a href="{{ route('customer.vacation-plans.create') }}" class="nav-link nav-cta">
                            <i class="fas fa-magic me-1"></i>Rekomendasi
                        </a>
                        <div class="dropdown">
                            <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                <i class="fas fa-user me-1"></i>{{ auth()->user()->name }}
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><a class="dropdown-item" href="{{ route('customer.dashboard') }}">
                                    <i class="fas fa-th-large me-2 text-primary"></i>Dashboard Saya
                                </a></li>
                                <li><a class="dropdown-item" href="{{ route('customer.bookings.index') }}">
                                    <i class="fas fa-calendar-check me-2 text-primary"></i>Pesanan Saya
                                </a></li>
                                <li><a class="dropdown-item" href="{{ route('customer.vacation-plans.index') }}">
                                    <i class="fas fa-map me-2 text-primary"></i>Rencana Perjalanan
                                </a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form action="{{ route('logout') }}" method="POST">
                                        @csrf
                                        <button type="submit" class="dropdown-item text-danger">
                                            <i class="fas fa-sign-out-alt me-2"></i>Keluar
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    @endguest
                </div>
            </div>
        </div>
    </nav>

    <!-- FLASH MESSAGES -->
    <div class="customer-main">
        <div class="container">
            @if(session('success'))
                <div class="alert-tripmate-success p-3 mb-4 rounded">
                    <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                </div>
            @endif
            @if(session('error'))
                <div class="alert-tripmate-error p-3 mb-4 rounded">
                    <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
                </div>
            @endif
            @if($errors->any())
                <div class="alert-tripmate-error p-3 mb-4 rounded">
                    <p class="fw-semibold mb-1"><i class="fas fa-times-circle me-1"></i>Terdapat beberapa kesalahan input:</p>
                    <ul class="mb-0 ps-3" style="font-size:.85rem;">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </div>
    </div>

    <!-- FOOTER -->
    <footer>
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-4">
                    <div class="fnm">Trip<span>Mate</span></div>
                    <p class="fdesc">Platform rental mobil berbasis rekomendasi perjalanan cerdas. Sesuaikan armada dengan medan destinasi, kapasitas penumpang, dan anggaran liburanmu.</p>
                    <div class="fsoc">
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-tiktok"></i></a>
                        <a href="#"><i class="fab fa-whatsapp"></i></a>
                        <a href="#"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-2">
                    <div class="ftit">Navigasi</div>
                    <ul class="flinks ps-0">
                        <li><a href="{{ url('/#hero') }}"><i class="fas fa-chevron-right"></i>Beranda</a></li>
                        <li><a href="{{ url('/#about') }}"><i class="fas fa-chevron-right"></i>Tentang Kami</a></li>
                        <li><a href="{{ route('customer.vehicles.index') }}"><i class="fas fa-chevron-right"></i>Katalog Armada</a></li>
                        <li><a href="{{ route('customer.destinations.index') }}"><i class="fas fa-chevron-right"></i>Destinasi</a></li>
                        <li><a href="{{ route('customer.vacation-plans.create') }}"><i class="fas fa-chevron-right"></i>Rekomendasi</a></li>
                    </ul>
                </div>
                <div class="col-sm-6 col-lg-2">
                    <div class="ftit">Kategori Mobil</div>
                    <ul class="flinks ps-0">
                        <li><a href="{{ route('customer.vehicles.index') }}"><i class="fas fa-chevron-right"></i>Semua Armada</a></li>
                        <li><a href="{{ route('customer.vehicles.index', ['category' => 'suv']) }}"><i class="fas fa-chevron-right"></i>SUV</a></li>
                        <li><a href="{{ route('customer.vehicles.index', ['category' => 'mpv']) }}"><i class="fas fa-chevron-right"></i>MPV Keluarga</a></li>
                        <li><a href="{{ route('customer.vehicles.index', ['category' => 'city_car']) }}"><i class="fas fa-chevron-right"></i>City Car</a></li>
                        <li><a href="{{ route('customer.vehicles.index', ['category' => 'sedan']) }}"><i class="fas fa-chevron-right"></i>Sedan</a></li>
                    </ul>
                </div>
                <div class="col-lg-4">
                    <div class="ftit">Hubungi Kami</div>
                    <div class="fci">
                        <div class="fciico"><i class="fas fa-map-marker-alt"></i></div>
                        <div class="fciinfo"><strong>Alamat</strong>Depok, Jawa Barat – Indonesia</div>
                    </div>
                    <div class="fci">
                        <div class="fciico"><i class="fas fa-phone-alt"></i></div>
                        <div class="fciinfo"><strong>Telepon / WA</strong>+62 812-3456-7890</div>
                    </div>
                    <div class="fci">
                        <div class="fciico"><i class="fas fa-envelope"></i></div>
                        <div class="fciinfo"><strong>Email</strong>halo@tripmate.id</div>
                    </div>
                    <div class="fci">
                        <div class="fciico"><i class="fas fa-clock"></i></div>
                        <div class="fciinfo"><strong>Layanan</strong>Setiap Hari: 07.00 - 22.00 WIB</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="fbot">
            <div class="container">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <p>&copy; {{ date('Y') }} <span>TripMate</span>. Platform Rental Mobil &amp; Rekomendasi Perjalanan.</p>
                    <div>
                        <a href="{{ route('customer.vehicles.index') }}">Armada</a>
                        <a href="{{ route('customer.destinations.index') }}">Destinasi</a>
                    </div>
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
