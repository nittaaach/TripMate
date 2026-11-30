@extends('layouts.customer')

@section('title', 'Dashboard Saya – TripMate')

@section('content')
<!-- GREETING & WELCOME BANNER -->
<div class="card border-0 text-white p-4 p-md-5 mb-4 shadow-sm position-relative overflow-hidden"
     style="border-radius:20px;background:linear-gradient(135deg, #0f172a 0%, #1e1b4b 55%, var(--primary) 100%);">
    <div class="d-flex flex-column flex-md-row align-items-start align-items-md-center justify-content-between gap-3 position-relative" style="z-index:2;">
        <div>
            <div class="d-flex align-items-center gap-2 mb-2">
                <span class="badge rounded-pill px-3 py-1" style="background:rgba(255,255,255,.18);font-size:.72rem;font-weight:600;letter-spacing:.05em;">
                    <i class="fas fa-user-circle me-1"></i>AKUN CUSTOMER
                </span>
                <span class="badge rounded-pill px-3 py-1 bg-success-subtle text-success" style="font-size:.72rem;font-weight:600;">
                    <i class="fas fa-check-circle me-1"></i>Akun Aktif
                </span>
            </div>
            <h1 class="fw-bold mb-1 text-white" style="font-size:2rem;">
                Halo, {{ $user->name }}! 👋
            </h1>
            <p class="text-white-50 mb-0" style="font-size:.875rem;max-width:560px;">
                Selamat datang di TripMate. Pantau reservasi rental mobil Anda, akses rekomendasi perjalanan cerdas, atau buat rencana liburan baru bersama kami.
            </p>
        </div>

        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('customer.vacation-plans.create') }}" class="btn fw-bold text-white shadow-sm px-3 py-2"
               style="background:var(--primary);border-radius:10px;font-size:.85rem;border:1px solid rgba(255,255,255,.2);">
                <i class="fas fa-magic me-1"></i>Bantu Pilihkan Mobil
            </a>
            <a href="{{ route('customer.vehicles.index') }}" class="btn btn-outline-light px-3 py-2 fw-semibold"
               style="border-radius:10px;font-size:.85rem;">
                <i class="fas fa-car me-1"></i>Katalog Armada
            </a>
        </div>
    </div>
    <!-- Decorative Icon -->
    <i class="fas fa-car-side position-absolute bottom-0 end-0 m-4 d-none d-lg-block"
       style="font-size:8rem;opacity:.06;z-index:1;pointer-events:none;"></i>
</div>

<!-- ALERT: PENDING PAYMENT NOTICE IF ANY -->
@if($urgentBooking && $urgentBooking->status->value === 'pending')
    <div class="alert alert-warning border-0 shadow-sm p-3 mb-4 rounded-3 d-flex flex-column flex-sm-row align-items-start align-items-sm-center justify-content-between gap-3"
         style="background:#fffbeb;border-left:4px solid #f59e0b!important;">
        <div class="d-flex align-items-center gap-3">
            <div class="d-flex align-items-center justify-content-center rounded-circle flex-shrink-0"
                 style="width:42px;height:42px;background:#fef3c7;color:#b45309;font-size:1.1rem;">
                <i class="fas fa-exclamation-circle"></i>
            </div>
            <div>
                <strong class="d-block text-dark" style="font-size:.88rem;">
                    Menunggu Pembayaran: Booking <span class="font-monospace text-primary">{{ $urgentBooking->booking_code }}</span>
                </strong>
                <span class="text-muted" style="font-size:.78rem;">
                    Total: <strong class="text-dark">Rp {{ number_format((float) $urgentBooking->total_amount, 0, ',', '.') }}</strong> &bull;
                    Unit ditahan maksimal 24 jam sejak pemesanan.
                </span>
            </div>
        </div>
        <a href="{{ route('customer.bookings.payment', $urgentBooking) }}" class="btn btn-sm fw-bold text-white shadow-sm flex-shrink-0"
           style="background:var(--primary);border-radius:8px;font-size:.8rem;padding:.45rem 1.1rem;">
            <i class="fas fa-credit-card me-1"></i>Unggah Bukti Bayar Sekarang &rarr;
        </a>
    </div>
@endif

