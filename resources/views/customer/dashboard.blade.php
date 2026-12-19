@extends('layouts.customer')

@section('title', 'Beranda Pelanggan — TripMate Executive Mobility')

@push('styles')
<style>
    .dash-hero {
        position: relative;
        border-radius: 24px;
        overflow: hidden;
        min-height: 460px;
        background-color: var(--inverse-surface);
        box-shadow: 0 20px 44px rgba(23, 25, 28, 0.14);
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }
    .dash-hero-bg {
        position: absolute;
        inset: 0;
        background-size: cover;
        background-position: center;
        transition: transform 0.7s ease;
    }
    .dash-hero:hover .dash-hero-bg {
        transform: scale(1.03);
    }
    .dash-hero-scrim {
        position: absolute;
        inset: 0;
        background: linear-gradient(to top, rgba(22, 28, 34, 0.96) 0%, rgba(22, 28, 34, 0.72) 55%, rgba(22, 28, 34, 0.38) 100%);
    }
    .dash-glass-pill {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 6px 14px;
        border-radius: 9999px;
        background: rgba(255, 255, 255, 0.14);
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
        color: #f7f9ff;
        font-size: 11.5px;
        font-weight: 600;
    }
    .dash-search-wrap {
        position: relative;
        margin-top: -32px;
        z-index: 20;
    }
    .dash-search-card {
        background: var(--surface-container-lowest);
        border-radius: 20px;
        box-shadow: 0 18px 42px rgba(23, 25, 28, 0.08);
        border: 1px solid rgba(190, 201, 194, 0.35);
    }
    .dash-field-box {
        height: 52px;
        background: var(--surface-container-lowest);
        border: 1px solid rgba(190, 201, 194, 0.55);
        border-radius: 10px;
        padding: 0 12px;
        display: flex;
        align-items: center;
        gap: 8px;
        box-shadow: 0 1px 3px rgba(23, 25, 28, 0.04);
    }
    .dash-field-box input,
    .dash-field-box select {
        border: none;
        background: transparent;
        width: 100%;
        font-size: 13.5px;
        font-weight: 600;
        color: var(--on-surface);
        outline: none;
    }
    .dash-card {
        background: var(--surface-container-lowest);
        border-radius: 18px;
        border: 1px solid rgba(190, 201, 194, 0.35);
        box-shadow: 0 2px 10px rgba(23, 25, 28, 0.04);
    }
    .dash-veh-card {
        background: var(--surface-container-lowest);
        border-radius: 18px;
        border: 1px solid rgba(190, 201, 194, 0.35);
        box-shadow: 0 2px 10px rgba(23, 25, 28, 0.04);
        transition: transform 0.25s ease, box-shadow 0.25s ease;
    }
    .dash-veh-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 14px 32px rgba(23, 25, 28, 0.09);
    }
    .dash-veh-img-wrap {
        position: relative;
        height: 180px;
        border-radius: 12px;
        overflow: hidden;
        background: var(--surface-container-low);
    }
    .dash-veh-img-wrap img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.35s ease;
    }
    .dash-veh-card:hover .dash-veh-img-wrap img {
        transform: scale(1.04);
    }
    .dash-filter-btn {
        padding: 7px 16px;
        border-radius: 9999px;
        border: 1px solid rgba(190, 201, 194, 0.45);
        background: var(--surface-container-lowest);
        color: var(--on-surface-variant);
        font-size: 12.5px;
        font-weight: 600;
        transition: all 0.2s ease;
    }
    .dash-filter-btn:hover {
        color: var(--on-surface);
        background: var(--surface-container-low);
    }
    .dash-filter-btn.active {
        background: rgba(0, 96, 69, 0.12);
        color: var(--primary);
        border-color: rgba(0, 96, 69, 0.25);
    }
    .dash-guide-card {
        background: var(--surface-container-lowest);
        border-radius: 14px;
        border: 1px solid rgba(190, 201, 194, 0.35);
        box-shadow: 0 2px 8px rgba(23, 25, 28, 0.04);
        transition: box-shadow 0.2s ease;
    }
    .dash-guide-card:hover {
        box-shadow: 0 8px 24px rgba(23, 25, 28, 0.08);
    }
    .dash-pulse {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: var(--primary-fixed);
        animation: dashPulse 1.8s infinite;
    }
    @keyframes dashPulse {
        0%, 100% { opacity: 1; transform: scale(1); }
        50% { opacity: 0.45; transform: scale(0.85); }
    }
    .customer-main section:not(.dash-hero) {
        padding-top: 0 !important;
        padding-bottom: 0 !important;
    }
</style>
@endpush

@section('content')
@php
    $activeBooking = $urgentBooking ?? $recentBookings->first();
@endphp

