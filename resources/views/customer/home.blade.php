@extends('layouts.landing')

@section('title', 'TripMate — Platform Rental Mobil & Rekomendasi Perjalanan')

@section('content')
    <!-- HERO SECTION (Cinematic Stitch Aesthetics) -->
    <section class="position-relative overflow-hidden text-white py-0" style="background-color: var(--inverse-surface); min-height: 560px;">
        <!-- Background Automotive Visual with Scrim Overlay -->
        <div class="position-absolute top-0 start-0 w-100 h-100" style="
            background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuA7QabAav7g9HCJQYhFy2bjRNe43zbyWQn4eyBOXE5wJKVx3zTHbMitCJjRKOusHFZPFtxygrOUvsMxS00dSl8SBP03T6D4aFRTR88vHGGPgxiXeBBPA98M-B67GzUnkl8CYq88cBm_hjTfpj73TXjnt5UfG0sSv4-YVZ0e56yS3ubFkaxIEszhzsYkrhMqZn1dyXW2LveQ-4vZ6MhcEpiFy70fhyQGGTlKrcDXg9A');
            background-size: cover;
            background-position: center right;
            opacity: 0.85;
        "></div>
        <div class="position-absolute top-0 start-0 w-100 h-100" style="background: linear-gradient(90deg, rgba(22, 28, 34, 0.96) 0%, rgba(22, 28, 34, 0.85) 45%, rgba(22, 28, 34, 0.35) 100%);"></div>
        <div class="position-absolute top-0 start-0 w-100 h-100 pointer-events-none" style="background: linear-gradient(180deg, rgba(22, 28, 34, 0.4) 0%, transparent 40%, rgba(22, 28, 34, 0.8) 100%);"></div>

        <div class="container position-relative z-2 pt-5 pb-5 pb-lg-5" style="padding-top: 5rem !important; padding-bottom: 6.5rem !important;">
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
                            <span style="color: var(--primary-fixed); font-weight: 600; letter-spacing: 0.04em;">RENTAL MOBIL LEPAS KUNCI</span>
                        </div>
                    @endauth

                    <h1 class="text-white mb-3" style="font-family: var(--font-heading); font-size: clamp(2.2rem, 4vw, 3.25rem); font-weight: 800; line-height: 1.15; letter-spacing: -0.025em;">
                        Temukan Mobil yang Tepat untuk Setiap Perjalanan
                    </h1>
                    <p class="mb-4 text-white-50" style="font-size: 16px; line-height: 1.6; max-width: 580px;">
                        Jelajahi ratusan armada terawat yang siap menemanimu. Sistem cerdas TripMate menyaring mobil yang paling pas sesuai medan rute, kapasitas penumpang, dan bujet perjalananmu.
                    </p>

                    <div class="d-flex flex-wrap align-items-center gap-3 mb-4">
                        <a href="{{ route('customer.vehicles.index') }}" class="btn text-white fw-semibold px-4 py-2.5 rounded-2 d-inline-flex align-items-center gap-2 shadow-sm" style="background: var(--primary-container); font-size: 15px;">
                            <span>Jelajahi Mobil</span>
                            <span class="material-symbols-outlined" style="font-size: 18px;">arrow_forward</span>
                        </a>
                        <a href="{{ route('customer.vacation-plans.create') }}" class="btn text-white fw-semibold px-4 py-2.5 rounded-2 d-inline-flex align-items-center gap-2" style="background: rgba(255, 255, 255, 0.12); backdrop-filter: blur(8px); border: 1px solid rgba(255, 255, 255, 0.2); font-size: 15px;">
                            <span class="material-symbols-outlined" style="font-size: 18px; color: var(--primary-fixed);">auto_awesome</span>
                            <span>Bantu Pilihkan Mobil</span>
                        </a>
                    </div>

                    <!-- Micro Value Ribbons -->
                    <div class="d-flex flex-wrap align-items-center gap-2 pt-2">
                        <div class="d-inline-flex align-items-center gap-1.5 px-3 py-1.5 rounded-pill" style="background: rgba(0, 0, 0, 0.35); backdrop-filter: blur(6px); border: 1px solid rgba(255, 255, 255, 0.1); font-size: 12.5px;">
                            <span class="material-symbols-outlined" style="font-size: 16px; color: var(--primary-fixed);">key</span>
                            <span>100% Lepas Kunci</span>
                        </div>
                        <div class="d-inline-flex align-items-center gap-1.5 px-3 py-1.5 rounded-pill" style="background: rgba(0, 0, 0, 0.35); backdrop-filter: blur(6px); border: 1px solid rgba(255, 255, 255, 0.1); font-size: 12.5px;">
                            <span class="material-symbols-outlined" style="font-size: 16px; color: var(--primary-fixed);">verified</span>
                            <span>Transparan &amp; Jelas</span>
                        </div>
                        <div class="d-inline-flex align-items-center gap-1.5 px-3 py-1.5 rounded-pill" style="background: rgba(0, 0, 0, 0.35); backdrop-filter: blur(6px); border: 1px solid rgba(255, 255, 255, 0.1); font-size: 12.5px;">
                            <span class="material-symbols-outlined" style="font-size: 16px; color: var(--primary-fixed);">storefront</span>
                            <span>Kantor Strategis Depok</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- QUICK SEARCH WIDGET (Overlapping Hero bottom edge) -->
    <div class="container position-relative z-3" style="margin-top: -3.5rem; margin-bottom: 2rem;">
        <div class="card border rounded-3 p-3 p-md-4 shadow-sm bg-white" style="border-color: var(--border-subtle) !important; box-shadow: 0 10px 30px rgba(0,0,0,0.05) !important;">
            <form action="{{ route('customer.vehicles.index') }}" method="GET" class="row g-3 align-items-end">
                <div class="col-12 col-md-4">
                    <label class="form-label text-muted small fw-semibold mb-1" style="font-size: 12px; letter-spacing: 0.04em;">CARI ARMADA / MODEL</label>
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0" style="border-color: var(--border-subtle);"><span class="material-symbols-outlined text-muted" style="font-size: 18px;">search</span></span>
                        <input type="text" name="search" class="form-control border-start-0" style="border-color: var(--border-subtle); font-size: 14px; height: 46px;" placeholder="Contoh: Avanza, Innova Zenix, HR-V..."/>
                    </div>
                </div>
                <div class="col-12 col-sm-6 col-md-3">
                    <label class="form-label text-muted small fw-semibold mb-1" style="font-size: 12px; letter-spacing: 0.04em;">TIPE KENDARAAN</label>
                    <select name="category" class="form-select" style="border-color: var(--border-subtle); font-size: 14px; height: 46px;">
                        <option value="">Semua Kategori</option>
                        <option value="mpv">MPV Keluarga</option>
                        <option value="suv">SUV Tangguh</option>
                        <option value="city_car">City Car</option>
                        <option value="sedan">Sedan</option>
                    </select>
                </div>
                <div class="col-12 col-sm-6 col-md-3">
                    <label class="form-label text-muted small fw-semibold mb-1" style="font-size: 12px; letter-spacing: 0.04em;">TRANSMISI</label>
                    <select name="transmission" class="form-select" style="border-color: var(--border-subtle); font-size: 14px; height: 46px;">
                        <option value="">Semua Transmisi</option>
                        <option value="automatic">Automatic (Matic)</option>
                        <option value="manual">Manual</option>
                    </select>
                </div>
                <div class="col-12 col-md-2">
                    <button type="submit" class="btn text-white fw-semibold rounded-2 w-100 d-inline-flex align-items-center justify-content-center gap-1.5 shadow-sm" style="background: var(--primary-container); height: 46px; font-size: 14.5px;">
                        <span class="material-symbols-outlined" style="font-size: 18px;">search</span>
                        <span>Cari Mobil</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- QUICK CATEGORIES PILL SELECTOR -->
    <section class="py-4" style="background: var(--surface);">
        <div class="container">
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

    <!-- ARMADA UNGGULAN (FLEET SHOWCASE) -->
    <section id="menu" class="py-5" style="background: var(--surface-container-low);">
        <div class="container">
            <div class="d-flex flex-column flex-md-row align-items-md-end justify-content-between gap-3 mb-4">
                <div>
                    <span class="text-uppercase fw-semibold" style="font-size: 12px; letter-spacing: 0.08em; color: var(--primary-container);">ARMADA UNGGULAN</span>
                    <h2 class="mb-1" style="font-family: var(--font-heading); font-size: 28px; font-weight: 700; color: var(--on-surface);">Pilihan Mobil untuk Perjalananmu</h2>
                    <p class="text-muted mb-0" style="font-size: 14.5px;">Temukan unit yang pas dengan jadwal sewa dan kapasitas perjalananmu.</p>
                </div>
                <div class="d-flex align-items-center gap-1 p-1 bg-white rounded-pill border" style="border-color: var(--border-subtle) !important;">
                    <a href="{{ route('customer.vehicles.index') }}" class="btn btn-sm text-white fw-semibold rounded-pill px-3" style="background: var(--primary-container); font-size: 12.5px;">Semua Unit</a>
                    <a href="{{ route('customer.vehicles.index', ['category' => 'mpv']) }}" class="btn btn-sm btn-light fw-medium rounded-pill px-3" style="font-size: 12.5px;">Family MPV</a>
                    <a href="{{ route('customer.vehicles.index', ['category' => 'suv']) }}" class="btn btn-sm btn-light fw-medium rounded-pill px-3" style="font-size: 12.5px;">SUV</a>
                </div>
            </div>

            <div class="row g-4">
                @forelse($featuredVehicles as $vehicle)
                    <div class="col-12 col-md-6 col-lg-4">
                        <div class="card border rounded-3 bg-white p-3 h-100 shadow-sm d-flex flex-column justify-content-between" style="border-color: var(--border-subtle) !important;">
                            <div>
                                <!-- Top info row -->
                                <div class="d-flex align-items-center justify-content-between mb-2">
                                    <span class="badge rounded-2 fw-semibold px-2 py-1" style="background: var(--primary-soft); color: var(--primary); font-size: 11px;">
                                        {{ $vehicle->category->label() }}
                                    </span>
                                    <span class="text-muted small" style="font-size: 12px;">Th. {{ $vehicle->year ?? 'Terbaru' }}</span>
                                </div>

                                <!-- Car Image Preview -->
                                <div class="rounded-2 overflow-hidden position-relative mb-3 bg-light" style="height: 180px;">
                                    @if($vehicle->primaryImage)
                                        <img src="{{ asset('storage/' . $vehicle->primaryImage->image_path) }}" class="w-100 h-100" style="object-fit: cover;" alt="{{ $vehicle->brand }} {{ $vehicle->model }}"/>
                                    @else
                                        <img src="{{ asset('landing/img/hero-car.jpg') }}" class="w-100 h-100" style="object-fit: cover;" alt="{{ $vehicle->brand }} {{ $vehicle->model }}"/>
                                    @endif
                                </div>

                                <!-- Vehicle Title & Specs -->
                                <h3 class="fw-bold mb-2" style="font-family: var(--font-heading); font-size: 18px; color: var(--on-surface);">
                                    {{ $vehicle->brand }} {{ $vehicle->model }}
                                </h3>

                                <div class="d-flex flex-wrap gap-1 mb-3">
                                    <span class="badge bg-light text-muted border fw-normal" style="font-size: 11px;">{{ $vehicle->seats }} Kursi</span>
                                    <span class="badge bg-light text-muted border fw-normal" style="font-size: 11px;">{{ $vehicle->transmission->label() }}</span>
                                    <span class="badge bg-light text-muted border fw-normal" style="font-size: 11px;">{{ $vehicle->fuel_type->label() }}</span>
                                    @if($vehicle->has_ac)
                                        <span class="badge bg-light text-muted border fw-normal" style="font-size: 11px;">AC Dingin</span>
                                    @endif
                                </div>
                            </div>

                            <!-- Card Footer: Price & CTA -->
                            <div class="pt-3 border-top mt-auto d-flex align-items-center justify-content-between" style="border-color: var(--border-subtle) !important;">
                                <div>
                                    <div class="fw-bold" style="font-family: var(--font-heading); font-size: 19px; color: var(--on-surface);">
                                        Rp {{ number_format((float) $vehicle->daily_rate, 0, ',', '.') }}
                                        <span class="text-muted fw-normal" style="font-size: 12px;">/hari</span>
                                    </div>
                                </div>
                                <a href="{{ route('customer.vehicles.show', $vehicle) }}" class="btn text-white fw-semibold rounded-2 px-3 py-1.5 d-inline-flex align-items-center gap-1 shadow-sm" style="background: var(--primary-container); font-size: 13px;">
                                    <span>Detail</span>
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

            <div class="text-center mt-4 pt-2">
                <a href="{{ route('customer.vehicles.index') }}" class="btn btn-outline-dark fw-semibold rounded-2 px-4 py-2" style="font-size: 14px;">
                    Lihat Semua Katalog Armada &rarr;
                </a>
            </div>
        </div>
    </section>

    <!-- WHY CHOOSE TRIPMATE (4 Pillars Grid) -->
    <section id="about" class="py-5" style="background: var(--surface);">
        <div class="container py-4">
            <div class="text-center max-w-2xl mx-auto mb-5">
                <span class="text-uppercase fw-semibold" style="font-size: 12px; letter-spacing: 0.08em; color: var(--primary-container);">KUALITAS TERJAMIN</span>
                <h2 class="mb-2" style="font-family: var(--font-heading); font-size: 30px; font-weight: 700; color: var(--on-surface);">Mengapa Memilih TripMate?</h2>
                <p class="text-muted mx-auto" style="max-width: 600px; font-size: 15px;">Standar operasional ketat untuk kenyamanan dan keamanan berkendara tanpa rasa was-was di setiap kilometer perjalananmu.</p>
            </div>

            <div class="row g-4">
                <div class="col-12 col-sm-6 col-lg-3">
                    <div class="card border rounded-3 p-4 h-100 bg-white shadow-none" style="border-color: var(--border-subtle) !important;">
                        <div class="rounded-2 d-inline-flex align-items-center justify-content-center mb-3" style="width: 44px; height: 44px; background: var(--surface-container-low); color: var(--primary-container);">
                            <span class="material-symbols-outlined" style="font-size: 24px;">garage</span>
                        </div>
                        <h4 class="fw-bold mb-2" style="font-family: var(--font-heading); font-size: 17px; color: var(--on-surface);">Pilihan Mobil Beragam</h4>
                        <p class="text-muted mb-0" style="font-size: 13.5px; line-height: 1.6;">Armada terawat mulai dari city car hingga MPV keluarga dengan riwayat servis resmi berkala.</p>
                    </div>
                </div>
                <div class="col-12 col-sm-6 col-lg-3">
                    <div class="card border rounded-3 p-4 h-100 bg-white shadow-none" style="border-color: var(--border-subtle) !important;">
                        <div class="rounded-2 d-inline-flex align-items-center justify-content-center mb-3" style="width: 44px; height: 44px; background: var(--surface-container-low); color: var(--primary-container);">
                            <span class="material-symbols-outlined" style="font-size: 24px;">badge</span>
                        </div>
                        <h4 class="fw-bold mb-2" style="font-family: var(--font-heading); font-size: 17px; color: var(--on-surface);">Proses Booking Cepat</h4>
                        <p class="text-muted mb-0" style="font-size: 13.5px; line-height: 1.6;">Reservasi online tanpa repot, verifikasi digital KTP &amp; SIM A cepat tanpa antrean panjang.</p>
                    </div>
                </div>
                <div class="col-12 col-sm-6 col-lg-3">
                    <div class="card border rounded-3 p-4 h-100 bg-white shadow-none" style="border-color: var(--border-subtle) !important;">
                        <div class="rounded-2 d-inline-flex align-items-center justify-content-center mb-3" style="width: 44px; height: 44px; background: var(--surface-container-low); color: var(--primary-container);">
                            <span class="material-symbols-outlined" style="font-size: 24px;">receipt_long</span>
                        </div>
                        <h4 class="fw-bold mb-2" style="font-family: var(--font-heading); font-size: 17px; color: var(--on-surface);">Biaya Transparan</h4>
                        <p class="text-muted mb-0" style="font-size: 13.5px; line-height: 1.6;">Pemisahan jelas antara tarif sewa dan deposit jaminan, tercantum transparan di awal.</p>
                    </div>
                </div>
                <div class="col-12 col-sm-6 col-lg-3">
                    <div class="card border rounded-3 p-4 h-100 bg-white shadow-none" style="border-color: var(--border-subtle) !important;">
                        <div class="rounded-2 d-inline-flex align-items-center justify-content-center mb-3" style="width: 44px; height: 44px; background: var(--surface-container-low); color: var(--primary-container);">
                            <span class="material-symbols-outlined" style="font-size: 24px;">car_rental</span>
                        </div>
                        <h4 class="fw-bold mb-2" style="font-family: var(--font-heading); font-size: 17px; color: var(--on-surface);">Serah Terima Nyaman</h4>
                        <p class="text-muted mb-0" style="font-size: 13.5px; line-height: 1.6;">Ambil unit tepat waktu di kantor resmi TripMate yang berlokasi strategis dan aman.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- HOW IT WORKS (4 Progressive Steps) -->
    <section class="py-5" style="background: var(--surface-container-low);">
        <div class="container py-3">
            <div class="text-center mb-5">
                <span class="text-uppercase fw-semibold" style="font-size: 12px; letter-spacing: 0.08em; color: var(--primary-container);">ALUR LAYANAN</span>
                <h2 class="mb-2" style="font-family: var(--font-heading); font-size: 30px; font-weight: 700; color: var(--on-surface);">Rental Mobil Jadi Lebih Mudah</h2>
                <p class="text-muted mx-auto" style="max-width: 540px; font-size: 15px;">4 langkah praktis menyewa mobil lepas kunci di TripMate untuk mobilitas yang nyaman dan mandiri.</p>
            </div>

            <div class="row g-4">
                <div class="col-12 col-sm-6 col-lg-3">
                    <div class="card border rounded-3 p-3.5 h-100 bg-white shadow-sm" style="border-color: var(--border-subtle) !important;">
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold text-white" style="width: 40px; height: 40px; background: var(--primary-container); font-size: 15px;">01</div>
                            <span class="material-symbols-outlined text-muted" style="font-size: 22px;">search_check</span>
                        </div>
                        <h4 class="fw-bold mb-1.5" style="font-family: var(--font-heading); font-size: 16.5px; color: var(--on-surface);">Pilih Mobil</h4>
                        <p class="text-muted mb-0" style="font-size: 13px; line-height: 1.55;">Cari unit yang cocok dengan rute dan kapasitas penumpang anggota keluargamu.</p>
                    </div>
                </div>
                <div class="col-12 col-sm-6 col-lg-3">
                    <div class="card border rounded-3 p-3.5 h-100 bg-white shadow-sm" style="border-color: var(--border-subtle) !important;">
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold text-white" style="width: 40px; height: 40px; background: var(--primary-container); font-size: 15px;">02</div>
                            <span class="material-symbols-outlined text-muted" style="font-size: 22px;">description</span>
                        </div>
                        <h4 class="fw-bold mb-1.5" style="font-family: var(--font-heading); font-size: 16.5px; color: var(--on-surface);">Ajukan Pemesanan</h4>
                        <p class="text-muted mb-0" style="font-size: 13px; line-height: 1.55;">Tentukan tanggal sewa dan unggah dokumen identitas KTP &amp; SIM A secara aman.</p>
                    </div>
                </div>
                <div class="col-12 col-sm-6 col-lg-3">
                    <div class="card border rounded-3 p-3.5 h-100 bg-white shadow-sm" style="border-color: var(--border-subtle) !important;">
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold text-white" style="width: 40px; height: 40px; background: var(--primary-container); font-size: 15px;">03</div>
                            <span class="material-symbols-outlined text-muted" style="font-size: 22px;">verified_user</span>
                        </div>
                        <h4 class="fw-bold mb-1.5" style="font-family: var(--font-heading); font-size: 16.5px; color: var(--on-surface);">Verifikasi Admin</h4>
                        <p class="text-muted mb-0" style="font-size: 13px; line-height: 1.55;">Tim admin memverifikasi ketersediaan unit dan menyetujui jadwal sewamu.</p>
                    </div>
                </div>
                <div class="col-12 col-sm-6 col-lg-3">
                    <div class="card border rounded-3 p-3.5 h-100 bg-white shadow-sm" style="border-color: var(--border-subtle) !important;">
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold text-white" style="width: 40px; height: 40px; background: var(--primary-container); font-size: 15px;">04</div>
                            <span class="material-symbols-outlined text-muted" style="font-size: 22px;">key</span>
                        </div>
                        <h4 class="fw-bold mb-1.5" style="font-family: var(--font-heading); font-size: 16.5px; color: var(--on-surface);">Ambil Kunci</h4>
                        <p class="text-muted mb-0" style="font-size: 13px; line-height: 1.55;">Setelah pembayaran beres, ambil unit langsung di kantor dan nikmati perjalanan.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- DESTINASI WISATA PILIHAN -->
    <section id="destinasi" class="py-5" style="background: var(--surface);">
        <div class="container py-3">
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
        <div class="container">
            <div class="rounded-4 p-4 p-md-5 text-white position-relative overflow-hidden shadow-lg" style="background-color: var(--inverse-surface);">
                <div class="position-absolute end-0 bottom-0 pointer-events-none" style="width: 320px; height: 320px; background: radial-gradient(circle, rgba(24, 122, 91, 0.35) 0%, transparent 70%);"></div>
                <div class="position-relative z-2 row align-items-center g-4">
                    <div class="col-lg-8">
                        <span class="text-uppercase fw-semibold" style="font-size: 12px; letter-spacing: 0.1em; color: var(--primary-fixed);">PERJALANAN MENANTI</span>
                        <h2 class="text-white mt-1 mb-2" style="font-family: var(--font-heading); font-size: clamp(1.8rem, 3.2vw, 2.5rem); font-weight: 800; line-height: 1.2;">
                            Siap Memulai Perjalananmu?
                        </h2>
                        <p class="text-white-50 mb-0" style="font-size: 15px; line-height: 1.6; max-width: 580px;">
                            Temukan armada yang sesuai dan rencanakan agenda perjalananmu bersama TripMate hari ini dengan proses lepas kunci yang praktis dan terpercaya.
                        </p>
                    </div>
                    <div class="col-lg-4 text-lg-end">
                        <div class="d-flex flex-wrap gap-2 justify-content-lg-end">
                            <a href="{{ route('customer.vehicles.index') }}" class="btn text-white fw-semibold rounded-2 px-4 py-2.5 shadow-sm d-inline-flex align-items-center gap-1.5" style="background: var(--primary-container); font-size: 14.5px;">
                                <span class="material-symbols-outlined" style="font-size: 18px;">directions_car</span>
                                <span>Jelajahi Mobil</span>
                            </a>
                            <a href="{{ route('customer.vacation-plans.create') }}" class="btn btn-outline-light fw-semibold rounded-2 px-3 py-2.5" style="font-size: 14px;">
                                Rekomendasi Cerdas
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- TESTIMONIALS SLIDER -->
    <section id="testimonials" class="py-5" style="background: var(--surface-container-low);">
        <div class="container py-3">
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
                            <div class="d-flex align-items-center gap-2.5 pt-2 border-top" style="border-color: var(--border-subtle) !important;">
                                <div class="rounded-circle d-flex align-items-center justify-content-center text-white fw-bold" style="width: 36px; height: 36px; background: var(--primary-container); font-size: 13px;">M</div>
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
                            <div class="d-flex align-items-center gap-2.5 pt-2 border-top" style="border-color: var(--border-subtle) !important;">
                                <div class="rounded-circle d-flex align-items-center justify-content-center text-white fw-bold" style="width: 36px; height: 36px; background: var(--primary-container); font-size: 13px;">B</div>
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
                            <div class="d-flex align-items-center gap-2.5 pt-2 border-top" style="border-color: var(--border-subtle) !important;">
                                <div class="rounded-circle d-flex align-items-center justify-content-center text-white fw-bold" style="width: 36px; height: 36px; background: var(--primary-container); font-size: 13px;">N</div>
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
