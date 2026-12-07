@extends('layouts.admin')

@section('title', 'Detail Booking ' . $booking->booking_code . ' — Admin TripMate')
@section('page_title', 'Detail Booking: ' . $booking->booking_code)
@section('page_subtitle', 'Verifikasi detail pelanggan, rute penjemputan, pembayaran, dan pembaruan status sewa')

@push('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>
<style>
    .leaflet-container {
        z-index: 10 !important;
        font-family: inherit;
        border-radius: 12px;
    }
</style>
@endpush

@section('content')
<div class="mb-4">
    <a href="{{ route('admin.bookings.index') }}" class="adm-btn-ghost">
        <span class="material-symbols-outlined" style="font-size: 17px;">arrow_back</span>
        <span>Kembali ke Daftar Booking</span>
    </a>
</div>

<div class="adm-card p-4 p-md-5 mb-4">
    <!-- Top Header & Status Changer -->
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 pb-4 border-bottom" style="border-color: var(--adm-border) !important;">
        <div>
            <span class="text-uppercase fw-bold d-block mb-1" style="font-size: 11px; letter-spacing: 0.06em; color: var(--text-muted);">Kode Booking</span>
            <h2 class="fw-bold font-monospace mb-1" style="font-size: 1.65rem; color: var(--on-surface);">{{ $booking->booking_code }}</h2>
            <span style="font-size: 12.5px; color: var(--text-muted);">Dibuat: {{ $booking->created_at->format('d M Y, H:i') }} WIB</span>
        </div>

        <!-- Status Changer Form -->
        <form action="{{ route('admin.bookings.update-status', $booking) }}" method="POST"
              class="d-flex flex-wrap align-items-center gap-2 p-2 rounded-3" style="background: var(--surface-container-low); border: 1px solid var(--adm-border);">
            @csrf
            @method('PATCH')
            <label for="status" class="fw-bold mb-0 px-2" style="font-size: 13px; color: var(--on-surface);">Ubah Status:</label>
            <select name="status" id="status" class="form-select form-select-sm adm-select" style="min-width: 155px; height: 38px;">
                @foreach(\App\Enums\BookingStatus::cases() as $st)
                    <option value="{{ $st->value }}" {{ $booking->status === $st ? 'selected' : '' }}>
                        {{ $st->label() }}
                    </option>
                @endforeach
            </select>
            <button type="submit" class="adm-btn-primary" style="height: 38px; padding: 0 16px; font-size: 13px;">
                Simpan Status
            </button>
        </form>
    </div>

    <!-- Customer & Vehicle Info -->
    <div class="row g-4 py-4 border-bottom" style="border-color: var(--adm-border) !important; font-size: 13.5px;">
        <div class="col-12 col-sm-6">
            <span class="text-uppercase fw-bold d-block mb-2" style="font-size: 11px; letter-spacing: 0.06em; color: var(--text-muted);">Informasi Pelanggan</span>
            <strong class="d-block mb-1" style="font-family: var(--font-heading); font-size: 16px; color: var(--on-surface);">{{ $booking->user->name }}</strong>
            <div style="color: var(--on-surface-variant);">Email: {{ $booking->user->email }}</div>
            <div style="color: var(--on-surface-variant);">Telepon: {{ $booking->user->phone ?? '—' }}</div>
        </div>

        <div class="col-12 col-sm-6">
            <span class="text-uppercase fw-bold d-block mb-2" style="font-size: 11px; letter-spacing: 0.06em; color: var(--text-muted);">Armada Mobil</span>
            <strong class="d-block mb-1" style="font-family: var(--font-heading); font-size: 16px; color: var(--on-surface);">{{ $booking->vehicle->brand }} {{ $booking->vehicle->model }}</strong>
            <div style="color: var(--on-surface-variant);">
                Kode: <span class="font-monospace">{{ $booking->vehicle->vehicle_code }}</span> &bull; {{ $booking->vehicle->category->label() }}
            </div>
            <div style="color: var(--on-surface-variant);">{{ $booking->vehicle->seats }} Kursi &bull; Transmisi: {{ $booking->vehicle->transmission->label() }}</div>
        </div>
    </div>

    <!-- Schedule & Location -->
    <div class="py-4 border-bottom" style="border-color: var(--adm-border) !important;">
        <h6 class="fw-bold mb-3" style="font-family: var(--font-heading); font-size: 15.5px; color: var(--on-surface);">Jadwal &amp; Lokasi Serah Terima Kendaraan</h6>

        <div class="row g-3">
            <div class="col-12 col-md-6">
                <div class="p-3 rounded-3 h-100" style="background: var(--surface-container-low); border: 1px solid var(--adm-border); font-size: 13px;">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="adm-pill" style="background: #dcfce7; color: #166534;">
                            <span class="material-symbols-outlined" style="font-size: 14px;">location_on</span>
                            Penjemputan
                        </span>
                        @if($booking->has_pickup_coordinates)
                            <a href="{{ $booking->pickup_maps_url }}" target="_blank" class="fw-semibold text-decoration-none d-inline-flex align-items-center gap-1" style="color: var(--primary); font-size: 12px;">
                                <span>Google Maps</span>
                                <span class="material-symbols-outlined" style="font-size: 14px;">open_in_new</span>
                            </a>
                        @endif
                    </div>
                    <div class="mb-2">
                        <span class="d-block" style="font-size: 11px; color: var(--text-muted); font-weight: 600;">WAKTU</span>
                        <strong style="color: var(--on-surface);">{{ $booking->pickup_datetime->format('d M Y, H:i') }} WIB</strong>
                    </div>
                    <div class="pt-2 border-top" style="border-color: var(--adm-border) !important;">
                        <span class="d-block" style="font-size: 11px; color: var(--text-muted); font-weight: 600;">ALAMAT LENGKAP</span>
                        <p class="mb-1" style="color: var(--on-surface); line-height: 1.55;">{{ $booking->pickup_address }}</p>
                        @if($booking->pickup_rt_rw || $booking->pickupVillage || $booking->pickupDistrict || $booking->pickupRegency || $booking->pickupProvince)
                            <p class="mb-1" style="color: var(--text-muted); font-size: 12px;">
                                @if($booking->pickup_rt_rw)<span class="me-1">{{ $booking->pickup_rt_rw }},</span>@endif
                                @if($booking->pickupVillage)<span>Kel. {{ $booking->pickupVillage->name }},</span>@endif
                                @if($booking->pickupDistrict)<span>Kec. {{ $booking->pickupDistrict->name }},</span>@endif
                                @if($booking->pickupRegency)<span>{{ $booking->pickupRegency->name }},</span>@endif
                                @if($booking->pickupProvince)<span>{{ $booking->pickupProvince->name }}</span>@endif
                                @if($booking->pickup_postal_code)<span> {{ $booking->pickup_postal_code }}</span>@endif
                            </p>
                        @endif
                        @if($booking->has_pickup_coordinates)
                            <span class="font-monospace" style="font-size: 11px; color: var(--text-muted);">
                                Lat: {{ $booking->pickup_latitude }}, Lng: {{ $booking->pickup_longitude }}
                            </span>
                        @endif
                    </div>
                </div>
            </div>

            <div class="col-12 col-md-6">
                <div class="p-3 rounded-3 h-100" style="background: var(--surface-container-low); border: 1px solid var(--adm-border); font-size: 13px;">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="adm-pill" style="background: #e0f2fe; color: #0369a1;">
                            <span class="material-symbols-outlined" style="font-size: 14px;">flag</span>
                            Pengembalian
                        </span>
                        @if($booking->has_return_coordinates)
                            <a href="{{ $booking->return_maps_url }}" target="_blank" class="fw-semibold text-decoration-none d-inline-flex align-items-center gap-1" style="color: var(--primary); font-size: 12px;">
                                <span>Google Maps</span>
                                <span class="material-symbols-outlined" style="font-size: 14px;">open_in_new</span>
                            </a>
                        @endif
                    </div>
                    <div class="mb-2">
                        <span class="d-block" style="font-size: 11px; color: var(--text-muted); font-weight: 600;">WAKTU</span>
                        <strong style="color: var(--on-surface);">{{ $booking->return_datetime->format('d M Y, H:i') }} WIB</strong>
                    </div>
                    <div class="pt-2 border-top" style="border-color: var(--adm-border) !important;">
                        <span class="d-block" style="font-size: 11px; color: var(--text-muted); font-weight: 600;">ALAMAT LENGKAP</span>
                        <p class="mb-1" style="color: var(--on-surface); line-height: 1.55;">{{ $booking->return_address }}</p>
                        @if($booking->return_rt_rw || $booking->returnVillage || $booking->returnDistrict || $booking->returnRegency || $booking->returnProvince)
                            <p class="mb-1" style="color: var(--text-muted); font-size: 12px;">
                                @if($booking->return_rt_rw)<span class="me-1">{{ $booking->return_rt_rw }},</span>@endif
                                @if($booking->returnVillage)<span>Kel. {{ $booking->returnVillage->name }},</span>@endif
                                @if($booking->returnDistrict)<span>Kec. {{ $booking->returnDistrict->name }},</span>@endif
                                @if($booking->returnRegency)<span>{{ $booking->returnRegency->name }},</span>@endif
                                @if($booking->returnProvince)<span>{{ $booking->returnProvince->name }}</span>@endif
                                @if($booking->return_postal_code)<span> {{ $booking->return_postal_code }}</span>@endif
                            </p>
                        @endif
                        @if($booking->has_return_coordinates)
                            <span class="font-monospace" style="font-size: 11px; color: var(--text-muted);">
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
                <div id="admin-booking-map" class="w-100 border" style="height: 260px; border-color: var(--adm-border) !important;"></div>
            </div>
        @endif
    </div>

    <!-- Snapshot Table -->
    <div class="py-4 border-bottom" style="border-color: var(--adm-border) !important;">
        <h6 class="fw-bold mb-3" style="font-family: var(--font-heading); font-size: 15.5px; color: var(--on-surface);">Snapshot Tarif Transaksi</h6>
        <div class="p-3 rounded-3" style="background: var(--surface-container-low); border: 1px solid var(--adm-border); font-size: 13.5px;">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <span style="color: var(--text-muted);">Tarif Sewa Harian:</span>
                <strong style="color: var(--on-surface);">Rp {{ number_format((float) $booking->daily_rate_snapshot, 0, ',', '.') }}</strong>
            </div>
            <div class="d-flex align-items-center justify-content-between mb-2">
                <span style="color: var(--text-muted);">Durasi Sewa:</span>
                <strong style="color: var(--on-surface);">{{ $booking->rental_days }} Hari</strong>
            </div>
            <div class="d-flex align-items-center justify-content-between mb-2">
                <span style="color: var(--text-muted);">Subtotal:</span>
                <strong style="color: var(--on-surface);">Rp {{ number_format((float) $booking->subtotal, 0, ',', '.') }}</strong>
            </div>
            @if($booking->additional_fee > 0)
                <div class="d-flex align-items-center justify-content-between mb-2" style="color: var(--primary);">
                    <span>Biaya Tambahan (Sopir):</span>
                    <strong>+ Rp {{ number_format((float) $booking->additional_fee, 0, ',', '.') }}</strong>
                </div>
            @endif
            <div class="d-flex align-items-center justify-content-between pt-2 mb-2 border-top" style="border-color: var(--adm-border) !important; color: var(--on-surface-variant);">
                <span>Deposit Jaminan:</span>
                <strong>Rp {{ number_format((float) $booking->deposit_amount, 0, ',', '.') }}</strong>
            </div>
            <div class="pt-2 border-top d-flex align-items-baseline justify-content-between gap-2" style="border-color: var(--adm-border) !important;">
                <span class="fw-bold" style="font-size: 14.5px; color: var(--on-surface);">Total Pembayaran:</span>
                <strong style="font-family: var(--font-heading); font-size: 22px; color: var(--primary);">
                    Rp {{ number_format((float) $booking->total_amount, 0, ',', '.') }}
                </strong>
            </div>
        </div>
    </div>

    <!-- Payment History -->
    <div class="pt-4">
        <h6 class="fw-bold mb-3" style="font-family: var(--font-heading); font-size: 15.5px; color: var(--on-surface);">Riwayat Pembayaran Booking Ini</h6>
        <div class="d-flex flex-column gap-2" style="font-size: 13px;">
            @forelse($booking->payments as $pay)
                <div class="p-3 rounded-3 d-flex flex-wrap align-items-center justify-content-between gap-2" style="background: var(--surface-container-low); border: 1px solid var(--adm-border);">
                    <div>
                        <strong class="d-block" style="font-family: var(--font-heading); color: var(--on-surface);">
                            Rp {{ number_format((float) $pay->amount, 0, ',', '.') }} ({{ $pay->payment_method->label() }})
                        </strong>
                        <span style="font-size: 12px; color: var(--text-muted);">
                            Waktu Bayar: {{ $pay->paid_at ? $pay->paid_at->format('d M Y, H:i') : 'Menunggu upload' }}
                        </span>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <span class="adm-pill" style="{{ $pay->status->value === 'paid' ? 'background: #dcfce7; color: #166534;' : 'background: #fef3c7; color: #92400e;' }}">
                            {{ $pay->status->label() }}
                        </span>
                        @if($pay->proof_path)
                            <a href="{{ asset('storage/' . $pay->proof_path) }}" target="_blank" class="adm-btn-ghost" style="padding: 5px 12px; font-size: 12px;">
                                Lihat Bukti
                            </a>
                        @endif
                    </div>
                </div>
            @empty
                <p class="mb-0" style="font-size: 13px; color: var(--text-muted);">Belum ada catatan pembayaran.</p>
            @endforelse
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
