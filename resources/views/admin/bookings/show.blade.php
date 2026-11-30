@extends('layouts.admin')

@section('title', 'Detail Booking ' . $booking->booking_code . ' – Admin TripMate')
@section('page_title', 'Detail Booking: ' . $booking->booking_code)

@push('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>
<style>
    .leaflet-container {
        z-index: 10 !important;
        font-family: inherit;
    }
</style>
@endpush

@section('content')
<div class="mb-4">
    <a href="{{ route('admin.bookings.index') }}" class="text-decoration-none fw-semibold" style="color:var(--primary);font-size:.85rem;">
        <i class="fas fa-arrow-left me-1"></i>Kembali ke Daftar Booking
    </a>
</div>

<div class="card border-0 mb-4" style="border-radius:12px;box-shadow:0 1px 4px rgba(0,0,0,.06);">
    <div class="card-body p-4 p-md-5">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 pb-4 border-bottom">
            <div>
                <span class="text-muted fw-bold text-uppercase" style="font-size:.7rem;letter-spacing:.05em;">Kode Booking</span>
                <h2 class="fw-bold font-monospace text-dark mb-0" style="font-size:1.6rem;">{{ $booking->booking_code }}</h2>
                <span class="text-muted" style="font-size:.75rem;">Dibuat: {{ $booking->created_at->format('d M Y, H:i') }} WIB</span>
            </div>

            <!-- Status Changer Form -->
            <form action="{{ route('admin.bookings.update-status', $booking) }}" method="POST"
                  class="d-flex align-items-center gap-2 p-2 rounded-3" style="background:#f8fafc;border:1px solid #e2e8f0;">
                @csrf
                @method('PATCH')
                <label for="status" class="fw-bold text-dark mb-0" style="font-size:.8rem;">Ubah Status:</label>
                <select name="status" id="status" class="form-select form-select-sm" style="border-radius:8px;font-size:.8rem;min-width:140px;">
                    @foreach(\App\Enums\BookingStatus::cases() as $st)
                        <option value="{{ $st->value }}" {{ $booking->status === $st ? 'selected' : '' }}>
                            {{ $st->label() }}
                        </option>
                    @endforeach
                </select>
                <button type="submit" class="btn btn-sm text-white fw-bold" style="background:var(--primary);border-radius:8px;font-size:.8rem;">
                    Simpan
                </button>
            </form>
        </div>

        <!-- Customer & Vehicle Info -->
        <div class="row g-4 py-4 border-bottom" style="font-size:.8rem;">
            <div class="col-12 col-sm-6">
                <span class="text-muted fw-bold text-uppercase d-block mb-2" style="font-size:.7rem;letter-spacing:.05em;">Informasi Pelanggan</span>
                <strong class="text-dark d-block" style="font-size:.95rem;">{{ $booking->user->name }}</strong>
                <div class="text-secondary mt-1">Email: {{ $booking->user->email }}</div>
                <div class="text-secondary">Telepon: {{ $booking->user->phone ?? '—' }}</div>
            </div>

            <div class="col-12 col-sm-6">
                <span class="text-muted fw-bold text-uppercase d-block mb-2" style="font-size:.7rem;letter-spacing:.05em;">Armada Mobil</span>
                <strong class="text-dark d-block" style="font-size:.95rem;">{{ $booking->vehicle->brand }} {{ $booking->vehicle->model }}</strong>
                <div class="text-secondary mt-1">Kode: <span class="font-monospace">{{ $booking->vehicle->vehicle_code }}</span> &bull; {{ $booking->vehicle->category->label() }}</div>
                <div class="text-secondary">{{ $booking->vehicle->seats }} Kursi &bull; Transmisi: {{ $booking->vehicle->transmission->label() }}</div>
            </div>
        </div>

        <!-- Schedule & Location -->
        <div class="py-4 border-bottom">
            <h6 class="fw-bold text-dark mb-3" style="font-size:.9rem;">Jadwal & Lokasi Serah Terima Kendaraan</h6>

            <div class="row g-3">
                <div class="col-12 col-md-6">
                    <div class="p-3 rounded-3 h-100" style="background:#f8fafc;border:1px solid #e2e8f0;font-size:.8rem;">
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <span class="badge rounded-pill bg-success-subtle text-success fw-bold" style="font-size:.7rem;">
                                <i class="fas fa-map-marker-alt me-1"></i>Penjemputan
                            </span>
                            @if($booking->has_pickup_coordinates)
                                <a href="{{ $booking->pickup_maps_url }}" target="_blank" class="fw-semibold text-decoration-none" style="color:var(--primary);font-size:.75rem;">
                                    Google Maps <i class="fas fa-external-link-alt ms-1"></i>
                                </a>
                            @endif
                        </div>
                        <div class="mb-2">
                            <span class="text-muted d-block" style="font-size:.7rem;">WAKTU</span>
                            <strong class="text-dark">{{ $booking->pickup_datetime->format('d M Y, H:i') }} WIB</strong>
                        </div>
                        <div class="pt-2 border-top">
                            <span class="text-muted d-block" style="font-size:.7rem;">ALAMAT LENGKAP</span>
                            <p class="text-dark mb-1 leading-relaxed">{{ $booking->pickup_address }}</p>
                            @if($booking->pickup_rt_rw || $booking->pickupVillage || $booking->pickupDistrict || $booking->pickupRegency || $booking->pickupProvince)
                                <p class="text-muted mb-1" style="font-size:.75rem;">
                                    @if($booking->pickup_rt_rw)<span class="me-1">{{ $booking->pickup_rt_rw }},</span>@endif
                                    @if($booking->pickupVillage)<span>Kel. {{ $booking->pickupVillage->name }},</span>@endif
                                    @if($booking->pickupDistrict)<span>Kec. {{ $booking->pickupDistrict->name }},</span>@endif
                                    @if($booking->pickupRegency)<span>{{ $booking->pickupRegency->name }},</span>@endif
                                    @if($booking->pickupProvince)<span>{{ $booking->pickupProvince->name }}</span>@endif
                                    @if($booking->pickup_postal_code)<span> {{ $booking->pickup_postal_code }}</span>@endif
                                </p>
                            @endif
                            @if($booking->has_pickup_coordinates)
                                <span class="font-monospace text-muted" style="font-size:.7rem;">
                                    Lat: {{ $booking->pickup_latitude }}, Lng: {{ $booking->pickup_longitude }}
                                </span>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="col-12 col-md-6">
                    <div class="p-3 rounded-3 h-100" style="background:#f8fafc;border:1px solid #e2e8f0;font-size:.8rem;">
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <span class="badge rounded-pill bg-primary-subtle text-primary fw-bold" style="font-size:.7rem;">
                                <i class="fas fa-flag-checkered me-1"></i>Pengembalian
                            </span>
                            @if($booking->has_return_coordinates)
                                <a href="{{ $booking->return_maps_url }}" target="_blank" class="fw-semibold text-decoration-none" style="color:var(--primary);font-size:.75rem;">
                                    Google Maps <i class="fas fa-external-link-alt ms-1"></i>
                                </a>
                            @endif
                        </div>
                        <div class="mb-2">
                            <span class="text-muted d-block" style="font-size:.7rem;">WAKTU</span>
                            <strong class="text-dark">{{ $booking->return_datetime->format('d M Y, H:i') }} WIB</strong>
                        </div>
                        <div class="pt-2 border-top">
                            <span class="text-muted d-block" style="font-size:.7rem;">ALAMAT LENGKAP</span>
                            <p class="text-dark mb-1 leading-relaxed">{{ $booking->return_address }}</p>
                            @if($booking->return_rt_rw || $booking->returnVillage || $booking->returnDistrict || $booking->returnRegency || $booking->returnProvince)
                                <p class="text-muted mb-1" style="font-size:.75rem;">
                                    @if($booking->return_rt_rw)<span class="me-1">{{ $booking->return_rt_rw }},</span>@endif
                                    @if($booking->returnVillage)<span>Kel. {{ $booking->returnVillage->name }},</span>@endif
                                    @if($booking->returnDistrict)<span>Kec. {{ $booking->returnDistrict->name }},</span>@endif
                                    @if($booking->returnRegency)<span>{{ $booking->returnRegency->name }},</span>@endif
                                    @if($booking->returnProvince)<span>{{ $booking->returnProvince->name }}</span>@endif
                                    @if($booking->return_postal_code)<span> {{ $booking->return_postal_code }}</span>@endif
                                </p>
                            @endif
                            @if($booking->has_return_coordinates)
                                <span class="font-monospace text-muted" style="font-size:.7rem;">
                                    Lat: {{ $booking->return_latitude }}, Lng: {{ $booking->return_longitude }}
                                </span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Admin Map Container -->
            @if($booking->has_pickup_coordinates || $booking->has_return_coordinates)
                <div class="mt-3">
                    <div id="admin-booking-map" class="w-100 rounded-3 border" style="height:260px;border-color:#e2e8f0!important;"></div>
                </div>
            @endif
        </div>

        <!-- Snapshot Table -->
        <div class="py-4 border-bottom">
            <h6 class="fw-bold text-dark mb-3" style="font-size:.9rem;">Snapshot Tarif Transaksi</h6>
            <div class="p-3 rounded-3" style="background:#f8fafc;border:1px solid #e2e8f0;font-size:.82rem;">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="text-muted">Tarif Sewa Harian:</span>
                    <strong class="text-dark text-nowrap">Rp {{ number_format((float) $booking->daily_rate_snapshot, 0, ',', '.') }}</strong>
                </div>
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="text-muted">Durasi Sewa:</span>
                    <strong class="text-dark text-nowrap">{{ $booking->rental_days }} Hari</strong>
                </div>
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="text-muted">Subtotal:</span>
                    <strong class="text-dark text-nowrap">Rp {{ number_format((float) $booking->subtotal, 0, ',', '.') }}</strong>
                </div>
                @if($booking->additional_fee > 0)
                    <div class="d-flex align-items-center justify-content-between mb-2 text-primary">
                        <span>Biaya Tambahan (Sopir):</span>
                        <strong class="text-nowrap">+ Rp {{ number_format((float) $booking->additional_fee, 0, ',', '.') }}</strong>
                    </div>
                @endif
                <div class="d-flex align-items-center justify-content-between pt-2 border-top text-secondary">
                    <span>Deposit Jaminan:</span>
                    <strong class="text-nowrap">Rp {{ number_format((float) $booking->deposit_amount, 0, ',', '.') }}</strong>
                </div>
                <div class="pt-2 border-top d-flex align-items-baseline justify-content-between gap-2" style="white-space:nowrap;">
                    <span class="fw-bold text-dark text-nowrap" style="font-size:.9rem;">Total Pembayaran:</span>
                    <strong class="text-nowrap text-end" style="font-size:1.35rem;color:var(--primary);">
                        Rp {{ number_format((float) $booking->total_amount, 0, ',', '.') }}
                    </strong>
                </div>
            </div>
        </div>

        <!-- Payment History -->
        <div class="pt-4">
            <h6 class="fw-bold text-dark mb-3" style="font-size:.9rem;">Riwayat Pembayaran Booking Ini</h6>
            <div class="d-flex flex-column gap-2" style="font-size:.8rem;">
                @forelse($booking->payments as $pay)
                    <div class="p-3 rounded-3 d-flex align-items-center justify-content-between" style="background:#f8fafc;border:1px solid #e2e8f0;">
                        <div>
                            <strong class="text-dark d-block text-nowrap">Rp {{ number_format((float) $pay->amount, 0, ',', '.') }} ({{ $pay->payment_method->label() }})</strong>
                            <span class="text-muted" style="font-size:.72rem;">Waktu Bayar: {{ $pay->paid_at ? $pay->paid_at->format('d M Y, H:i') : 'Menunggu upload' }}</span>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <span class="badge rounded-pill" style="{{ $pay->status->value === 'paid' ? 'background:#dcfce7;color:#15803d;' : 'background:#fef3c7;color:#92400e;' }}font-size:.72rem;">
                                {{ $pay->status->label() }}
                            </span>
                            @if($pay->proof_path)
                                <a href="{{ asset('storage/' . $pay->proof_path) }}" target="_blank" class="btn btn-sm btn-light border fw-semibold" style="font-size:.72rem;">
                                    Lihat Bukti
                                </a>
                            @endif
                        </div>
                    </div>
                @empty
                    <p class="text-muted mb-0" style="font-size:.8rem;">Belum ada catatan pembayaran.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
@if($booking->has_pickup_coordinates || $booking->has_return_coordinates)
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const pickupLat = {{ $booking->pickup_latitude ?? 'null' }};
    const pickupLng = {{ $booking->pickup_longitude ?? 'null' }};
    const returnLat = {{ $booking->return_latitude ?? 'null' }};
    const returnLng = {{ $booking->return_longitude ?? 'null' }};

    const mapCenter = pickupLat ? [pickupLat, pickupLng] : [returnLat, returnLng];
    const map = L.map('admin-booking-map').setView(mapCenter, 13);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '© OpenStreetMap'
    }).addTo(map);

    const bounds = [];

    if (pickupLat && pickupLng) {
        L.marker([pickupLat, pickupLng]).addTo(map)
            .bindPopup('<strong>📍 Penjemputan</strong><br>{{ addslashes($booking->pickup_address) }}');
        bounds.push([pickupLat, pickupLng]);
    }

    if (returnLat && returnLng) {
        L.marker([returnLat, returnLng]).addTo(map)
            .bindPopup('<strong>🏁 Pengembalian</strong><br>{{ addslashes($booking->return_address) }}');
        bounds.push([returnLat, returnLng]);
    }

    if (bounds.length > 1) {
        map.fitBounds(bounds, { padding: [40, 40] });
    }
});
</script>
@endif
@endpush
