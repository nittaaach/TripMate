@extends('layouts.customer')

@section('title', 'TripMate — Premium Automotive Rental & Rekomendasi Perjalanan')

@push('styles')
<style>
    .land-search-input-box {
        height: 52px;
        background: var(--surface-container-low);
        border-radius: 8px;
        padding: 0 14px;
        display: flex;
        align-items: center;
        gap: 8px;
        transition: background-color 0.2s ease;
    }
    .land-search-input-box:hover,
    .land-search-input-box:focus-within {
        background: var(--surface-container);
    }
    .land-search-input-box input,
    .land-search-input-box select {
        border: none;
        background: transparent;
        width: 100%;
        font-size: 14px;
        font-weight: 500;
        color: var(--on-surface);
        outline: none;
    }
    .land-fleet-tab {
        padding: 8px 16px;
        border-radius: 9999px;
        border: none;
        background: transparent;
        font-size: 12.5px;
        font-weight: 600;
        color: var(--on-surface-variant);
        transition: all 0.2s ease;
    }
    .land-fleet-tab:hover {
        color: var(--on-surface);
    }
    .land-fleet-tab.active {
        background: var(--surface-container-lowest);
        color: var(--primary-container);
        box-shadow: 0 1px 4px rgba(0, 0, 0, 0.08);
    }
    .land-veh-card {
        border-radius: 14px;
        background: var(--surface-container-lowest);
        border: 1px solid rgba(190, 201, 194, 0.35);
        box-shadow: 0 2px 10px rgba(23, 25, 28, 0.04);
        transition: all 0.28s ease;
    }
    .land-veh-card:hover {
        box-shadow: 0 18px 36px rgba(23, 25, 28, 0.1);
        transform: translateY(-2px);
    }
    .land-veh-img {
        width: 100%;
        aspect-ratio: 16 / 10;
        border-radius: 10px;
        overflow: hidden;
        background: var(--surface-container-high);
    }
    .land-veh-img img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.45s ease;
    }
    .land-veh-card:hover .land-veh-img img {
        transform: scale(1.05);
    }
    .land-detail-btn {
        height: 44px;
        border-radius: 8px;
        background: var(--surface-container);
        color: var(--on-surface);
        font-size: 13px;
        font-weight: 600;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 4px;
        text-decoration: none;
        transition: all 0.2s ease;
    }
    .land-detail-btn:hover {
        background: var(--primary-container);
        color: #ffffff;
    }
    .land-step-track {
        position: absolute;
        top: 38px;
        left: 60px;
        right: 60px;
        height: 2px;
        background: var(--surface-container-highest);
        z-index: 0;
    }
</style>
@endpush