<!-- STATS SUMMARY CARDS -->
<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
        <div class="card border-0 shadow-sm h-100" style="border-radius:14px;">
            <div class="card-body p-3 d-flex align-items-center gap-3">
                <div class="d-flex align-items-center justify-content-center rounded-3 flex-shrink-0"
                     style="width:46px;height:46px;background:#eff6ff;color:#1d4ed8;font-size:1.2rem;">
                    <i class="fas fa-calendar-check"></i>
                </div>
                <div>
                    <span class="text-muted d-block" style="font-size:.72rem;font-weight:600;text-transform:uppercase;">Pesanan Aktif</span>
                    <span class="fw-bold text-dark" style="font-size:1.35rem;">{{ $stats['active_bookings'] }}</span>
                </div>
            </div>
        </div>
    </div>

    <div class="col-6 col-lg-3">
        <div class="card border-0 shadow-sm h-100" style="border-radius:14px;">
            <div class="card-body p-3 d-flex align-items-center gap-3">
                <div class="d-flex align-items-center justify-content-center rounded-3 flex-shrink-0"
                     style="width:46px;height:46px;background:#fef3c7;color:#b45309;font-size:1.2rem;">
                    <i class="fas fa-clock"></i>
                </div>
                <div>
                    <span class="text-muted d-block" style="font-size:.72rem;font-weight:600;text-transform:uppercase;">Menunggu Bayar</span>
                    <span class="fw-bold" style="font-size:1.35rem;color:{{ $stats['pending_bookings'] > 0 ? '#b45309' : '#0f172a' }};">
                        {{ $stats['pending_bookings'] }}
                    </span>
                </div>
            </div>
        </div>
    </div>

    <div class="col-6 col-lg-3">
        <div class="card border-0 shadow-sm h-100" style="border-radius:14px;">
            <div class="card-body p-3 d-flex align-items-center gap-3">
                <div class="d-flex align-items-center justify-content-center rounded-3 flex-shrink-0"
                     style="width:46px;height:46px;background:#fdf2f8;color:#be185d;font-size:1.2rem;">
                    <i class="fas fa-map-marked-alt"></i>
                </div>
                <div>
                    <span class="text-muted d-block" style="font-size:.72rem;font-weight:600;text-transform:uppercase;">Rencana Liburan</span>
                    <span class="fw-bold text-dark" style="font-size:1.35rem;">{{ $stats['vacation_plans'] }}</span>
                </div>
            </div>
        </div>
    </div>

    <div class="col-6 col-lg-3">
        <div class="card border-0 shadow-sm h-100" style="border-radius:14px;">
            <div class="card-body p-3 d-flex align-items-center gap-3">
                <div class="d-flex align-items-center justify-content-center rounded-3 flex-shrink-0"
                     style="width:46px;height:46px;background:#f0fdf4;color:#15803d;font-size:1.2rem;">
                    <i class="fas fa-receipt"></i>
                </div>
                <div>
                    <span class="text-muted d-block" style="font-size:.72rem;font-weight:600;text-transform:uppercase;">Total Riwayat</span>
                    <span class="fw-bold text-dark" style="font-size:1.35rem;">{{ $stats['total_bookings'] }}</span>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- MAIN DASHBOARD CONTENT -->
<div class="row g-4">
    <!-- KOLOM KIRI (KONTEN UTAMA) -->
    <div class="col-12 col-lg-8">
        <!-- 1. PESANAN TERKINI -->
        <div class="card border-0 shadow-sm mb-4" style="border-radius:16px;">
            <div class="card-body p-4">
                <div class="d-flex align-items-center justify-content-between mb-3 pb-2 border-bottom">
                    <div>
                        <h5 class="fw-bold text-dark mb-0" style="font-size:1.1rem;">
                            <i class="fas fa-calendar-check me-2 text-primary"></i>Pesanan Terkini
                        </h5>
                        <small class="text-muted" style="font-size:.75rem;">Status reservasi dan jadwal sewa kendaraan Anda</small>
                    </div>
                    <a href="{{ route('customer.bookings.index') }}" class="fw-semibold text-decoration-none" style="color:var(--primary);font-size:.8rem;">
                        Lihat Semua &rarr;
                    </a>
                </div>

                @forelse($recentBookings as $b)
                    <div class="p-3 rounded-3 mb-2 border d-flex flex-column flex-sm-row align-items-start align-items-sm-center justify-content-between gap-3"
                         style="border-color:#e2e8f0!important;background:#fff;">
                        <div class="d-flex align-items-center gap-3">
                            <div class="overflow-hidden rounded-3 flex-shrink-0" style="width:64px;height:48px;background:#f1f5f9;">
                                @if($b->vehicle->primaryImage)
                                    <img src="{{ asset('storage/' . $b->vehicle->primaryImage->image_path) }}" class="w-100 h-100 object-fit-cover">
                                @else
                                    <div class="d-flex align-items-center justify-content-center h-100">
                                        <i class="fas fa-car text-muted"></i>
                                    </div>
                                @endif
                            </div>
                            <div>
                                <div class="d-flex align-items-center gap-2 mb-1">
                                    <strong class="font-monospace" style="color:var(--primary);font-size:.82rem;">{{ $b->booking_code }}</strong>
                                    @php
                                        $bStyle = match($b->status->value) {
                                            'pending'   => 'background:#fef3c7;color:#92400e;',
                                            'confirmed' => 'background:#dbeafe;color:#1e40af;',
                                            'ongoing'   => 'background:#f3e8ff;color:#6b21a8;',
                                            'completed' => 'background:#dcfce7;color:#15803d;',
                                            'cancelled' => 'background:#fee2e2;color:#991b1b;',
                                            default     => 'background:#f1f5f9;color:#475569;'
                                        };
                                    @endphp
                                    <span class="badge rounded-pill" style="{{ $bStyle }}font-size:.68rem;">{{ $b->status->label() }}</span>
                                </div>
                                <h6 class="fw-bold text-dark mb-1" style="font-size:.88rem;">{{ $b->vehicle->brand }} {{ $b->vehicle->model }}</h6>
                                <span class="text-muted d-block" style="font-size:.75rem;">
                                    <i class="fas fa-calendar-alt me-1 text-primary"></i>{{ $b->pickup_datetime->format('d M, H:i') }} - {{ $b->return_datetime->format('d M Y, H:i') }}
                                </span>
                            </div>
                        </div>

                        <div class="d-flex align-items-center justify-content-between justify-content-sm-end gap-3 w-100 w-sm-auto pt-2 pt-sm-0 border-top border-sm-0">
                            <div class="text-sm-end">
                                <span class="text-muted d-block" style="font-size:.68rem;">Total Biaya</span>
                                <strong class="text-dark text-nowrap" style="font-size:.9rem;">Rp {{ number_format((float) $b->total_amount, 0, ',', '.') }}</strong>
                            </div>
                            <div class="d-flex gap-1">
                                <a href="{{ route('customer.bookings.show', $b) }}" class="btn btn-sm btn-outline-secondary" style="border-radius:6px;font-size:.72rem;">
                                    Detail
                                </a>
                                @if($b->status->value === 'pending')
                                    <a href="{{ route('customer.bookings.payment', $b) }}" class="btn btn-sm fw-bold text-white" style="background:var(--primary);border-radius:6px;font-size:.72rem;">
                                        Bayar
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-4">
                        <i class="fas fa-calendar-times text-muted mb-2" style="font-size:2rem;"></i>
                        <p class="text-muted mb-2" style="font-size:.8rem;">Belum ada pesanan kendaraan saat ini.</p>
                        <a href="{{ route('customer.vehicles.index') }}" class="btn btn-sm fw-bold text-white" style="background:var(--primary);border-radius:8px;font-size:.75rem;">
                            Pesan Mobil Sekarang
                        </a>
                    </div>
                @endforelse
            </div>
        </div>

        <!-- 2. RENCANA LIBURAN SAYA -->
        <div class="card border-0 shadow-sm mb-4" style="border-radius:16px;">
            <div class="card-body p-4">
                <div class="d-flex align-items-center justify-content-between mb-3 pb-2 border-bottom">
                    <div>
                        <h5 class="fw-bold text-dark mb-0" style="font-size:1.1rem;">
                            <i class="fas fa-route me-2 text-primary"></i>Rencana Liburan Tersimpan
                        </h5>
                        <small class="text-muted" style="font-size:.75rem;">Akses rekomendasi armada terbaik untuk destinasi Anda</small>
                    </div>
                    <a href="{{ route('customer.vacation-plans.index') }}" class="fw-semibold text-decoration-none" style="color:var(--primary);font-size:.8rem;">
                        Lihat Semua &rarr;
                    </a>
                </div>

                @forelse($recentPlans as $plan)
                    <div class="p-3 rounded-3 mb-2 border d-flex flex-column flex-sm-row align-items-start align-items-sm-center justify-content-between gap-3"
                         style="border-color:#e2e8f0!important;background:#fff;">
                        <div>
                            <div class="d-flex align-items-center gap-2 mb-1">
                                <h6 class="fw-bold text-dark mb-0" style="font-size:.9rem;">
                                    <i class="fas fa-umbrella-beach me-1 text-danger"></i>{{ $plan->destination->name ?? 'Destinasi' }}
                                </h6>
                                <span class="badge rounded-pill bg-primary-subtle text-primary" style="font-size:.68rem;">
                                    {{ $plan->destination->terrain_type->label() ?? 'Medan Wisata' }}
                                </span>
                            </div>
                            <span class="text-muted d-block" style="font-size:.75rem;">
                                <i class="fas fa-calendar-day me-1 text-primary"></i>{{ $plan->start_date->format('d M Y') }} s/d {{ $plan->end_date->format('d M Y') }} ({{ $plan->rental_days }} hari) &bull;
                                <i class="fas fa-users ms-1 me-1 text-primary"></i>{{ $plan->passenger_count }} org
                            </span>
                        </div>

                        <a href="{{ route('customer.vacation-plans.recommendations', $plan) }}"
                           class="btn btn-sm btn-outline-primary fw-semibold flex-shrink-0" style="border-radius:8px;font-size:.75rem;">
                            <i class="fas fa-magic me-1"></i>Lihat Rekomendasi ({{ $plan->recommendations->count() }}) &rarr;
                        </a>
                    </div>
                @empty
                    <div class="text-center py-4">
                        <i class="fas fa-map-marked-alt text-muted mb-2" style="font-size:2rem;"></i>
                        <p class="text-muted mb-2" style="font-size:.8rem;">Belum ada rencana liburan yang dibuat.</p>
                        <a href="{{ route('customer.vacation-plans.create') }}" class="btn btn-sm fw-bold text-white" style="background:var(--primary);border-radius:8px;font-size:.75rem;">
                            <i class="fas fa-magic me-1"></i>Buat Rencana Baru
                        </a>
                    </div>
                @endforelse
            </div>
        </div>

        <!-- 3. ARMADA PILIHAN UNTUK ANDA -->
        <div class="card border-0 shadow-sm" style="border-radius:16px;">
            <div class="card-body p-4">
                <div class="d-flex align-items-center justify-content-between mb-3 pb-2 border-bottom">
                    <div>
                        <h5 class="fw-bold text-dark mb-0" style="font-size:1.1rem;">
                            <i class="fas fa-car me-2 text-primary"></i>Armada Rekomendasi Siap Sewa
                        </h5>
                        <small class="text-muted" style="font-size:.75rem;">Pilihan mobil terawat dengan performa terbaik</small>
                    </div>
                    <a href="{{ route('customer.vehicles.index') }}" class="fw-semibold text-decoration-none" style="color:var(--primary);font-size:.8rem;">
                        Semua Armada &rarr;
                    </a>
                </div>

                <div class="row g-3">
                    @foreach($featuredVehicles as $v)
                        <div class="col-12 col-sm-6">
                            <div class="p-3 rounded-3 border h-100 d-flex flex-column justify-content-between" style="border-color:#e2e8f0!important;background:#fff;">
                                <div>
                                    <div class="position-relative overflow-hidden rounded-2 mb-2" style="height:140px;background:#f1f5f9;">
                                        @if($v->primaryImage)
                                            <img src="{{ asset('storage/' . $v->primaryImage->image_path) }}" alt="{{ $v->brand }} {{ $v->model }}" class="w-100 h-100 object-fit-cover">
                                        @else
                                            <div class="d-flex align-items-center justify-content-center h-100">
                                                <i class="fas fa-car text-muted" style="font-size:2rem;"></i>
                                            </div>
                                        @endif
                                        <span class="badge position-absolute top-0 start-0 m-2" style="background:rgba(255,255,255,.9);color:#0f172a;font-size:.68rem;font-weight:700;">
                                            {{ $v->category->label() }}
                                        </span>
                                    </div>
                                    <h6 class="fw-bold text-dark mb-1" style="font-size:.9rem;">{{ $v->brand }} {{ $v->model }}</h6>
                                    <span class="text-muted d-block mb-2" style="font-size:.72rem;">
                                        {{ $v->seats }} Kursi &bull; {{ $v->transmission->label() }} &bull; {{ $v->fuel_type->label() }}
                                    </span>
                                </div>
                                <div class="d-flex align-items-center justify-content-between pt-2 border-top">
                                    <strong class="text-dark" style="font-size:.88rem;color:var(--primary)!important;">
                                        Rp {{ number_format((float) $v->daily_rate, 0, ',', '.') }}<small class="text-muted fw-normal" style="font-size:.7rem;">/hr</small>
                                    </strong>
                                    <a href="{{ route('customer.bookings.create', ['vehicle_id' => $v->id]) }}" class="btn btn-sm text-white fw-bold" style="background:var(--primary);border-radius:6px;font-size:.72rem;">
                                        Pesan
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <!-- KOLOM KANAN (PROFIL & SHORTCUTS) -->
    <div class="col-12 col-lg-4">
        <!-- 1. KARTU PROFIL AKUN -->
        <div class="card border-0 shadow-sm mb-4" style="border-radius:16px;">
            <div class="card-body p-4 text-center">
                <div class="d-flex align-items-center justify-content-center mx-auto mb-3 rounded-circle text-white fw-bold"
                     style="width:68px;height:68px;background:linear-gradient(135deg, var(--primary), #b91c1c);font-size:1.6rem;box-shadow:0 4px 12px rgba(230,57,70,.25);">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>
                <h5 class="fw-bold text-dark mb-0" style="font-size:1.1rem;">{{ $user->name }}</h5>
                <span class="text-muted d-block mb-2" style="font-size:.78rem;">{{ $user->email }}</span>
                @if($user->phone)
                    <span class="badge rounded-pill bg-light text-secondary mb-3" style="font-size:.72rem;">
                        <i class="fas fa-phone-alt me-1"></i>{{ $user->phone }}
                    </span>
                @endif

                <div class="pt-3 border-top d-flex flex-column gap-2 text-start" style="font-size:.82rem;">
                    <a href="{{ route('customer.vacation-plans.create') }}" class="btn btn-sm fw-bold text-white text-center py-2" style="background:var(--primary);border-radius:10px;">
                        <i class="fas fa-magic me-1"></i>Bantu Pilihkan Mobil Liburan
                    </a>
                    <a href="{{ route('customer.bookings.index') }}" class="btn btn-sm btn-outline-secondary text-start py-2" style="border-radius:10px;">
                        <i class="fas fa-calendar-check me-2 text-primary"></i>Semua Pesanan Saya
                    </a>
                    <a href="{{ route('customer.vacation-plans.index') }}" class="btn btn-sm btn-outline-secondary text-start py-2" style="border-radius:10px;">
                        <i class="fas fa-map me-2 text-primary"></i>Semua Rencana Liburan
                    </a>
                    <a href="{{ route('customer.vehicles.index') }}" class="btn btn-sm btn-outline-secondary text-start py-2" style="border-radius:10px;">
                        <i class="fas fa-car-side me-2 text-primary"></i>Katalog Armada Mobil
                    </a>
                </div>
            </div>
        </div>

        <!-- 2. DESTINASI POPULER -->
        <div class="card border-0 shadow-sm mb-4" style="border-radius:16px;">
            <div class="card-body p-4">
                <div class="d-flex align-items-center justify-content-between mb-3 pb-2 border-bottom">
                    <h6 class="fw-bold text-dark mb-0" style="font-size:.9rem;">
                        <i class="fas fa-compass me-1 text-danger"></i>Inspirasi Wisata
                    </h6>
                    <a href="{{ route('customer.destinations.index') }}" class="text-decoration-none" style="font-size:.75rem;color:var(--primary);">Semua &rarr;</a>
                </div>

                <div class="d-flex flex-column gap-2">
                    @foreach($popularDestinations as $dest)
                        <div class="p-2.5 rounded-3 border d-flex align-items-center justify-content-between" style="border-color:#e2e8f0!important;background:#f8fafc;">
                            <div>
                                <strong class="text-dark d-block" style="font-size:.82rem;">{{ $dest->name }}</strong>
                                <span class="text-muted" style="font-size:.7rem;">{{ $dest->city }} &bull; {{ $dest->terrain_type->label() }}</span>
                            </div>
                            <a href="{{ route('customer.vacation-plans.create', ['destination_id' => $dest->id]) }}" class="btn btn-sm btn-light border fw-semibold" style="font-size:.7rem;border-radius:6px;">
                                Pilih
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- 3. PUSAT BANTUAN -->
        <div class="card border-0 shadow-sm p-4" style="border-radius:16px;background:#f8fafc;border:1px solid #e2e8f0!important;">
            <div class="d-flex align-items-center gap-2 mb-2">
                <i class="fas fa-headset text-danger" style="font-size:1.1rem;"></i>
                <h6 class="fw-bold text-dark mb-0" style="font-size:.9rem;">Pusat Bantuan TripMate</h6>
            </div>
            <p class="text-muted mb-3" style="font-size:.75rem;line-height:1.5;">
                Butuh bantuan terkait serah terima mobil, sopir, atau konfirmasi bukti bayar? Tim kami siap melayani Anda setiap hari.
            </p>
            <div class="d-flex flex-column gap-1 text-secondary" style="font-size:.75rem;">
                <div><i class="fab fa-whatsapp me-2 text-success"></i>+62 812-3456-7890</div>
                <div><i class="fas fa-envelope me-2 text-primary"></i>halo@tripmate.id</div>
                <div><i class="fas fa-clock me-2 text-warning"></i>07.00 - 22.00 WIB</div>
            </div>
        </div>
    </div>
</div>
@endsection
