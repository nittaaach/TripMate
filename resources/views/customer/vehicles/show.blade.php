@extends('layouts.customer')
@section('title', $vehicle->brand . ' ' . $vehicle->model . ' – TripMate')
@section('content')
<div class="mb-3">
    <a href="{{ route('customer.vehicles.index') }}" class="text-decoration-none fw-semibold small" style="color:var(--primary)">← Kembali ke Katalog Mobil</a>
</div>

<div class="row g-4">
    {{-- Left: Image + Specs + Reviews --}}
    <div class="col-lg-8">

        {{-- Image Gallery --}}
        <div class="card border rounded-3 p-3 mb-4">
            <div class="bg-light rounded-3 overflow-hidden d-flex align-items-center justify-content-center" style="height:300px;">
                @if($vehicle->primaryImage)
                    <img src="{{ asset('storage/' . $vehicle->primaryImage->image_path) }}" alt="{{ $vehicle->brand }} {{ $vehicle->model }}" class="w-100 h-100 object-fit-cover">
                @else
                    <span style="font-size:4rem;" class="text-secondary">🚗</span>
                @endif
            </div>
            @if($vehicle->images->count() > 1)
                <div class="row g-2 mt-2">
                    @foreach($vehicle->images as $img)
                        <div class="col-3">
                            <div class="bg-light rounded-2 overflow-hidden border" style="height:70px;">
                                <img src="{{ asset('storage/' . $img->image_path) }}" class="w-100 h-100 object-fit-cover">
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        {{-- Specs & Description --}}
        <div class="card border rounded-3 p-4 mb-4">
            <h1 class="fs-3 fw-bold text-dark mb-1">{{ $vehicle->brand }} {{ $vehicle->model }}</h1>
            <p class="small text-muted mb-4">Kode Unit: {{ $vehicle->vehicle_code }} • Tahun {{ $vehicle->year ?? 'Terbaru' }}</p>

            <h6 class="fw-bold text-dark mb-3">Spesifikasi Kendaraan</h6>
            <div class="row g-3 mb-4">
                <div class="col-6 col-md-4">
                    <div class="bg-light rounded-3 p-3">
                        <span class="d-block text-muted" style="font-size:0.7rem;">Kategori</span>
                        <strong class="text-dark small">{{ $vehicle->category->label() }}</strong>
                    </div>
                </div>
                <div class="col-6 col-md-4">
                    <div class="bg-light rounded-3 p-3">
                        <span class="d-block text-muted" style="font-size:0.7rem;">Transmisi</span>
                        <strong class="text-dark small">{{ $vehicle->transmission->label() }}</strong>
                    </div>
                </div>
                <div class="col-6 col-md-4">
                    <div class="bg-light rounded-3 p-3">
                        <span class="d-block text-muted" style="font-size:0.7rem;">Bahan Bakar</span>
                        <strong class="text-dark small">{{ $vehicle->fuel_type->label() }}</strong>
                    </div>
                </div>
                <div class="col-6 col-md-4">
                    <div class="bg-light rounded-3 p-3">
                        <span class="d-block text-muted" style="font-size:0.7rem;">Kapasitas Kursi</span>
                        <strong class="text-dark small">{{ $vehicle->seats }} Orang (Termasuk Sopir)</strong>
                    </div>
                </div>
                <div class="col-6 col-md-4">
                    <div class="bg-light rounded-3 p-3">
                        <span class="d-block text-muted" style="font-size:0.7rem;">Bagasi</span>
                        <strong class="text-dark small">{{ $vehicle->luggage_capacity_l ?? '–' }} Liter</strong>
                    </div>
                </div>
                <div class="col-6 col-md-4">
                    <div class="bg-light rounded-3 p-3">
                        <span class="d-block text-muted" style="font-size:0.7rem;">Ground Clearance</span>
                        <strong class="text-dark small">{{ $vehicle->ground_clearance_mm ? $vehicle->ground_clearance_mm . ' mm' : '–' }}</strong>
                    </div>
                </div>
            </div>

            <h6 class="fw-bold text-dark mb-2">Karakteristik & Kemampuan Medan</h6>
            <div class="d-flex flex-wrap gap-2 mb-4">
                @foreach((array) $vehicle->suitable_terrain as $terrain)
                    <span class="badge rounded-pill fw-semibold" style="background:#eff6ff;color:#1d4ed8;">Medan: {{ ucfirst($terrain) }}</span>
                @endforeach
                @foreach((array) $vehicle->suitable_road_conditions as $road)
                    <span class="badge rounded-pill fw-semibold" style="background:#fffbeb;color:#92400e;">Jalan: {{ ucfirst($road) }}</span>
                @endforeach
            </div>

            @if($vehicle->description)
                <h6 class="fw-bold text-dark mb-2">Deskripsi</h6>
                <p class="small text-secondary lh-lg">{{ $vehicle->description }}</p>
            @endif
        </div>

        {{-- Reviews --}}
        <div class="card border rounded-3 p-4 mb-4">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <h6 class="fw-bold text-dark mb-0">Ulasan Pengguna</h6>
                <span class="small fw-semibold text-warning">★ {{ number_format($vehicle->average_rating, 1) }} ({{ $vehicle->reviews->count() }} ulasan)</span>
            </div>
            @forelse($vehicle->reviews as $rev)
                <div class="border-bottom pb-3 mb-3">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <strong class="small text-dark">{{ $rev->user->name ?? 'Customer' }}</strong>
                        <span class="small fw-bold text-warning">★ {{ $rev->rating }}/5</span>
                    </div>
                    <p class="small text-muted mb-1">{{ $rev->comment ?? 'Penyewaan berjalan lancar.' }}</p>
                    <span class="text-muted" style="font-size:0.7rem;">{{ $rev->created_at->diffForHumans() }}</span>
                </div>
            @empty
                <p class="small text-muted mb-0">Belum ada ulasan.</p>
            @endforelse
        </div>
    </div>

    {{-- Right: Booking Sidebar --}}
    <div class="col-lg-4">
        <div class="card border rounded-3 p-4 position-sticky" style="top: 90px;">
            <span class="d-block small text-muted mb-1">Tarif Sewa Harian</span>
            <div class="fs-2 fw-bold mb-3 text-nowrap" style="color:var(--primary)">
                Rp {{ number_format((float) $vehicle->daily_rate, 0, ',', '.') }}
                <span class="fs-6 fw-normal text-muted">/ hari</span>
            </div>

            <div class="bg-light rounded-3 p-3 mb-4">
                <div class="d-flex justify-content-between align-items-center mb-2 small">
                    <span class="text-muted">Deposit Jaminan:</span>
                    <strong class="text-dark text-nowrap">Rp {{ number_format((float) $vehicle->deposit_amount, 0, ',', '.') }}</strong>
                </div>
                <div class="d-flex justify-content-between align-items-center mb-2 small">
                    <span class="text-muted">Sopir:</span>
                    <strong class="text-dark">{{ $vehicle->requires_driver ? 'Wajib Sopir' : 'Lepas Kunci / Sopir' }}</strong>
                </div>
                <div class="d-flex justify-content-between align-items-center small">
                    <span class="text-muted">Status Unit:</span>
                    @if($vehicle->is_available)
                        <span class="badge rounded-pill" style="background:#d1fae5;color:#065f46;">Tersedia</span>
                    @else
                        <span class="badge rounded-pill" style="background:#ffe4e6;color:#9f1239;">Sedang Digunakan</span>
                    @endif
                </div>
            </div>

            <a href="{{ route('customer.bookings.create', ['vehicle_id' => $vehicle->id]) }}"
               class="btn w-100 fw-bold py-3" style="background:var(--primary);color:#fff;border-radius:12px;">
                Pesan Mobil Ini Sekarang
            </a>
        </div>
    </div>
</div>
@endsection
