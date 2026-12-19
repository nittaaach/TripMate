<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'TripMate Automotive Admin')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Manrope:wght@600;700;800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet">
    @vite(['resources/css/admin.css', 'resources/js/app.js'])
    <script>
        if (localStorage.getItem('tm_admin_sidebar_collapsed') === '1') {
            document.documentElement.classList.add('tm-sidebar-collapsed');
        }
    </script>
    @stack('styles')
</head>
<body class="bg-app-bg text-text-primary antialiased min-h-screen flex">
@php
    $adminUser = auth()->user();
    $pendingBookingNavCount = \App\Models\Booking::where('status', \App\Enums\BookingStatus::Pending)->count();
    $pendingPaymentNavCount = \App\Models\Payment::where('status', \App\Enums\PaymentStatus::Pending)
        ->whereNotNull('proof_path')
        ->count();
    $pendingDocNavCount = \App\Models\User::where('role', \App\Enums\UserRole::Customer)
        ->where(function ($q) {
            $q->where('ktp_status', 'pending')->orWhere('sim_status', 'pending');
        })->count();
    $unreadMessageNavCount = \Illuminate\Support\Facades\Schema::hasTable('conversations')
        ? \App\Models\Conversation::where('unread_admin_count', '>', 0)->count()
        : 0;
    $totalAlertCount = ($adminUser->hasPermission('manage_bookings') ? $pendingBookingNavCount : 0)
        + ($adminUser->hasPermission('verify_documents') ? $pendingDocNavCount : 0)
        + ($adminUser->hasPermission('manage_payments') ? $pendingPaymentNavCount : 0);

    $navLinkClass = function (bool $active): string {
        return $active
            ? 'flex items-center justify-between gap-2.5 px-3 py-2.5 rounded-[10px] bg-primary text-white font-semibold text-[13.5px] shadow-xs transition-all'
            : 'flex items-center justify-between gap-2.5 px-3 py-2.5 rounded-[10px] text-text-secondary hover:bg-app-bg hover:text-text-primary font-medium text-[13.5px] transition-all';
    };
