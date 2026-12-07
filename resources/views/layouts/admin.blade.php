<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel — TripMate Executive Mobility')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Manrope:wght@600;700;800&display=swap" rel="stylesheet"/>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"/>
    <link href="{{ asset('landing/css/bootstrap.min.css') }}" rel="stylesheet"/>
    <link rel="stylesheet" href="{{ asset('landing/css/all.min.css') }}"/>
    <link rel="stylesheet" href="{{ asset('landing/css/style.css') }}"/>
    <style>
        :root {
            --sidebar-width: 264px;
            --topbar-h: 80px;
            --adm-bg: #f4f6f9;
            --adm-border: #e2e5e8;
        }
        * { box-sizing: border-box; }
        body {
            font-family: var(--font-body);
            background: var(--adm-bg);
            color: var(--on-surface);
            margin: 0;
            min-height: 100vh;
        }
        h1, h2, h3, h4, h5, h6, .font-headline {
            font-family: var(--font-heading);
            color: var(--on-surface);
        }

        /* ───── SIDEBAR (Stitch White Executive Surface) ───── */
        #sidebar {
            position: fixed;
            top: 0; left: 0;
            width: var(--sidebar-width);
            height: 100vh;
            background: var(--surface-container-lowest);
            border-right: 1px solid var(--adm-border);
            display: flex;
            flex-direction: column;
            z-index: 1040;
            transition: transform 0.25s ease;
        }
        .adm-sidebar-header {
            height: var(--topbar-h);
            padding: 0 1.25rem;
            border-bottom: 1px solid var(--adm-border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-shrink: 0;
        }
        .adm-brand-box {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            background: var(--primary-container);
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            box-shadow: 0 2px 6px rgba(24, 122, 91, 0.22);
        }
        .adm-ops-tag {
            font-size: 10.5px;
            font-weight: 700;
            letter-spacing: 0.06em;
            color: var(--on-surface-variant);
            background: var(--surface-container-low);
            border: 1px solid var(--adm-border);
            padding: 2px 7px;
            border-radius: 6px;
        }
        .adm-sidebar-scroll {
            flex: 1;
            overflow-y: auto;
            padding: 1rem 0.85rem;
        }
        .adm-nav-section {
            padding: 0.75rem 0.75rem 0.35rem;
            font-size: 11px;
            font-weight: 700;
            color: var(--outline);
            text-transform: uppercase;
            letter-spacing: 0.07em;
        }
        #sidebar .nav-link {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            padding: 10px 12px;
            margin-bottom: 3px;
            border-radius: 10px;
            color: var(--on-surface-variant);
            font-size: 13.5px;
            font-weight: 500;
            text-decoration: none;
            transition: all 0.16s ease;
        }
        #sidebar .nav-link .nav-link-inner {
            display: flex;
            align-items: center;
            gap: 10px;
            min-width: 0;
        }
        #sidebar .nav-link .material-symbols-outlined {
            font-size: 20px;
            flex-shrink: 0;
        }
        #sidebar .nav-link:hover {
            background: var(--surface-container-low);
            color: var(--on-surface);
        }
        #sidebar .nav-link.active {
            background: var(--primary-container);
            color: #ffffff !important;
            font-weight: 600;
            box-shadow: 0 2px 8px rgba(24, 122, 91, 0.2);
        }
        .adm-sidebar-footer {
            padding: 0.9rem 1rem;
            border-top: 1px solid var(--adm-border);
            background: #fafbfc;
            flex-shrink: 0;
        }
        .adm-avatar-circle {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: var(--primary-soft);
            color: var(--primary);
            border: 1px solid #bfe3d5;
            font-family: var(--font-heading);
            font-weight: 700;
            font-size: 13px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            position: relative;
        }
        .adm-online-dot {
            position: absolute;
            bottom: 0;
            right: 0;
            width: 10px;
            height: 10px;
            border-radius: 50%;
            background: var(--primary-container);
            border: 2px solid #fff;
        }

        /* ───── MAIN WRAPPER & TOP HEADER ───── */
        #main-wrapper {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        #topbar-admin {
            height: var(--topbar-h);
            background: rgba(255, 255, 255, 0.94);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid var(--adm-border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 2rem;
            position: sticky;
            top: 0;
            z-index: 1020;
        }
        #content-area {
            padding: 1.75rem 2rem 2.5rem;
            flex: 1;
            max-width: 1600px;
            width: 100%;
            margin: 0 auto;
        }

        /* ───── SHARED STITCH ADMIN COMPONENTS ───── */
        .adm-card {
            background: var(--surface-container-lowest);
            border: 1px solid var(--adm-border);
            border-radius: 14px;
            box-shadow: 0 1px 4px rgba(23, 25, 28, 0.04);
        }
        .adm-btn-primary {
            background: var(--primary-container);
            color: #ffffff;
            border: none;
            border-radius: 9px;
            font-weight: 600;
            font-size: 13.5px;
            padding: 9px 18px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            text-decoration: none;
            transition: background-color 0.18s ease, box-shadow 0.18s ease;
        }
        .adm-btn-primary:hover {
            background: var(--primary);
            color: #ffffff;
            box-shadow: 0 4px 12px rgba(0, 96, 69, 0.2);
        }
        .adm-btn-ghost {
            background: var(--surface-container-low);
            color: var(--on-surface);
            border: 1px solid var(--adm-border);
            border-radius: 9px;
            font-weight: 600;
            font-size: 13px;
            padding: 7px 14px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            text-decoration: none;
            transition: all 0.16s ease;
        }
        .adm-btn-ghost:hover {
            background: var(--surface-container);
            color: var(--primary);
            border-color: rgba(0, 96, 69, 0.35);
        }
        .adm-input, .adm-select, .adm-textarea {
            border: 1px solid var(--adm-border);
            border-radius: 9px;
            background: var(--surface-container-lowest);
            color: var(--on-surface);
            font-family: var(--font-body);
            font-size: 13.5px;
            transition: border-color 0.18s ease, box-shadow 0.18s ease;
        }
        .adm-input:focus, .adm-select:focus, .adm-textarea:focus {
            border-color: var(--primary-container);
            box-shadow: 0 0 0 3px rgba(24, 122, 91, 0.12);
            outline: none;
        }
        .adm-label {
            font-size: 12.5px;
            font-weight: 600;
            color: var(--on-surface);
            margin-bottom: 6px;
            display: block;
        }
        .adm-table thead th {
            background: var(--surface-container-low);
            color: var(--on-surface-variant);
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            border-bottom: 1px solid var(--adm-border);
            padding: 13px 18px;
            white-space: nowrap;
        }
        .adm-table tbody td {
            padding: 14px 18px;
            vertical-align: middle;
            border-bottom: 1px solid rgba(226, 229, 232, 0.65);
            font-size: 13.5px;
        }
        .adm-table tbody tr:hover {
            background: #fafbfc;
        }
        .adm-pill {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 4px 10px;
            border-radius: 9999px;
            font-size: 11.5px;
            font-weight: 700;
            white-space: nowrap;
        }
        .alert-success-tm {
            background: var(--primary-soft);
            border-left: 4px solid var(--primary-container);
            color: var(--primary);
            padding: 0.85rem 1.15rem;
            border-radius: 10px;
            font-size: 13.5px;
            font-weight: 500;
            margin-bottom: 1.25rem;
        }
        .alert-error-tm {
            background: #fef2f2;
            border-left: 4px solid var(--error);
            color: #991b1b;
            padding: 0.85rem 1.15rem;
            border-radius: 10px;
            font-size: 13.5px;
            font-weight: 500;
            margin-bottom: 1.25rem;
        }

        /* Mobile sidebar toggle */
        @media (max-width: 991.98px) {
            #sidebar { transform: translateX(-100%); }
            #sidebar.show { transform: translateX(0); }
            #main-wrapper { margin-left: 0; }
            #topbar-admin { padding: 0 1rem; }
            #content-area { padding: 1.25rem 1rem 2rem; }
            #sidebar-overlay {
                display: none;
                position: fixed; inset: 0; background: rgba(22, 28, 34, 0.45); backdrop-filter: blur(2px); z-index: 1035;
            }
            #sidebar-overlay.show { display: block; }
        }
    </style>
    @stack('styles')
