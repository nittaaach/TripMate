<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'TripMate — Sewa Mobil & Layanan Chauffeur Premium')</title>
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
        /* Stitch Executive Mobility Customer Header & Layout */
        body {
            background: var(--surface);
            color: var(--on-surface);
            font-family: var(--font-body);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        .tm-cust-header {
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
        .tm-cust-header-inner {
            max-width: 1280px;
            height: 100%;
            margin: 0 auto;
            padding: 0 1.5rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
        }
        .tm-brand-box {
            width: 40px;
            height: 40px;
            border-radius: 8px;
            background: var(--primary);
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            box-shadow: 0 2px 6px rgba(0, 96, 69, 0.18);
        }
        .tm-pill-nav {
            background: var(--surface-container-low);
            border-radius: 12px;
            padding: 4px;
            display: flex;
            align-items: center;
            gap: 4px;
        }
        .tm-pill-link {
            padding: 8px 14px;
            border-radius: 8px;
            font-size: 13.5px;
            font-weight: 500;
            color: var(--on-surface-variant);
            text-decoration: none;
            white-space: nowrap;
            transition: all 0.18s ease;
        }
        .tm-pill-link:hover {
            background: var(--surface-container-highest);
            color: var(--on-surface);
        }
        .tm-pill-link.active {
            background: var(--primary-container);
            color: #ffffff !important;
            font-weight: 600;
            box-shadow: 0 1px 4px rgba(24, 122, 91, 0.25);
        }
        .tm-icon-btn {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: var(--surface-container-low);
            color: var(--on-surface-variant);
            border: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            position: relative;
            transition: background-color 0.18s ease, color 0.18s ease;
        }
        .tm-icon-btn:hover {
            background: var(--surface-container);
            color: var(--on-surface);
        }
        .tm-notif-dot {
            position: absolute;
            top: 9px;
            right: 9px;
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: var(--error);
            box-shadow: 0 0 0 2px var(--surface-container-lowest);
        }
        .tm-profile-pill {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 5px 14px 5px 6px;
            background: var(--surface-container-low);
            border: 1px solid rgba(190, 201, 194, 0.35);
            border-radius: 9999px;
            cursor: pointer;
            transition: background-color 0.18s ease;
        }
        .tm-profile-pill:hover {
            background: var(--surface-container);
        }
        .tm-profile-pill::after {
            display: none !important;
        }
        .tm-avatar-sm {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            object-fit: cover;
            background: var(--primary);
            color: #fff;
            font-size: 12px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .tm-mobile-drawer {
            background: var(--surface-container-lowest);
            border-top: 1px solid rgba(190, 201, 194, 0.35);
            box-shadow: 0 12px 28px rgba(23, 25, 28, 0.08);
        }
        .customer-main {
            padding-top: 100px;
            padding-bottom: 64px;
            flex: 1 0 auto;
            background: var(--surface);
        }
        .tm-cust-footer {
            background: var(--surface-container-low);
            border-top: 1px solid rgba(190, 201, 194, 0.35);
            padding: 3rem 0 1.75rem;
            margin-top: auto;
        }
        .tm-cust-footer-inner {
            max-width: 1280px;
            margin: 0 auto;
            padding: 0 1.5rem;
        }
        .alert-tripmate-success {
            background: #e6f5f0;
            border-left: 4px solid var(--primary-container);
            color: var(--primary);
            border-radius: 10px;
        }
        .alert-tripmate-error {
            background: #fef2f2;
            border-left: 4px solid var(--error);
            color: #991b1b;
            border-radius: 10px;
        }
    </style>
    @stack('styles')
</head>
<body>
    @php
        $authUser = auth()->user();
        $pendingBookingsCount = $authUser
            ? $authUser->bookings()->where('status', \App\Enums\BookingStatus::Pending)->count()
            : 0;
        $hasUnverifiedDocs = $authUser && !$authUser->isIdentityVerified();
        $hasNotifications = $pendingBookingsCount > 0 || $hasUnverifiedDocs;
        $unreadCustomerMessagesCount = ($authUser && \Illuminate\Support\Facades\Schema::hasTable('messages'))
            ? \App\Models\Message::whereHas('conversation', fn ($q) => $q->where('customer_id', $authUser->id))
                ->where('sender_id', '!=', $authUser->id)
                ->where('is_read', false)
                ->count()
            : 0;
    @endphp

    <!-- STITCH FIXED NAVBAR -->
    <header class="tm-cust-header">
        <div class="tm-cust-header-inner">
            <!-- Left: Brand -->
            <a href="{{ auth()->check() ? route('customer.dashboard') : route('home') }}" class="d-flex align-items-center gap-2 text-decoration-none flex-shrink-0">
                <div class="tm-brand-box">
                    <span class="material-symbols-outlined" style="font-size: 22px;">directions_car</span>
                </div>
                <div class="d-flex flex-column">
                    <span style="font-family: var(--font-heading); font-size: 20px; font-weight: 700; color: var(--on-surface); letter-spacing: -0.02em; line-height: 1.05;">TripMate</span>
                    <span style="font-size: 10.5px; font-weight: 600; color: var(--on-surface-variant); letter-spacing: 0.08em; text-transform: uppercase; margin-top: 2px;">Executive Mobility</span>
                </div>
            </a>

            <!-- Center: Segmented Pill Navigation (Desktop) -->
            <nav class="tm-pill-nav d-none d-lg-flex" aria-label="Navigasi Utama Pelanggan">
                @auth
                    <a href="{{ route('customer.dashboard') }}"
                       class="tm-pill-link {{ request()->routeIs('customer.dashboard') ? 'active' : '' }}"
                       aria-current="{{ request()->routeIs('customer.dashboard') ? 'page' : 'false' }}">
                        Beranda
                    </a>
                @else
                    <a href="{{ route('home') }}"
                       class="tm-pill-link {{ request()->routeIs('home') ? 'active' : '' }}">
                        Beranda
                    </a>
                @endauth
                <a href="{{ route('customer.vehicles.index') }}"
                   class="tm-pill-link {{ request()->routeIs('customer.vehicles.*') ? 'active' : '' }}">
                    Jelajahi Mobil
                </a>
                <a href="{{ route('customer.destinations.index') }}"
                   class="tm-pill-link {{ request()->routeIs('customer.destinations.*') ? 'active' : '' }}">
                    Destinasi
                </a>
                <a href="{{ route('customer.vacation-plans.create') }}"
                   class="tm-pill-link {{ request()->routeIs('customer.vacation-plans.*') || request()->routeIs('customer.recommendations.*') ? 'active' : '' }}">
                    Rekomendasi Perjalanan
                </a>
                @auth
                    <a href="{{ route('customer.bookings.index') }}"
                       class="tm-pill-link {{ request()->routeIs('customer.bookings.*') ? 'active' : '' }}">
                        Booking Saya
                    </a>
                @endauth
            </nav>

            <!-- Right: Notification & User Pill / Auth CTAs -->
            <div class="d-flex align-items-center gap-2 gap-md-3 flex-shrink-0">
                @guest
                    <a href="{{ route('login') }}" class="btn btn-sm fw-semibold px-3 py-2" style="color: var(--on-surface); font-size: 13.5px;">Masuk</a>
                    <a href="{{ route('register') }}" class="btn btn-sm fw-semibold text-white px-3 py-2 rounded-2" style="background: var(--primary-container); font-size: 13.5px;">
                        Daftar
                    </a>
                @else
                    @if($authUser->isAdmin() || $authUser->isStaff())
                        <a href="{{ route('admin.dashboard') }}" class="d-none d-xl-inline-flex align-items-center gap-1 text-decoration-none fw-semibold px-2.5 py-1.5 rounded-2" style="background: var(--surface-container-low); color: var(--primary); font-size: 12.5px;">
                            <span class="material-symbols-outlined" style="font-size: 16px;">admin_panel_settings</span>
                            Admin
                        </a>
                    @endif

                    <!-- Messages Icon Button -->
                    <a href="{{ route('customer.messages.index') }}"
                       class="tm-icon-btn text-decoration-none"
                       title="Pesan &amp; Bantuan"
                       aria-label="Pesan Pelanggan"
                       style="{{ request()->routeIs('customer.messages.*') ? 'background: var(--primary-soft); color: var(--primary); border: 1px solid var(--primary-container);' : '' }}">
                        <span class="material-symbols-outlined" style="font-size: 20px;">chat</span>
                        @if($unreadCustomerMessagesCount > 0)
                            <span class="tm-notif-dot"></span>
                        @endif
                    </a>

                    <!-- Notification Bell Dropdown -->
                    <div class="dropdown">
                        <button type="button" class="tm-icon-btn" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Notifikasi Pelanggan">
                            <span class="material-symbols-outlined" style="font-size: 20px;">notifications</span>
                            @if($hasNotifications)
                                <span class="tm-notif-dot"></span>
                            @endif
                        </button>
                        <div class="dropdown-menu dropdown-menu-end border-0 rounded-4 p-3 mt-2" style="min-width: 290px; box-shadow: 0 20px 40px rgba(23,25,28,0.12);">
                            <div class="d-flex align-items-center justify-content-between pb-2 mb-2 border-bottom" style="border-color: var(--border-subtle) !important;">
                                <span class="fw-bold" style="font-family: var(--font-heading); font-size: 14px; color: var(--on-surface);">Notifikasi</span>
                                <span class="badge rounded-pill" style="background: var(--primary-fixed); color: #002115; font-size: 11px;">Terbaru</span>
                            </div>
                            <div class="d-flex flex-column gap-2" style="font-size: 12.5px;">
                                @if($pendingBookingsCount > 0)
                                    <a href="{{ route('customer.bookings.index') }}" class="text-decoration-none p-2 rounded-3 d-flex align-items-start gap-2" style="background: var(--surface-container-low); color: var(--on-surface);">
                                        <span class="material-symbols-outlined text-warning flex-shrink-0" style="font-size: 18px;">pending_actions</span>
                                        <div>
                                            <div class="fw-semibold">{{ $pendingBookingsCount }} Booking Menunggu Konfirmasi</div>
                                            <div style="font-size: 11.5px; color: var(--on-surface-variant);">Periksa detail atau unggah bukti pembayaran.</div>
                                        </div>
                                    </a>
                                @endif
                                @if($hasUnverifiedDocs)
                                    <a href="{{ route('customer.profile') }}#dokumen-identitas" class="text-decoration-none p-2 rounded-3 d-flex align-items-start gap-2" style="background: var(--surface-container-low); color: var(--on-surface);">
                                        <span class="material-symbols-outlined flex-shrink-0" style="font-size: 18px; color: var(--primary);">badge</span>
                                        <div>
                                            <div class="fw-semibold">Lengkapi Verifikasi KTP &amp; SIM A</div>
                                            <div style="font-size: 11.5px; color: var(--on-surface-variant);">Percepat proses serah terima armada Anda.</div>
                                        </div>
                                    </a>
                                @endif
                                @if(!$hasNotifications)
                                    <div class="text-center py-3" style="color: var(--on-surface-variant);">
                                        <span class="material-symbols-outlined d-block mb-1" style="font-size: 26px; color: var(--primary);">check_circle</span>
                                        Semua status akun dan booking Anda aman.
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Profile Pill Dropdown -->
                    <div class="dropdown">
                        <button class="tm-profile-pill dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                            @if($authUser->avatar_path)
                                <img src="{{ asset('storage/' . $authUser->avatar_path) }}" alt="{{ $authUser->name }}" class="tm-avatar-sm">
                            @else
                                <span class="tm-avatar-sm">{{ $authUser->initials }}</span>
                            @endif

                            <div class="d-none d-sm-flex flex-column text-start pe-1">
                                <div class="d-flex align-items-center gap-1">
                                    <span class="fw-semibold text-truncate" style="font-size: 13.5px; color: var(--on-surface); line-height: 1.15; max-width: 130px;">{{ $authUser->name }}</span>
                                    <span class="material-symbols-outlined" style="font-size: 15px; color: var(--primary);" title="Terverifikasi">verified</span>
                                </div>
                                <span style="font-size: 11px; color: var(--on-surface-variant); line-height: 1.15;">
                                    {{ $authUser->isIdentityVerified() ? 'Executive Member' : 'Member Terverifikasi' }}
                                </span>
                            </div>
                            <span class="material-symbols-outlined d-none d-sm-inline" style="font-size: 18px; color: var(--on-surface-variant);">expand_more</span>
                        </button>

                        <ul class="dropdown-menu dropdown-menu-end border-0 rounded-4 p-2 mt-2" style="min-width: 245px; box-shadow: 0 24px 48px rgba(23,25,28,0.12);">
                            <li>
                                <div class="px-3 py-2 border-bottom mb-1 d-flex align-items-center gap-2" style="border-color: var(--border-subtle) !important;">
                                    @if($authUser->avatar_path)
                                        <img src="{{ asset('storage/' . $authUser->avatar_path) }}" alt="{{ $authUser->name }}" class="tm-avatar-sm" style="width: 36px; height: 36px;">
                                    @else
                                        <span class="tm-avatar-sm" style="width: 36px; height: 36px;">{{ $authUser->initials }}</span>
                                    @endif
                                    <div class="overflow-hidden">
                                        <div class="fw-bold text-truncate" style="font-size: 13.5px; color: var(--on-surface);">{{ $authUser->name }}</div>
                                        <div class="font-monospace text-truncate" style="font-size: 11.5px; color: var(--on-surface-variant);">{{ $authUser->email }}</div>
                                    </div>
                                </div>
                            </li>
                            <li>
                                <a class="dropdown-item rounded-2 py-2 d-flex align-items-center gap-2 {{ request()->routeIs('customer.dashboard') ? 'fw-semibold' : '' }}"
                                   href="{{ route('customer.dashboard') }}"
                                   style="{{ request()->routeIs('customer.dashboard') ? 'background:var(--primary-soft);color:var(--primary);' : 'color:var(--on-surface-variant);' }} font-size: 13px;">
                                    <span class="material-symbols-outlined" style="font-size: 18px; color: var(--primary);">dashboard</span>
                                    Dashboard Saya
                                </a>
                            </li>
                            @if(Route::has('customer.profile'))
                            <li>
                                <a class="dropdown-item rounded-2 py-2 d-flex align-items-center gap-2 {{ request()->routeIs('customer.profile') ? 'fw-semibold' : '' }}"
                                   href="{{ route('customer.profile') }}"
                                   style="{{ request()->routeIs('customer.profile') ? 'background:var(--primary-soft);color:var(--primary);' : 'color:var(--on-surface-variant);' }} font-size: 13px;">
                                    <span class="material-symbols-outlined" style="font-size: 18px; color: var(--primary);">account_circle</span>
                                    Akun Saya
                                </a>
                            </li>
                            @endif
                            <li>
                                <a class="dropdown-item rounded-2 py-2 d-flex align-items-center justify-content-between {{ request()->routeIs('customer.messages.*') ? 'fw-semibold' : '' }}"
                                   href="{{ route('customer.messages.index') }}"
                                   style="{{ request()->routeIs('customer.messages.*') ? 'background:var(--primary-soft);color:var(--primary);' : 'color:var(--on-surface-variant);' }} font-size: 13px;">
                                    <span class="d-flex align-items-center gap-2">
                                        <span class="material-symbols-outlined" style="font-size: 18px; color: var(--primary);">chat</span>
                                        Pesan &amp; Bantuan
                                    </span>
                                    @if($unreadCustomerMessagesCount > 0)
                                        <span class="badge rounded-pill" style="background: var(--primary-container); color: #fff; font-size: 10.5px;">{{ $unreadCustomerMessagesCount }}</span>
                                    @endif
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item rounded-2 py-2 d-flex align-items-center gap-2 {{ request()->routeIs('customer.bookings.*') ? 'fw-semibold' : '' }}"
                                   href="{{ route('customer.bookings.index') }}"
                                   style="{{ request()->routeIs('customer.bookings.*') ? 'background:var(--primary-soft);color:var(--primary);' : 'color:var(--on-surface-variant);' }} font-size: 13px;">
                                    <span class="material-symbols-outlined" style="font-size: 18px; color: var(--primary);">receipt_long</span>
                                    Booking Saya
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item rounded-2 py-2 d-flex align-items-center gap-2 {{ request()->routeIs('customer.vacation-plans.*') ? 'fw-semibold' : '' }}"
                                   href="{{ route('customer.vacation-plans.index') }}"
                                   style="{{ request()->routeIs('customer.vacation-plans.*') ? 'background:var(--primary-soft);color:var(--primary);' : 'color:var(--on-surface-variant);' }} font-size: 13px;">
                                    <span class="material-symbols-outlined" style="font-size: 18px; color: var(--primary);">route</span>
                                    Rencana Perjalanan
                                </a>
                            </li>
                            @if($authUser->isAdmin() || $authUser->isStaff())
                            <li>
                                <a class="dropdown-item rounded-2 py-2 d-flex align-items-center gap-2"
                                   href="{{ route('admin.dashboard') }}"
                                   style="color: var(--on-surface-variant); font-size: 13px;">
                                    <span class="material-symbols-outlined" style="font-size: 18px; color: var(--primary);">admin_panel_settings</span>
                                    Panel Admin
                                </a>
                            </li>
                            @endif
                            <li><hr class="dropdown-divider my-1.5"></li>
                            <li>
                                <form action="{{ route('logout') }}" method="POST" class="m-0">
                                    @csrf
                                    <button type="submit" class="dropdown-item rounded-2 py-2 d-flex align-items-center gap-2 text-danger" style="font-size: 13px; font-weight: 600;">
                                        <span class="material-symbols-outlined" style="font-size: 18px;">logout</span>
                                        Keluar
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </div>
                @endguest

                <!-- Mobile Menu Toggle -->
                <button class="tm-icon-btn d-lg-none" type="button" data-bs-toggle="collapse" data-bs-target="#mobileCustomerNav" aria-expanded="false" aria-label="Buka Menu">
                    <span class="material-symbols-outlined" style="font-size: 22px;">menu</span>
                </button>
            </div>
        </div>

        <!-- Mobile Collapsible Drawer -->
        <div class="collapse tm-mobile-drawer d-lg-none" id="mobileCustomerNav">
            <div class="p-3 d-flex flex-column gap-1" style="max-width: 1280px; margin: 0 auto;">
                @auth
                    <a href="{{ route('customer.dashboard') }}" class="tm-pill-link {{ request()->routeIs('customer.dashboard') ? 'active' : '' }}">Beranda</a>
                @else
                    <a href="{{ route('home') }}" class="tm-pill-link {{ request()->routeIs('home') ? 'active' : '' }}">Beranda</a>
                @endauth
                <a href="{{ route('customer.vehicles.index') }}" class="tm-pill-link {{ request()->routeIs('customer.vehicles.*') ? 'active' : '' }}">Jelajahi Mobil</a>
                <a href="{{ route('customer.destinations.index') }}" class="tm-pill-link {{ request()->routeIs('customer.destinations.*') ? 'active' : '' }}">Destinasi</a>
                <a href="{{ route('customer.vacation-plans.create') }}" class="tm-pill-link {{ request()->routeIs('customer.vacation-plans.*') ? 'active' : '' }}">Rekomendasi Perjalanan</a>
                @auth
                    <a href="{{ route('customer.bookings.index') }}" class="tm-pill-link {{ request()->routeIs('customer.bookings.*') ? 'active' : '' }}">Booking Saya</a>
                    <a href="{{ route('customer.messages.index') }}" class="tm-pill-link {{ request()->routeIs('customer.messages.*') ? 'active' : '' }}">Pesan &amp; Bantuan</a>
                    @if(Route::has('customer.profile'))
                        <a href="{{ route('customer.profile') }}" class="tm-pill-link {{ request()->routeIs('customer.profile') ? 'active' : '' }}">Akun Saya</a>
                    @endif
                @endauth
            </div>
        </div>
    </header>

    <!-- MAIN CONTENT & FLASH MESSAGES -->
    <main class="customer-main">
        <div style="max-width: 1280px; margin: 0 auto; padding: 0 1.25rem;">
            @if(session('success'))
                <div class="alert-tripmate-success p-3 mb-4 d-flex align-items-center gap-2">
                    <span class="material-symbols-outlined" style="font-size: 20px;">check_circle</span>
                    <span style="font-size: 14px; font-weight: 500;">{{ session('success') }}</span>
                </div>
            @endif
            @if(session('error'))
                <div class="alert-tripmate-error p-3 mb-4 d-flex align-items-center gap-2">
                    <span class="material-symbols-outlined" style="font-size: 20px;">error</span>
                    <span style="font-size: 14px; font-weight: 500;">{{ session('error') }}</span>
                </div>
            @endif
            @if($errors->any())
                <div class="alert-tripmate-error p-3 mb-4">
                    <p class="fw-semibold mb-1 d-flex align-items-center gap-1" style="font-size: 14px;">
                        <span class="material-symbols-outlined" style="font-size: 18px;">cancel</span>
                        Terdapat beberapa kesalahan input:
                    </p>
                    <ul class="mb-0 ps-4" style="font-size: 13px;">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </div>
    </main>

    <!-- STITCH 5-COLUMN FOOTER -->
    <footer class="tm-cust-footer">
        <div class="tm-cust-footer-inner">
            <div class="row g-4 pb-4 border-bottom" style="border-color: rgba(190, 201, 194, 0.35) !important;">
                <div class="col-12 col-lg-4 pe-lg-4">
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <div class="rounded-2 d-flex align-items-center justify-content-center text-white" style="width: 34px; height: 34px; background: var(--primary);">
                            <span class="material-symbols-outlined" style="font-size: 19px;">directions_car</span>
                        </div>
                        <span style="font-family: var(--font-heading); font-size: 20px; font-weight: 700; color: var(--on-surface);">TripMate</span>
                    </div>
                    <p style="font-size: 14px; color: var(--on-surface-variant); line-height: 1.65; max-width: 360px;">
                        TripMate — Platform Rental Mobil Lepas Kunci dan Rekomendasi Perjalanan Cerdas terpercaya di Indonesia. Memberikan kenyamanan berkendara dengan armada terinspeksi standar otomotif terbaik.
                    </p>
                    <div class="d-flex flex-wrap align-items-center gap-2 pt-1">
                        <span class="d-inline-flex align-items-center gap-1 px-2.5 py-1 rounded-pill" style="background: var(--surface-container); font-size: 11px; color: var(--on-surface-variant); font-weight: 600;">
                            <span class="material-symbols-outlined" style="font-size: 14px; color: var(--primary);">shield</span>
                            Garansi Armada Prima
                        </span>
                        <span class="d-inline-flex align-items-center gap-1 px-2.5 py-1 rounded-pill" style="background: var(--surface-container); font-size: 11px; color: var(--on-surface-variant); font-weight: 600;">
                            <span class="material-symbols-outlined" style="font-size: 14px; color: var(--primary);">support_agent</span>
                            Bantuan 24/7
                        </span>
                    </div>
                </div>

                <div class="col-6 col-md-4 col-lg-2">
                    <h6 class="text-uppercase fw-bold mb-3" style="font-size: 12px; letter-spacing: 0.05em; color: var(--on-surface);">Layanan Kami</h6>
                    <ul class="list-unstyled d-flex flex-column gap-2 mb-0" style="font-size: 13px; color: var(--on-surface-variant);">
                        <li><a href="{{ route('customer.vehicles.index') }}" class="text-decoration-none" style="color: inherit;">Jelajahi Armada</a></li>
                        <li><a href="{{ route('customer.vacation-plans.create') }}" class="text-decoration-none" style="color: inherit;">Rekomendasi Cerdas</a></li>
                        <li><a href="{{ route('customer.destinations.index') }}" class="text-decoration-none" style="color: inherit;">Destinasi Wisata</a></li>
                        <li><a href="{{ route('customer.vehicles.index', ['category' => 'suv']) }}" class="text-decoration-none" style="color: inherit;">Armada SUV Tangguh</a></li>
                        <li><a href="{{ route('customer.vehicles.index', ['category' => 'mpv']) }}" class="text-decoration-none" style="color: inherit;">MPV Keluarga</a></li>
                    </ul>
                </div>

                <div class="col-6 col-md-4 col-lg-3">
                    <h6 class="text-uppercase fw-bold mb-3" style="font-size: 12px; letter-spacing: 0.05em; color: var(--on-surface);">Akses Pelanggan</h6>
                    <ul class="list-unstyled d-flex flex-column gap-2 mb-0" style="font-size: 13px; color: var(--on-surface-variant);">
                        @auth
                            <li><a href="{{ route('customer.dashboard') }}" class="text-decoration-none" style="color: inherit;">Beranda Pelanggan</a></li>
                            <li><a href="{{ route('customer.bookings.index') }}" class="text-decoration-none" style="color: inherit;">Booking Saya</a></li>
                            <li><a href="{{ route('customer.vacation-plans.index') }}" class="text-decoration-none" style="color: inherit;">Rencana Perjalanan</a></li>
                            @if(Route::has('customer.profile'))
                                <li><a href="{{ route('customer.profile') }}" class="text-decoration-none" style="color: inherit;">Akun &amp; Dokumen Saya</a></li>
                            @endif
                        @else
                            <li><a href="{{ route('login') }}" class="text-decoration-none" style="color: inherit;">Masuk Pelanggan</a></li>
                            <li><a href="{{ route('register') }}" class="text-decoration-none" style="color: inherit;">Daftar Akun Baru</a></li>
                        @endauth
                    </ul>
                </div>

                <div class="col-12 col-md-4 col-lg-3">
                    <h6 class="text-uppercase fw-bold mb-3" style="font-size: 12px; letter-spacing: 0.05em; color: var(--on-surface);">Dukungan &amp; Operasional</h6>
                    <div class="d-flex flex-column gap-2" style="font-size: 13px; color: var(--on-surface-variant);">
                        <div class="d-flex align-items-start gap-2">
                            <span class="material-symbols-outlined mt-0.5" style="font-size: 17px; color: var(--primary);">schedule</span>
                            <div>
                                <div class="fw-semibold" style="color: var(--on-surface); font-size: 12px;">Jam Operasional</div>
                                <div>Setiap Hari: 08.00 – 21.00 WIB</div>
                            </div>
                        </div>
                        <div class="d-flex align-items-start gap-2">
                            <span class="material-symbols-outlined mt-0.5" style="font-size: 17px; color: var(--primary);">location_on</span>
                            <div>
                                <div class="fw-semibold" style="color: var(--on-surface); font-size: 12px;">Kantor Operasional</div>
                                <div>Depok &amp; Jabodetabek, Jawa Barat</div>
                            </div>
                        </div>
                        <div class="d-flex align-items-start gap-2">
                            <span class="material-symbols-outlined mt-0.5" style="font-size: 17px; color: var(--primary);">call</span>
                            <div>
                                <div class="fw-semibold" style="color: var(--on-surface); font-size: 12px;">Customer Care</div>
                                <div>+62 812-3456-7890 &bull; halo@tripmate.id</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="pt-4 d-flex flex-column flex-md-row align-items-center justify-content-between gap-2" style="font-size: 13px; color: var(--on-surface-variant);">
                <p class="mb-0">&copy; {{ date('Y') }} PT TripMate Mobilitas Indonesia. Hak cipta dilindungi undang-undang.</p>
                <div class="d-flex align-items-center gap-4">
                    <a href="{{ route('customer.vehicles.index') }}" class="text-decoration-none" style="color: inherit;">Katalog Armada</a>
                    <a href="{{ route('customer.destinations.index') }}" class="text-decoration-none" style="color: inherit;">Destinasi</a>
                    @auth
                        @if(Route::has('customer.profile'))
                            <a href="{{ route('customer.profile') }}" class="text-decoration-none" style="color: inherit;">Verifikasi Identitas</a>
                        @endif
                    @endauth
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