@endphp

    <!-- Mobile Sidebar Overlay -->
    <div id="sidebar-overlay" class="fixed inset-0 tm-drawer-backdrop z-40 hidden lg:hidden" onclick="TripMateAdmin.closeSidebar()"></div>

    <!-- Persistent Left Sidebar (260px — Stitch Automotive Admin) -->
    <aside id="admin-sidebar"
           class="fixed left-0 top-0 h-screen w-[260px] bg-white border-r border-card-border z-50 flex flex-col justify-between select-none -translate-x-full lg:translate-x-0 transition-transform duration-200 ease-out">
        <div class="flex flex-col h-full overflow-hidden">
            <!-- Brand Header -->
            <div class="h-20 px-5 flex items-center justify-between border-b border-card-border shrink-0">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 min-w-0">
                    <div class="w-10 h-10 rounded-xl bg-primary flex items-center justify-center text-white shadow-xs shrink-0">
                        <span class="material-symbols-outlined text-[22px]">directions_car</span>
                    </div>
                    <div class="flex flex-col min-w-0">
                        <span class="font-headline font-bold text-[17px] leading-tight tracking-tight text-text-primary truncate">TripMate</span>
                        <span class="text-[11px] text-text-secondary font-medium truncate">
                            {{ $adminUser->isAdmin() ? 'Automotive Admin' : 'Staff Operasional' }}
                        </span>
                    </div>
                </a>
                <div class="flex items-center gap-1.5 shrink-0">
                    <span class="text-[10.5px] font-bold tracking-wider text-text-secondary bg-app-bg px-2 py-0.5 rounded border border-card-border">OPS</span>
                    <button type="button" onclick="TripMateAdmin.toggleSidebar()"
                            title="Tutup Sidebar"
                            aria-label="Tutup Sidebar"
                            class="w-7 h-7 rounded-lg text-text-secondary hover:text-text-primary hover:bg-app-bg flex items-center justify-center transition-colors cursor-pointer">
                        <span class="material-symbols-outlined text-[18px]">chevron_left</span>
                    </button>
                </div>
            </div>

            <!-- Navigation Menu -->
            <div class="flex-1 overflow-y-auto px-3 py-4 space-y-5">
                <!-- MENU UTAMA (12 Core Stitch Items) -->
                <div>
                    <div class="px-3 mb-2 text-[10.5px] font-bold uppercase tracking-[0.08em] text-text-secondary/80">
                        Menu Utama
                    </div>
                    <nav class="space-y-0.5">
                        <a href="{{ route('admin.dashboard') }}" class="{{ $navLinkClass(request()->routeIs('admin.dashboard')) }}">
                            <span class="flex items-center gap-2.5 min-w-0">
                                <span class="material-symbols-outlined text-[20px] shrink-0">grid_view</span>
                                <span class="truncate">Dashboard</span>
                            </span>
                        </a>

                        @if($adminUser->hasPermission('manage_bookings'))
                            <a href="{{ route('admin.bookings.index') }}" class="{{ $navLinkClass(request()->routeIs('admin.bookings.*')) }}">
                                <span class="flex items-center gap-2.5 min-w-0">
                                    <span class="material-symbols-outlined text-[20px] shrink-0">calendar_month</span>
                                    <span class="truncate">Booking Management</span>
                                </span>
                                @if($pendingBookingNavCount > 0)
                                    <span class="px-2 py-0.5 text-[11px] font-bold rounded-full {{ request()->routeIs('admin.bookings.*') ? 'bg-white/20 text-white' : 'bg-badge-amber-bg text-badge-amber-text' }}">
                                        {{ $pendingBookingNavCount }}
                                    </span>
                                @endif
                            </a>
                        @endif

                        @if($adminUser->hasPermission('verify_documents') && Route::has('admin.documents.index'))
                            <a href="{{ route('admin.documents.index') }}" class="{{ $navLinkClass(request()->routeIs('admin.documents.*')) }}">
                                <span class="flex items-center gap-2.5 min-w-0">
                                    <span class="material-symbols-outlined text-[20px] shrink-0">verified_user</span>
                                    <span class="truncate">Verifikasi Dokumen</span>
                                </span>
                                @if($pendingDocNavCount > 0)
                                    <span class="px-2 py-0.5 text-[11px] font-bold rounded-full {{ request()->routeIs('admin.documents.*') ? 'bg-white/20 text-white' : 'bg-badge-amber-bg text-badge-amber-text' }}">
                                        {{ $pendingDocNavCount }}
                                    </span>
                                @endif
                            </a>
                        @endif

                        @if($adminUser->hasPermission('manage_vehicles'))
                            <a href="{{ route('admin.vehicles.index') }}" class="{{ $navLinkClass(request()->routeIs('admin.vehicles.*')) }}">
                                <span class="flex items-center gap-2.5 min-w-0">
                                    <span class="material-symbols-outlined text-[20px] shrink-0">directions_car</span>
                                    <span class="truncate">Manajemen Armada</span>
                                </span>
                            </a>
                        @endif

                        @if($adminUser->hasPermission('manage_customers') && Route::has('admin.customers.index'))
                            <a href="{{ route('admin.customers.index') }}" class="{{ $navLinkClass(request()->routeIs('admin.customers.*')) }}">
                                <span class="flex items-center gap-2.5 min-w-0">
                                    <span class="material-symbols-outlined text-[20px] shrink-0">group</span>
                                    <span class="truncate">Data Pelanggan</span>
                                </span>
                            </a>
                        @endif

                        @if($adminUser->hasPermission('manage_payments'))
                            <a href="{{ route('admin.payments.index') }}" class="{{ $navLinkClass(request()->routeIs('admin.payments.*')) }}">
                                <span class="flex items-center gap-2.5 min-w-0">
                                    <span class="material-symbols-outlined text-[20px] shrink-0">payments</span>
                                    <span class="truncate">Manajemen Pembayaran</span>
                                </span>
                                @if($pendingPaymentNavCount > 0)
                                    <span class="px-2 py-0.5 text-[11px] font-bold rounded-full {{ request()->routeIs('admin.payments.*') ? 'bg-white/20 text-white' : 'bg-badge-amber-bg text-badge-amber-text' }}">
                                        {{ $pendingPaymentNavCount }}
                                    </span>
                                @endif
                            </a>
                        @endif

                        @if($adminUser->hasPermission('manage_operations') && Route::has('admin.operations.index'))
                            <a href="{{ route('admin.operations.index') }}" class="{{ $navLinkClass(request()->routeIs('admin.operations.*')) }}">
                                <span class="flex items-center gap-2.5 min-w-0">
                                    <span class="material-symbols-outlined text-[20px] shrink-0">car_rental</span>
                                    <span class="truncate">Operasional Rental</span>
                                </span>
                            </a>
                        @endif

                        @if($adminUser->hasPermission('manage_inspections') && Route::has('admin.inspections.index'))
                            <a href="{{ route('admin.inspections.index') }}" class="{{ $navLinkClass(request()->routeIs('admin.inspections.*')) }}">
                                <span class="flex items-center gap-2.5 min-w-0">
                                    <span class="material-symbols-outlined text-[20px] shrink-0">fact_check</span>
                                    <span class="truncate">Inspeksi &amp; Kerusakan</span>
                                </span>
                            </a>
                        @endif

                        @if($adminUser->hasPermission('manage_settlements') && Route::has('admin.settlements.index'))
                            <a href="{{ route('admin.settlements.index') }}" class="{{ $navLinkClass(request()->routeIs('admin.settlements.*')) }}">
                                <span class="flex items-center gap-2.5 min-w-0">
                                    <span class="material-symbols-outlined text-[20px] shrink-0">currency_exchange</span>
                                    <span class="truncate">Settlement &amp; Refund</span>
                                </span>
                            </a>
                        @endif

                        @if($adminUser->hasPermission('view_reports') && Route::has('admin.reports.index'))
                            <a href="{{ route('admin.reports.index') }}" class="{{ $navLinkClass(request()->routeIs('admin.reports.*')) }}">
                                <span class="flex items-center gap-2.5 min-w-0">
                                    <span class="material-symbols-outlined text-[20px] shrink-0">bar_chart</span>
                                    <span class="truncate">Laporan &amp; Analitik</span>
                                </span>
                            </a>
                        @endif

                        @if($adminUser->hasPermission('manage_messages') && Route::has('admin.messages.index'))
                            <a href="{{ route('admin.messages.index') }}" class="{{ $navLinkClass(request()->routeIs('admin.messages.*')) }}">
                                <span class="flex items-center gap-2.5 min-w-0">
                                    <span class="material-symbols-outlined text-[20px] shrink-0">chat</span>
                                    <span class="truncate">Pesan</span>
                                </span>
                                @if($unreadMessageNavCount > 0)
                                    <span class="px-2 py-0.5 text-[11px] font-bold rounded-full {{ request()->routeIs('admin.messages.*') ? 'bg-white/20 text-white' : 'bg-primary-subtle text-primary' }}">
                                        {{ $unreadMessageNavCount }}
                                    </span>
                                @endif
                            </a>
                        @endif

                        @if($adminUser->isAdmin() && Route::has('admin.settings.index'))
                            <a href="{{ route('admin.settings.index') }}" class="{{ $navLinkClass(request()->routeIs('admin.settings.*')) }}">
                                <span class="flex items-center gap-2.5 min-w-0">
                                    <span class="material-symbols-outlined text-[20px] shrink-0">settings</span>
                                    <span class="truncate">Pengaturan Sistem</span>
                                </span>
                            </a>
                        @endif
                    </nav>
                </div>

                <!-- EKOSISTEM & ADMINISTRASI -->
                @if($adminUser->hasPermission('manage_maintenance') || $adminUser->hasPermission('manage_destinations') || $adminUser->isAdmin())
                    <div>
                        <div class="px-3 mb-2 text-[10.5px] font-bold uppercase tracking-[0.08em] text-text-secondary/80">
                            Pendukung &amp; Akses
                        </div>
                        <nav class="space-y-0.5">
                            @if($adminUser->hasPermission('manage_maintenance'))
                                <a href="{{ route('admin.maintenance.index') }}" class="{{ $navLinkClass(request()->routeIs('admin.maintenance.*')) }}">
                                    <span class="flex items-center gap-2.5 min-w-0">
                                        <span class="material-symbols-outlined text-[20px] shrink-0">build</span>
                                        <span class="truncate">Jadwal Maintenance</span>
                                    </span>
                                </a>
                            @endif

                            @if($adminUser->hasPermission('manage_destinations'))
                                <a href="{{ route('admin.destinations.index') }}" class="{{ $navLinkClass(request()->routeIs('admin.destinations.*')) }}">
                                    <span class="flex items-center gap-2.5 min-w-0">
                                        <span class="material-symbols-outlined text-[20px] shrink-0">explore</span>
                                        <span class="truncate">Destinasi Wisata</span>
                                    </span>
                                </a>
                            @endif

                            @if($adminUser->isAdmin())
                                <a href="{{ route('admin.staff.index') }}" class="{{ $navLinkClass(request()->routeIs('admin.staff.*')) }}">
                                    <span class="flex items-center gap-2.5 min-w-0">
                                        <span class="material-symbols-outlined text-[20px] shrink-0">manage_accounts</span>
                                        <span class="truncate">Manajemen Staff</span>
                                    </span>
                                </a>
                            @endif
                        </nav>
                    </div>
                @endif

                <!-- PORTAL -->
                <div>
                    <div class="px-3 mb-2 text-[10.5px] font-bold uppercase tracking-[0.08em] text-text-secondary/80">
                        Portal
                    </div>
                    <nav class="space-y-0.5">
                        @if(Route::has('admin.profile.index'))
                            <a href="{{ route('admin.profile.index') }}" class="{{ $navLinkClass(request()->routeIs('admin.profile.*')) }}">
                                <span class="flex items-center gap-2.5 min-w-0">
                                    <span class="material-symbols-outlined text-[20px] shrink-0">account_circle</span>
                                    <span class="truncate">Profil Akun</span>
                                </span>
                            </a>
                        @endif
                        <a href="{{ route('home') }}" class="{{ $navLinkClass(false) }}">
                            <span class="flex items-center gap-2.5 min-w-0">
                                <span class="material-symbols-outlined text-[20px] shrink-0">public</span>
                                <span class="truncate">Situs Pelanggan</span>
                            </span>
                        </a>
                    </nav>
                </div>
            </div>

            <!-- Sidebar Footer User Profile -->
            <div class="px-4 py-3.5 border-t border-card-border bg-[#FAFBFD] shrink-0">
                <div class="flex items-center justify-between gap-2">
                    <a href="{{ Route::has('admin.profile.index') ? route('admin.profile.index') : route('admin.dashboard') }}"
                       class="flex items-center gap-2.5 min-w-0 group">
                        <div class="relative w-9 h-9 rounded-full bg-primary-subtle border border-[#BFE3D5] text-primary font-headline font-bold text-xs flex items-center justify-center shrink-0 overflow-hidden">
                            @if($adminUser->avatar_url)
                                <img src="{{ $adminUser->avatar_url }}" alt="{{ $adminUser->name }}" class="w-full h-full object-cover">
                            @else
                                {{ $adminUser->initials }}
                            @endif
                            <span class="absolute bottom-0 right-0 w-2.5 h-2.5 rounded-full bg-primary ring-2 ring-white"></span>
                        </div>
                        <div class="min-w-0">
                            <div class="text-[13px] font-semibold text-text-primary truncate group-hover:text-primary transition-colors">
                                {{ $adminUser->name }}
                            </div>
                            <div class="text-[11px] text-text-secondary truncate">
                                {{ $adminUser->job_title ?: ($adminUser->role->label() ?? 'Admin') }}
                            </div>
                        </div>
                    </a>
                    <form action="{{ route('logout') }}" method="POST" class="shrink-0">
                        @csrf
                        <button type="submit" title="Keluar"
                                class="w-8 h-8 rounded-lg text-text-secondary hover:text-danger hover:bg-white hover:border hover:border-card-border flex items-center justify-center transition-colors">
                            <span class="material-symbols-outlined text-[18px]">logout</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </aside>

    <!-- Main Wrapper -->
    <div id="admin-main-wrapper" class="flex-1 lg:pl-[260px] flex flex-col min-w-0 min-h-screen overflow-x-hidden transition-[padding] duration-200 ease-out">
        <!-- Sticky Topbar (80px) -->
        <header class="sticky top-0 z-30 h-20 bg-white/95 backdrop-blur-md border-b border-card-border px-4 sm:px-6 lg:px-8 flex items-center justify-between gap-4">
            <div class="flex items-center gap-3 min-w-0">
                <button type="button" id="topbar-sidebar-toggle" onclick="TripMateAdmin.toggleSidebar()"
                        title="Buka / Tutup Sidebar"
                        aria-label="Buka / Tutup Sidebar"
                        class="w-10 h-10 rounded-lg border border-card-border bg-white hover:bg-app-bg text-text-secondary hover:text-text-primary flex items-center justify-center shrink-0 transition-colors cursor-pointer">
                    <span id="topbar-sidebar-icon" class="material-symbols-outlined text-[20px]">menu_open</span>
                </button>
                <div class="min-w-0">
                    <h1 class="font-headline font-bold text-xl text-text-primary tracking-tight leading-tight truncate">
                        @yield('page_title', 'Dashboard')
                    </h1>
                    <p class="text-xs text-text-secondary truncate hidden sm:block mt-0.5">
                        @yield('page_subtitle', 'Ringkasan operasional & manajemen armada TripMate')
                    </p>
                </div>
            </div>

            <div class="flex items-center gap-2.5 sm:gap-3 shrink-0">
                @yield('topbar_actions')

                <!-- Date Pill -->
                <div class="hidden md:inline-flex items-center gap-2 px-3 py-2 rounded-lg bg-app-bg border border-card-border text-xs font-semibold text-text-primary">
                    <span class="material-symbols-outlined text-[16px] text-text-secondary">calendar_today</span>
                    <span>{{ now()->translatedFormat('l, d M Y') }}</span>
                </div>

                <!-- Notifications Dropdown -->
                <div class="relative" data-tm-dropdown>
                    <button type="button" onclick="TripMateAdmin.toggleDropdown(this)"
                            class="relative w-10 h-10 rounded-lg bg-white border border-card-border text-text-secondary hover:text-text-primary hover:bg-app-bg flex items-center justify-center transition-colors"
                            title="Notifikasi Operasional">
                        <span class="material-symbols-outlined text-[20px]">notifications</span>
                        @if($totalAlertCount > 0)
                            <span class="absolute top-2 right-2 w-2 h-2 rounded-full bg-danger ring-2 ring-white"></span>
                        @endif
                    </button>
                    <div class="hidden absolute right-0 mt-2 w-80 bg-white rounded-xl border border-card-border shadow-xl p-2 z-40" data-tm-dropdown-menu>
                        <div class="px-3 py-2 border-b border-card-border flex items-center justify-between">
                            <span class="font-headline font-bold text-sm text-text-primary">Perlu Tindakan</span>
                            <span class="px-2 py-0.5 rounded-full text-[11px] font-bold bg-badge-amber-bg text-badge-amber-text">
                                {{ $totalAlertCount }} Tugas
                            </span>
                        </div>
                        <div class="py-1 divide-y divide-card-border/60">
                            @if($adminUser->hasPermission('manage_bookings'))
                                <a href="{{ route('admin.bookings.index', ['status' => 'pending']) }}" class="flex items-center justify-between px-3 py-2.5 hover:bg-app-bg rounded-lg transition-colors">
                                    <div class="flex items-center gap-2.5">
                                        <span class="w-8 h-8 rounded-lg bg-badge-amber-bg text-badge-amber-text flex items-center justify-center">
                                            <span class="material-symbols-outlined text-[18px]">calendar_month</span>
                                        </span>
                                        <div>
                                            <div class="text-xs font-semibold text-text-primary">Booking Menunggu</div>
                                            <div class="text-[11px] text-text-secondary">{{ $pendingBookingNavCount }} reservasi butuh review</div>
                                        </div>
                                    </div>
                                    <span class="material-symbols-outlined text-[16px] text-text-secondary">chevron_right</span>
                                </a>
                            @endif
                            @if($adminUser->hasPermission('verify_documents') && Route::has('admin.documents.index'))
                                <a href="{{ route('admin.documents.index', ['status' => 'pending']) }}" class="flex items-center justify-between px-3 py-2.5 hover:bg-app-bg rounded-lg transition-colors">
                                    <div class="flex items-center gap-2.5">
                                        <span class="w-8 h-8 rounded-lg bg-primary-subtle text-primary flex items-center justify-center">
                                            <span class="material-symbols-outlined text-[18px]">verified_user</span>
                                        </span>
                                        <div>
                                            <div class="text-xs font-semibold text-text-primary">Dokumen KTP / SIM</div>
                                            <div class="text-[11px] text-text-secondary">{{ $pendingDocNavCount }} berkas menunggu verifikasi</div>
                                        </div>
                                    </div>
                                    <span class="material-symbols-outlined text-[16px] text-text-secondary">chevron_right</span>
                                </a>
                            @endif
                            @if($adminUser->hasPermission('manage_payments'))
                                <a href="{{ route('admin.payments.index', ['status' => 'pending']) }}" class="flex items-center justify-between px-3 py-2.5 hover:bg-app-bg rounded-lg transition-colors">
                                    <div class="flex items-center gap-2.5">
                                        <span class="w-8 h-8 rounded-lg bg-badge-blue-bg text-badge-blue-text flex items-center justify-center">
                                            <span class="material-symbols-outlined text-[18px]">payments</span>
                                        </span>
                                        <div>
                                            <div class="text-xs font-semibold text-text-primary">Bukti Pembayaran</div>
                                            <div class="text-[11px] text-text-secondary">{{ $pendingPaymentNavCount }} transfer menunggu cek</div>
                                        </div>
                                    </div>
                                    <span class="material-symbols-outlined text-[16px] text-text-secondary">chevron_right</span>
                                </a>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="hidden sm:block w-px h-6 bg-card-border"></div>

                <!-- Admin Profile Chip Dropdown -->
                <div class="relative" data-tm-dropdown>
                    <button type="button" onclick="TripMateAdmin.toggleDropdown(this)"
                            class="flex items-center gap-2.5 rounded-lg px-1.5 py-1 hover:bg-app-bg transition-colors">
                        <div class="w-9 h-9 rounded-full bg-primary text-white font-headline font-bold text-xs flex items-center justify-center shrink-0 overflow-hidden">
                            @if($adminUser->avatar_url)
                                <img src="{{ $adminUser->avatar_url }}" alt="{{ $adminUser->name }}" class="w-full h-full object-cover">
                            @else
                                {{ $adminUser->initials }}
                            @endif
                        </div>
                        <div class="hidden md:flex flex-col text-left">
                            <span class="text-xs font-semibold text-text-primary leading-tight">{{ $adminUser->name }}</span>
                            <span class="text-[11px] text-text-secondary leading-tight">{{ $adminUser->department ?: ($adminUser->isAdmin() ? 'Admin Console' : 'Staff Console') }}</span>
                        </div>
                        <span class="material-symbols-outlined hidden md:inline text-[18px] text-text-secondary">expand_more</span>
                    </button>
                    <div class="hidden absolute right-0 mt-2 w-56 bg-white rounded-xl border border-card-border shadow-xl p-1.5 z-40" data-tm-dropdown-menu>
                        @if(Route::has('admin.profile.index'))
                            <a href="{{ route('admin.profile.index') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-[13px] font-medium text-text-primary hover:bg-app-bg">
                                <span class="material-symbols-outlined text-[18px] text-text-secondary">person</span>
                                Profil Saya
                            </a>
                        @endif
                        @if($adminUser->isAdmin())
                            <a href="{{ route('admin.staff.index') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-[13px] font-medium text-text-primary hover:bg-app-bg">
                                <span class="material-symbols-outlined text-[18px] text-text-secondary">manage_accounts</span>
                                Manajemen Staff
                            </a>
                            @if(Route::has('admin.settings.index'))
                                <a href="{{ route('admin.settings.index') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-[13px] font-medium text-text-primary hover:bg-app-bg">
                                    <span class="material-symbols-outlined text-[18px] text-text-secondary">settings</span>
                                    Pengaturan Sistem
                                </a>
                            @endif
                        @endif
                        <a href="{{ route('home') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-[13px] font-medium text-text-primary hover:bg-app-bg">
                            <span class="material-symbols-outlined text-[18px] text-text-secondary">public</span>
                            Lihat Situs Pelanggan
                        </a>
                        <div class="my-1 border-t border-card-border"></div>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="w-full flex items-center gap-2.5 px-3 py-2 rounded-lg text-[13px] font-semibold text-danger hover:bg-danger-bg text-left">
                                <span class="material-symbols-outlined text-[18px]">logout</span>
                                Keluar
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </header>

        <!-- Main Content Canvas -->
        <main class="flex-1 w-full max-w-[1600px] mx-auto px-4 sm:px-5 lg:px-6 py-5">
            @if(session('success'))
                <div class="mb-5 flex items-center gap-2.5 px-4 py-3 rounded-xl bg-primary-subtle border border-[#BFE3D5] text-primary-dark text-sm font-medium">
                    <span class="material-symbols-outlined text-[20px] shrink-0">check_circle</span>
                    <span>{{ session('success') }}</span>
                </div>
            @endif
            @if(session('error'))
                <div class="mb-5 flex items-center gap-2.5 px-4 py-3 rounded-xl bg-danger-bg border border-[#FECACA] text-[#991B1B] text-sm font-medium">
                    <span class="material-symbols-outlined text-[20px] shrink-0">error</span>
                    <span>{{ session('error') }}</span>
                </div>
            @endif
            @if($errors->any())
                <div class="mb-5 px-4 py-3.5 rounded-xl bg-danger-bg border border-[#FECACA] text-[#991B1B] text-sm">
                    <div class="flex items-center gap-2 font-semibold mb-1">
                        <span class="material-symbols-outlined text-[18px]">cancel</span>
                        <span>Terdapat kesalahan input:</span>
                    </div>
                    <ul class="list-disc pl-6 space-y-0.5 text-xs">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    <script>
        window.TripMateAdmin = {
            syncSidebarIcon() {
                const iconEl = document.getElementById('topbar-sidebar-icon');
                if (!iconEl) return;
                const isDesktop = window.innerWidth >= 1024;
                if (isDesktop) {
                    const collapsed = document.documentElement.classList.contains('tm-sidebar-collapsed');
                    iconEl.textContent = collapsed ? 'menu' : 'menu_open';
                } else {
                    const mobileClosed = document.getElementById('admin-sidebar')?.classList.contains('-translate-x-full');
                    iconEl.textContent = mobileClosed ? 'menu' : 'menu_open';
                }
            },
            toggleSidebar() {
                const isDesktop = window.innerWidth >= 1024;
                if (isDesktop) {
                    const collapsed = document.documentElement.classList.toggle('tm-sidebar-collapsed');
                    localStorage.setItem('tm_admin_sidebar_collapsed', collapsed ? '1' : '0');
                } else {
                    document.getElementById('admin-sidebar').classList.toggle('-translate-x-full');
                    document.getElementById('sidebar-overlay').classList.toggle('hidden');
                }
                this.syncSidebarIcon();
                setTimeout(() => window.dispatchEvent(new Event('resize')), 210);
            },
            closeSidebar() {
                if (window.innerWidth >= 1024) {
                    document.documentElement.classList.add('tm-sidebar-collapsed');
                    localStorage.setItem('tm_admin_sidebar_collapsed', '1');
                } else {
                    document.getElementById('admin-sidebar').classList.add('-translate-x-full');
                    document.getElementById('sidebar-overlay').classList.add('hidden');
                }
                this.syncSidebarIcon();
                setTimeout(() => window.dispatchEvent(new Event('resize')), 210);
            },
            openDrawer(id) {
                const el = document.getElementById(id);
                if (!el) return;
                el.classList.remove('hidden');
                el.setAttribute('aria-hidden', 'false');
                document.body.style.overflow = 'hidden';
            },
            closeDrawer(id) {
                const el = document.getElementById(id);
                if (!el) return;
                el.classList.add('hidden');
                el.setAttribute('aria-hidden', 'true');
                document.body.style.overflow = '';
            },
            openModal(id) {
                const el = document.getElementById(id);
                if (!el) return;
                el.classList.remove('hidden');
                el.classList.add('flex');
                el.setAttribute('aria-hidden', 'false');
                document.body.style.overflow = 'hidden';
            },
            closeModal(id) {
                const el = document.getElementById(id);
                if (!el) return;
                el.classList.add('hidden');
                el.classList.remove('flex');
                el.setAttribute('aria-hidden', 'true');
                document.body.style.overflow = '';
            },
            toggleDropdown(btn) {
                const wrap = btn.closest('[data-tm-dropdown]');
                const menu = wrap?.querySelector('[data-tm-dropdown-menu]');
                if (!menu) return;
                const isHidden = menu.classList.contains('hidden');
                document.querySelectorAll('[data-tm-dropdown-menu]').forEach(m => m.classList.add('hidden'));
                if (isHidden) menu.classList.remove('hidden');
            }
        };

        document.addEventListener('click', (e) => {
            if (!e.target.closest('[data-tm-dropdown]')) {
                document.querySelectorAll('[data-tm-dropdown-menu]').forEach(m => m.classList.add('hidden'));
            }
        });

        document.addEventListener('DOMContentLoaded', () => TripMateAdmin.syncSidebarIcon());
        window.addEventListener('resize', () => TripMateAdmin.syncSidebarIcon());

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                document.querySelectorAll('[data-tm-drawer]:not(.hidden)').forEach(el => TripMateAdmin.closeDrawer(el.id));
                document.querySelectorAll('[data-tm-modal]:not(.hidden)').forEach(el => TripMateAdmin.closeModal(el.id));
                document.querySelectorAll('[data-tm-dropdown-menu]').forEach(m => m.classList.add('hidden'));
            }
        });
    </script>
    @stack('scripts')
</body>
</html>
