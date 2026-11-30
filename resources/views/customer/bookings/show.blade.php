@extends('layouts.customer')

@section('title', 'Detail Booking ' . $booking->booking_code . ' – TripMate')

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
<div class="row justify-content-center">
    <div class="col-12 col-lg-10">
        <div class="d-flex align-items-center justify-content-between mb-4">
            <a href="{{ route('customer.bookings.index') }}" class="text-decoration-none fw-semibold" style="color:var(--primary);font-size:.875rem;">
                <i class="fas fa-arrow-left me-1"></i>Kembali ke Riwayat Pesanan
            </a>

            @if($booking->status->value === 'pending')
                <form action="{{ route('customer.bookings.cancel', $booking) }}" method="POST" onsubmit="return confirm('Batalkan booking ini?');">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-outline-danger fw-semibold" style="border-radius:8px;">
                        <i class="fas fa-times-circle me-1"></i>Batalkan Booking
                    </button>
                </form>
            @endif
        </div>

        <!-- Booking Summary Card -->
        <div class="card border-0 shadow-sm p-4 p-md-5 mb-4" style="border-radius:20px;">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 pb-4 border-bottom">
                <div>
                    <span class="text-muted fw-semibold text-uppercase" style="font-size:.75rem;letter-spacing:.05em;">Nomor Booking</span>
                    <h2 class="fw-bold font-monospace text-dark mb-0" style="font-size:1.75rem;">{{ $booking->booking_code }}</h2>
                    <span class="text-muted" style="font-size:.75rem;">Dibuat pada: {{ $booking->created_at->format('d M Y, H:i') }} WIB</span>
                </div>

                <div class="text-md-end">
                    <span class="text-muted d-block mb-1" style="font-size:.75rem;">Status Reservasi</span>
                    @php
                        $badgeStyle = match($booking->status->value) {
                            'pending' => 'background:#fef3c7;color:#92400e;',
                            'confirmed' => 'background:#dbeafe;color:#1e40af;',
                            'ongoing' => 'background:#f3e8ff;color:#6b21a8;',
                            'completed' => 'background:#dcfce7;color:#15803d;',
                            'cancelled' => 'background:#fee2e2;color:#991b1b;',
                            default => 'background:#f1f5f9;color:#475569;'
                        };
                    @endphp
                    <span class="badge rounded-pill px-3 py-2" style="{{ $badgeStyle }}font-size:.8rem;font-weight:700;">
                        {{ $booking->status->label() }}
                    </span>
                </div>
            </div>

            <!-- Vehicle Info -->
            <div class="py-4 border-bottom d-flex flex-column flex-sm-row align-items-start align-items-sm-center justify-content-between gap-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="overflow-hidden rounded-3 flex-shrink-0" style="width:80px;height:60px;background:#f1f5f9;">
                        @if($booking->vehicle->primaryImage)
                            <img src="{{ asset('storage/' . $booking->vehicle->primaryImage->image_path) }}" class="w-100 h-100 object-fit-cover">
                        @else
                            <div class="d-flex align-items-center justify-content-center h-100">
                                <i class="fas fa-car text-muted" style="font-size:1.5rem;"></i>
                            </div>
                        @endif
                    </div>
                    <div>
                        <h4 class="fw-bold text-dark mb-1" style="font-size:1.15rem;">{{ $booking->vehicle->brand }} {{ $booking->vehicle->model }}</h4>
                        <p class="text-muted mb-0" style="font-size:.8rem;">{{ $booking->vehicle->category->label() }} &bull; {{ $booking->vehicle->transmission->label() }} &bull; {{ $booking->vehicle->seats }} Kursi</p>
                    </div>
                </div>
                <a href="{{ route('customer.vehicles.show', $booking->vehicle) }}" class="fw-semibold text-decoration-none" style="color:var(--primary);font-size:.85rem;">
                    Lihat Detail Unit <i class="fas fa-arrow-right ms-1"></i>
                </a>
            </div>

            <!-- Rental Dates & Addresses -->
            <div class="py-4 border-bottom">
                <h5 class="fw-bold text-dark mb-3" style="font-size:.95rem;">Jadwal & Lokasi Serah Terima Kendaraan</h5>

                <div class="row g-3">
                    <!-- Penjemputan -->
                    <div class="col-12 col-md-6">
                        <div class="p-3 rounded-3 h-100" style="background:#f8fafc;border:1px solid #e2e8f0;">
                            <div class="d-flex align-items-center justify-content-between mb-2">
                                <span class="badge rounded-pill bg-success-subtle text-success fw-bold" style="font-size:.7rem;">
                                    <i class="fas fa-map-marker-alt me-1"></i>Titik Penjemputan
                                </span>
                                @if($booking->has_pickup_coordinates)
                                    <a href="{{ $booking->pickup_maps_url }}" target="_blank" class="fw-semibold text-decoration-none" style="color:var(--primary);font-size:.75rem;">
                                        Google Maps <i class="fas fa-external-link-alt ms-1"></i>
                                    </a>
                                @endif
                            </div>
                            <div class="mb-2">
                                <span class="text-muted d-block" style="font-size:.7rem;">WAKTU</span>
                                <strong class="text-dark" style="font-size:.85rem;">{{ $booking->pickup_datetime->format('d M Y, H:i') }} WIB</strong>
                            </div>
                            <div class="pt-2 border-top border-slate-200">
                                <span class="text-muted d-block" style="font-size:.7rem;">ALAMAT LENGKAP</span>
                                <p class="text-dark mb-1" style="font-size:.8rem;line-height:1.5;">{{ $booking->pickup_address }}</p>
                                @if($booking->pickup_rt_rw || $booking->pickupVillage || $booking->pickupDistrict || $booking->pickupRegency || $booking->pickupProvince)
                                    <p class="text-muted mb-1" style="font-size:.75rem;">
                                        @if($booking->pickup_rt_rw)<span class="me-2">{{ $booking->pickup_rt_rw }}</span>@endif
                                        @if($booking->pickupVillage)<span>Kel. {{ $booking->pickupVillage->name }}, </span>@endif
                                        @if($booking->pickupDistrict)<span>Kec. {{ $booking->pickupDistrict->name }}, </span>@endif
                                        @if($booking->pickupRegency)<span>{{ $booking->pickupRegency->name }}, </span>@endif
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

                    <!-- Pengembalian -->
                    <div class="col-12 col-md-6">
                        <div class="p-3 rounded-3 h-100" style="background:#f8fafc;border:1px solid #e2e8f0;">
                            <div class="d-flex align-items-center justify-content-between mb-2">
                                <span class="badge rounded-pill bg-primary-subtle text-primary fw-bold" style="font-size:.7rem;">
                                    <i class="fas fa-flag-checkered me-1"></i>Titik Pengembalian
                                </span>
                                @if($booking->has_return_coordinates)
                                    <a href="{{ $booking->return_maps_url }}" target="_blank" class="fw-semibold text-decoration-none" style="color:var(--primary);font-size:.75rem;">
                                        Google Maps <i class="fas fa-external-link-alt ms-1"></i>
                                    </a>
                                @endif
                            </div>
                            <div class="mb-2">
                                <span class="text-muted d-block" style="font-size:.7rem;">WAKTU</span>
                                <strong class="text-dark" style="font-size:.85rem;">{{ $booking->return_datetime->format('d M Y, H:i') }} WIB</strong>
                            </div>
                            <div class="pt-2 border-top border-slate-200">
                                <span class="text-muted d-block" style="font-size:.7rem;">ALAMAT LENGKAP</span>
                                <p class="text-dark mb-1" style="font-size:.8rem;line-height:1.5;">{{ $booking->return_address }}</p>
                                @if($booking->return_rt_rw || $booking->returnVillage || $booking->returnDistrict || $booking->returnRegency || $booking->returnProvince)
                                    <p class="text-muted mb-1" style="font-size:.75rem;">
                                        @if($booking->return_rt_rw)<span class="me-2">{{ $booking->return_rt_rw }}</span>@endif
                                        @if($booking->returnVillage)<span>Kel. {{ $booking->returnVillage->name }}, </span>@endif
                                        @if($booking->returnDistrict)<span>Kec. {{ $booking->returnDistrict->name }}, </span>@endif
                                        @if($booking->returnRegency)<span>{{ $booking->returnRegency->name }}, </span>@endif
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

                <!-- Interactive Map Display -->
                @if($booking->has_pickup_coordinates || $booking->has_return_coordinates)
                    <div class="mt-3">
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <span class="fw-bold text-secondary" style="font-size:.8rem;">Visualisasi Peta Serah Terima:</span>
                            <span class="text-muted" style="font-size:.75rem;">Hijau: Penjemputan &bull; Biru: Pengembalian</span>
                        </div>
                        <div id="booking-detail-map" class="w-100 rounded-3 border" style="height:280px;border-color:#e2e8f0!important;"></div>
                    </div>
                @endif
            </div>

            <!-- Price Snapshot Table (Strictly Horizontally Aligned) -->
            <div class="py-4 border-bottom">
                <h5 class="fw-bold text-dark mb-3" style="font-size:.95rem;">Rincian Tarif & Tagihan (Snapshot)</h5>
                <div class="p-3 rounded-3" style="background:#f8fafc;border:1px solid #e2e8f0;font-size:.82rem;">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="text-muted">Tarif Sewa Harian Snapshot:</span>
                        <strong class="text-dark text-nowrap">Rp {{ number_format((float) $booking->daily_rate_snapshot, 0, ',', '.') }}</strong>
                    </div>
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="text-muted">Durasi Sewa:</span>
                        <strong class="text-dark text-nowrap">{{ $booking->rental_days }} Hari</strong>
                    </div>
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="text-muted">Subtotal Sewa:</span>
                        <strong class="text-dark text-nowrap">Rp {{ number_format((float) $booking->subtotal, 0, ',', '.') }}</strong>
                    </div>
                    @if($booking->additional_fee > 0)
                        <div class="d-flex align-items-center justify-content-between mb-2 text-primary">
                            <span>Biaya Tambahan (Layanan Sopir):</span>
                            <strong class="text-nowrap">+ Rp {{ number_format((float) $booking->additional_fee, 0, ',', '.') }}</strong>
                        </div>
                    @endif
                    @if($booking->discount_amount > 0)
                        <div class="d-flex align-items-center justify-content-between mb-2 text-success">
                            <span>Diskon:</span>
                            <strong class="text-nowrap">- Rp {{ number_format((float) $booking->discount_amount, 0, ',', '.') }}</strong>
                        </div>
                    @endif
                    <div class="d-flex align-items-center justify-content-between pt-2 border-top text-secondary">
                        <span>Deposit Jaminan (Dikembalikan setelah sewa):</span>
                        <strong class="text-nowrap">Rp {{ number_format((float) $booking->deposit_amount, 0, ',', '.') }}</strong>
                    </div>
                    <div class="pt-2 border-top d-flex align-items-baseline justify-content-between gap-2" style="white-space:nowrap;">
                        <span class="fw-bold text-dark text-nowrap" style="font-size:.9rem;">Total Pembayaran:</span>
                        <span class="fw-bold text-nowrap text-end" style="font-size:1.4rem;color:var(--primary);">
                            Rp {{ number_format((float) $booking->total_amount, 0, ',', '.') }}
                        </span>
                    </div>
                </div>
            </div>

            <!-- Action Section: Payment or Review -->
            <div class="pt-4 d-flex flex-column flex-sm-row align-items-center justify-content-between gap-3">
                <div>
                    @if($booking->status->value === 'pending')
                        <p class="text-warning-emphasis fw-semibold mb-0" style="font-size:.82rem;">
                            <i class="fas fa-clock me-1"></i>Menunggu pembayaran. Unit ini ditahan selama maksimal 24 jam.
                        </p>
                    @elseif($booking->status->value === 'confirmed')
                        <p class="text-success fw-semibold mb-0" style="font-size:.82rem;">
                            <i class="fas fa-check-circle me-1"></i>Pembayaran telah terverifikasi. Unit telah siap untuk jadwal Anda.
                        </p>
                    @elseif($booking->status->value === 'ongoing')
                        <p class="fw-semibold mb-0" style="font-size:.82rem;color:#7c3aed;">
                            <i class="fas fa-car me-1"></i>Kendaraan sedang dalam masa sewa aktif. Selamat menikmati perjalanan Anda!
                        </p>
                    @elseif($booking->status->value === 'completed')
                        <p class="text-muted mb-0" style="font-size:.82rem;">
                            Penyewaan telah selesai. Berikan penilaian Anda untuk armada ini.
                        </p>
                    @endif
                </div>

                <div class="d-flex align-items-center gap-2">
                    @if($booking->status->value === 'pending')
                        <a href="{{ route('customer.bookings.payment', $booking) }}" class="btn btn-sm fw-bold text-white shadow-sm px-4 py-2"
                           style="background:var(--primary);border-radius:10px;font-size:.85rem;">
                            <i class="fas fa-credit-card me-1"></i>Unggah Bukti Pembayaran
                        </a>
                    @endif

                    @if($booking->status->value === 'completed')
                        @if(!$booking->review)
                            <a href="{{ route('customer.bookings.review.create', $booking) }}" class="btn btn-sm fw-bold text-white shadow-sm px-4 py-2"
                               style="background:#f59e0b;border-radius:10px;font-size:.85rem;">
                                ★ Beri Ulasan & Rating
                            </a>
                        @else
                            <span class="badge rounded-pill bg-success-subtle text-success px-3 py-2" style="font-size:.8rem;">
                                ★ Ulasan Diberikan ({{ $booking->review->rating }}/5)
                            </span>
                        @endif
                    @endif
                </div>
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

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '© OpenStreetMap'
    }).addTo(map);

    const bounds = [];

    if (pickupLat && pickupLng) {
        const pickupMarker = L.marker([pickupLat, pickupLng]).addTo(map)
            .bindPopup('<strong>📍 Penjemputan</strong><br>{{ addslashes($booking->pickup_address) }}');
        bounds.push([pickupLat, pickupLng]);
    }

    if (returnLat && returnLng) {
        const returnMarker = L.marker([returnLat, returnLng]).addTo(map)
            .bindPopup('<strong>🏁 Pengembalian</strong><br>{{ addslashes($booking->return_address) }}');
        bounds.push([returnLat, returnLng]);
    }

    if (bounds.length > 1) {
        map.fitBounds(bounds, { padding: [50, 50] });
    }
});
</script>
@endif
@endpush