</head>
<body>
    @php
        $adminUser = auth()->user();
        $pendingPaymentNavCount = \App\Models\Payment::where('status', \App\Enums\PaymentStatus::Pending)
            ->whereNotNull('proof_path')
            ->count();
        $pendingBookingNavCount = \App\Models\Booking::where('status', \App\Enums\BookingStatus::Pending)->count();
    @endphp

    <!-- Sidebar Overlay (mobile) -->
    <div id="sidebar-overlay" onclick="closeSidebar()"></div>

    <!-- STITCH PERSISTENT LEFT SIDEBAR -->
    <aside id="sidebar">
        <div>
            <!-- Brand Header -->
            <div class="adm-sidebar-header">
                <a href="{{ route('admin.dashboard') }}" class="d-flex align-items-center gap-2 text-decoration-none">
                    <div class="adm-brand-box">
                        <span class="material-symbols-outlined" style="font-size: 22px;">directions_car</span>
                    </div>
                    <div class="d-flex flex-column">
                        <span style="font-family: var(--font-heading); font-weight: 700; font-size: 17px; color: var(--on-surface); line-height: 1.1; letter-spacing: -0.02em;">TripMate</span>
                        <span style="font-size: 11px; color: var(--text-muted); font-weight: 500;">
                            {{ $adminUser->isAdmin() ? 'Automotive Admin' : 'Staff Operasional' }}
                        </span>
                    </div>
                </a>
                <span class="adm-ops-tag">OPS</span>
            </div>
        </div>

        <!-- Navigation Menu -->
        <div class="adm-sidebar-scroll">
            <div class="adm-nav-section" style="padding-top: 0;">Menu Utama</div>
            <nav>
                <a href="{{ route('admin.dashboard') }}"
                   class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <span class="nav-link-inner">
                        <span class="material-symbols-outlined">grid_view</span>
                        <span>Dashboard</span>
                    </span>
                </a>

                @if($adminUser->hasPermission('manage_bookings') || $adminUser->hasPermission('manage_payments') || $adminUser->hasPermission('manage_maintenance'))
                    <div class="adm-nav-section">Operasional</div>
                    @if($adminUser->hasPermission('manage_bookings'))
                        <a href="{{ route('admin.bookings.index') }}"
                           class="nav-link {{ request()->routeIs('admin.bookings.*') ? 'active' : '' }}">
                            <span class="nav-link-inner">
                                <span class="material-symbols-outlined">calendar_month</span>
                                <span>Kelola Booking</span>
                            </span>
                            @if($pendingBookingNavCount > 0)
                                <span class="badge rounded-pill" style="background: {{ request()->routeIs('admin.bookings.*') ? 'rgba(255,255,255,0.22)' : '#fef3c7' }}; color: {{ request()->routeIs('admin.bookings.*') ? '#fff' : '#92400e' }}; font-size: 11px;">
                                    {{ $pendingBookingNavCount }}
                                </span>
                            @endif
                        </a>
                    @endif
                    @if($adminUser->hasPermission('manage_payments'))
                        <a href="{{ route('admin.payments.index') }}"
                           class="nav-link {{ request()->routeIs('admin.payments.*') ? 'active' : '' }}">
                            <span class="nav-link-inner">
                                <span class="material-symbols-outlined">payments</span>
                                <span>Verifikasi Pembayaran</span>
                            </span>
                            @if($pendingPaymentNavCount > 0)
                                <span class="badge rounded-pill" style="background: {{ request()->routeIs('admin.payments.*') ? 'rgba(255,255,255,0.22)' : '#fef3c7' }}; color: {{ request()->routeIs('admin.payments.*') ? '#fff' : '#92400e' }}; font-size: 11px;">
                                    {{ $pendingPaymentNavCount }}
                                </span>
                            @endif
                        </a>
                    @endif
                    @if($adminUser->hasPermission('manage_maintenance'))
                        <a href="{{ route('admin.maintenance.index') }}"
                           class="nav-link {{ request()->routeIs('admin.maintenance.*') ? 'active' : '' }}">
                            <span class="nav-link-inner">
                                <span class="material-symbols-outlined">build</span>
                                <span>Jadwal Maintenance</span>
                            </span>
                        </a>
                    @endif
                @endif

                @if($adminUser->hasPermission('manage_vehicles') || $adminUser->hasPermission('manage_destinations'))
                    <div class="adm-nav-section">Master Data</div>
                    @if($adminUser->hasPermission('manage_vehicles'))
                        <a href="{{ route('admin.vehicles.index') }}"
                           class="nav-link {{ request()->routeIs('admin.vehicles.*') ? 'active' : '' }}">
                            <span class="nav-link-inner">
                                <span class="material-symbols-outlined">directions_car</span>
                                <span>Armada Kendaraan</span>
                            </span>
                        </a>
                    @endif
                    @if($adminUser->hasPermission('manage_destinations'))
                        <a href="{{ route('admin.destinations.index') }}"
                           class="nav-link {{ request()->routeIs('admin.destinations.*') ? 'active' : '' }}">
                            <span class="nav-link-inner">
                                <span class="material-symbols-outlined">explore</span>
                                <span>Destinasi Wisata</span>
                            </span>
                        </a>
                    @endif
                @endif

                @if($adminUser->isAdmin())
                    <div class="adm-nav-section">Administrasi</div>
                    <a href="{{ route('admin.staff.index') }}"
                       class="nav-link {{ request()->routeIs('admin.staff.*') ? 'active' : '' }}">
                        <span class="nav-link-inner">
                            <span class="material-symbols-outlined">manage_accounts</span>
                            <span>Kelola Staff &amp; Akses</span>
                        </span>
                    </a>
                @endif

                <div class="adm-nav-section">Portal</div>
                <a href="{{ route('home') }}" class="nav-link">
                    <span class="nav-link-inner">
                        <span class="material-symbols-outlined">public</span>
                        <span>Ke Situs Utama</span>
                    </span>
                </a>
            </nav>
        </div>

        <!-- User Profile Footer -->
        <div class="adm-sidebar-footer">
            <div class="d-flex align-items-center justify-content-between gap-2">
                <div class="d-flex align-items-center gap-2 min-w-0">
                    <div class="adm-avatar-circle">
                        {{ $adminUser->initials }}
                        <span class="adm-online-dot"></span>
                    </div>
                    <div class="min-w-0">
                        <div class="fw-semibold text-truncate" style="font-size: 13px; color: var(--on-surface);">{{ $adminUser->name }}</div>
                        <div class="text-truncate" style="font-size: 11px; color: var(--text-muted);">{{ $adminUser->role->label() ?? 'Admin' }}</div>
                    </div>
                </div>
                <form action="{{ route('logout') }}" method="POST" class="m-0">
                    @csrf
                    <button type="submit" title="Keluar" class="btn btn-sm p-1 d-inline-flex align-items-center justify-content-center rounded-2"
                            style="width: 32px; height: 32px; color: var(--text-muted); border: 1px solid transparent;"
                            onmouseover="this.style.color='var(--error)';this.style.background='#fff';this.style.borderColor='var(--adm-border)';"
                            onmouseout="this.style.color='var(--text-muted)';this.style.background='transparent';this.style.borderColor='transparent';">
                        <span class="material-symbols-outlined" style="font-size: 18px;">logout</span>
                    </button>
                </form>
            </div>
        </div>
    </aside>

    <!-- MAIN WRAPPER -->
    <div id="main-wrapper">
        <!-- STITCH TOPBAR -->
        <header id="topbar-admin">
            <div class="d-flex align-items-center gap-3 min-w-0">
                <button class="btn btn-sm d-lg-none p-2 rounded-2" onclick="toggleSidebar()" style="border: 1px solid var(--adm-border); background: var(--surface-container-low);">
                    <span class="material-symbols-outlined" style="font-size: 20px;">menu</span>
                </button>
                <div class="min-w-0">
                    <h1 class="mb-0 text-truncate" style="font-family: var(--font-heading); font-size: 20px; font-weight: 700; color: var(--on-surface); letter-spacing: -0.015em;">
                        @yield('page_title', 'Dashboard')
                    </h1>
                    <p class="mb-0 d-none d-sm-block text-truncate" style="font-size: 12.5px; color: var(--text-muted);">
                        @yield('page_subtitle', 'Panel manajemen operasional & armada TripMate Executive')
                    </p>
                </div>
            </div>

            <div class="d-flex align-items-center gap-3 flex-shrink-0">
                <!-- Date Indicator -->
                <div class="d-none md:flex d-md-inline-flex align-items-center gap-2 px-3 py-2 rounded-2" style="background: var(--adm-bg); border: 1px solid var(--adm-border); font-size: 12px; font-weight: 600; color: var(--on-surface);">
                    <span class="material-symbols-outlined" style="font-size: 17px; color: var(--text-muted);">calendar_today</span>
                    <span>{{ now()->translatedFormat('l, d M Y') }}</span>
                </div>

                <!-- Notification Trigger -->
                @if($adminUser->hasPermission('manage_payments') || $adminUser->hasPermission('manage_bookings'))
                    <a href="{{ $adminUser->hasPermission('manage_payments') ? route('admin.payments.index') : route('admin.bookings.index') }}"
                       class="position-relative d-inline-flex align-items-center justify-content-center rounded-2 bg-white text-decoration-none"
                       style="width: 40px; height: 40px; border: 1px solid var(--adm-border); color: var(--text-muted);" title="Antrean Verifikasi">
                        <span class="material-symbols-outlined" style="font-size: 20px;">notifications</span>
                        @if(($adminUser->hasPermission('manage_payments') && $pendingPaymentNavCount > 0) || ($adminUser->hasPermission('manage_bookings') && $pendingBookingNavCount > 0))
                            <span class="position-absolute rounded-circle" style="top: 8px; right: 8px; width: 8px; height: 8px; background: var(--error); box-shadow: 0 0 0 2px #fff;"></span>
                        @endif
                    </a>
                @endif

                <div class="d-none d-sm-block" style="width: 1px; height: 24px; background: var(--adm-border);"></div>

                <!-- Admin Profile Chip -->
                <div class="dropdown">
                    <button class="btn p-0 border-0 bg-transparent d-flex align-items-center gap-2" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <div class="rounded-circle text-white d-flex align-items-center justify-content-center fw-bold"
                             style="width: 36px; height: 36px; background: var(--primary-container); font-size: 12px;">
                            {{ $adminUser->initials }}
                        </div>
                        <div class="d-none d-md-flex flex-column text-start">
                            <span class="fw-semibold" style="font-size: 12.5px; color: var(--on-surface); line-height: 1.2;">{{ $adminUser->name }}</span>
                            <span style="font-size: 11px; color: var(--text-muted);">{{ $adminUser->role->label() ?? 'Console' }}</span>
                        </div>
                        <span class="material-symbols-outlined d-none d-md-inline" style="font-size: 18px; color: var(--text-muted);">expand_more</span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end border-0 rounded-3 p-2 mt-2" style="min-width: 210px; box-shadow: 0 16px 36px rgba(23,25,28,0.12);">
                        <li><a class="dropdown-item rounded-2 py-2" style="font-size: 13px;" href="{{ route('admin.dashboard') }}">Dashboard Operasional</a></li>
                        @if($adminUser->hasPermission('manage_bookings'))
                            <li><a class="dropdown-item rounded-2 py-2" style="font-size: 13px;" href="{{ route('admin.bookings.index') }}">Kelola Booking</a></li>
                        @endif
                        @if($adminUser->isAdmin())
                            <li><a class="dropdown-item rounded-2 py-2" style="font-size: 13px;" href="{{ route('admin.staff.index') }}">Kelola Staff &amp; Akses</a></li>
                        @endif
                        <li><a class="dropdown-item rounded-2 py-2" style="font-size: 13px;" href="{{ route('home') }}">Lihat Situs Pelanggan</a></li>
                        <li><hr class="dropdown-divider my-1"></li>
                        <li>
                            <form action="{{ route('logout') }}" method="POST" class="m-0">
                                @csrf
                                <button type="submit" class="dropdown-item rounded-2 py-2 text-danger fw-semibold" style="font-size: 13px;">Keluar</button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </header>

        <!-- CONTENT -->
        <main id="content-area">
            @if(session('success'))
                <div class="alert-success-tm d-flex align-items-center gap-2">
                    <span class="material-symbols-outlined" style="font-size: 20px;">check_circle</span>
                    <span>{{ session('success') }}</span>
                </div>
            @endif
            @if(session('error'))
                <div class="alert-error-tm d-flex align-items-center gap-2">
                    <span class="material-symbols-outlined" style="font-size: 20px;">error</span>
                    <span>{{ session('error') }}</span>
                </div>
            @endif
            @if($errors->any())
                <div class="alert-error-tm">
                    <p class="fw-semibold mb-1 d-flex align-items-center gap-1">
                        <span class="material-symbols-outlined" style="font-size: 18px;">cancel</span>
                        Terdapat beberapa kesalahan input:
                    </p>
                    <ul class="mb-0 ps-4" style="font-size: 12.5px;">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    <script src="{{ asset('landing/js/jquery-3.7.1.min.js') }}"></script>
    <script src="{{ asset('landing/js/bootstrap.bundle.min.js') }}"></script>
    <script>
        function toggleSidebar() {
            document.getElementById('sidebar').classList.toggle('show');
            document.getElementById('sidebar-overlay').classList.toggle('show');
        }
        function closeSidebar() {
            document.getElementById('sidebar').classList.remove('show');
            document.getElementById('sidebar-overlay').classList.remove('show');
        }
    </script>
    @stack('scripts')
</body>
</html>
