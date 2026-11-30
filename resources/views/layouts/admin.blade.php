<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel – TripMate')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet"/>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"/>
    <link href="{{ asset('landing/css/bootstrap.min.css') }}" rel="stylesheet"/>
    <link rel="stylesheet" href="{{ asset('landing/css/all.min.css') }}"/>
    <style>
        :root {
            --sidebar-bg: #181212;
            --sidebar-hover: #261E1E;
            --sidebar-active: #DC2626;
            --sidebar-text: #cbd5e1;
            --sidebar-width: 260px;
            --topbar-h: 64px;
            --primary: #DC2626;
        }
        * { box-sizing: border-box; }
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: #f1f5f9;
            color: #1e293b;
            margin: 0;
        }

        /* ───── SIDEBAR ───── */
        #sidebar {
            position: fixed;
            top: 0; left: 0;
            width: var(--sidebar-width);
            height: 100vh;
            background: var(--sidebar-bg);
            display: flex;
            flex-direction: column;
            z-index: 1000;
            overflow-y: auto;
            transition: transform .3s ease;
        }
        #sidebar .sidebar-brand {
            padding: 1.25rem 1.5rem;
            border-bottom: 1px solid rgba(255,255,255,.07);
        }
        #sidebar .brand-name {
            font-size: 1.25rem;
            font-weight: 700;
            color: #fff;
            letter-spacing: -.5px;
        }
        #sidebar .brand-name span { color: var(--primary); }
        #sidebar .brand-role {
            font-size: .7rem;
            color: #64748b;
            margin-top: 2px;
        }

        #sidebar .nav-section {
            padding: .5rem 1rem .25rem;
            font-size: .65rem;
            font-weight: 600;
            color: #475569;
            text-transform: uppercase;
            letter-spacing: .08em;
        }
        #sidebar .nav-link {
            display: flex;
            align-items: center;
            gap: .65rem;
            padding: .6rem 1.25rem;
            margin: .15rem .75rem;
            border-radius: 8px;
            color: var(--sidebar-text);
            font-size: .82rem;
            font-weight: 500;
            text-decoration: none;
            transition: background .15s, color .15s;
        }
        #sidebar .nav-link i { width: 16px; text-align: center; font-size: .85rem; }
        #sidebar .nav-link:hover { background: var(--sidebar-hover); color: #fff; }
        #sidebar .nav-link.active { background: var(--sidebar-active); color: #fff; }
        #sidebar .sidebar-footer {
            margin-top: auto;
            padding: 1rem 1.25rem;
            border-top: 1px solid rgba(255,255,255,.07);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        /* ───── MAIN WRAPPER ───── */
        #main-wrapper {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* ───── TOPBAR ───── */
        #topbar-admin {
            height: var(--topbar-h);
            background: #fff;
            border-bottom: 1px solid #e2e8f0;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 2rem;
            position: sticky;
            top: 0;
            z-index: 100;
        }
        #topbar-admin .page-title {
            font-size: 1rem;
            font-weight: 600;
            color: #0f172a;
        }
        #topbar-admin .topbar-user {
            font-size: .82rem;
            color: #64748b;
        }
        #topbar-admin .topbar-user strong { color: #0f172a; }

        /* ───── CONTENT ───── */
        #content-area {
            padding: 1.75rem 2rem;
            flex: 1;
        }

        /* ───── ALERT BOXES ───── */
        .alert-success-tm {
            background: #dcfce7;
            border-left: 4px solid #22c55e;
            color: #14532d;
            padding: .75rem 1rem;
            border-radius: 0 8px 8px 0;
            font-size: .84rem;
            margin-bottom: 1rem;
        }
        .alert-error-tm {
            background: #fee2e2;
            border-left: 4px solid #ef4444;
            color: #7f1d1d;
            padding: .75rem 1rem;
            border-radius: 0 8px 8px 0;
            font-size: .84rem;
            margin-bottom: 1rem;
        }

        /* ───── CARDS ───── */
        .card-tm {
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            box-shadow: 0 1px 4px rgba(0,0,0,.04);
        }

        /* ───── BADGE STATUS ───── */
        .badge-status {
            padding: .3em .7em;
            border-radius: 999px;
            font-size: .72rem;
            font-weight: 600;
        }

        /* Mobile sidebar toggle */
        @media (max-width: 991.98px) {
            #sidebar { transform: translateX(-100%); }
            #sidebar.show { transform: translateX(0); }
            #main-wrapper { margin-left: 0; }
            #sidebar-overlay {
                display: none;
                position: fixed; inset: 0; background: rgba(0,0,0,.5); z-index: 999;
            }
            #sidebar-overlay.show { display: block; }
        }
    </style>
    @stack('styles')