<div class="d-flex flex-column gap-5">

    <!-- 1. WELCOME HERO SECTION -->
    <section class="dash-hero p-4 p-md-5">
        <div class="dash-hero-bg" style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuCethKZskPG26BsQeGXYu7e2fRLKuGGgZ_gI8Kd6r3pXV3cAjRMuo1V1LkTfqHsAnV4YPULlLn-9jYZhQoX1fdu6JGBi4foNp0gHV727S68Q4VMNd1s0NMruIMvLyI_eFclCxhLHLXOgakTclS8_3MJZ1f9QMTfEeq-WMIJWt-ZbfvgslCkL5hCcCOYJnnNKFkplUoCyycYDQeyCIz4t-W1ziK4fjImzk-hEtc3GVU');"></div>
        <div class="dash-hero-scrim"></div>

        <!-- Top Row: Verified Badges / Status Chips -->
        <div class="position-relative z-2 d-flex flex-wrap align-items-center justify-content-between gap-2">
            <div class="dash-glass-pill text-uppercase" style="letter-spacing: 0.06em;">
                <span class="dash-pulse"></span>
                <span>{{ $user->isIdentityVerified() ? 'Akun Terverifikasi' : 'Member TripMate' }} &bull; Lepas Kunci</span>
            </div>
            <div class="d-flex flex-wrap align-items-center gap-2">
                <a href="{{ route('customer.profile') }}#dokumen-identitas" class="dash-glass-pill text-decoration-none">
                    <span class="material-symbols-outlined" style="font-size: 16px; color: var(--primary-fixed);">verified_user</span>
                    <span>
                        @if($user->isIdentityVerified())
                            KTP &amp; SIM A Sah
                        @elseif($user->ktp_path || $user->sim_path)
                            Dokumen Ditinjau
                        @else
                            Lengkapi KTP &amp; SIM A
                        @endif
                    </span>
                </a>
                <a href="{{ route('customer.bookings.index') }}" class="dash-glass-pill text-decoration-none">
                    <span class="material-symbols-outlined" style="font-size: 16px; color: var(--primary-fixed);">receipt_long</span>
                    <span>{{ $stats['total_bookings'] }} Riwayat Booking</span>
                </a>
            </div>
        </div>

        <!-- Middle/Bottom Content Block -->
        <div class="position-relative z-2 my-4" style="max-width: 660px;">
            <p class="mb-2 fw-semibold" style="font-size: 14px; color: var(--primary-fixed); letter-spacing: 0.02em;">
                Selamat Datang di TripMate Executive
            </p>
            <h1 class="mb-3 text-white" style="font-family: var(--font-heading); font-size: clamp(2rem, 4vw, 3.25rem); font-weight: 700; line-height: 1.12; letter-spacing: -0.025em;">
                Halo, {{ $user->name }}!
            </h1>
            <p class="mb-4" style="font-size: 17px; color: #dde3eb; line-height: 1.6; max-width: 560px;">
                Siap untuk perjalanan berikutnya? Temukan armada dengan standar inspeksi mekanis 150 titik untuk kenyamanan mobilitas Anda.
            </p>

            <!-- CTA Buttons -->
            <div class="d-flex flex-wrap align-items-center gap-3">
                <a href="{{ route('customer.vehicles.index') }}"
                   class="btn text-white fw-semibold d-inline-flex align-items-center gap-2 shadow"
                   style="height: 48px; padding: 0 24px; border-radius: 10px; background: var(--primary-container); font-size: 14.5px;">
                    <span class="material-symbols-outlined" style="font-size: 20px;">directions_car</span>
                    <span>Jelajahi Mobil</span>
                </a>
                <a href="{{ $activeBooking ? '#booking-terkini' : route('customer.bookings.index') }}"
                   class="btn fw-semibold d-inline-flex align-items-center gap-2"
                   style="height: 48px; padding: 0 24px; border-radius: 10px; background: rgba(255, 255, 255, 0.18); backdrop-filter: blur(8px); color: #f7f9ff; font-size: 14.5px;">
                    <span class="material-symbols-outlined" style="font-size: 20px;">event_upcoming</span>
                    <span>Lihat Booking Saya</span>
                </a>
            </div>
        </div>

        <!-- Subtle Accent Strip -->
        <div class="position-relative z-2 pt-3 d-flex flex-wrap align-items-center justify-content-between gap-2" style="color: rgba(221, 227, 235, 0.85); font-size: 13px;">
            <span class="d-inline-flex align-items-center gap-2">
                <span class="material-symbols-outlined" style="font-size: 16px; color: var(--primary-fixed);">check_circle</span>
                Armada Siap Pakai &amp; Bersih
            </span>
            <span class="d-none d-sm-inline-flex align-items-center gap-2">
                <span class="material-symbols-outlined" style="font-size: 16px; color: var(--primary-fixed);">security</span>
                Asuransi Komprehensif
            </span>
            <span class="d-inline-flex align-items-center gap-2">
                <span class="material-symbols-outlined" style="font-size: 16px; color: var(--primary-fixed);">store</span>
                Depo Resmi TripMate Depok
            </span>
        </div>
    </section>

    <!-- 2. SEARCH FILTER SECTION -->
    <section id="cari-mobil" class="dash-search-wrap">
        <div class="dash-search-card p-4 p-md-4">
            <!-- Header Strip Inside Card -->
            <div class="d-flex flex-column flex-md-row align-items-start align-items-md-center justify-content-between gap-2 pb-4">
                <div>
                    <span class="text-uppercase fw-bold d-block mb-1" style="font-size: 11px; letter-spacing: 0.08em; color: var(--primary);">Reservasi Instan</span>
                    <h2 class="mb-1" style="font-family: var(--font-heading); font-size: 26px; font-weight: 700; color: var(--on-surface);">
                        Temukan Mobil yang Tepat
                    </h2>
                    <p class="mb-0" style="font-size: 14.5px; color: var(--on-surface-variant);">
                        Cari kendaraan sesuai jadwal dan kebutuhan perjalanan dinas atau liburanmu.
                    </p>
                </div>
                <div class="d-inline-flex align-items-center gap-2 px-3 py-2 rounded-3 flex-shrink-0" style="background: var(--surface-container); font-size: 12px; font-weight: 600; color: var(--on-surface);">
                    <span class="material-symbols-outlined" style="font-size: 17px; color: var(--primary);">key</span>
                    <span>Khusus Lepas Kunci (Self-Drive)</span>
                </div>
            </div>

            <!-- Filter Form Grid -->
            <form action="{{ route('customer.vehicles.index') }}" method="GET">
                <div class="row g-3 align-items-end">
                    <!-- Lokasi Serah Terima (Fixed Depo) -->
                    <div class="col-12 col-lg-4">
                        <div class="d-flex align-items-center justify-content-between mb-1.5" style="font-size: 12px; font-weight: 600;">
                            <span style="color: var(--on-surface-variant);">Lokasi Serah Terima</span>
                            <span style="color: var(--primary);">Depo Utama</span>
                        </div>
                        <div class="d-flex align-items-center gap-2 px-3 rounded-3" style="height: 52px; background: var(--surface-container-low); cursor: not-allowed;">
                            <span class="material-symbols-outlined flex-shrink-0" style="color: var(--primary); font-size: 21px;">location_city</span>
                            <div class="overflow-hidden">
                                <div class="fw-semibold text-truncate" style="font-size: 13.5px; color: var(--on-surface); line-height: 1.2;">Kantor Resmi TripMate (Depok)</div>
                                <div class="text-truncate" style="font-size: 11px; color: var(--on-surface-variant);">Jl. Margonda Raya, Depok &bull; Jabodetabek</div>
                            </div>
                            <span class="material-symbols-outlined ms-auto flex-shrink-0" style="color: var(--secondary); font-size: 17px;">lock</span>
                        </div>
                    </div>

                    <!-- Waktu Pengambilan -->
                    <div class="col-12 col-md-6 col-lg-3">
                        <label for="pickup_date" class="form-label mb-1.5" style="font-size: 12px; font-weight: 600; color: var(--on-surface-variant);">Waktu Pengambilan</label>
                        <div class="row g-2">
                            <div class="col-7">
                                <div class="dash-field-box">
                                    <span class="material-symbols-outlined flex-shrink-0" style="color: var(--primary); font-size: 18px;">calendar_month</span>
                                    <input type="date" id="pickup_date" name="pickup_date" value="{{ now()->addDay()->format('Y-m-d') }}" min="{{ date('Y-m-d') }}">
                                </div>
                            </div>
                            <div class="col-5">
                                <div class="dash-field-box">
                                    <select aria-label="Jam Pengambilan">
                                        <option selected>09:00</option>
                                        <option>10:00</option>
                                        <option>11:00</option>
                                        <option>13:00</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Waktu Pengembalian -->
                    <div class="col-12 col-md-6 col-lg-3">
                        <label for="return_date" class="form-label mb-1.5" style="font-size: 12px; font-weight: 600; color: var(--on-surface-variant);">Waktu Pengembalian</label>
                        <div class="row g-2">
                            <div class="col-7">
                                <div class="dash-field-box">
                                    <span class="material-symbols-outlined flex-shrink-0" style="color: var(--primary); font-size: 18px;">calendar_today</span>
                                    <input type="date" id="return_date" name="return_date" value="{{ now()->addDays(3)->format('Y-m-d') }}" min="{{ date('Y-m-d') }}">
                                </div>
                            </div>
                            <div class="col-5">
                                <div class="dash-field-box">
                                    <select aria-label="Jam Pengembalian">
                                        <option>12:00</option>
                                        <option>15:00</option>
                                        <option selected>18:00</option>
                                        <option>20:00</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Action Button -->
                    <div class="col-12 col-lg-2">
                        <button type="submit" class="btn w-100 text-white fw-semibold d-inline-flex align-items-center justify-content-center gap-2 shadow-sm"
                                style="height: 52px; border-radius: 10px; background: var(--primary-container); font-size: 14px;">
                            <span class="material-symbols-outlined" style="font-size: 20px;">search</span>
                            <span>Cari Mobil</span>
                        </button>
                    </div>
                </div>

                <div class="pt-3 d-flex align-items-center gap-2" style="font-size: 12.5px; color: var(--on-surface-variant);">
                    <span class="material-symbols-outlined flex-shrink-0" style="color: var(--primary); font-size: 17px;">info</span>
                    <span>Catatan: Pengambilan dan pengembalian unit dapat dilakukan di kantor resmi TripMate Depok. Mohon siapkan e-KTP dan SIM A asli saat serah terima.</span>
                </div>
            </form>
        </div>
    </section>

    <!-- KATEGORI KENDARAAN -->
    <section class="py-0">
        <div class="d-flex align-items-center justify-content-between mb-3">
            <span class="text-uppercase fw-bold" style="font-size: 11px; letter-spacing: 0.08em; color: var(--primary);">Kategori Kendaraan</span>
            <a href="{{ route('customer.vehicles.index') }}" class="text-decoration-none fw-semibold small" style="color: var(--primary);">Lihat Semua &rarr;</a>
        </div>
        <div class="row g-2 g-md-3">
            @php
                $categories = [
                    ['slug' => '', 'name' => 'Semua Armada', 'icon' => 'directions_car', 'desc' => 'Unit pilihan siap jalan'],
                    ['slug' => 'mpv', 'name' => 'MPV Keluarga', 'icon' => 'group', 'desc' => 'Kapasitas 6-7 kursi nyaman'],
                    ['slug' => 'suv', 'name' => 'SUV Tangguh', 'icon' => 'terrain', 'desc' => 'Ground clearance tinggi'],
                    ['slug' => 'city_car', 'name' => 'City Car', 'icon' => 'electric_bolt', 'desc' => 'Lincah & hemat BBM'],
                    ['slug' => 'sedan', 'name' => 'Sedan Elegan', 'icon' => 'shield', 'desc' => 'Kenyamanan mobilitas bisnis'],
                ];
            @endphp
            @foreach($categories as $cat)
                <div class="col-6 col-md">
                    <a href="{{ route('customer.vehicles.index', $cat['slug'] ? ['category' => $cat['slug']] : []) }}"
                       class="tm-cat-card card border rounded-3 p-3 text-decoration-none text-start h-100 shadow-none">
                        <div class="rounded-2 d-inline-flex align-items-center justify-content-center mb-2" style="width: 36px; height: 36px; background: var(--primary-soft); color: var(--primary-container);">
                            <span class="material-symbols-outlined" style="font-size: 20px;">{{ $cat['icon'] }}</span>
                        </div>
                        <div class="fw-bold text-dark text-truncate" style="font-size: 14px;">{{ $cat['name'] }}</div>
                        <div class="text-muted text-truncate" style="font-size: 11.5px;">{{ $cat['desc'] }}</div>
                    </a>
                </div>
            @endforeach
        </div>
    </section>

    <!-- 3. RECENT BOOKINGS & TRIP STATUS -->
    <section id="booking-terkini" class="d-flex flex-column gap-3">
        <div class="d-flex flex-wrap align-items-end justify-content-between gap-2">
            <div>
                <span class="text-uppercase fw-bold d-block mb-1" style="font-size: 11px; letter-spacing: 0.08em; color: var(--primary);">Ringkasan Aktivitas</span>
                <h2 class="mb-0" style="font-family: var(--font-heading); font-size: 26px; font-weight: 700; color: var(--on-surface);">
                    Booking Terkini &amp; Status Perjalanan
                </h2>
            </div>
            <div class="d-flex align-items-center gap-3">
                <a href="{{ route('customer.vacation-plans.index') }}" class="text-decoration-none d-inline-flex align-items-center gap-1 fw-semibold" style="color: var(--on-surface-variant); font-size: 13.5px;">
                    <span>Rencana Liburan ({{ $stats['vacation_plans'] }})</span>
                </a>
                <a href="{{ route('customer.bookings.index') }}" class="text-decoration-none d-inline-flex align-items-center gap-1 fw-semibold" style="color: var(--primary); font-size: 14px;">
                    <span>Lihat Semua Booking</span>
                    <span class="material-symbols-outlined" style="font-size: 18px;">arrow_forward</span>
                </a>
            </div>
        </div>

        @if($activeBooking)
            @php
                $stVal = $activeBooking->status->value;
                $stBadgeStyle = match ($stVal) {
                    'pending'   => 'background: rgba(217, 119, 6, 0.12); color: #92400e;',
                    'confirmed' => 'background: rgba(0, 96, 69, 0.12); color: var(--primary);',
                    'ongoing'   => 'background: rgba(2, 132, 199, 0.12); color: #0369a1;',
                    'completed' => 'background: rgba(16, 185, 129, 0.12); color: #047857;',
                    'cancelled' => 'background: rgba(186, 26, 26, 0.12); color: var(--error);',
                    default     => 'background: var(--surface-container); color: var(--on-surface-variant);',
                };
                $hasPayment = $activeBooking->latestPayment !== null;
                $step2Done = in_array($stVal, ['confirmed', 'ongoing', 'completed'], true);
                $step3Done = $hasPayment || in_array($stVal, ['confirmed', 'ongoing', 'completed'], true);
                $step4Done = in_array($stVal, ['ongoing', 'completed'], true);
            @endphp

            <div class="dash-card overflow-hidden">
                <div class="p-4">
                    <!-- Header Info Ribbon -->
                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 pb-3 mb-3 border-bottom" style="border-color: rgba(190, 201, 194, 0.35) !important;">
                        <div class="d-flex flex-wrap align-items-center gap-2">
                            <span class="fw-bold" style="font-size: 14.5px; color: var(--on-surface);">Order ID: #{{ $activeBooking->booking_code }}</span>
                            <span class="d-inline-flex align-items-center gap-1 px-3 py-1 rounded-pill fw-semibold" style="font-size: 11.5px; {{ $stBadgeStyle }}">
                                @if(in_array($stVal, ['pending', 'ongoing'], true))
                                    <span class="rounded-circle" style="width: 7px; height: 7px; background: currentColor;"></span>
                                @endif
                                {{ $activeBooking->status->label() }}
                            </span>
                            <span class="d-none d-sm-inline" style="font-size: 12px; color: var(--on-surface-variant);">
                                Dibuat {{ $activeBooking->created_at->diffForHumans() }}
                            </span>
                        </div>
                        <div class="d-inline-flex align-items-center gap-2 px-3 py-1 rounded-2" style="background: var(--surface-container-low); font-size: 12.5px; color: var(--on-surface-variant);">
                            <span class="material-symbols-outlined" style="font-size: 16px; color: var(--primary);">timelapse</span>
                            <span>Durasi: <strong style="color: var(--on-surface);">{{ $activeBooking->rental_days }} Hari</strong></span>
                        </div>
                    </div>

                    <!-- Vehicle & Booking Grid Details -->
                    <div class="row g-4 align-items-center">
                        <!-- Image & Car Model -->
                        <div class="col-12 col-lg-5">
                            <div class="d-flex flex-column flex-sm-row align-items-start align-items-sm-center gap-3">
                                <div class="position-relative rounded-3 overflow-hidden flex-shrink-0" style="width: 170px; height: 112px; background: var(--surface-container-low);">
                                    @if($activeBooking->vehicle->primaryImage)
                                        <img src="{{ asset('storage/' . $activeBooking->vehicle->primaryImage->image_path) }}" alt="{{ $activeBooking->vehicle->brand }} {{ $activeBooking->vehicle->model }}" class="w-100 h-100 object-fit-cover">
                                    @else
                                        <img src="{{ asset('landing/img/hero-car.jpg') }}" alt="{{ $activeBooking->vehicle->brand }} {{ $activeBooking->vehicle->model }}" class="w-100 h-100 object-fit-cover">
                                    @endif
                                    <span class="position-absolute top-0 start-0 m-2 px-2 py-0.5 rounded-1 text-white" style="background: rgba(22, 28, 34, 0.8); font-size: 10.5px; font-weight: 600;">
                                        {{ $activeBooking->needs_driver ? 'Dengan Sopir' : 'Lepas Kunci' }}
                                    </span>
                                </div>
                                <div>
                                    <div class="d-flex align-items-center gap-1 mb-1">
                                        <span class="px-2 py-0.5 rounded-1 fw-medium" style="background: var(--surface-container); font-size: 11px; color: var(--on-surface-variant);">{{ $activeBooking->vehicle->category->label() }}</span>
                                        <span class="px-2 py-0.5 rounded-1 fw-medium" style="background: var(--surface-container); font-size: 11px; color: var(--on-surface-variant);">{{ $activeBooking->vehicle->year }}</span>
                                    </div>
                                    <h3 class="fw-bold mb-1" style="font-family: var(--font-heading); font-size: 19px; color: var(--on-surface);">
                                        {{ $activeBooking->vehicle->brand }} {{ $activeBooking->vehicle->model }}
                                    </h3>
                                    <div class="d-flex flex-wrap align-items-center gap-2" style="font-size: 11.5px; color: var(--on-surface-variant);">
                                        <span>{{ $activeBooking->vehicle->seats }} Kursi</span>
                                        <span>&bull;</span>
                                        <span>{{ $activeBooking->vehicle->transmission->label() }}</span>
                                        <span>&bull;</span>
                                        <span>{{ $activeBooking->vehicle->fuel_type->label() }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Schedule & Logistics Specs -->
                        <div class="col-12 col-lg-4">
                            <div class="p-3 rounded-3 d-flex flex-column gap-2" style="background: var(--surface-container-low);">
                                <div class="d-flex align-items-start gap-2">
                                    <span class="material-symbols-outlined mt-0.5" style="color: var(--primary); font-size: 18px;">event</span>
                                    <div>
                                        <div style="font-size: 11px; color: var(--on-surface-variant);">Jadwal Sewa ({{ $activeBooking->rental_days }} Hari)</div>
                                        <div class="fw-semibold" style="font-size: 13.5px; color: var(--on-surface);">
                                            {{ $activeBooking->pickup_datetime->format('d M (H:i)') }} &ndash; {{ $activeBooking->return_datetime->format('d M Y (H:i)') }}
                                        </div>
                                    </div>
                                </div>
                                <div class="d-flex align-items-start gap-2 pt-1">
                                    <span class="material-symbols-outlined mt-0.5" style="color: var(--primary); font-size: 18px;">storefront</span>
                                    <div>
                                        <div style="font-size: 11px; color: var(--on-surface-variant);">Titik Pengambilan &amp; Kembali</div>
                                        <div class="fw-medium text-truncate" style="font-size: 12.5px; color: var(--on-surface); max-width: 240px;">
                                            {{ $activeBooking->pickup_address ?: 'Kantor Resmi TripMate Depok' }}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Pricing & Direct CTAs -->
                        <div class="col-12 col-lg-3 text-lg-end">
                            <div class="mb-3">
                                <span class="d-block" style="font-size: 11.5px; color: var(--on-surface-variant);">Total Biaya Sewa ({{ $activeBooking->rental_days }} Hari)</span>
                                <div class="fw-bold" style="font-family: var(--font-heading); font-size: 24px; color: var(--primary); letter-spacing: -0.02em;">
                                    Rp {{ number_format((float) $activeBooking->total_amount, 0, ',', '.') }}
                                </div>
                                @if($activeBooking->deposit_amount)
                                    <span style="font-size: 11px; color: var(--on-surface-variant);">Deposit Rp {{ number_format((float) $activeBooking->deposit_amount, 0, ',', '.') }} (Refundable)</span>
                                @endif
                            </div>
                            <div class="d-flex flex-wrap gap-2 justify-content-lg-end">
                                @if($stVal === 'pending')
                                    <a href="{{ route('customer.bookings.payment', $activeBooking) }}"
                                       class="btn fw-semibold text-white flex-fill flex-lg-grow-0"
                                       style="height: 40px; padding: 0 16px; border-radius: 8px; background: var(--primary-container); font-size: 12.5px; display: inline-flex; align-items: center; justify-content: center;">
                                        Bayar Sekarang
                                    </a>
                                @endif
                                <a href="{{ route('customer.bookings.show', $activeBooking) }}"
                                   class="btn fw-semibold text-white flex-fill flex-lg-grow-0"
                                   style="height: 40px; padding: 0 16px; border-radius: 8px; background: var(--inverse-surface); font-size: 12.5px; display: inline-flex; align-items: center; justify-content: center;">
                                    Detail Booking
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Progress Timeline Mini-tracker -->
                <div class="px-4 py-3" style="background: rgba(239, 244, 252, 0.75); border-top: 1px solid rgba(190, 201, 194, 0.25);">
                    <div class="row g-2 align-items-center" style="font-size: 12px;">
                        <div class="col-6 col-sm-3 d-flex align-items-center gap-2">
                            <span class="rounded-circle d-inline-flex align-items-center justify-content-center fw-bold flex-shrink-0" style="width: 24px; height: 24px; background: var(--primary); color: #fff; font-size: 11px;">1</span>
                            <span class="fw-semibold" style="color: var(--on-surface);">Form Pengajuan Terkirim</span>
                        </div>
                        <div class="col-6 col-sm-3 d-flex align-items-center gap-2">
                            <span class="rounded-circle d-inline-flex align-items-center justify-content-center fw-bold flex-shrink-0"
                                  style="width: 24px; height: 24px; font-size: 11px; {{ $step2Done ? 'background: var(--primary); color: #fff;' : 'background: rgba(0,96,69,0.16); color: var(--primary);' }}">2</span>
                            <span class="fw-semibold" style="color: var(--on-surface);">Verifikasi Admin Dokumen</span>
                        </div>
                        <div class="col-6 col-sm-3 d-flex align-items-center gap-2">
                            <span class="rounded-circle d-inline-flex align-items-center justify-content-center fw-bold flex-shrink-0"
                                  style="width: 24px; height: 24px; font-size: 11px; {{ $step3Done ? 'background: var(--primary); color: #fff;' : 'background: var(--surface-container); color: var(--on-surface-variant);' }}">3</span>
                            <span class="{{ $step3Done ? 'fw-semibold text-dark' : '' }}" style="color: var(--on-surface-variant);">Pembayaran &amp; Deposit</span>
                        </div>
                        <div class="col-6 col-sm-3 d-flex align-items-center gap-2">
                            <span class="rounded-circle d-inline-flex align-items-center justify-content-center fw-bold flex-shrink-0"
                                  style="width: 24px; height: 24px; font-size: 11px; {{ $step4Done ? 'background: var(--primary); color: #fff;' : 'background: var(--surface-container); color: var(--on-surface-variant);' }}">4</span>
                            <span class="{{ $step4Done ? 'fw-semibold text-dark' : '' }}" style="color: var(--on-surface-variant);">Serah Terima Kunci</span>
                        </div>
                    </div>
                </div>
            </div>
        @else
            <div class="dash-card p-5 text-center">
                <span class="material-symbols-outlined mb-2" style="font-size: 44px; color: var(--outline);">directions_car</span>
                <h4 class="fw-bold mb-1" style="font-family: var(--font-heading); font-size: 18px; color: var(--on-surface);">Belum Ada Booking Aktif</h4>
                <p class="mx-auto mb-4" style="max-width: 460px; font-size: 14px; color: var(--on-surface-variant);">
                    Mulai jelajahi katalog armada atau gunakan asisten Rekomendasi Cerdas untuk menemukan kendaraan yang paling pas dengan destinasi Anda.
                </p>
                <div class="d-flex flex-wrap justify-content-center gap-2">
                    <a href="{{ route('customer.vehicles.index') }}" class="btn text-white fw-semibold px-4" style="height: 42px; border-radius: 8px; background: var(--primary-container); display: inline-flex; align-items: center;">
                        Jelajahi Mobil
                    </a>
                    <a href="{{ route('customer.vacation-plans.create') }}" class="btn fw-semibold px-4" style="height: 42px; border-radius: 8px; background: var(--surface-container-low); color: var(--primary); display: inline-flex; align-items: center;">
                        Rekomendasi Perjalanan
                    </a>
                </div>
            </div>
        @endif
    </section>

    <!-- 4. RECOMMENDED VEHICLES SECTION -->
    <section class="d-flex flex-column gap-4">
        <div class="d-flex flex-column flex-md-row align-items-start align-items-md-end justify-content-between gap-3">
            <div>
                <span class="text-uppercase fw-bold d-block mb-1" style="font-size: 11px; letter-spacing: 0.08em; color: var(--primary);">Armada Unggulan</span>
                <h2 class="mb-1" style="font-family: var(--font-heading); font-size: 26px; font-weight: 700; color: var(--on-surface);">
                    Rekomendasi Mobil untuk Perjalananmu
                </h2>
                <p class="mb-0" style="font-size: 14.5px; color: var(--on-surface-variant);">
                    Pilihan armada terawat prima, disanitasi penuh dan siap pakai tanpa hambatan.
                </p>
            </div>
            <div class="d-flex flex-wrap align-items-center gap-2">
                <button type="button" class="dash-filter-btn active" onclick="filterFeaturedVehicles('all', this)">Semua Kelas</button>
                <button type="button" class="dash-filter-btn" onclick="filterFeaturedVehicles('suv', this)">SUV</button>
                <button type="button" class="dash-filter-btn" onclick="filterFeaturedVehicles('mpv', this)">MPV</button>
                <button type="button" class="dash-filter-btn" onclick="filterFeaturedVehicles('city_car', this)">City Car</button>
            </div>
        </div>

        <div class="row g-4" id="featuredVehiclesGrid">
            @forelse($featuredVehicles as $v)
                <div class="col-12 col-md-6 col-lg-4 featured-vehicle-item" data-category="{{ $v->category->value }}">
                    <div class="dash-veh-card p-4 h-100 d-flex flex-column justify-content-between">
                        <div class="d-flex flex-column gap-3">
                            <!-- Top Badge & Wishlist -->
                            <div class="d-flex align-items-center justify-content-between">
                                <span class="px-3 py-1 rounded-pill fw-semibold" style="background: var(--surface-container); color: var(--on-surface); font-size: 11px;">
                                    {{ $v->category->label() }}
                                </span>
                                <a href="{{ route('customer.vehicles.show', $v) }}" aria-label="Detail {{ $v->brand }} {{ $v->model }}"
                                   class="rounded-circle d-inline-flex align-items-center justify-content-center text-decoration-none"
                                   style="width: 32px; height: 32px; background: var(--surface-container-low); color: var(--on-surface-variant);">
                                    <span class="material-symbols-outlined" style="font-size: 18px;">arrow_outward</span>
                                </a>
                            </div>

                            <!-- Vehicle Visual -->
                            <div class="dash-veh-img-wrap">
                                @if($v->primaryImage)
                                    <img src="{{ asset('storage/' . $v->primaryImage->image_path) }}" alt="{{ $v->brand }} {{ $v->model }}">
                                @else
                                    <img src="{{ asset('landing/img/hero-car.jpg') }}" alt="{{ $v->brand }} {{ $v->model }}">
                                @endif
                                <div class="position-absolute bottom-0 start-0 m-2 d-flex gap-1">
                                    <span class="px-2 py-0.5 rounded-1 text-white" style="background: rgba(22,28,34,0.8); font-size: 10.5px; font-weight: 600;">Lepas Kunci</span>
                                    <span class="px-2 py-0.5 rounded-1 text-white" style="background: rgba(0,96,69,0.92); font-size: 10.5px; font-weight: 600;">
                                        {{ $v->is_available ? 'Tersedia' : 'Jadwal Terbatas' }}
                                    </span>
                                </div>
                            </div>

                            <!-- Title & Model -->
                            <div>
                                <h3 class="fw-bold mb-1" style="font-family: var(--font-heading); font-size: 19px; color: var(--on-surface);">
                                    {{ $v->brand }} {{ $v->model }}
                                </h3>
                                <p class="mb-0" style="font-size: 12.5px; color: var(--on-surface-variant);">
                                    Tahun {{ $v->year }} &bull; Depo TripMate Pusat
                                </p>
                            </div>

                            <!-- Spec Badges Strip -->
                            <div class="row g-2">
                                <div class="col-4">
                                    <div class="p-2 rounded-2 text-center" style="background: var(--surface-container-low);">
                                        <span class="material-symbols-outlined d-block mx-auto" style="color: var(--primary); font-size: 17px;">airline_seat_recline_normal</span>
                                        <span class="fw-medium" style="font-size: 11px; color: var(--on-surface);">{{ $v->seats }} Kursi</span>
                                    </div>
                                </div>
                                <div class="col-4">
                                    <div class="p-2 rounded-2 text-center" style="background: var(--surface-container-low);">
                                        <span class="material-symbols-outlined d-block mx-auto" style="color: var(--primary); font-size: 17px;">settings</span>
                                        <span class="fw-medium text-truncate d-block" style="font-size: 11px; color: var(--on-surface);">{{ $v->transmission->label() }}</span>
                                    </div>
                                </div>
                                <div class="col-4">
                                    <div class="p-2 rounded-2 text-center" style="background: var(--surface-container-low);">
                                        <span class="material-symbols-outlined d-block mx-auto" style="color: var(--primary); font-size: 17px;">local_gas_station</span>
                                        <span class="fw-medium text-truncate d-block" style="font-size: 11px; color: var(--on-surface);">{{ $v->fuel_type->label() }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Bottom Price & Action -->
                        <div class="pt-3 mt-3 border-top d-flex align-items-center justify-content-between gap-2" style="border-color: rgba(190, 201, 194, 0.28) !important;">
                            <div>
                                <span class="d-block" style="font-size: 11px; color: var(--on-surface-variant);">Harga Sewa</span>
                                <div class="d-flex align-items-baseline gap-1">
                                    <span class="fw-bold" style="font-family: var(--font-heading); font-size: 20px; color: var(--on-surface); letter-spacing: -0.02em;">
                                        Rp {{ number_format((float) $v->daily_rate, 0, ',', '.') }}
                                    </span>
                                    <span style="font-size: 11.5px; color: var(--on-surface-variant);">/ hari</span>
                                </div>
                            </div>
                            <a href="{{ route('customer.vehicles.show', $v) }}"
                               class="btn text-white fw-semibold d-inline-flex align-items-center justify-content-center shadow-sm"
                               style="height: 40px; padding: 0 16px; border-radius: 8px; background: var(--primary-container); font-size: 12.5px;">
                                Sewa Sekarang
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="dash-card p-5 text-center">
                        <p class="mb-0" style="color: var(--on-surface-variant);">Belum ada armada unggulan yang tersedia saat ini.</p>
                    </div>
                </div>
            @endforelse
        </div>
    </section>

    <!-- 5. IMPORTANT GUIDELINES & HELPER CARDS -->
    <section class="d-flex flex-column gap-3 pt-2">
        <div class="d-flex flex-column flex-sm-row align-items-start align-items-sm-center justify-content-between gap-2">
            <div>
                <span class="text-uppercase fw-bold d-block mb-1" style="font-size: 11px; letter-spacing: 0.08em; color: var(--primary);">Transparansi Layanan</span>
                <h2 class="mb-0" style="font-family: var(--font-heading); font-size: 22px; font-weight: 700; color: var(--on-surface);">
                    Panduan Sewa &amp; Bantuan Resmi TripMate
                </h2>
            </div>
            <span style="font-size: 13px; color: var(--on-surface-variant);">Kenyamanan &amp; kepastian hukum bagi seluruh pelanggan</span>
        </div>

        <div class="row g-4">
            <!-- Card 1: Aturan Deposit & Refund -->
            <div class="col-12 col-md-4">
                <div class="dash-guide-card p-4 h-100 d-flex flex-column justify-content-between gap-3">
                    <div class="d-flex flex-column gap-2">
                        <div class="rounded-2 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px; background: rgba(0, 96, 69, 0.1); color: var(--primary);">
                            <span class="material-symbols-outlined" style="font-size: 24px;">account_balance_wallet</span>
                        </div>
                        <h3 class="fw-semibold mb-0" style="font-family: var(--font-heading); font-size: 18px; color: var(--on-surface);">Aturan Deposit &amp; Refund</h3>
                        <p class="mb-0" style="font-size: 13px; color: var(--on-surface-variant); line-height: 1.6;">
                            Deposit jaminan sewa ditransfer saat konfirmasi unit dan akan dikembalikan 100% secara instan via rekening setelah pemeriksaan serah terima mobil selesai.
                        </p>
                    </div>
                    <a href="{{ route('customer.vehicles.index') }}" class="text-decoration-none fw-semibold d-inline-flex align-items-center gap-1" style="color: var(--primary); font-size: 12.5px;">
                        <span>Pelajari Regulasi Armada</span>
                        <span class="material-symbols-outlined" style="font-size: 16px;">chevron_right</span>
                    </a>
                </div>
            </div>

            <!-- Card 2: Dokumen Wajib -->
            <div class="col-12 col-md-4">
                <div class="dash-guide-card p-4 h-100 d-flex flex-column justify-content-between gap-3">
                    <div class="d-flex flex-column gap-2">
                        <div class="rounded-2 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px; background: rgba(0, 96, 69, 0.1); color: var(--primary);">
                            <span class="material-symbols-outlined" style="font-size: 24px;">badge</span>
                        </div>
                        <h3 class="fw-semibold mb-0" style="font-family: var(--font-heading); font-size: 18px; color: var(--on-surface);">Dokumen Wajib Saat Pickup</h3>
                        <p class="mb-0" style="font-size: 13px; color: var(--on-surface-variant); line-height: 1.6;">
                            Penyewa wajib membawa fisik e-KTP asli dan SIM A yang masih berlaku. Petugas inspeksi kami akan mencocokkan identitas profil dengan data reservasi Anda.
                        </p>
                    </div>
                    <a href="{{ route('customer.profile') }}#dokumen-identitas" class="text-decoration-none fw-semibold d-inline-flex align-items-center gap-1" style="color: var(--primary); font-size: 12.5px;">
                        <span>Cek Kelayakan Dokumen</span>
                        <span class="material-symbols-outlined" style="font-size: 16px;">chevron_right</span>
                    </a>
                </div>
            </div>

            <!-- Card 3: Bantuan & Layanan Kantor -->
            <div class="col-12 col-md-4">
                <div class="dash-guide-card p-4 h-100 d-flex flex-column justify-content-between gap-3">
                    <div class="d-flex flex-column gap-2">
                        <div class="rounded-2 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px; background: rgba(0, 96, 69, 0.1); color: var(--primary);">
                            <span class="material-symbols-outlined" style="font-size: 24px;">support_agent</span>
                        </div>
                        <h3 class="fw-semibold mb-0" style="font-family: var(--font-heading); font-size: 18px; color: var(--on-surface);">Bantuan &amp; Operasional Kantor</h3>
                        <p class="mb-0" style="font-size: 13px; color: var(--on-surface-variant); line-height: 1.6;">
                            Kantor kami buka setiap hari pukul 08.00 – 21.00 WIB untuk serah terima armada. Layanan Emergency Road Assistance tersedia 24 jam.
                        </p>
                    </div>
                    <div class="d-flex align-items-center justify-content-between gap-2">
                        <a href="https://wa.me/6281234567890" target="_blank" class="text-decoration-none fw-semibold d-inline-flex align-items-center gap-1" style="color: var(--primary); font-size: 12.5px;">
                            <span>Hubungi +62 812-3456-7890</span>
                            <span class="material-symbols-outlined" style="font-size: 15px;">call</span>
                        </a>
                        <span class="px-2 py-0.5 rounded-1 fw-semibold" style="background: rgba(0, 96, 69, 0.1); color: var(--primary); font-size: 11px;">Siaga 24 Jam</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

</div>
@endsection

@push('scripts')
<script>
function filterFeaturedVehicles(category, btn) {
    document.querySelectorAll('.dash-filter-btn').forEach(function (el) {
        el.classList.remove('active');
    });
    btn.classList.add('active');

    document.querySelectorAll('.featured-vehicle-item').forEach(function (card) {
        if (category === 'all' || card.dataset.category === category) {
            card.classList.remove('d-none');
        } else {
            card.classList.add('d-none');
        }
    });
}
</script>
@endpush
