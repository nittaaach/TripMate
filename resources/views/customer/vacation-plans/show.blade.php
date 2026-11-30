@extends('layouts.customer')

@section('title', 'Detail Rencana Liburan – TripMate')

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
        <div class="d-flex flex-column flex-sm-row align-items-start align-items-sm-center justify-content-between gap-3 mb-4">
            <a href="{{ route('customer.vacation-plans.index') }}" class="text-decoration-none fw-semibold" style="color:var(--primary);font-size:.875rem;">
                <i class="fas fa-arrow-left me-1"></i>Kembali ke Daftar Rencana
            </a>
            <a href="{{ route('customer.vacation-plans.recommendations', $vacationPlan) }}" class="btn btn-sm fw-bold text-white shadow-sm"
               style="background:var(--primary);border-radius:10px;padding:.5rem 1.25rem;">
                <i class="fas fa-magic me-1"></i>Lihat Rekomendasi Mobil ({{ $vacationPlan->recommendations->count() }}) <i class="fas fa-arrow-right ms-1"></i>
            </a>
        </div>

        <div class="card border-0 shadow-sm p-4 p-md-5" style="border-radius:20px;">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 pb-4 border-bottom">
                <div>
                    <span class="badge rounded-pill mb-1 px-3 py-1" style="background:#fee2e2;color:var(--primary);font-size:.75rem;font-weight:700;">
                        DESTINASI LIBURAN
                    </span>
                    <h2 class="fw-bold text-dark mb-1" style="font-size:1.75rem;">{{ $vacationPlan->destination->name }}</h2>
                    <span class="text-muted" style="font-size:.82rem;">
                        <i class="fas fa-map-marker-alt me-1 text-danger"></i>{{ $vacationPlan->destination->city }}, {{ $vacationPlan->destination->province }}
                    </span>
                </div>
                <span class="badge rounded-pill px-3 py-2" style="background:#eff6ff;color:#1d4ed8;font-size:.8rem;font-weight:700;">
                    {{ $vacationPlan->status->label() }}
                </span>
            </div>

            <div class="row g-3 py-4 border-bottom text-secondary" style="font-size:.8rem;">
                <div class="col-6 col-sm-3">
                    <span class="text-muted d-block mb-1">Mulai Sewa:</span>
                    <strong class="text-dark" style="font-size:.9rem;">{{ $vacationPlan->start_date->format('d M Y') }}</strong>
                </div>
                <div class="col-6 col-sm-3">
                    <span class="text-muted d-block mb-1">Selesai Sewa:</span>
                    <strong class="text-dark" style="font-size:.9rem;">{{ $vacationPlan->end_date->format('d M Y') }}</strong>
                </div>
                <div class="col-6 col-sm-3">
                    <span class="text-muted d-block mb-1">Penumpang:</span>
                    <strong class="text-dark" style="font-size:.9rem;">{{ $vacationPlan->passenger_count }} Orang</strong>
                </div>
                <div class="col-6 col-sm-3">
                    <span class="text-muted d-block mb-1">Layanan Sopir:</span>
                    <strong class="text-dark" style="font-size:.9rem;">{{ $vacationPlan->needs_driver ? 'Ya (+ Sopir)' : 'Lepas Kunci' }}</strong>
                </div>
            </div>

            <div class="py-4 border-bottom">
                <div class="p-3 rounded-3" style="background:#f8fafc;border:1px solid #e2e8f0;font-size:.82rem;">
                    <div class="mb-2">
                        <strong class="text-dark d-block mb-1"><i class="fas fa-location-arrow me-1 text-primary"></i>Titik Penjemputan / Awal:</strong>
                        <p class="text-muted mb-0">{{ $vacationPlan->origin_address }}</p>
                    </div>
                    @if($vacationPlan->estimated_distance_km)
                        <div class="pt-2 border-top d-flex align-items-center justify-content-between">
                            <span class="text-muted">Estimasi Jarak Rute:</span>
                            <strong class="text-dark text-nowrap">~{{ number_format((float) $vacationPlan->estimated_distance_km, 1) }} km</strong>
                        </div>
                    @endif
                    @if($vacationPlan->special_requirements)
                        <div class="pt-2 border-top">
                            <strong class="text-dark d-block mb-1">Kebutuhan Khusus:</strong>
                            <p class="text-muted mb-0">{{ $vacationPlan->special_requirements }}</p>
                        </div>
                    @endif
                </div>

                <!-- Route Map Section -->
                @php
                    $hasOriginCoords = !is_null($vacationPlan->origin_latitude) && !is_null($vacationPlan->origin_longitude);
                    $hasDestCoords = !is_null($vacationPlan->destination->latitude) && !is_null($vacationPlan->destination->longitude);
                @endphp

                @if($hasOriginCoords || $hasDestCoords)
                    <div class="mt-4">
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <span class="fw-bold text-dark" style="font-size:.85rem;">Visualisasi Rute Perjalanan:</span>
                            <span class="text-muted" style="font-size:.75rem;">Hijau: Penjemputan &bull; Biru: Destinasi</span>
                        </div>
                        <div id="plan-route-map" class="w-100 rounded-3 border" style="height:280px;border-color:#e2e8f0!important;"></div>
                    </div>
                @endif
            </div>

            <div class="pt-4 d-flex justify-content-end">
                <a href="{{ route('customer.vacation-plans.recommendations', $vacationPlan) }}" class="btn btn-lg fw-bold text-white shadow-sm px-4 py-2"
                   style="background:var(--primary);border-radius:12px;font-size:.95rem;">
                    <i class="fas fa-car me-2"></i>Lihat Armada Rekomendasi Terbaik <i class="fas fa-arrow-right ms-1"></i>
                </a>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
@if(!empty($hasOriginCoords) || !empty($hasDestCoords))
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const originLat = {{ $vacationPlan->origin_latitude ?? 'null' }};
    const originLng = {{ $vacationPlan->origin_longitude ?? 'null' }};
    const destLat = {{ $vacationPlan->destination->latitude ?? 'null' }};
    const destLng = {{ $vacationPlan->destination->longitude ?? 'null' }};

    const initialCenter = originLat ? [originLat, originLng] : [destLat, destLng];
    const map = L.map('plan-route-map').setView(initialCenter, 11);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '© OpenStreetMap'
    }).addTo(map);

    const bounds = [];

    if (originLat && originLng) {
        L.marker([originLat, originLng]).addTo(map)
            .bindPopup('<strong>📍 Titik Penjemputan</strong><br>{{ addslashes($vacationPlan->origin_address) }}');
        bounds.push([originLat, originLng]);
    }

    if (destLat && destLng) {
        L.marker([destLat, destLng]).addTo(map)
            .bindPopup('<strong>🏖️ Destinasi: {{ addslashes($vacationPlan->destination->name) }}</strong>');
        bounds.push([destLat, destLng]);
    }

    if (originLat && originLng && destLat && destLng) {
        L.polyline([[originLat, originLng], [destLat, destLng]], {
            color: '#E63946',
            weight: 3,
            dashArray: '6, 8',
            opacity: 0.8
        }).addTo(map);
    }

    if (bounds.length > 1) {
        map.fitBounds(bounds, { padding: [40, 40] });
    }
});
</script>
@endif
@endpush