</head>
<body>

    <!-- Sidebar Overlay (mobile) -->
    <div id="sidebar-overlay" onclick="closeSidebar()"></div>

    <!-- SIDEBAR -->
    <aside id="sidebar">
        <div class="sidebar-brand">
            <div class="brand-name">Trip<span>Mate</span></div>
            <div class="brand-role">
                <i class="fas fa-shield-alt me-1"></i>{{ auth()->user()->role->label() ?? 'Admin Panel' }}
            </div>
        </div>

        <nav class="py-2">
            <a href="{{ route('admin.dashboard') }}"
               class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="fas fa-tachometer-alt"></i> Dashboard
            </a>

            <div class="nav-section">Operasional</div>
            <a href="{{ route('admin.bookings.index') }}"
               class="nav-link {{ request()->routeIs('admin.bookings.*') ? 'active' : '' }}">
                <i class="fas fa-calendar-check"></i> Kelola Booking
            </a>
            <a href="{{ route('admin.payments.index') }}"
               class="nav-link {{ request()->routeIs('admin.payments.*') ? 'active' : '' }}">
                <i class="fas fa-money-bill-wave"></i> Verifikasi Pembayaran
            </a>
            <a href="{{ route('admin.maintenance.index') }}"
               class="nav-link {{ request()->routeIs('admin.maintenance.*') ? 'active' : '' }}">
                <i class="fas fa-tools"></i> Jadwal Maintenance
            </a>

            @if(auth()->user()->isAdmin())
                <div class="nav-section">Master Data</div>
                <a href="{{ route('admin.vehicles.index') }}"
                   class="nav-link {{ request()->routeIs('admin.vehicles.*') ? 'active' : '' }}">
                    <i class="fas fa-car"></i> Armada Kendaraan
                </a>
                <a href="{{ route('admin.destinations.index') }}"
                   class="nav-link {{ request()->routeIs('admin.destinations.*') ? 'active' : '' }}">
                    <i class="fas fa-map-marked-alt"></i> Destinasi Wisata
                </a>
            @endif
        </nav>

        <div class="sidebar-footer">
            <a href="{{ route('home') }}" class="text-decoration-none" style="font-size:.75rem;color:#60a5fa;">
                <i class="fas fa-arrow-left me-1"></i>Ke Situs Utama
            </a>
            <form action="{{ route('logout') }}" method="POST" class="d-inline">
                @csrf
                <button type="submit" style="background:none;border:none;font-size:.75rem;color:#f87171;cursor:pointer;">
                    <i class="fas fa-sign-out-alt me-1"></i>Keluar
                </button>
            </form>
        </div>
    </aside>

    <!-- MAIN WRAPPER -->
    <div id="main-wrapper">
        <!-- TOPBAR -->
        <header id="topbar-admin">
            <div class="d-flex align-items-center gap-3">
                <button class="btn btn-sm btn-light d-lg-none" onclick="toggleSidebar()" style="border:1px solid #e2e8f0;">
                    <i class="fas fa-bars"></i>
                </button>
                <span class="page-title">@yield('page_title', 'Dashboard')</span>
            </div>
            <div class="topbar-user">
                Halo, <strong>{{ auth()->user()->name }}</strong>
            </div>
        </header>

        <!-- CONTENT -->
        <main id="content-area">
            @if(session('success'))
                <div class="alert-success-tm">
                    <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                </div>
            @endif
            @if(session('error'))
                <div class="alert-error-tm">
                    <i class="fas fa-times-circle me-2"></i>{{ session('error') }}
                </div>
            @endif
            @if($errors->any())
                <div class="alert-error-tm">
                    <p class="fw-semibold mb-1">Terdapat beberapa kesalahan input:</p>
                    <ul class="mb-0 ps-3" style="font-size:.8rem;">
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