@section('content')
    <!-- HERO SECTION (Cinematic Stitch Aesthetics) -->
    <section id="hero" class="position-relative overflow-hidden text-white py-0" style="background-color: var(--inverse-surface); min-height: 580px;">
        <!-- Background Automotive Visual with Scrim Overlay -->
        <div class="position-absolute top-0 start-0 w-100 h-100" style="
            background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuA7QabAav7g9HCJQYhFy2bjRNe43zbyWQn4eyBOXE5wJKVx3zTHbMitCJjRKOusHFZPFtxygrOUvsMxS00dSl8SBP03T6D4aFRTR88vHGGPgxiXeBBPA98M-B67GzUnkl8CYq88cBm_hjTfpj73TXjnt5UfG0sSv4-YVZ0e56yS3ubFkaxIEszhzsYkrhMqZn1dyXW2LveQ-4vZ6MhcEpiFy70fhyQGGTlKrcDXg9A');
            background-size: cover;
            background-position: center right;
            opacity: 0.85;
        "></div>
        <div class="position-absolute top-0 start-0 w-100 h-100" style="background: linear-gradient(90deg, rgba(13, 21, 28, 0.96) 0%, rgba(13, 21, 28, 0.78) 52%, rgba(13, 21, 28, 0.35) 100%);"></div>
        <div class="position-absolute top-0 start-0 w-100 h-100 pointer-events-none" style="background: linear-gradient(180deg, rgba(13, 21, 28, 0.35) 0%, transparent 40%, rgba(13, 21, 28, 0.75) 100%);"></div>

        <div class="position-relative z-2 mx-auto" style="max-width: 1280px; padding: 5.5rem 1.5rem 7.5rem;">
            <div class="row align-items-center">
                <div class="col-lg-8 col-xl-7">
                    @auth
                        <div class="d-inline-flex align-items-center gap-2 px-3 py-1.5 rounded-pill mb-3" style="background: rgba(255, 255, 255, 0.1); backdrop-filter: blur(8px); border: 1px solid rgba(255, 255, 255, 0.15); font-size: 13px;">
                            <span class="rounded-circle" style="width: 8px; height: 8px; background: var(--primary-fixed);"></span>
                            <span class="text-white">Selamat datang kembali, <strong>{{ auth()->user()->name }}</strong></span>
                            <a href="{{ route('customer.dashboard') }}" class="ms-2 text-decoration-none fw-semibold" style="color: var(--primary-fixed);">Buka Dashboard &rarr;</a>
                        </div>
                    @else
                        <div class="d-inline-flex align-items-center gap-2 px-3 py-1.5 rounded-pill mb-3" style="background: rgba(255, 255, 255, 0.1); backdrop-filter: blur(8px); border: 1px solid rgba(255, 255, 255, 0.15); font-size: 12.5px;">
                            <span class="rounded-circle" style="width: 8px; height: 8px; background: var(--primary-fixed);"></span>
                            <span style="color: var(--primary-fixed); font-weight: 600; letter-spacing: 0.04em;">Rental Mobil Lepas Kunci</span>
                        </div>
                    @endauth

                    <h1 class="text-white mb-3" style="font-family: var(--font-heading); font-size: clamp(2.25rem, 4.2vw, 3.35rem); font-weight: 700; line-height: 1.12; letter-spacing: -0.025em;">
                        Temukan Mobil yang Tepat untuk Setiap Perjalanan
                    </h1>
                    <p class="mb-4" style="font-size: 17px; color: #e2e8f0; line-height: 1.65; max-width: 590px;">
                        Jelajahi pilihan mobil yang sesuai dengan kebutuhan perjalananmu. Pilih mobil, ajukan pemesanan, dan nikmati perjalanan dengan lebih mudah.
                    </p>

                    <div class="d-flex flex-wrap align-items-center gap-3 mb-4">
                        <a href="{{ route('customer.vehicles.index') }}" class="btn text-white fw-semibold px-4 rounded-2 d-inline-flex align-items-center gap-2 shadow" style="height: 48px; background: var(--primary-container); font-size: 14.5px;">
                            <span>Jelajahi Mobil</span>
                            <span class="material-symbols-outlined" style="font-size: 18px;">arrow_forward</span>
                        </a>
                        <a href="#cara-kerja" class="btn text-white fw-semibold px-4 rounded-2 d-inline-flex align-items-center gap-2" style="height: 48px; background: rgba(255, 255, 255, 0.12); backdrop-filter: blur(8px); border: 1px solid rgba(255, 255, 255, 0.2); font-size: 14.5px;">
                            <span class="material-symbols-outlined" style="font-size: 19px; color: var(--primary-fixed);">info</span>
                            <span>Pelajari Cara Kerjanya</span>
                        </a>
                        <a href="{{ route('customer.vacation-plans.create') }}" class="btn text-white fw-semibold px-3 rounded-2 d-inline-flex align-items-center gap-2" style="height: 48px; background: rgba(0, 96, 69, 0.45); backdrop-filter: blur(8px); border: 1px solid rgba(155, 244, 206, 0.35); font-size: 14px;">
                            <span class="material-symbols-outlined" style="font-size: 18px; color: var(--primary-fixed);">auto_awesome</span>
                            <span>Bantu Pilihkan Mobil</span>
                        </a>
                    </div>

                    <!-- Micro Value Ribbons -->
                    <div class="d-flex flex-wrap align-items-center gap-2 pt-2">
                        <div class="d-inline-flex align-items-center gap-2 px-3 py-1.5 rounded-pill" style="background: rgba(0, 0, 0, 0.35); backdrop-filter: blur(6px); border: 1px solid rgba(255, 255, 255, 0.12); font-size: 12px;">
                            <span class="material-symbols-outlined" style="font-size: 17px; color: var(--primary-fixed);">key</span>
                            <span>100% Lepas Kunci</span>
                        </div>
                        <div class="d-inline-flex align-items-center gap-2 px-3 py-1.5 rounded-pill" style="background: rgba(0, 0, 0, 0.35); backdrop-filter: blur(6px); border: 1px solid rgba(255, 255, 255, 0.12); font-size: 12px;">
                            <span class="material-symbols-outlined" style="font-size: 17px; color: var(--primary-fixed);">verified</span>
                            <span>Transparan &amp; Jelas</span>
                        </div>
                        <div class="d-inline-flex align-items-center gap-2 px-3 py-1.5 rounded-pill" style="background: rgba(0, 0, 0, 0.35); backdrop-filter: blur(6px); border: 1px solid rgba(255, 255, 255, 0.12); font-size: 12px;">
                            <span class="material-symbols-outlined" style="font-size: 17px; color: var(--primary-fixed);">storefront</span>
                            <span>Kantor Strategis Depok</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- QUICK SEARCH BAR / FILTER WIDGET (Overlapping Bottom Edge of Hero) -->
    <div class="position-relative z-3 mx-auto mb-4" style="max-width: 1280px; padding: 0 1.5rem; margin-top: -3.75rem;">
        <div class="p-4 rounded-4 bg-white border" style="border-color: rgba(227, 233, 240, 0.8) !important; box-shadow: 0 20px 44px rgba(23, 25, 28, 0.1);">
            <form action="{{ route('customer.vehicles.index') }}" method="GET" class="row g-3 align-items-end">
                <!-- Field 1: Cari Armada / Model (Preserved) -->
                <div class="col-12 col-md-6 col-lg-2">
                    <label class="form-label d-flex align-items-center gap-1 fw-semibold mb-1.5" style="font-size: 11.5px; color: var(--on-surface-variant);">
                        <span class="material-symbols-outlined" style="font-size: 16px; color: var(--primary-container);">search</span>
                        <span>Cari Armada / Model</span>
                    </label>
                    <div class="land-search-input-box">
                        <input type="text" name="search" placeholder="Avanza, Innova, HR-V...">
                    </div>
                </div>

                <!-- Field 2: Tanggal Sewa (Added from Stitch HTML) -->
                <div class="col-6 col-md-3 col-lg-2">
                    <label class="form-label d-flex align-items-center gap-1 fw-semibold mb-1.5" style="font-size: 11.5px; color: var(--on-surface-variant);">
                        <span class="material-symbols-outlined" style="font-size: 16px; color: var(--primary-container);">calendar_today</span>
                        <span>Tanggal Sewa</span>
                    </label>
                    <div class="land-search-input-box">
                        <input type="date" name="pickup_date" value="{{ now()->addDay()->format('Y-m-d') }}" min="{{ date('Y-m-d') }}">
                    </div>
                </div>

                <!-- Field 3: Tanggal Selesai / Jam Mulai & Selesai (Added from Stitch HTML) -->
                <div class="col-6 col-md-3 col-lg-2">
                    <label class="form-label d-flex align-items-center gap-1 fw-semibold mb-1.5" style="font-size: 11.5px; color: var(--on-surface-variant);">
                        <span class="material-symbols-outlined" style="font-size: 16px; color: var(--primary-container);">schedule</span>
                        <span>Tanggal Selesai</span>
                    </label>
                    <div class="land-search-input-box">
                        <input type="date" name="return_date" value="{{ now()->addDays(2)->format('Y-m-d') }}" min="{{ date('Y-m-d') }}">
                    </div>
                </div>

                <!-- Field 4: Tipe Mobil (Preserved & Matched) -->
                <div class="col-6 col-md-4 col-lg-2">
                    <label class="form-label d-flex align-items-center gap-1 fw-semibold mb-1.5" style="font-size: 11.5px; color: var(--on-surface-variant);">
                        <span class="material-symbols-outlined" style="font-size: 16px; color: var(--primary-container);">directions_car</span>
                        <span>Tipe Mobil</span>
                    </label>
                    <div class="land-search-input-box">
                        <select name="category">
                            <option value="">Semua Kategori</option>
                            <option value="mpv">MPV Keluarga</option>
                            <option value="suv">SUV Tangguh</option>
                            <option value="city_car">City Car</option>
                            <option value="sedan">Sedan</option>
                        </select>
                    </div>
                </div>

                <!-- Field 5: Transmisi (Preserved) -->
                <div class="col-6 col-md-4 col-lg-2">
                    <label class="form-label d-flex align-items-center gap-1 fw-semibold mb-1.5" style="font-size: 11.5px; color: var(--on-surface-variant);">
                        <span class="material-symbols-outlined" style="font-size: 16px; color: var(--primary-container);">tune</span>
                        <span>Transmisi</span>
                    </label>
                    <div class="land-search-input-box">
                        <select name="transmission">
                            <option value="">Semua</option>
                            <option value="automatic">Matic</option>
                            <option value="manual">Manual</option>
                        </select>
                    </div>
                </div>

                <!-- Search Submit Button -->
                <div class="col-12 col-md-4 col-lg-2">
                    <button type="submit" class="btn text-white fw-semibold rounded-2 w-100 d-inline-flex align-items-center justify-content-center gap-2 shadow"
                            style="background: var(--primary-container); height: 52px; font-size: 14.5px;">
                        <span class="material-symbols-outlined" style="font-size: 20px;">search</span>
                        <span>Cari Mobil</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- QUICK CATEGORIES PILL SELECTOR (Preserved) -->
    <section class="py-4" style="background: var(--surface);">
        <div class="mx-auto" style="max-width: 1280px; padding: 0 1.5rem;">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <span class="text-uppercase fw-semibold" style="font-size: 12px; letter-spacing: 0.08em; color: var(--primary-container);">Kategori Kendaraan</span>
                <a href="{{ route('customer.vehicles.index') }}" class="text-decoration-none fw-semibold small" style="color: var(--primary-container);">Lihat Semua &rarr;</a>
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
                        <a href="{{ route('customer.vehicles.index', $cat['slug'] ? ['category' => $cat['slug']] : []) }}" class="card border rounded-3 p-3 text-decoration-none text-start h-100 bg-white transition-all shadow-none" style="border-color: var(--border-subtle) !important;">
                            <div class="rounded-2 d-inline-flex align-items-center justify-content-center mb-2" style="width: 36px; height: 36px; background: var(--primary-soft); color: var(--primary-container);">
                                <span class="material-symbols-outlined" style="font-size: 20px;">{{ $cat['icon'] }}</span>
                            </div>
                            <div class="fw-bold text-dark text-truncate" style="font-size: 14px;">{{ $cat['name'] }}</div>
                            <div class="text-muted text-truncate" style="font-size: 11.5px;">{{ $cat['desc'] }}</div>
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- VEHICLE SHOWCASE SECTION (Stitch 4-Column Layout + Preserved Dynamic Data) -->
    <section id="menu" class="py-5" style="background: var(--surface-container-low);">
        <div class="mx-auto d-flex flex-column gap-4" style="max-width: 1280px; padding: 0 1.5rem;">
            <div class="d-flex flex-column flex-md-row align-items-md-end justify-content-between gap-3">
                <div>
                    <span class="text-uppercase fw-semibold d-block mb-1" style="font-size: 11.5px; letter-spacing: 0.1em; color: var(--primary-container);">ARMADA UNGGULAN</span>
                    <h2 class="mb-1" style="font-family: var(--font-heading); font-size: clamp(1.75rem, 3vw, 2.35rem); font-weight: 700; color: var(--on-surface); letter-spacing: -0.02em;">
                        Pilihan Mobil untuk Perjalananmu
                    </h2>
                    <p class="mb-0" style="font-size: 15px; color: var(--on-surface-variant);">
                        Temukan kendaraan yang sesuai dengan kebutuhan dan rencana perjalananmu.
                    </p>
                </div>

                <!-- Interactive Filter Tabs (Stitch Style) -->
                <div class="d-inline-flex flex-wrap align-items-center gap-1 p-1 rounded-pill" style="background: var(--surface-container-high); width: fit-content;">
                    <button type="button" class="land-fleet-tab active" onclick="filterLandingFleet('all', this)">Semua</button>
                    <button type="button" class="land-fleet-tab" onclick="filterLandingFleet('mpv', this)">Family MPV</button>
                    <button type="button" class="land-fleet-tab" onclick="filterLandingFleet('suv', this)">Compact SUV</button>
                    <button type="button" class="land-fleet-tab" onclick="filterLandingFleet('city_car', this)">City Car</button>
                </div>
            </div>

            <!-- 4-Column Car Cards Grid -->
            <div class="row g-4" id="landingFleetGrid">
                @forelse($featuredVehicles as $vehicle)
                    <div class="col-12 col-md-6 col-lg-3 landing-fleet-item" data-category="{{ $vehicle->category->value }}">
                        <div class="land-veh-card p-3 h-100 d-flex flex-column justify-content-between">
                            <div>
                                <!-- Top info row -->
                                <div class="d-flex align-items-center justify-content-between mb-2">
                                    <span class="px-2.5 py-1 rounded-2 fw-medium" style="background: var(--surface-container-high); color: var(--on-surface); font-size: 11px;">
                                        {{ $vehicle->category->label() }}
                                    </span>
                                    <span style="font-size: 11px; color: var(--secondary);">Th. {{ $vehicle->year ?? 'Terbaru' }}</span>
                                </div>

                                <!-- Car Image Preview -->
                                <div class="land-veh-img mb-3">
                                    @if($vehicle->primaryImage)
                                        <img src="{{ asset('storage/' . $vehicle->primaryImage->image_path) }}" alt="{{ $vehicle->brand }} {{ $vehicle->model }}"/>
                                    @else
                                        <img src="{{ asset('landing/img/hero-car.jpg') }}" alt="{{ $vehicle->brand }} {{ $vehicle->model }}"/>
                                    @endif
                                </div>

                                <!-- Title & Spec tags -->
                                <h3 class="fw-semibold mb-2" style="font-family: var(--font-heading); font-size: 19px; color: var(--on-surface);">
                                    {{ $vehicle->brand }} {{ $vehicle->model }}
                                </h3>

                                <div class="d-flex flex-wrap gap-2 mb-3">
                                    <span class="px-2 py-0.5 rounded-1" style="background: var(--surface-container); color: var(--on-surface-variant); font-size: 11px;">{{ $vehicle->seats }} Kursi</span>
                                    <span class="px-2 py-0.5 rounded-1" style="background: var(--surface-container); color: var(--on-surface-variant); font-size: 11px;">{{ $vehicle->transmission->label() }}</span>
                                    <span class="px-2 py-0.5 rounded-1" style="background: var(--surface-container); color: var(--on-surface-variant); font-size: 11px;">{{ $vehicle->fuel_type->label() }}</span>
                                    @if($vehicle->has_ac)
                                        <span class="px-2 py-0.5 rounded-1" style="background: var(--surface-container); color: var(--on-surface-variant); font-size: 11px;">Double Blower</span>
                                    @endif
                                </div>
                            </div>

                            <!-- Card Footer: Price & Full-width Stitch Button -->
                            <div class="d-flex flex-column gap-2 pt-2">
                                <div>
                                    <span class="fw-bold" style="font-family: var(--font-heading); font-size: 22px; color: var(--on-surface); letter-spacing: -0.02em;">
                                        Rp {{ number_format((float) $vehicle->daily_rate, 0, ',', '.') }}
                                        <span class="fw-normal" style="font-size: 13px; color: var(--secondary);">/hari</span>
                                    </span>
                                </div>
                                <a href="{{ route('customer.vehicles.show', $vehicle) }}" class="land-detail-btn">
                                    <span>Lihat Detail</span>
                                    <span class="material-symbols-outlined" style="font-size: 16px;">chevron_right</span>
                                </a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center py-5">
                        <p class="text-muted">Belum ada armada aktif yang tersedia saat ini.</p>
                    </div>
                @endforelse
            </div>

            <!-- Footer Note & View All CTA (Added from Stitch HTML) -->
            <div class="d-flex flex-column flex-md-row align-items-center justify-content-between gap-3 pt-2">
                <p class="mb-0 fst-italic" style="font-size: 13px; color: var(--secondary);">
                    *Harga sewa merupakan tarif harian standar armada dan dapat disesuaikan dengan durasi sewa serta ketersediaan unit.
                </p>
                <a href="{{ route('customer.vehicles.index') }}"
                   class="btn bg-white fw-semibold rounded-2 d-inline-flex align-items-center gap-2 shadow-sm"
                   style="height: 48px; padding: 0 24px; color: var(--on-surface); font-size: 14px; border: 1px solid rgba(190, 201, 194, 0.45);">
                    <span>Lihat Semua Mobil</span>
                    <span class="material-symbols-outlined" style="font-size: 18px;">arrow_forward</span>
                </a>
            </div>
        </div>
    </section>

    <!-- WHY CHOOSE TRIPMATE SECTION (4 Pillars Grid) -->
    <section id="about" class="py-5" style="background: var(--surface);">
        <div class="mx-auto py-3" style="max-width: 1280px; padding: 0 1.5rem;">
            <div class="text-center mx-auto mb-5" style="max-width: 640px;">
                <span class="text-uppercase fw-semibold d-block mb-1" style="font-size: 11.5px; letter-spacing: 0.1em; color: var(--primary-container);">KUALITAS TERJAMIN</span>
                <h2 class="mb-2" style="font-family: var(--font-heading); font-size: clamp(1.75rem, 3vw, 2.35rem); font-weight: 700; color: var(--on-surface);">Mengapa Memilih TripMate?</h2>
                <p class="mb-0" style="font-size: 15px; color: var(--on-surface-variant);">Standar operasional ketat untuk kenyamanan dan keamanan berkendara tanpa rasa was-was di setiap kilometer perjalananmu.</p>
            </div>

            <div class="row g-4">
                <div class="col-12 col-sm-6 col-lg-3">
                    <div class="card border rounded-4 p-4 h-100 bg-white shadow-sm" style="border-color: rgba(190, 201, 194, 0.35) !important;">
                        <div class="rounded-2 d-inline-flex align-items-center justify-content-center mb-3" style="width: 48px; height: 48px; background: var(--surface-container-low); color: var(--primary-container);">
                            <span class="material-symbols-outlined" style="font-size: 24px;">garage</span>
                        </div>
                        <h4 class="fw-semibold mb-2" style="font-family: var(--font-heading); font-size: 19px; color: var(--on-surface);">Pilihan Kendaraan Beragam</h4>
                        <p class="mb-0" style="font-size: 13.5px; color: var(--on-surface-variant); line-height: 1.6;">Armada terawat mulai dari MPV keluarga hingga crossover modern dalam kondisi prima dengan riwayat servis berkala resmi.</p>
                    </div>
                </div>
                <div class="col-12 col-sm-6 col-lg-3">
                    <div class="card border rounded-4 p-4 h-100 bg-white shadow-sm" style="border-color: rgba(190, 201, 194, 0.35) !important;">
                        <div class="rounded-2 d-inline-flex align-items-center justify-content-center mb-3" style="width: 48px; height: 48px; background: var(--surface-container-low); color: var(--primary-container);">
                            <span class="material-symbols-outlined" style="font-size: 24px;">badge</span>
                        </div>
                        <h4 class="fw-semibold mb-2" style="font-family: var(--font-heading); font-size: 19px; color: var(--on-surface);">Proses Pemesanan Mudah</h4>
                        <p class="mb-0" style="font-size: 13.5px; color: var(--on-surface-variant); line-height: 1.6;">Reservasi online cepat, verifikasi dokumen KTP &amp; SIM A secara digital tanpa prosedur rumit atau antrean melelahkan.</p>
                    </div>
                </div>
                <div class="col-12 col-sm-6 col-lg-3">
                    <div class="card border rounded-4 p-4 h-100 bg-white shadow-sm" style="border-color: rgba(190, 201, 194, 0.35) !important;">
                        <div class="rounded-2 d-inline-flex align-items-center justify-content-center mb-3" style="width: 48px; height: 48px; background: var(--surface-container-low); color: var(--primary-container);">
                            <span class="material-symbols-outlined" style="font-size: 24px;">receipt_long</span>
                        </div>
                        <h4 class="fw-semibold mb-2" style="font-family: var(--font-heading); font-size: 19px; color: var(--on-surface);">Informasi Biaya Transparan</h4>
                        <p class="mb-0" style="font-size: 13.5px; color: var(--on-surface-variant); line-height: 1.6;">Pemisahan jelas antara biaya sewa dan deposit jaminan. Semua tercantum di awal tanpa ada biaya siluman tersembunyi.</p>
                    </div>
                </div>
                <div class="col-12 col-sm-6 col-lg-3">
                    <div class="card border rounded-4 p-4 h-100 bg-white shadow-sm" style="border-color: rgba(190, 201, 194, 0.35) !important;">
                        <div class="rounded-2 d-inline-flex align-items-center justify-content-center mb-3" style="width: 48px; height: 48px; background: var(--surface-container-low); color: var(--primary-container);">
                            <span class="material-symbols-outlined" style="font-size: 24px;">car_rental</span>
                        </div>
                        <h4 class="fw-semibold mb-2" style="font-family: var(--font-heading); font-size: 19px; color: var(--on-surface);">Pengalaman Lebih Praktis</h4>
                        <p class="mb-0" style="font-size: 13.5px; color: var(--on-surface-variant); line-height: 1.6;">Serah terima kendaraan terjadwal langsung di kantor resmi TripMate yang berlokasi strategis, nyaman, dan berkeamanan penuh.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- HOW IT WORKS SECTION (4 Progressive Steps + Connecting Track) -->
    <section id="cara-kerja" class="py-5" style="background: var(--surface-container-low);">
        <div class="mx-auto py-3" style="max-width: 1280px; padding: 0 1.5rem;">
            <div class="text-center mx-auto mb-5" style="max-width: 640px;">
                <span class="text-uppercase fw-semibold d-block mb-1" style="font-size: 11.5px; letter-spacing: 0.1em; color: var(--primary-container);">ALUR LAYANAN</span>
                <h2 class="mb-2" style="font-family: var(--font-heading); font-size: clamp(1.75rem, 3vw, 2.35rem); font-weight: 700; color: var(--on-surface);">Rental Mobil Jadi Lebih Mudah</h2>
                <p class="mb-0" style="font-size: 15px; color: var(--on-surface-variant);">4 langkah praktis menyewa mobil lepas kunci di TripMate untuk mobilitas yang nyaman dan mandiri.</p>
            </div>

            <div class="position-relative">
                <div class="land-step-track d-none d-lg-block"></div>
                <div class="row g-4 position-relative z-1">
                    <div class="col-12 col-sm-6 col-lg-3">
                        <div class="card border rounded-4 p-4 h-100 bg-white shadow-sm" style="border-color: rgba(190, 201, 194, 0.35) !important;">
                            <div class="d-flex align-items-center justify-content-between mb-3">
                                <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold text-white" style="width: 48px; height: 48px; background: var(--primary-container); font-size: 18px; font-family: var(--font-heading);">01</div>
                                <span class="material-symbols-outlined" style="color: var(--secondary); font-size: 24px;">search_check</span>
                            </div>
                            <h4 class="fw-semibold mb-1.5" style="font-family: var(--font-heading); font-size: 19px; color: var(--on-surface);">Pilih Mobil</h4>
                            <p class="mb-0" style="font-size: 13.5px; color: var(--on-surface-variant); line-height: 1.6;">Jelajahi armada kami dan temukan kendaraan yang sesuai dengan kapasitas penumpang serta agenda perjalananmu.</p>
                        </div>
                    </div>
                    <div class="col-12 col-sm-6 col-lg-3">
                        <div class="card border rounded-4 p-4 h-100 bg-white shadow-sm" style="border-color: rgba(190, 201, 194, 0.35) !important;">
                            <div class="d-flex align-items-center justify-content-between mb-3">
                                <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold text-white" style="width: 48px; height: 48px; background: var(--primary-container); font-size: 18px; font-family: var(--font-heading);">02</div>
                                <span class="material-symbols-outlined" style="color: var(--secondary); font-size: 24px;">description</span>
                            </div>
                            <h4 class="fw-semibold mb-1.5" style="font-family: var(--font-heading); font-size: 19px; color: var(--on-surface);">Ajukan Pemesanan</h4>
                            <p class="mb-0" style="font-size: 13.5px; color: var(--on-surface-variant); line-height: 1.6;">Lengkapi informasi jadwal sewa dan unggah dokumen identitas (KTP &amp; SIM A) yang diperlukan secara digital dan aman.</p>
                        </div>
                    </div>
                    <div class="col-12 col-sm-6 col-lg-3">
                        <div class="card border rounded-4 p-4 h-100 bg-white shadow-sm" style="border-color: rgba(190, 201, 194, 0.35) !important;">
                            <div class="d-flex align-items-center justify-content-between mb-3">
                                <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold text-white" style="width: 48px; height: 48px; background: var(--primary-container); font-size: 18px; font-family: var(--font-heading);">03</div>
                                <span class="material-symbols-outlined" style="color: var(--secondary); font-size: 24px;">verified_user</span>
                            </div>
                            <h4 class="fw-semibold mb-1.5" style="font-family: var(--font-heading); font-size: 19px; color: var(--on-surface);">Tunggu Persetujuan</h4>
                            <p class="mb-0" style="font-size: 13.5px; color: var(--on-surface-variant); line-height: 1.6;">Tim admin kami akan memverifikasi dokumen dan ketersediaan unit pilihanmu secara teliti, cepat, dan profesional.</p>
                        </div>
                    </div>
                    <div class="col-12 col-sm-6 col-lg-3">
                        <div class="card border rounded-4 p-4 h-100 bg-white shadow-sm" style="border-color: rgba(190, 201, 194, 0.35) !important;">
                            <div class="d-flex align-items-center justify-content-between mb-3">
                                <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold text-white" style="width: 48px; height: 48px; background: var(--primary-container); font-size: 18px; font-family: var(--font-heading);">04</div>
                                <span class="material-symbols-outlined" style="color: var(--secondary); font-size: 24px;">key_vertical</span>
                            </div>
                            <h4 class="fw-semibold mb-1.5" style="font-family: var(--font-heading); font-size: 19px; color: var(--on-surface);">Ambil Mobil</h4>
                            <p class="mb-0" style="font-size: 13.5px; color: var(--on-surface-variant); line-height: 1.6;">Setelah pembayaran dan syarat terpenuhi, ambil kunci serta mobil langsung di kantor TripMate dan siap berkendara!</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- DESTINASI WISATA PILIHAN (Preserved) -->
    <section id="destinasi" class="py-5" style="background: var(--surface);">
        <div class="mx-auto py-3" style="max-width: 1280px; padding: 0 1.5rem;">
            <div class="d-flex flex-column flex-md-row align-items-md-end justify-content-between gap-3 mb-4">
                <div>
                    <span class="text-uppercase fw-semibold" style="font-size: 12px; letter-spacing: 0.08em; color: var(--primary-container);">INSPIRASI PERJALANAN</span>
                    <h2 class="mb-1" style="font-family: var(--font-heading); font-size: 28px; font-weight: 700; color: var(--on-surface);">Destinasi Wisata Favorit</h2>
                    <p class="text-muted mb-0" style="font-size: 14.5px;">Lihat rekomendasi mobil yang paling nyaman untuk rute destinasi tujuanmu.</p>
                </div>
                <a href="{{ route('customer.destinations.index') }}" class="btn btn-outline-dark btn-sm fw-semibold rounded-2 px-3 py-1.5" style="font-size: 13px;">
                    Semua Destinasi &rarr;
                </a>
            </div>

            <div class="row g-4">
                @forelse($destinations as $dest)
                    <div class="col-12 col-md-6 col-lg-4">
                        <div class="card border rounded-3 p-3 bg-white h-100 shadow-sm d-flex flex-column justify-content-between" style="border-color: var(--border-subtle) !important;">
                            <div>
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="text-muted small fw-semibold">
                                        <i class="fas fa-map-marker-alt me-1" style="color: var(--primary-container);"></i>{{ $dest->city }}, {{ $dest->province }}
                                    </span>
                                    <span class="badge rounded-pill fw-medium" style="background: var(--surface-container-high); color: var(--on-surface); font-size: 11px;">
                                        {{ $dest->terrain_type->label() }}
                                    </span>
                                </div>
                                <h3 class="fw-bold mb-2" style="font-family: var(--font-heading); font-size: 17px; color: var(--on-surface);">{{ $dest->name }}</h3>
                                <p class="text-muted mb-3" style="font-size: 13px; line-height: 1.6;">{{ \Illuminate\Support\Str::limit($dest->description ?? 'Destinasi wisata menarik siap dieksplorasi bersama armada TripMate.', 110) }}</p>
                            </div>
                            <div class="pt-3 border-top mt-auto d-flex align-items-center justify-content-between" style="border-color: var(--border-subtle) !important;">
                                <small class="text-muted" style="font-size: 12px;">Kondisi: <strong>{{ $dest->road_condition->label() }}</strong></small>
                                <a href="{{ route('customer.vacation-plans.create', ['destination_id' => $dest->id]) }}" class="btn btn-sm btn-outline-success rounded-2 px-3 fw-semibold" style="font-size: 12px; color: var(--primary); border-color: var(--primary);">
                                    Rencanakan <i class="fas fa-arrow-right ms-1"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center py-4">
                        <p class="text-muted">Belum ada destinasi aktif.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- CALL TO ACTION BANNER (Dark Cinematic Stitch) -->
    <section class="py-5" style="background: var(--surface);">
        <div class="mx-auto" style="max-width: 1280px; padding: 0 1.5rem;">
            <div class="rounded-4 p-4 p-md-5 text-white position-relative overflow-hidden shadow-lg" style="background-color: var(--inverse-surface);">
                <div class="position-absolute end-0 bottom-0 pointer-events-none" style="width: 340px; height: 340px; background: radial-gradient(circle, rgba(24, 122, 91, 0.35) 0%, transparent 70%);"></div>
                <div class="position-relative z-2 row align-items-center g-4">
                    <div class="col-lg-8">
                        <span class="text-uppercase fw-semibold" style="font-size: 12px; letter-spacing: 0.1em; color: var(--primary-fixed);">PERJALANAN MENANTI</span>
                        <h2 class="text-white mt-1 mb-2" style="font-family: var(--font-heading); font-size: clamp(1.8rem, 3.2vw, 2.5rem); font-weight: 700; line-height: 1.2;">
                            Siap Memulai Perjalananmu?
                        </h2>
                        <p class="mb-0" style="font-size: 15px; color: #d5dae2; line-height: 1.6; max-width: 580px;">
                            Temukan kendaraan yang sesuai dan mulai rencanakan agenda perjalananmu bersama TripMate hari ini dengan proses lepas kunci yang praktis.
                        </p>
                    </div>
                    <div class="col-lg-4 text-lg-end">
                        <div class="d-flex flex-wrap gap-2 justify-content-lg-end">
                            <a href="{{ route('customer.vehicles.index') }}" class="btn text-white fw-semibold rounded-2 px-4 shadow-sm d-inline-flex align-items-center gap-2" style="height: 48px; background: var(--primary-container); font-size: 14.5px;">
                                <span class="material-symbols-outlined" style="font-size: 19px;">directions_car</span>
                                <span>Jelajahi Mobil</span>
                            </a>
                            <a href="{{ route('customer.vacation-plans.create') }}" class="btn btn-outline-light fw-semibold rounded-2 px-3 d-inline-flex align-items-center" style="height: 48px; font-size: 14px;">
                                Rekomendasi Cerdas
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- TESTIMONIALS SLIDER (Preserved) -->
    <section id="testimonials" class="py-5" style="background: var(--surface-container-low);">
        <div class="mx-auto py-3" style="max-width: 1280px; padding: 0 1.5rem;">
            <div class="text-center mb-5">
                <span class="text-uppercase fw-semibold" style="font-size: 12px; letter-spacing: 0.08em; color: var(--primary-container);">KATA MEREKA</span>
                <h2 class="mb-2" style="font-family: var(--font-heading); font-size: 28px; font-weight: 700; color: var(--on-surface);">Testimoni Pelanggan</h2>
                <p class="text-muted mx-auto" style="max-width: 500px; font-size: 14.5px;">Pengalaman nyata pelanggan yang telah menjelajah bersama armada TripMate.</p>
            </div>

            <div class="swiper tesSwiper">
                <div class="swiper-wrapper">
                    <div class="swiper-slide">
                        <div class="card border rounded-3 p-4 bg-white shadow-sm h-100" style="border-color: var(--border-subtle) !important;">
                            <div class="mb-2 text-warning" style="font-size: 13px;">
                                <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                            </div>
                            <p class="text-muted mb-4" style="font-size: 14px; line-height: 1.6;">"Fitur rekomendasinya membantu banget waktu liburan bersama teman ke Puncak. Langsung dipilihkan SUV yang kuat menanjak dan muat koper banyak."</p>
                            <div class="d-flex align-items-center gap-3 pt-3 border-top" style="border-color: var(--border-subtle) !important;">
                                <div class="rounded-circle d-flex align-items-center justify-content-center text-white fw-bold flex-shrink-0" style="width: 40px; height: 40px; background: var(--primary-container); font-size: 14px;">M</div>
                                <div>
                                    <div class="fw-bold text-dark" style="font-size: 14px;">Marvie</div>
                                    <div class="text-muted small" style="font-size: 12px;">Pelanggan TripMate Depok</div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="card border rounded-3 p-4 bg-white shadow-sm h-100" style="border-color: var(--border-subtle) !important;">
                            <div class="mb-2 text-warning" style="font-size: 13px;">
                                <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                            </div>
                            <p class="text-muted mb-4" style="font-size: 14px; line-height: 1.6;">"Unit Avanza sangat bersih, AC dingin, dan proses booking sampai upload bukti bayar sangat cepat. Tidak perlu bingung tanya sana-sini."</p>
                            <div class="d-flex align-items-center gap-3 pt-3 border-top" style="border-color: var(--border-subtle) !important;">
                                <div class="rounded-circle d-flex align-items-center justify-content-center text-white fw-bold flex-shrink-0" style="width: 40px; height: 40px; background: var(--primary-container); font-size: 14px;">B</div>
                                <div>
                                    <div class="fw-bold text-dark" style="font-size: 14px;">Budi Santoso</div>
                                    <div class="text-muted small" style="font-size: 12px;">Traveler Jakarta</div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="card border rounded-3 p-4 bg-white shadow-sm h-100" style="border-color: var(--border-subtle) !important;">
                            <div class="mb-2 text-warning" style="font-size: 13px;">
                                <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                            </div>
                            <p class="text-muted mb-4" style="font-size: 14px; line-height: 1.6;">"Transparan dari awal, tarif harian dan deposit jaminan jelas. Sangat memudahkan untuk trip bareng teman-teman kampus."</p>
                            <div class="d-flex align-items-center gap-3 pt-3 border-top" style="border-color: var(--border-subtle) !important;">
                                <div class="rounded-circle d-flex align-items-center justify-content-center text-white fw-bold flex-shrink-0" style="width: 40px; height: 40px; background: var(--primary-container); font-size: 14px;">N</div>
                                <div>
                                    <div class="fw-bold text-dark" style="font-size: 14px;">Nadia Putri</div>
                                    <div class="text-muted small" style="font-size: 12px;">Mahasiswi</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="swiper-pagination mt-4 position-relative"></div>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
<script>
function filterLandingFleet(category, btn) {
    document.querySelectorAll('.land-fleet-tab').forEach(function (el) {
        el.classList.remove('active');
    });
    btn.classList.add('active');

    document.querySelectorAll('.landing-fleet-item').forEach(function (card) {
        if (category === 'all' || card.dataset.category === category) {
            card.classList.remove('d-none');
        } else {
            card.classList.add('d-none');
        }
    });
}
</script>
@endpush
