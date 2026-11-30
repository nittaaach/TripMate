@extends('layouts.customer')

@section('title', 'Detail Booking ' . $booking->booking_code . ' – TripMate')

@push('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>
<style>
.leaflet-container { z-index: 10 !important; font-family: inherit; }
.bk-card {
    background: var(--surface-lowest); border: 1px solid var(--outline-variant);
    border-radius: 16px; overflow: hidden;
}
.bk-section { padding: 1.5rem; border-bottom: 1px solid var(--outline-variant); }
.bk-section:last-child { border-bottom: none; }
.bk-label { font-size: 11px; font-weight: 600; color: var(--on-surface-variant); text-transform: uppercase; letter-spacing: .06em; margin-bottom: 3px; display: block; }
.bk-value { font-size: 14px; font-weight: 600; color: var(--on-surface); }
.bk-addr-box {
    background: var(--surface-container-low); border: 1px solid var(--outline-variant);
    border-radius: 12px; padding: 1rem; height: 100%;
}
.bk-price-row { display: flex; align-items: center; justify-content: space-between; font-size: 13px; padding: .3rem 0; }
.status-pill {
    display: inline-flex; align-items: center; gap: 6px;
    padding: .35rem 1rem; border-radius: 999px; font-size: 12px; font-weight: 700;
}
</style>
@endpush

@section('content')
<div style="max-width:960px;margin:0 auto;">

    {{-- Top Nav --}}
    <div class="d-flex align-items-center justify-content-between mb-4">
        <a href="{{ route('customer.bookings.index') }}"
           style="color:var(--primary);text-decoration:none;font-size:14px;font-weight:600;display:inline-flex;align-items:center;gap:4px;">
            <span class="material-symbols-outlined" style="font-size:18px;">arrow_back</span>
            Kembali ke Riwayat Pesanan
        </a>
        @if($booking->status->value === 'pending')
            <form action="{{ route('customer.bookings.cancel', $booking) }}" method="POST"
                  onsubmit="return confirm('Batalkan booking ini?');">
                @csrf
                <button type="submit"
                        style="height:36px;padding:0 1rem;background:transparent;border:1px solid var(--error);border-radius:8px;color:var(--error);font-size:13px;font-weight:600;cursor:pointer;display:inline-flex;align-items:center;gap:6px;">
                    <span class="material-symbols-outlined" style="font-size:16px;">cancel</span>
                    Batalkan Booking
                </button>
            </form>
        @endif
    </div>

    <div class="bk-card mb-4">

        {{-- Card Header --}}
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 p-4"
             style="background:var(--surface-container-low);border-bottom:1px solid var(--outline-variant);">
            <div>
                <span class="bk-label">Nomor Booking</span>
                <h2 style="font-family:var(--font-heading);font-size:24px;font-weight:800;color:var(--on-surface);font-variant-numeric:tabular-nums;margin:0 0 2px;">
                    {{ $booking->booking_code }}
                </h2>
                <span style="font-size:12px;color:var(--on-surface-variant);">
                    Dibuat pada: {{ $booking->created_at->format('d M Y, H:i') }} WIB
                </span>
            </div>
            <div class="text-md-end">
                <span class="bk-label d-block mb-1">Status Reservasi</span>
                @php
                    $stPill = match($booking->status->value) {
                        'pending'   => 'background:rgba(245,158,11,.12);color:#92400e;',
                        'confirmed' => 'background:rgba(0,96,69,.12);color:#005035;',
                        'ongoing'   => 'background:rgba(99,102,241,.12);color:#3730a3;',
                        'completed' => 'background:rgba(0,96,69,.1);color:#006045;',
                        'cancelled' => 'background:rgba(186,26,26,.1);color:#ba1a1a;',
                        default     => 'background:var(--surface-container);color:var(--on-surface-variant);',
                    };
                @endphp
                <span class="status-pill" style="{{ $stPill }}">
                    @if($booking->status->value === 'ongoing')
                        <span style="width:8px;height:8px;border-radius:50%;background:currentColor;animation:pulse 1.5s infinite;"></span>
                    @endif
                    {{ $booking->status->label() }}
                </span>
            </div>
        </div>

        {{-- Vehicle Info --}}
        <div class="bk-section d-flex flex-column flex-sm-row align-items-start align-items-sm-center justify-content-between gap-3">
            <div class="d-flex align-items-center gap-3">
                <div style="width:80px;height:60px;border-radius:10px;overflow:hidden;background:var(--surface-container-low);flex-shrink:0;">
                    @if($booking->vehicle->primaryImage)
                        <img src="{{ asset('storage/' . $booking->vehicle->primaryImage->image_path) }}" class="w-100 h-100 object-fit-cover">
                    @else
                        <div class="d-flex align-items-center justify-content-center h-100">
                            <span class="material-symbols-outlined" style="font-size:28px;color:var(--on-surface-variant);">directions_car</span>
                        </div>
                    @endif
                </div>
                <div>
                    <span style="font-size:12px;color:var(--on-surface-variant);">{{ $booking->vehicle->category->label() }}</span>
                    <h4 style="font-family:var(--font-heading);font-size:17px;font-weight:700;color:var(--on-surface);margin:2px 0 3px;">
                        {{ $booking->vehicle->brand }} {{ $booking->vehicle->model }}
                    </h4>
                    <p style="font-size:12px;color:var(--on-surface-variant);margin:0;">
                        {{ $booking->vehicle->transmission->label() }} • {{ $booking->vehicle->seats }} Kursi • {{ $booking->vehicle->year }}
                    </p>
                </div>
            </div>
            <a href="{{ route('customer.vehicles.show', $booking->vehicle) }}"
               style="color:var(--primary);text-decoration:none;font-size:13px;font-weight:600;display:inline-flex;align-items:center;gap:4px;">
                Lihat Detail Unit
                <span class="material-symbols-outlined" style="font-size:16px;">arrow_forward</span>
            </a>
        </div>

        {{-- Jadwal & Lokasi --}}
        <div class="bk-section">
            <h5 style="font-family:var(--font-heading);font-size:15px;font-weight:700;color:var(--on-surface);margin:0 0 1rem;">
                Jadwal & Lokasi Serah Terima
            </h5>
            <div class="row g-3 mb-3">
                <div class="col-12 col-md-6">
                    <div class="bk-addr-box">
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <span style="padding:2px 10px;border-radius:999px;background:rgba(0,96,69,.1);color:var(--primary);font-size:11px;font-weight:700;display:inline-flex;align-items:center;gap:4px;">
                                <span class="material-symbols-outlined" style="font-size:13px;">location_on</span>
                                Titik Penjemputan
                            </span>
                            @if($booking->has_pickup_coordinates)
                                <a href="{{ $booking->pickup_maps_url }}" target="_blank"
                                   style="color:var(--primary);text-decoration:none;font-size:11px;font-weight:600;display:inline-flex;align-items:center;gap:3px;">
                                    <span class="material-symbols-outlined" style="font-size:13px;">map</span>
                                    Maps
                                </a>
                            @endif
                        </div>
                        <span class="bk-label">WAKTU</span>
                        <div class="bk-value mb-2">{{ $booking->pickup_datetime->format('d M Y, H:i') }} WIB</div>
                        <div style="border-top:1px solid var(--outline-variant);padding-top:.6rem;margin-top:.4rem;">
                            <span class="bk-label">ALAMAT LENGKAP</span>
                            <p style="font-size:13px;color:var(--on-surface);margin:0 0 4px;line-height:1.5;">{{ $booking->pickup_address }}</p>
                            @if($booking->pickupVillage || $booking->pickupDistrict || $booking->pickupRegency || $booking->pickupProvince)
                                <p style="font-size:12px;color:var(--on-surface-variant);margin:0;">
                                    @if($booking->pickup_rt_rw)<span class="me-1">{{ $booking->pickup_rt_rw }}</span>@endif
                                    @if($booking->pickupVillage)Kel. {{ $booking->pickupVillage->name }}, @endif
                                    @if($booking->pickupDistrict)Kec. {{ $booking->pickupDistrict->name }}, @endif
                                    @if($booking->pickupRegency){{ $booking->pickupRegency->name }}, @endif
                                    @if($booking->pickupProvince){{ $booking->pickupProvince->name }}@endif
                                    @if($booking->pickup_postal_code) {{ $booking->pickup_postal_code }}@endif
                                </p>
                            @endif
                            @if($booking->has_pickup_coordinates)
                                <span style="font-size:11px;font-family:monospace;color:var(--on-surface-variant);">
                                    {{ $booking->pickup_latitude }}, {{ $booking->pickup_longitude }}
                                </span>
                            @endif
                        </div>
                    </div>
                </div>
                <div class="col-12 col-md-6">
                    <div class="bk-addr-box">
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <span style="padding:2px 10px;border-radius:999px;background:rgba(0,96,69,.08);color:var(--primary-container);font-size:11px;font-weight:700;display:inline-flex;align-items:center;gap:4px;">
                                <span class="material-symbols-outlined" style="font-size:13px;">flag</span>
                                Titik Pengembalian
                            </span>
                            @if($booking->has_return_coordinates)
                                <a href="{{ $booking->return_maps_url }}" target="_blank"
                                   style="color:var(--primary);text-decoration:none;font-size:11px;font-weight:600;display:inline-flex;align-items:center;gap:3px;">
                                    <span class="material-symbols-outlined" style="font-size:13px;">map</span>
                                    Maps
                                </a>
                            @endif
                        </div>
                        <span class="bk-label">WAKTU</span>
                        <div class="bk-value mb-2">{{ $booking->return_datetime->format('d M Y, H:i') }} WIB</div>
                        <div style="border-top:1px solid var(--outline-variant);padding-top:.6rem;margin-top:.4rem;">
                            <span class="bk-label">ALAMAT LENGKAP</span>
                            <p style="font-size:13px;color:var(--on-surface);margin:0 0 4px;line-height:1.5;">{{ $booking->return_address }}</p>
                            @if($booking->returnVillage || $booking->returnDistrict || $booking->returnRegency || $booking->returnProvince)
                                <p style="font-size:12px;color:var(--on-surface-variant);margin:0;">
                                    @if($booking->return_rt_rw)<span class="me-1">{{ $booking->return_rt_rw }}</span>@endif
                                    @if($booking->returnVillage)Kel. {{ $booking->returnVillage->name }}, @endif
                                    @if($booking->returnDistrict)Kec. {{ $booking->returnDistrict->name }}, @endif
                                    @if($booking->returnRegency){{ $booking->returnRegency->name }}, @endif
                                    @if($booking->returnProvince){{ $booking->returnProvince->name }}@endif
                                    @if($booking->return_postal_code) {{ $booking->return_postal_code }}@endif
                                </p>
                            @endif
                            @if($booking->has_return_coordinates)
                                <span style="font-size:11px;font-family:monospace;color:var(--on-surface-variant);">
                                    {{ $booking->return_latitude }}, {{ $booking->return_longitude }}
                                </span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            {{-- Map --}}
            @if($booking->has_pickup_coordinates || $booking->has_return_coordinates)
                <div>
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span style="font-size:12px;font-weight:600;color:var(--on-surface-variant);">Visualisasi Peta Serah Terima</span>
                        <span style="font-size:11px;color:var(--on-surface-variant);">
                            <span style="color:var(--primary);">●</span> Penjemputan &bull; <span style="color:#3b82f6;">●</span> Pengembalian
                        </span>
                    </div>
                    <div id="booking-detail-map" class="w-100 rounded-3" style="height:260px;border:1px solid var(--outline-variant);"></div>
                </div>
            @endif
        </div>

        {{-- Rincian Tarif --}}
        <div class="bk-section">
            <h5 style="font-family:var(--font-heading);font-size:15px;font-weight:700;color:var(--on-surface);margin:0 0 1rem;">
                Rincian Tarif & Tagihan
            </h5>
            <div class="p-3 rounded-3" style="background:var(--surface-container-low);border:1px solid var(--outline-variant);">
                <div class="bk-price-row">
                    <span style="color:var(--on-surface-variant);">Tarif Sewa Harian:</span>
                    <span style="font-weight:600;color:var(--on-surface);">Rp {{ number_format((float) $booking->daily_rate_snapshot, 0, ',', '.') }}</span>
                </div>
                <div class="bk-price-row">
                    <span style="color:var(--on-surface-variant);">Durasi Sewa:</span>
                    <span style="font-weight:600;color:var(--on-surface);">{{ $booking->rental_days }} Hari</span>
                </div>
                <div class="bk-price-row">
                    <span style="color:var(--on-surface-variant);">Subtotal Sewa:</span>
                    <span style="font-weight:600;color:var(--on-surface);">Rp {{ number_format((float) $booking->subtotal, 0, ',', '.') }}</span>
                </div>
                @if($booking->additional_fee > 0)
                    <div class="bk-price-row">
                        <span style="color:var(--on-surface-variant);">Biaya Tambahan (Layanan Sopir):</span>
                        <span style="font-weight:600;color:var(--primary);">+ Rp {{ number_format((float) $booking->additional_fee, 0, ',', '.') }}</span>
                    </div>
                @endif
                @if($booking->discount_amount > 0)
                    <div class="bk-price-row">
                        <span style="color:var(--on-surface-variant);">Diskon:</span>
                        <span style="font-weight:600;color:#15803d;">- Rp {{ number_format((float) $booking->discount_amount, 0, ',', '.') }}</span>
                    </div>
                @endif
                <div class="bk-price-row" style="border-top:1px solid var(--outline-variant);padding-top:.6rem;margin-top:.3rem;">
                    <span style="color:var(--on-surface-variant);">Deposit Jaminan (Dikembalikan):</span>
                    <span style="font-weight:600;color:var(--on-surface);">Rp {{ number_format((float) $booking->deposit_amount, 0, ',', '.') }}</span>
                </div>
                <div style="display:flex;align-items:baseline;justify-content:space-between;border-top:1px solid var(--outline-variant);padding-top:.75rem;margin-top:.5rem;">
                    <span style="font-weight:700;font-size:14px;color:var(--on-surface);">Total Pembayaran:</span>
                    <span style="font-family:var(--font-heading);font-size:24px;font-weight:800;color:var(--primary-container);">
                        Rp {{ number_format((float) $booking->total_amount, 0, ',', '.') }}
                    </span>
                </div>
            </div>
        </div>

        {{-- Payment Status Section --}}
        @if($booking->latestPayment)
            <div class="bk-section">
                <h5 style="font-family:var(--font-heading);font-size:15px;font-weight:700;color:var(--on-surface);margin:0 0 1rem;">
                    Status Pembayaran
                </h5>
                <div class="d-flex align-items-center justify-content-between p-3 rounded-3"
                     style="background:{{ $booking->latestPayment->status->value === 'approved' ? 'rgba(0,96,69,.08)' : 'rgba(245,158,11,.08)' }};border:1px solid {{ $booking->latestPayment->status->value === 'approved' ? 'rgba(0,96,69,.2)' : 'rgba(245,158,11,.2)' }};">
                    <div>
                        <span style="font-size:12px;color:var(--on-surface-variant);">Status Verifikasi</span>
                        <div style="font-weight:700;font-size:14px;color:var(--on-surface);">{{ $booking->latestPayment->status->label() }}</div>
                    </div>
                    @if($booking->latestPayment->proof_path)
                        <a href="{{ asset('storage/' . $booking->latestPayment->proof_path) }}" target="_blank"
                           style="height:36px;padding:0 1rem;background:var(--surface-lowest);border:1px solid var(--outline-variant);border-radius:8px;font-size:12px;font-weight:600;color:var(--on-surface);text-decoration:none;display:inline-flex;align-items:center;gap:5px;">
                            <span class="material-symbols-outlined" style="font-size:16px;">receipt</span>
                            Lihat Bukti
                        </a>
                    @endif
                </div>
            </div>
        @endif

        {{-- Action Footer --}}
        <div class="bk-section d-flex flex-column flex-sm-row align-items-start align-items-sm-center justify-content-between gap-3">
            <div>
                @if($booking->status->value === 'pending')
                    <div class="d-flex align-items-center gap-2" style="color:#92400e;">
                        <span class="material-symbols-outlined" style="font-size:18px;">schedule</span>
                        <span style="font-size:13px;font-weight:600;">Menunggu pembayaran. Unit ditahan maksimal 24 jam.</span>
                    </div>
                @elseif($booking->status->value === 'confirmed')
                    <div class="d-flex align-items-center gap-2" style="color:var(--primary);">
                        <span class="material-symbols-outlined" style="font-size:18px;">check_circle</span>
                        <span style="font-size:13px;font-weight:600;">Pembayaran terverifikasi. Unit siap untuk jadwal Anda.</span>
                    </div>
                @elseif($booking->status->value === 'ongoing')
                    <div class="d-flex align-items-center gap-2" style="color:#6d28d9;">
                        <span class="material-symbols-outlined" style="font-size:18px;">directions_car</span>
                        <span style="font-size:13px;font-weight:600;">Kendaraan sedang dalam masa sewa aktif. Selamat menikmati perjalanan!</span>
                    </div>
                @elseif($booking->status->value === 'completed')
                    <div class="d-flex align-items-center gap-2" style="color:var(--on-surface-variant);">
                        <span class="material-symbols-outlined" style="font-size:18px;">task_alt</span>
                        <span style="font-size:13px;">Penyewaan telah selesai. Berikan penilaian Anda untuk armada ini.</span>
                    </div>
                @endif
            </div>

            <div class="d-flex align-items-center gap-2">
                @if($booking->status->value === 'pending')
                    <a href="{{ route('customer.bookings.payment', $booking) }}"
                       style="height:44px;padding:0 1.25rem;background:var(--primary-container);color:var(--on-primary);border-radius:10px;font-size:14px;font-weight:700;text-decoration:none;display:inline-flex;align-items:center;gap:8px;transition:background .2s;"
                       onmouseover="this.style.background='var(--primary)'" onmouseout="this.style.background='var(--primary-container)'">
                        <span class="material-symbols-outlined" style="font-size:18px;">upload</span>
                        Unggah Bukti Pembayaran
                    </a>
                @endif
                @if($booking->status->value === 'completed')
                    @if(!$booking->review)
                        <a href="{{ route('customer.bookings.review.create', $booking) }}"
                           style="height:44px;padding:0 1.25rem;background:var(--primary-fixed);color:var(--on-primary-fixed-variant);border-radius:10px;font-size:14px;font-weight:700;text-decoration:none;display:inline-flex;align-items:center;gap:8px;">
                            <span class="material-symbols-outlined" style="font-size:18px;">star</span>
                            Beri Ulasan & Rating
                        </a>
                    @else
                        <div class="d-flex align-items-center gap-2 px-3 py-2 rounded-3" style="background:rgba(0,96,69,.08);">
                            <span class="material-symbols-outlined" style="font-size:18px;color:var(--primary);">star</span>
                            <span style="font-size:13px;font-weight:600;color:var(--primary);">
                                Ulasan Diberikan ({{ $booking->review->rating }}/5)
                            </span>
                        </div>
                    @endif
                @endif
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
    const map = L.map('booking-detail-map').setView(mapCenter, 13);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { maxZoom: 19, attribution: '© OpenStreetMap' }).addTo(map);
    const bounds = [];
    if (pickupLat && pickupLng) {
        L.marker([pickupLat, pickupLng]).addTo(map).bindPopup('<strong>📍 Penjemputan</strong><br>{{ addslashes($booking->pickup_address) }}');
        bounds.push([pickupLat, pickupLng]);
    }
    if (returnLat && returnLng) {
        L.marker([returnLat, returnLng]).addTo(map).bindPopup('<strong>🏁 Pengembalian</strong><br>{{ addslashes($booking->return_address) }}');
        bounds.push([returnLat, returnLng]);
    }
    if (bounds.length > 1) map.fitBounds(bounds, { padding: [50, 50] });
});
</script>
@endif
@endpush
