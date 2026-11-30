@extends('layouts.customer')

@section('title', 'Beranda Pelanggan — TripMate')

@section('content')
<div class="d-flex flex-column gap-4">

    <!-- 1. WELCOME HERO SECTION (Stitch Style) -->
    <section class="position-relative w-100 rounded-4 overflow-hidden text-white shadow-sm p-4 p-md-5" style="background-color: var(--inverse-surface); min-height: 420px; display: flex; flex-direction: column; justify-content: space-between;">
        <!-- Background Automotive Image with Multilayer Scrim -->
        <div class="position-absolute top-0 start-0 w-100 h-100" style="
            background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuCethKZskPG26BsQeGXYu7e2fRLKuGGgZ_gI8Kd6r3pXV3cAjRMuo1V1LkTfqHsAnV4YPULlLn-9jYZhQoX1fdu6JGBi4foNp0gHV727S68Q4VMNd1s0NMruIMvLyI_eFclCxhLHLXOgakTclS8_3MJZ1f9QMTfEeq-WMIJWt-ZbfvgslCkL5hCcCOYJnnNKFkplUoCyycYDQeyCIz4t-W1ziK4fjImzk-hEtc3GVU');
            background-size: cover;
            background-position: center right;
            opacity: 0.75;
        "></div>
        <div class="position-absolute top-0 start-0 w-100 h-100" style="background: linear-gradient(90deg, rgba(22, 28, 34, 0.95) 0%, rgba(22, 28, 34, 0.8) 55%, rgba(22, 28, 34, 0.4) 100%);"></div>

        <!-- Top Row: Verified Badges / Chips -->
        <div class="position-relative z-2 d-flex flex-wrap align-items-center justify-content-between gap-2 mb-4">
            <div class="d-inline-flex align-items-center gap-2 px-3 py-1.5 rounded-pill" style="background: rgba(255, 255, 255, 0.12); backdrop-filter: blur(8px); font-size: 12.5px;">
                <span class="rounded-circle" style="width: 7px; height: 7px; background: var(--primary-fixed);"></span>
                <span style="letter-spacing: 0.05em; font-weight: 600; text-transform: uppercase;">Akun Terverifikasi &bull; Lepas Kunci</span>
            </div>
            <div class="d-flex align-items-center gap-2">
                <div class="d-inline-flex align-items-center gap-1.5 px-3 py-1 rounded-pill" style="background: rgba(255, 255, 255, 0.12); backdrop-filter: blur(8px); font-size: 12px;">
                    <span class="material-symbols-outlined" style="font-size: 16px; color: var(--primary-fixed);">verified_user</span>
                    <span>KTP &amp; SIM A Siap</span>
                </div>
                <div class="d-inline-flex align-items-center gap-1.5 px-3 py-1 rounded-pill" style="background: rgba(255, 255, 255, 0.12); backdrop-filter: blur(8px); font-size: 12px;">
                    <span class="material-symbols-outlined" style="font-size: 16px; color: var(--primary-fixed);">receipt_long</span>
                    <span>{{ $stats['total_bookings'] }} Riwayat Booking</span>
                </div>
            </div>
        </div>

        <!-- Middle Content Block -->
        <div class="position-relative z-2 my-auto py-2" style="max-width: 600px;">
            <p class="mb-1 text-uppercase fw-semibold" style="font-size: 12px; letter-spacing: 0.08em; color: var(--primary-fixed);">Selamat Datang di TripMate Executive</p>
            <h1 class="mb-2 text-white" style="font-family: var(--font-heading); font-size: clamp(1.85rem, 3.2vw, 2.75rem); font-weight: 800; letter-spacing: -0.02em;">
                Halo, {{ $user->name }}!
            </h1>
            <p class="text-white-50 mb-4" style="font-size: 15px; line-height: 1.6;">
                Siap untuk perjalanan berikutnya? Temukan armada dengan standar inspeksi mekanis resmi dan proses serah terima mandiri tanpa hambatan.
            </p>

            <!-- Action CTAs -->
            <div class="d-flex flex-wrap align-items-center gap-2">
                <a href="{{ route('customer.vehicles.index') }}" class="btn text-white fw-semibold rounded-2 px-4 py-2.5 d-inline-flex align-items-center gap-2 shadow-sm" style="background: var(--primary-container); font-size: 14.5px;">
                    <span class="material-symbols-outlined" style="font-size: 18px;">directions_car</span>
                    <span>Jelajahi Mobil</span>
                </a>
                <a href="{{ route('customer.vacation-plans.create') }}" class="btn text-white fw-semibold rounded-2 px-3.5 py-2.5 d-inline-flex align-items-center gap-2" style="background: rgba(255, 255, 255, 0.12); backdrop-filter: blur(8px); border: 1px solid rgba(255, 255, 255, 0.2); font-size: 14px;">
                    <span class="material-symbols-outlined" style="font-size: 18px; color: var(--primary-fixed);">auto_awesome</span>
                    <span>Bantu Pilihkan Mobil</span>
                </a>
            </div>
        </div>

        <!-- Bottom Informational Strip -->
        <div class="position-relative z-2 pt-3 border-top d-flex flex-wrap align-items-center justify-content-between text-white-50" style="border-color: rgba(255,255,255,0.1) !important; font-size: 12px;">
            <span class="d-flex align-items-center gap-1.5">
                <span class="material-symbols-outlined text-sm" style="font-size: 16px; color: var(--primary-fixed);">check_circle</span>
                Armada Bersih &amp; Siap Pakai
            </span>
            <span class="d-none d-sm-flex align-items-center gap-1.5">
                <span class="material-symbols-outlined text-sm" style="font-size: 16px; color: var(--primary-fixed);">security</span>
                Asuransi Komprehensif
            </span>
            <span class="d-flex align-items-center gap-1.5">
                <span class="material-symbols-outlined text-sm" style="font-size: 16px; color: var(--primary-fixed);">store</span>
                Depo Serah Terima Resmi Depok
            </span>
        </div>
    </section>

    <!-- 2. QUICK STATS SUMMARY -->
    <div class="row g-3">
        <div class="col-6 col-lg-3">
            <div class="card border rounded-3 p-3 bg-white shadow-none h-100" style="border-color: var(--border-subtle) !important;">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-2 d-flex align-items-center justify-content-center flex-shrink-0" style="width: 44px; height: 44px; background: var(--surface-container-low); color: var(--primary-container);">
                        <span class="material-symbols-outlined" style="font-size: 22px;">event_available</span>
                    </div>
                    <div>
                        <span class="text-muted d-block text-uppercase fw-semibold" style="font-size: 11px; letter-spacing: 0.05em;">Pesanan Aktif</span>
                        <span class="fw-bold text-dark" style="font-family: var(--font-heading); font-size: 1.5rem;">{{ $stats['active_bookings'] }}</span>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card border rounded-3 p-3 bg-white shadow-none h-100" style="border-color: var(--border-subtle) !important;">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-2 d-flex align-items-center justify-content-center flex-shrink-0" style="width: 44px; height: 44px; background: #fef3c7; color: #b45309;">
                        <span class="material-symbols-outlined" style="font-size: 22px;">pending_actions</span>
                    </div>
                    <div>
                        <span class="text-muted d-block text-uppercase fw-semibold" style="font-size: 11px; letter-spacing: 0.05em;">Menunggu Bayar</span>
                        <span class="fw-bold" style="font-family: var(--font-heading); font-size: 1.5rem; color: {{ $stats['pending_bookings'] > 0 ? '#b45309' : 'var(--on-surface)' }};">
                            {{ $stats['pending_bookings'] }}
                        </span>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card border rounded-3 p-3 bg-white shadow-none h-100" style="border-color: var(--border-subtle) !important;">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-2 d-flex align-items-center justify-content-center flex-shrink-0" style="width: 44px; height: 44px; background: var(--surface-container-low); color: var(--primary-container);">
                        <span class="material-symbols-outlined" style="font-size: 22px;">route</span>
                    </div>
                    <div>
                        <span class="text-muted d-block text-uppercase fw-semibold" style="font-size: 11px; letter-spacing: 0.05em;">Rencana Liburan</span>
                        <span class="fw-bold text-dark" style="font-family: var(--font-heading); font-size: 1.5rem;">{{ $stats['vacation_plans'] }}</span>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card border rounded-3 p-3 bg-white shadow-none h-100" style="border-color: var(--border-subtle) !important;">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-2 d-flex align-items-center justify-content-center flex-shrink-0" style="width: 44px; height: 44px; background: var(--surface-container-low); color: var(--primary-container);">
                        <span class="material-symbols-outlined" style="font-size: 22px;">receipt_long</span>
                    </div>
                    <div>
                        <span class="text-muted d-block text-uppercase fw-semibold" style="font-size: 11px; letter-spacing: 0.05em;">Total Transaksi</span>
                        <span class="fw-bold text-dark" style="font-family: var(--font-heading); font-size: 1.5rem;">{{ $stats['total_bookings'] }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- 3. ACTIVE / URGENT BOOKING WIDGET (Stitch Showcase Card) -->
    @if($urgentBooking)
        <section class="card border rounded-3 p-4 bg-white shadow-sm" style="border-color: var(--border-subtle) !important;">
            <!-- Header Ribbon -->
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 pb-3 mb-3 border-bottom" style="border-color: var(--border-subtle) !important;">
                <div class="d-flex align-items-center gap-2">
                    <span class="fw-bold text-dark" style="font-size: 15px;">Order ID: #{{ $urgentBooking->booking_code }}</span>
                    @php
                        $statusBadgeClass = match($urgentBooking->status->value) {
                            'pending'   => 'background:#fef3c7; color:#92400e;',
                            'confirmed' => 'background:#e6f5f0; color:#006045;',
                            'ongoing'   => 'background:#e0f2fe; color:#0369a1;',
                            'completed' => 'background:#f0fdf4; color:#15803d;',
                            'cancelled' => 'background:#fee2e2; color:#991b1b;',
                            default     => 'background:#f1f5f9; color:#475569;'
                        };
                    @endphp
                    <span class="badge rounded-pill px-3 py-1 font-semibold" style="{{ $statusBadgeClass }} font-size: 12px;">
                        @if($urgentBooking->status->value === 'pending')
                            <span class="spinner-grow spinner-grow-sm me-1" style="width: 8px; height: 8px;"></span>
                        @endif
                        {{ $urgentBooking->status->label() }}
                    </span>
                </div>
                <div class="text-muted small">
                    <span class="material-symbols-outlined me-1 text-muted" style="font-size: 16px; vertical-align: -3px;">schedule</span>
                    Dipesan {{ $urgentBooking->created_at->diffForHumans() }}
                </div>
            </div>

            <!-- Vehicle & Schedule Grid -->
            <div class="row g-4 align-items-center">
                <div class="col-12 col-md-5 d-flex gap-3 align-items-center">
                    <div class="rounded-2 overflow-hidden bg-light flex-shrink-0" style="width: 110px; height: 80px;">
                        @if($urgentBooking->vehicle->primaryImage)
                            <img src="{{ asset('storage/' . $urgentBooking->vehicle->primaryImage->image_path) }}" class="w-100 h-100 object-fit-cover" alt="{{ $urgentBooking->vehicle->brand }} {{ $urgentBooking->vehicle->model }}">
                        @else
                            <img src="{{ asset('landing/img/hero-car.jpg') }}" class="w-100 h-100 object-fit-cover" alt="{{ $urgentBooking->vehicle->brand }} {{ $urgentBooking->vehicle->model }}">
                        @endif
                    </div>
                    <div>
                        <span class="badge bg-light text-muted border mb-1" style="font-size: 11px;">{{ $urgentBooking->vehicle->category->label() }}</span>
                        <h4 class="fw-bold mb-1" style="font-family: var(--font-heading); font-size: 17px; color: var(--on-surface);">
                            {{ $urgentBooking->vehicle->brand }} {{ $urgentBooking->vehicle->model }}
                        </h4>
                        <div class="text-muted small">
                            {{ $urgentBooking->vehicle->seats }} Kursi &bull; {{ $urgentBooking->vehicle->transmission->label() }} &bull; {{ $urgentBooking->vehicle->fuel_type->label() }}
                        </div>
                    </div>
                </div>

                <div class="col-12 col-md-4">
                    <div class="p-3 rounded-2 bg-light border" style="border-color: var(--border-subtle) !important;">
                        <div class="d-flex align-items-start gap-2 mb-2">
                            <span class="material-symbols-outlined text-success" style="font-size: 18px; color: var(--primary-container) !important;">calendar_today</span>
                            <div>
                                <div class="text-muted small" style="font-size: 11px;">Jadwal Pengambilan &amp; Pengembalian</div>
                                <div class="fw-bold text-dark" style="font-size: 13.5px;">
                                    {{ $urgentBooking->pickup_datetime->format('d M (H:i)') }} &ndash; {{ $urgentBooking->return_datetime->format('d M Y (H:i)') }}
                                </div>
                            </div>
                        </div>
                        <div class="d-flex align-items-start gap-2">
                            <span class="material-symbols-outlined text-success" style="font-size: 18px; color: var(--primary-container) !important;">storefront</span>
                            <div>
                                <div class="text-muted small" style="font-size: 11px;">Titik Serah Terima</div>
                                <div class="fw-semibold text-dark" style="font-size: 12.5px;">Kantor Utama TripMate Depok</div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-md-3 text-md-end">
                    <div class="mb-3">
                        <span class="text-muted small d-block" style="font-size: 11.5px;">Total Biaya Rental</span>
                        <span class="fw-bold" style="font-family: var(--font-heading); font-size: 20px; color: var(--primary-container);">
                            Rp {{ number_format((float) $urgentBooking->total_amount, 0, ',', '.') }}
                        </span>
                    </div>
                    <div class="d-flex flex-wrap gap-2 justify-content-md-end">
                        <a href="{{ route('customer.bookings.show', $urgentBooking) }}" class="btn btn-sm btn-outline-secondary rounded-2 px-3 fw-semibold" style="font-size: 12.5px;">
                            Detail Booking
                        </a>
                        @if($urgentBooking->status->value === 'pending')
                            <a href="{{ route('customer.bookings.payment', $urgentBooking) }}" class="btn btn-sm text-white fw-semibold rounded-2 px-3" style="background: var(--primary-container); font-size: 12.5px;">
                                Bayar Sekarang
                            </a>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Mini 4-Step Tracker Ribbon -->
            <div class="mt-4 pt-3 border-top" style="border-color: var(--border-subtle) !important;">
                <div class="row g-2 text-center" style="font-size: 12px;">
                    <div class="col-3">
                        <div class="d-flex align-items-center justify-content-center gap-1.5 fw-semibold text-dark">
                            <span class="rounded-circle d-inline-flex align-items-center justify-content-center text-white" style="width: 20px; height: 20px; background: var(--primary-container); font-size: 11px;">1</span>
                            <span>Pengajuan</span>
                        </div>
                    </div>
                    <div class="col-3">
                        <div class="d-flex align-items-center justify-content-center gap-1.5 fw-semibold {{ in_array($urgentBooking->status->value, ['confirmed', 'ongoing', 'completed']) ? 'text-dark' : 'text-muted' }}">
                            <span class="rounded-circle d-inline-flex align-items-center justify-content-center {{ in_array($urgentBooking->status->value, ['confirmed', 'ongoing', 'completed']) ? 'text-white' : 'bg-light text-muted border' }}" style="width: 20px; height: 20px; {{ in_array($urgentBooking->status->value, ['confirmed', 'ongoing', 'completed']) ? 'background: var(--primary-container);' : '' }} font-size: 11px;">2</span>
                            <span>Verifikasi</span>
                        </div>
                    </div>
                    <div class="col-3">
                        <div class="d-flex align-items-center justify-content-center gap-1.5 fw-semibold {{ in_array($urgentBooking->status->value, ['ongoing', 'completed']) ? 'text-dark' : 'text-muted' }}">
                            <span class="rounded-circle d-inline-flex align-items-center justify-content-center {{ in_array($urgentBooking->status->value, ['ongoing', 'completed']) ? 'text-white' : 'bg-light text-muted border' }}" style="width: 20px; height: 20px; {{ in_array($urgentBooking->status->value, ['ongoing', 'completed']) ? 'background: var(--primary-container);' : '' }} font-size: 11px;">3</span>
                            <span>Pembayaran</span>
                        </div>
                    </div>
                    <div class="col-3">
                        <div class="d-flex align-items-center justify-content-center gap-1.5 fw-semibold {{ $urgentBooking->status->value === 'completed' ? 'text-dark' : 'text-muted' }}">
                            <span class="rounded-circle d-inline-flex align-items-center justify-content-center {{ $urgentBooking->status->value === 'completed' ? 'text-white' : 'bg-light text-muted border' }}" style="width: 20px; height: 20px; {{ $urgentBooking->status->value === 'completed' ? 'background: var(--primary-container);' : '' }} font-size: 11px;">4</span>
                            <span>Selesai</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    @endif

    <!-- 4. TWO-COLUMN MAIN CONTENT (Bookings & Recommendations) -->
    <div class="row g-4">
        <!-- Kolom Kiri: Riwayat Pesanan & Rencana Liburan -->
        <div class="col-12 col-lg-8">
            <!-- Pesanan Terbaru -->
            <div class="card border rounded-3 p-4 bg-white shadow-none mb-4" style="border-color: var(--border-subtle) !important;">
                <div class="d-flex align-items-center justify-content-between pb-3 mb-3 border-bottom" style="border-color: var(--border-subtle) !important;">
                    <div>
                        <h4 class="fw-bold mb-0" style="font-family: var(--font-heading); font-size: 18px; color: var(--on-surface);">Pesanan Terkini</h4>
                        <span class="text-muted small" style="font-size: 12.5px;">Daftar transaksi rental kendaraan Anda</span>
                    </div>
                    <a href="{{ route('customer.bookings.index') }}" class="text-decoration-none fw-semibold small" style="color: var(--primary-container);">Lihat Semua &rarr;</a>
                </div>

                <div class="d-flex flex-column gap-2">
                    @forelse($recentBookings as $b)
                        <div class="p-3 rounded-2 border d-flex flex-column flex-sm-row align-items-start align-items-sm-center justify-content-between gap-3 bg-white" style="border-color: var(--border-subtle) !important;">
                            <div class="d-flex align-items-center gap-3">
                                <div class="rounded-2 overflow-hidden bg-light flex-shrink-0" style="width: 60px; height: 46px;">
                                    @if($b->vehicle->primaryImage)
                                        <img src="{{ asset('storage/' . $b->vehicle->primaryImage->image_path) }}" class="w-100 h-100 object-fit-cover">
                                    @else
                                        <div class="d-flex align-items-center justify-content-center h-100 text-muted"><span class="material-symbols-outlined">directions_car</span></div>
                                    @endif
                                </div>
                                <div>
                                    <div class="d-flex align-items-center gap-2 mb-1">
                                        <span class="fw-bold text-dark" style="font-size: 13.5px;">#{{ $b->booking_code }}</span>
                                        <span class="badge rounded-pill fw-medium" style="background: var(--surface-container-high); color: var(--on-surface); font-size: 11px;">
                                            {{ $b->status->label() }}
                                        </span>
                                    </div>
                                    <div class="text-muted" style="font-size: 12px;">
                                        {{ $b->vehicle->brand }} {{ $b->vehicle->model }} &bull; {{ $b->pickup_datetime->format('d M Y') }}
                                    </div>
                                </div>
                            </div>
                            <div class="d-flex align-items-center justify-content-between justify-content-sm-end gap-3 w-100 w-sm-auto pt-2 pt-sm-0 border-top border-sm-0" style="border-color: var(--border-subtle) !important;">
                                <div class="text-sm-end">
                                    <div class="fw-bold text-dark" style="font-size: 14px;">Rp {{ number_format((float) $b->total_amount, 0, ',', '.') }}</div>
                                </div>
                                <a href="{{ route('customer.bookings.show', $b) }}" class="btn btn-sm btn-light border rounded-2 px-3 fw-semibold" style="font-size: 12px;">Detail</a>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-4">
                            <span class="material-symbols-outlined text-muted mb-2" style="font-size: 36px;">calendar_today</span>
                            <p class="text-muted small mb-2">Belum ada pesanan kendaraan saat ini.</p>
                            <a href="{{ route('customer.vehicles.index') }}" class="btn btn-sm text-white fw-semibold rounded-2 px-3" style="background: var(--primary-container); font-size: 12.5px;">
                                Pesan Mobil Sekarang
                            </a>
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- Rencana Liburan Tersimpan -->
            <div class="card border rounded-3 p-4 bg-white shadow-none" style="border-color: var(--border-subtle) !important;">
                <div class="d-flex align-items-center justify-content-between pb-3 mb-3 border-bottom" style="border-color: var(--border-subtle) !important;">
                    <div>
                        <h4 class="fw-bold mb-0" style="font-family: var(--font-heading); font-size: 18px; color: var(--on-surface);">Rencana Liburan Tersimpan</h4>
                        <span class="text-muted small" style="font-size: 12.5px;">Hasil rekomendasi mobil berbasis medan destinasi</span>
                    </div>
                    <a href="{{ route('customer.vacation-plans.index') }}" class="text-decoration-none fw-semibold small" style="color: var(--primary-container);">Lihat Semua &rarr;</a>
                </div>

                <div class="d-flex flex-column gap-2">
                    @forelse($recentPlans as $plan)
                        <div class="p-3 rounded-2 border d-flex flex-column flex-sm-row align-items-start align-items-sm-center justify-content-between gap-3 bg-white" style="border-color: var(--border-subtle) !important;">
                            <div>
                                <div class="d-flex align-items-center gap-2 mb-1">
                                    <span class="fw-bold text-dark" style="font-size: 14px;">{{ $plan->destination->name ?? 'Destinasi Wisata' }}</span>
                                    <span class="badge rounded-pill fw-medium" style="background: var(--surface-container-high); color: var(--on-surface); font-size: 11px;">
                                        {{ $plan->destination->terrain_type->label() ?? 'Medan' }}
                                    </span>
                                </div>
                                <div class="text-muted small">
                                    {{ $plan->start_date->format('d M') }} &ndash; {{ $plan->end_date->format('d M Y') }} ({{ $plan->rental_days }} hari) &bull; {{ $plan->passenger_count }} Penumpang
                                </div>
                            </div>
                            <a href="{{ route('customer.vacation-plans.recommendations', $plan) }}" class="btn btn-sm btn-outline-success rounded-2 px-3 fw-semibold" style="font-size: 12px; color: var(--primary); border-color: var(--primary);">
                                <span class="material-symbols-outlined me-1" style="font-size: 14px; vertical-align: -2px;">auto_awesome</span>
                                Lihat Rekomendasi ({{ $plan->recommendations->count() }})
                            </a>
                        </div>
                    @empty
                        <div class="text-center py-4">
                            <span class="material-symbols-outlined text-muted mb-2" style="font-size: 36px;">route</span>
                            <p class="text-muted small mb-2">Belum ada rencana liburan yang dibuat.</p>
                            <a href="{{ route('customer.vacation-plans.create') }}" class="btn btn-sm text-white fw-semibold rounded-2 px-3" style="background: var(--primary-container); font-size: 12.5px;">
                                Buat Rencana Cerdas
                            </a>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Kolom Kanan: Rekomendasi Cepat & Panduan Layanan -->
        <div class="col-12 col-lg-4">
            <!-- Shortcut Kartu Profil -->
            <div class="card border rounded-3 p-4 bg-white shadow-none mb-4 text-center" style="border-color: var(--border-subtle) !important;">
                <div class="rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3 text-white fw-bold shadow-sm" style="width: 56px; height: 56px; background: var(--primary-container); font-size: 1.3rem;">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>
                <h5 class="fw-bold mb-0" style="font-family: var(--font-heading); font-size: 16.5px; color: var(--on-surface);">{{ $user->name }}</h5>
                <span class="text-muted small d-block mb-3" style="font-size: 12.5px;">{{ $user->email }}</span>

                <div class="d-flex flex-column gap-2 text-start pt-3 border-top" style="border-color: var(--border-subtle) !important;">
                    <a href="{{ route('customer.vehicles.index') }}" class="btn btn-light border rounded-2 p-2.5 d-flex align-items-center gap-2 fw-medium text-dark" style="font-size: 13px;">
                        <span class="material-symbols-outlined text-muted" style="font-size: 18px;">directions_car</span>
                        <span>Katalog Seluruh Mobil</span>
                    </a>
                    <a href="{{ route('customer.bookings.index') }}" class="btn btn-light border rounded-2 p-2.5 d-flex align-items-center gap-2 fw-medium text-dark" style="font-size: 13px;">
                        <span class="material-symbols-outlined text-muted" style="font-size: 18px;">calendar_today</span>
                        <span>Pesanan &amp; Riwayat</span>
                    </a>
                    <a href="{{ route('customer.vacation-plans.create') }}" class="btn btn-light border rounded-2 p-2.5 d-flex align-items-center gap-2 fw-medium text-dark" style="font-size: 13px;">
                        <span class="material-symbols-outlined text-muted" style="font-size: 18px;">auto_awesome</span>
                        <span>Rekomendasi Cerdas</span>
                    </a>
                </div>
            </div>

            <!-- Panduan Transparansi & Bantuan -->
            <div class="card border rounded-3 p-4 bg-white shadow-none" style="border-color: var(--border-subtle) !important;">
                <div class="d-flex align-items-center gap-2 mb-3">
                    <span class="material-symbols-outlined" style="font-size: 20px; color: var(--primary-container);">support_agent</span>
                    <h5 class="fw-bold mb-0" style="font-family: var(--font-heading); font-size: 15.5px; color: var(--on-surface);">Pusat Bantuan Resmi</h5>
                </div>
                <p class="text-muted small mb-3" style="font-size: 12.5px; line-height: 1.55;">
                    Ada pertanyaan seputar serah terima kunci, bukti transfer, atau deposit jaminan? Hubungi kami langsung:
                </p>
                <div class="d-flex flex-column gap-2 text-muted small" style="font-size: 12.5px;">
                    <a href="https://wa.me/6281234567890" target="_blank" class="text-decoration-none d-flex align-items-center gap-2 fw-semibold text-dark">
                        <i class="fab fa-whatsapp text-success" style="font-size: 16px;"></i>
                        <span>+62 812-3456-7890</span>
                    </a>
                    <div class="d-flex align-items-center gap-2">
                        <i class="fas fa-envelope text-muted"></i>
                        <span>halo@tripmate.id</span>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <i class="fas fa-clock text-muted"></i>
                        <span>Setiap Hari: 07.00 &ndash; 22.00 WIB</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection
