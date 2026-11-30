@extends('layouts.customer')

@section('title', $vehicle->brand . ' ' . $vehicle->model . ' — TripMate')

@section('content')
<div class="d-flex flex-column gap-4">

    <!-- 1. BREADCRUMB BAR -->
    <nav class="card border rounded-3 px-3 py-2.5 bg-white shadow-none d-flex flex-row align-items-center justify-content-between" style="border-color: var(--border-subtle) !important;">
        <div class="d-flex align-items-center gap-2 small text-muted flex-wrap">
            <a href="{{ route('home') }}" class="text-decoration-none text-muted d-flex align-items-center gap-1">
                <span class="material-symbols-outlined" style="font-size: 16px;">home</span>
                <span>Beranda</span>
            </a>
            <span>/</span>
            <a href="{{ route('customer.vehicles.index') }}" class="text-decoration-none text-muted">Jelajahi Mobil</a>
            <span>/</span>
            <span class="fw-semibold text-dark">{{ $vehicle->brand }} {{ $vehicle->model }}</span>
        </div>
        <a href="{{ route('customer.vehicles.index') }}" class="text-decoration-none fw-semibold small d-inline-flex align-items-center gap-1" style="color: var(--primary-container);">
            <span class="material-symbols-outlined" style="font-size: 16px;">arrow_back</span>
            <span>Kembali ke Katalog</span>
        </a>
    </nav>

    <!-- 2. MAIN VEHICLE SHOWCASE & BOOKING GRID -->
    <div class="row g-4 align-items-start">
        <!-- LEFT COLUMN: Gallery, Specs & Accordion Policies (7/12) -->
        <div class="col-12 col-lg-8 d-flex flex-column gap-4">

            <!-- Title & Status Meta -->
            <div>
                <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                    <span class="badge rounded-pill fw-semibold px-3 py-1" style="background: var(--surface-container-high); color: var(--on-surface); font-size: 11.5px;">
                        {{ $vehicle->category->label() }}
                    </span>
                    <span class="badge rounded-pill fw-semibold px-3 py-1" style="background: var(--surface-container-high); color: var(--on-surface); font-size: 11.5px;">
                        {{ $vehicle->transmission->label() }}
                    </span>
                    <span class="badge rounded-pill fw-semibold px-3 py-1" style="background: var(--surface-container-high); color: var(--on-surface); font-size: 11.5px;">
                        {{ $vehicle->fuel_type->label() }}
                    </span>
                    <span class="badge rounded-pill fw-semibold px-3 py-1" style="background: var(--surface-container-high); color: var(--on-surface); font-size: 11.5px;">
                        Th. {{ $vehicle->year ?? 'Terbaru' }}
                    </span>
                    @if($vehicle->is_available)
                        <span class="badge rounded-pill fw-semibold px-3 py-1 ms-auto" style="background: #e6f5f0; color: #006045; font-size: 11.5px;">
                            <span class="rounded-circle d-inline-block me-1" style="width: 6px; height: 6px; background: #006045; vertical-align: 1px;"></span>
                            Tersedia Siap Sewa
                        </span>
                    @else
                        <span class="badge rounded-pill fw-semibold px-3 py-1 ms-auto" style="background: #fee2e2; color: #991b1b; font-size: 11.5px;">
                            Sedang Digunakan
                        </span>
                    @endif
                </div>

                <h1 class="fw-bold mb-1" style="font-family: var(--font-heading); font-size: clamp(1.8rem, 3vw, 2.4rem); color: var(--on-surface);">
                    {{ $vehicle->brand }} {{ $vehicle->model }}
                </h1>
                <p class="text-muted small mb-0" style="font-size: 13.5px;">
                    Kode Unit: <span class="font-monospace fw-semibold text-dark">{{ $vehicle->vehicle_code }}</span> &bull; Pelat: <span class="font-monospace text-dark">{{ $vehicle->license_plate }}</span>
                </p>
            </div>

            <!-- Image Gallery Showcase -->
            <div class="card border rounded-3 p-3 bg-white shadow-none" style="border-color: var(--border-subtle) !important;">
                <div class="rounded-3 overflow-hidden position-relative mb-2 bg-light d-flex align-items-center justify-content-center" style="height: 380px;">
                    @php
                        $mainImg = $vehicle->primaryImage ? asset('storage/' . $vehicle->primaryImage->image_path) : asset('landing/img/hero-car.jpg');
                    @endphp
                    <img id="mainVehicleImage" src="{{ $mainImg }}" alt="{{ $vehicle->brand }} {{ $vehicle->model }}" class="w-100 h-100 object-fit-cover">

                    <div class="position-absolute top-0 start-0 m-3 px-3 py-1.5 rounded-2 text-white d-flex align-items-center gap-1.5 shadow-sm" style="background: rgba(22, 28, 34, 0.85); backdrop-filter: blur(8px); font-size: 12px;">
                        <span class="material-symbols-outlined text-warning" style="font-size: 16px;">verified</span>
                        <span>Unit Terinspeksi 150 Titik</span>
                    </div>
                </div>

                @if($vehicle->images->count() > 1)
                    <div class="row g-2">
                        @foreach($vehicle->images as $img)
                            <div class="col-3">
                                <div class="rounded-2 overflow-hidden border cursor-pointer" style="height: 75px; cursor: pointer;" onclick="document.getElementById('mainVehicleImage').src='{{ asset('storage/' . $img->image_path) }}'">
                                    <img src="{{ asset('storage/' . $img->image_path) }}" class="w-100 h-100 object-fit-cover" alt="Thumbnail">
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <!-- Key Specifications Grid (Stitch Cards) -->
            <div class="card border rounded-3 p-4 bg-white shadow-none" style="border-color: var(--border-subtle) !important;">
                <div class="d-flex align-items-center justify-content-between mb-3 pb-2 border-bottom" style="border-color: var(--border-subtle) !important;">
                    <h3 class="fw-bold mb-0" style="font-family: var(--font-heading); font-size: 18px; color: var(--on-surface);">Spesifikasi Utama Unit</h3>
                    <span class="text-muted small text-uppercase fw-semibold" style="font-size: 11px;">Standar TripMate</span>
                </div>

                <div class="row g-3">
                    <div class="col-6 col-md-3">
                        <div class="p-3 rounded-2 bg-light h-100">
                            <span class="material-symbols-outlined text-muted mb-1" style="font-size: 20px;">airline_seat_recline_normal</span>
                            <div class="text-muted small" style="font-size: 11px;">Kapasitas Kursi</div>
                            <div class="fw-bold text-dark" style="font-size: 13.5px;">{{ $vehicle->seats }} Penumpang</div>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="p-3 rounded-2 bg-light h-100">
                            <span class="material-symbols-outlined text-muted mb-1" style="font-size: 20px;">settings</span>
                            <div class="text-muted small" style="font-size: 11px;">Transmisi</div>
                            <div class="fw-bold text-dark text-truncate" style="font-size: 13.5px;">{{ $vehicle->transmission->label() }}</div>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="p-3 rounded-2 bg-light h-100">
                            <span class="material-symbols-outlined text-muted mb-1" style="font-size: 20px;">local_gas_station</span>
                            <div class="text-muted small" style="font-size: 11px;">Bahan Bakar</div>
                            <div class="fw-bold text-dark text-truncate" style="font-size: 13.5px;">{{ $vehicle->fuel_type->label() }}</div>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="p-3 rounded-2 bg-light h-100">
                            <span class="material-symbols-outlined text-muted mb-1" style="font-size: 20px;">luggage</span>
                            <div class="text-muted small" style="font-size: 11px;">Kapasitas Bagasi</div>
                            <div class="fw-bold text-dark" style="font-size: 13.5px;">{{ $vehicle->luggage_capacity_l ? $vehicle->luggage_capacity_l . ' L' : '2-3 Koper' }}</div>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="p-3 rounded-2 bg-light h-100">
                            <span class="material-symbols-outlined text-muted mb-1" style="font-size: 20px;">height</span>
                            <div class="text-muted small" style="font-size: 11px;">Ground Clearance</div>
                            <div class="fw-bold text-dark" style="font-size: 13.5px;">{{ $vehicle->ground_clearance_mm ? $vehicle->ground_clearance_mm . ' mm' : 'Standar MPV' }}</div>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="p-3 rounded-2 bg-light h-100">
                            <span class="material-symbols-outlined text-muted mb-1" style="font-size: 20px;">calendar_month</span>
                            <div class="text-muted small" style="font-size: 11px;">Tahun Unit</div>
                            <div class="fw-bold text-dark" style="font-size: 13.5px;">{{ $vehicle->year ?? '2024' }}</div>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="p-3 rounded-2 bg-light h-100">
                            <span class="material-symbols-outlined text-muted mb-1" style="font-size: 20px;">ac_unit</span>
                            <div class="text-muted small" style="font-size: 11px;">Pendingin Udara</div>
                            <div class="fw-bold text-dark" style="font-size: 13.5px;">{{ $vehicle->has_ac ? 'Double Blower' : 'Single AC' }}</div>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="p-3 rounded-2 bg-light h-100">
                            <span class="material-symbols-outlined text-muted mb-1" style="font-size: 20px;">key</span>
                            <div class="text-muted small" style="font-size: 11px;">Opsi Sopir</div>
                            <div class="fw-bold text-dark" style="font-size: 13.5px;">{{ $vehicle->requires_driver ? 'Wajib Sopir' : 'Lepas Kunci' }}</div>
                        </div>
                    </div>
                </div>

                <!-- Karakteristik Medan -->
                <div class="mt-4 pt-3 border-top" style="border-color: var(--border-subtle) !important;">
                    <div class="text-muted small fw-semibold mb-2" style="font-size: 12px;">KESESUAIAN RUTE &amp; MEDAN WISATA:</div>
                    <div class="d-flex flex-wrap gap-1.5">
                        @foreach((array) $vehicle->suitable_terrain as $terrain)
                            <span class="badge rounded-pill fw-semibold px-3 py-1" style="background: var(--primary-soft); color: var(--primary); font-size: 11.5px;">
                                Medan: {{ ucfirst($terrain) }}
                            </span>
                        @endforeach
                        @foreach((array) $vehicle->suitable_road_conditions as $road)
                            <span class="badge rounded-pill fw-semibold px-3 py-1" style="background: #fef3c7; color: #92400e; font-size: 11.5px;">
                                Jalan: {{ ucfirst($road) }}
                            </span>
                        @endforeach
                    </div>
                </div>

                @if($vehicle->description)
                    <div class="mt-4 pt-3 border-top" style="border-color: var(--border-subtle) !important;">
                        <h4 class="fw-bold mb-2" style="font-family: var(--font-heading); font-size: 16px; color: var(--on-surface);">Deskripsi Kendaraan</h4>
                        <p class="text-muted small mb-0" style="font-size: 13.5px; line-height: 1.65;">
                            {{ $vehicle->description }}
                        </p>
                    </div>
                @endif
            </div>

            <!-- Kebijakan Rental & Ketentuan (Clean Accordion) -->
            <div class="card border rounded-3 p-4 bg-white shadow-none" style="border-color: var(--border-subtle) !important;">
                <h3 class="fw-bold mb-1" style="font-family: var(--font-heading); font-size: 18px; color: var(--on-surface);">Kebijakan &amp; Ketentuan Rental</h3>
                <p class="text-muted small mb-3">Panduan lengkap sewa lepas kunci, deposit jaminan, dan serah terima kendaraan</p>

                <div class="accordion accordion-flush" id="rentalPolicies">
                    <div class="accordion-item border-bottom">
                        <h2 class="accordion-header" id="flush-h1">
                            <button class="accordion-button collapsed px-0 fw-semibold" style="font-size: 14px;" type="button" data-bs-toggle="collapse" data-bs-target="#flush-c1">
                                <span class="material-symbols-outlined me-2 text-success" style="font-size: 18px; color: var(--primary-container) !important;">verified_user</span>
                                1. Persyaratan e-KTP &amp; SIM A Asli
                            </button>
                        </h2>
                        <div id="flush-c1" class="accordion-collapse collapse" data-bs-parent="#rentalPolicies">
                            <div class="accordion-body px-0 text-muted small" style="font-size: 13px; line-height: 1.6;">
                                Penyewa wajib berusia minimal 21 tahun dengan kepemilikan e-KTP fisik asli dan SIM A nasional yang aktif saat pengambilan armada lepas kunci di kantor TripMate.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item border-bottom">
                        <h2 class="accordion-header" id="flush-h2">
                            <button class="accordion-button collapsed px-0 fw-semibold" style="font-size: 14px;" type="button" data-bs-toggle="collapse" data-bs-target="#flush-c2">
                                <span class="material-symbols-outlined me-2 text-success" style="font-size: 18px; color: var(--primary-container) !important;">account_balance_wallet</span>
                                2. Kebijakan Deposit Jaminan (Refundable 100%)
                            </button>
                        </h2>
                        <div id="flush-c2" class="accordion-collapse collapse" data-bs-parent="#rentalPolicies">
                            <div class="accordion-body px-0 text-muted small" style="font-size: 13px; line-height: 1.6;">
                                Deposit jaminan dicatat terpisah dan bukan bagian dari tarif harian rental. Deposit akan dikembalikan 100% via transfer bank setelah unit dikembalikan dalam kondisi prima dan bahan bakar sesuai.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item border-bottom">
                        <h2 class="accordion-header" id="flush-h3">
                            <button class="accordion-button collapsed px-0 fw-semibold" style="font-size: 14px;" type="button" data-bs-toggle="collapse" data-bs-target="#flush-c3">
                                <span class="material-symbols-outlined me-2 text-success" style="font-size: 18px; color: var(--primary-container) !important;">store</span>
                                3. Lokasi Pengambilan dan Pengembalian
                            </button>
                        </h2>
                        <div id="flush-c3" class="accordion-collapse collapse" data-bs-parent="#rentalPolicies">
                            <div class="accordion-body px-0 text-muted small" style="font-size: 13px; line-height: 1.6;">
                                Serah terima dan pengembalian unit dilakukan langsung di Kantor Resmi TripMate Depok. Jam operasional serah terima kunci mulai pukul 07.00 hingga 22.00 WIB setiap hari.
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Ulasan Pengguna (Reviews) -->
            <div class="card border rounded-3 p-4 bg-white shadow-none" style="border-color: var(--border-subtle) !important;">
                <div class="d-flex align-items-center justify-content-between mb-3 pb-2 border-bottom" style="border-color: var(--border-subtle) !important;">
                    <h3 class="fw-bold mb-0" style="font-family: var(--font-heading); font-size: 18px; color: var(--on-surface);">Ulasan Pengguna</h3>
                    <div class="d-flex align-items-center gap-1 text-warning fw-bold small">
                        <i class="fas fa-star"></i>
                        <span>{{ number_format($vehicle->average_rating, 1) }}</span>
                        <span class="text-muted fw-normal">({{ $vehicle->reviews->count() }} ulasan)</span>
                    </div>
                </div>

                <div class="d-flex flex-column gap-3">
                    @forelse($vehicle->reviews as $rev)
                        <div class="pb-3 border-bottom" style="border-color: var(--border-subtle) !important;">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <span class="fw-bold text-dark" style="font-size: 13.5px;">{{ $rev->user->name ?? 'Pelanggan TripMate' }}</span>
                                <div class="text-warning small" style="font-size: 12px;">
                                    @for($s = 1; $s <= 5; $s++)
                                        <i class="fas fa-star {{ $s <= $rev->rating ? '' : 'text-muted text-opacity-25' }}"></i>
                                    @endfor
                                </div>
                            </div>
                            <p class="text-muted small mb-1" style="font-size: 13px;">{{ $rev->comment ?? 'Kondisi kendaraan sangat prima dan memuaskan.' }}</p>
                            <span class="text-muted" style="font-size: 11px;">{{ $rev->created_at->diffForHumans() }}</span>
                        </div>
                    @empty
                        <div class="text-center py-3 text-muted small">
                            Belum ada ulasan untuk unit ini. Jadilah yang pertama menyewa dan memberikan ulasan!
                        </div>
                    @endforelse
                </div>
            </div>

        </div>

        <!-- RIGHT COLUMN: Sticky Booking Panel (5/12) -->
        <div class="col-12 col-lg-4 position-sticky" style="top: 100px;">
            <div class="card border rounded-3 p-4 bg-white shadow-sm" style="border-color: var(--border-subtle) !important;">
                <div class="pb-3 mb-3 border-bottom" style="border-color: var(--border-subtle) !important;">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="badge rounded-pill fw-semibold px-2.5 py-1" style="background: var(--surface-container-high); color: var(--on-surface); font-size: 11px;">
                            Lepas Kunci
                        </span>
                        <span class="text-success small fw-semibold d-flex align-items-center gap-1" style="font-size: 11.5px; color: var(--primary-container) !important;">
                            <span class="material-symbols-outlined" style="font-size: 15px;">bolt</span>
                            Konfirmasi Cepat
                        </span>
                    </div>
                    <div class="text-muted small" style="font-size: 12px;">Tarif Sewa Harian:</div>
                    <div class="fw-bold" style="font-family: var(--font-heading); font-size: 26px; color: var(--primary-container);">
                        Rp {{ number_format((float) $vehicle->daily_rate, 0, ',', '.') }}
                        <span class="text-muted fw-normal" style="font-size: 13px;">/ hari</span>
                    </div>
                </div>

                <!-- Schedule & Logistics Summary -->
                <div class="p-3 rounded-2 bg-light mb-3" style="font-size: 12.5px;">
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Deposit Jaminan:</span>
                        <strong class="text-dark">Rp {{ number_format((float) $vehicle->deposit_amount, 0, ',', '.') }}</strong>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Titik Serah Terima:</span>
                        <strong class="text-dark">Kantor TripMate Depok</strong>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Layanan Sopir:</span>
                        <strong class="text-dark">{{ $vehicle->requires_driver ? 'Wajib Sopir' : 'Lepas Kunci' }}</strong>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span class="text-muted">Kondisi Sanitasi:</span>
                        <strong class="text-success" style="color: var(--primary-container) !important;">Higienis &amp; Bersih</strong>
                    </div>
                </div>

                <!-- Action Button -->
                <a href="{{ route('customer.bookings.create', ['vehicle_id' => $vehicle->id]) }}" class="btn text-white fw-bold py-2.5 rounded-2 w-100 d-inline-flex align-items-center justify-content-center gap-2 shadow-sm mb-3" style="background: var(--primary-container); font-size: 15px;">
                    <span>Ajukan Booking Sekarang</span>
                    <span class="material-symbols-outlined" style="font-size: 18px;">arrow_forward</span>
                </a>

                <!-- Trust Guarantees -->
                <div class="d-flex flex-column gap-2 text-muted small pt-2 border-top" style="border-color: var(--border-subtle) !important; font-size: 11.5px;">
                    <div class="d-flex align-items-center gap-2">
                        <span class="material-symbols-outlined text-success" style="font-size: 16px; color: var(--primary-container) !important;">check_circle</span>
                        <span>Asuransi All-Risk &amp; Proteksi Penuh</span>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <span class="material-symbols-outlined text-success" style="font-size: 16px; color: var(--primary-container) !important;">check_circle</span>
                        <span>Pengembalian Deposit Instan via Rekening</span>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <span class="material-symbols-outlined text-success" style="font-size: 16px; color: var(--primary-container) !important;">check_circle</span>
                        <span>Bantuan CS Siaga Setiap Hari</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection
