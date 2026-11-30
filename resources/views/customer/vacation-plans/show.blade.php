@extends('layouts.customer')

@section('title', 'Detail Rencana Liburan – TripMate Executive Mobility')

@push('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>
<style>
    .leaflet-container {
        z-index: 10 !important;
        font-family: inherit;
        border-radius: 12px;
    }
    .stitch-card {
        background: var(--surface-lowest);
        border: 1px solid var(--outline-variant);
        border-radius: 16px;
    }
    .stitch-badge-rec {
        background: var(--primary-fixed);
        color: var(--on-primary-fixed-variant);
        font-weight: 700;
        font-size: 11px;
        padding: 4px 10px;
        border-radius: 9999px;
    }
</style>
@endpush

@section('content')
<div class="container py-4">
    <!-- Top Action Navigation -->
    <div class="d-flex flex-column flex-sm-row align-items-start align-items-sm-center justify-content-between gap-3 mb-4">
        <a href="{{ route('customer.vacation-plans.index') }}" class="d-inline-flex align-items-center gap-1.5 text-decoration-none fw-semibold" style="color: var(--tertiary); font-size: 13px;">
            <span class="material-symbols-outlined" style="font-size: 18px;">arrow_back</span>
            Kembali ke Daftar Rencana
        </a>
        <a href="{{ route('customer.vacation-plans.recommendations', $vacationPlan) }}" class="btn fw-bold text-white d-inline-flex align-items-center gap-2 shadow-sm"
           style="background: var(--primary); border-radius: 10px; padding: 10px 20px; font-size: 14px;">
            <span class="material-symbols-outlined" style="font-size: 18px;">auto_awesome</span>
            Lihat Rekomendasi Mobil ({{ $vacationPlan->recommendations->count() }})
            <span class="material-symbols-outlined" style="font-size: 16px;">arrow_forward</span>
        </a>
    </div>

    <div class="row justify-content-center">
        <div class="col-12 col-lg-10">
            <div class="stitch-card p-4 p-md-5 shadow-sm">
                <!-- Header Info -->
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 pb-4 border-bottom" style="border-color: var(--outline-variant) !important;">
                    <div>
                        <div class="d-flex align-items-center gap-2 mb-1.5">
                            <span class="stitch-badge-rec">Destinasi Liburan</span>
                            <span style="color: var(--outline); font-size: 11px;">•</span>
                            <span style="font-size: 12px; color: var(--tertiary);">Analisis AI Selesai</span>
                        </div>
                        <h2 class="fw-bold mb-1" style="font-family: var(--font-heading); font-size: 1.85rem; color: var(--on-surface);">
                            {{ $vacationPlan->destination->name }}
                        </h2>
                        <span class="d-inline-flex align-items-center gap-1" style="color: var(--on-surface-variant); font-size: 13px;">
                            <span class="material-symbols-outlined text-danger" style="font-size: 16px;">location_on</span>
                            {{ $vacationPlan->destination->city }}, {{ $vacationPlan->destination->province }}
                        </span>
                    </div>
                    <span class="px-3 py-1.5 rounded-pill fw-bold" style="background: var(--surface-container-high); color: var(--on-surface); font-size: 12px;">
                        Status: {{ $vacationPlan->status->label() }}
                    </span>
                </div>

                <!-- Parameters Grid -->
                <div class="row g-3 py-4 border-bottom" style="border-color: var(--outline-variant) !important; font-size: 13px;">
                    <div class="col-6 col-sm-3">
                        <span class="d-block mb-1" style="color: var(--tertiary);">Mulai Sewa:</span>
                        <strong class="d-block" style="color: var(--on-surface); font-size: 14px;">{{ $vacationPlan->start_date->format('d M Y') }}</strong>
                    </div>
                    <div class="col-6 col-sm-3">
                        <span class="d-block mb-1" style="color: var(--tertiary);">Selesai Sewa:</span>
                        <strong class="d-block" style="color: var(--on-surface); font-size: 14px;">{{ $vacationPlan->end_date->format('d M Y') }}</strong>
                    </div>
                    <div class="col-6 col-sm-3">
                        <span class="d-block mb-1" style="color: var(--tertiary);">Penumpang:</span>
                        <strong class="d-block" style="color: var(--on-surface); font-size: 14px;">{{ $vacationPlan->passenger_count }} Orang</strong>
                    </div>
                    <div class="col-6 col-sm-3">
                        <span class="d-block mb-1" style="color: var(--tertiary);">Layanan Sopir:</span>
                        <strong class="d-block" style="color: var(--on-surface); font-size: 14px;">{{ $vacationPlan->needs_driver ? 'Ya (+ Sopir)' : 'Lepas Kunci' }}</strong>
                    </div>
                </div>

                <!-- Pickup & Requirements -->
                <div class="py-4 border-bottom" style="border-color: var(--outline-variant) !important;">
                    <div class="p-3.5 rounded-3" style="background: var(--surface-container-low); border: 1px solid var(--outline-variant);">
                        <div class="mb-2">
                            <strong class="d-flex align-items-center gap-1.5 mb-1" style="color: var(--on-surface); font-size: 13px;">
                                <span class="material-symbols-outlined" style="font-size: 18px; color: var(--primary);">near_me</span>
                                Titik Penjemputan / Lokasi Awal:
                            </strong>
                            <p class="mb-0 ps-4" style="color: var(--on-surface-variant); font-size: 13px;">
                                {{ $vacationPlan->origin_address }}
                            </p>
                        </div>
                        @if($vacationPlan->estimated_distance_km)
                            <div class="pt-2.5 mt-2.5 border-top d-flex align-items-center justify-content-between" style="border-color: var(--outline-variant) !important;">
                                <span style="color: var(--tertiary); font-size: 13px;">Estimasi Jarak Rute:</span>
                                <strong class="text-nowrap" style="color: var(--primary); font-size: 14px;">~{{ number_format((float) $vacationPlan->estimated_distance_km, 1) }} km</strong>
                            </div>
                        @endif
                        @if($vacationPlan->special_requirements)
                            <div class="pt-2.5 mt-2.5 border-top" style="border-color: var(--outline-variant) !important;">
                                <strong class="d-block mb-1" style="color: var(--on-surface); font-size: 13px;">Kebutuhan Khusus:</strong>
                                <p class="mb-0" style="color: var(--on-surface-variant); font-size: 13px;">{{ $vacationPlan->special_requirements }}</p>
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
                                <span class="fw-bold d-inline-flex align-items-center gap-1.5" style="font-size: 13px; color: var(--on-surface); text-transform: uppercase; letter-spacing: 0.05em;">
                                    <span class="material-symbols-outlined" style="font-size: 18px; color: var(--primary);">route</span>
                                    Visualisasi Rute Perjalanan
                                </span>
                                <span style="font-size: 12px; color: var(--tertiary);">
                                    <span class="badge bg-success me-1">A</span> Penjemputan &bull; <span class="badge bg-primary ms-1 me-1">B</span> Destinasi
                                </span>
                            </div>
                            <div id="plan-route-map" class="w-100 border" style="height: 300px; border-color: var(--outline-variant) !important; border-radius: 12px;"></div>
                        </div>
                    @endif
                </div>

                <!-- Bottom CTA -->
                <div class="pt-4 d-flex justify-content-end">
                    <a href="{{ route('customer.vacation-plans.recommendations', $vacationPlan) }}" class="btn btn-lg fw-bold text-white shadow-sm d-inline-flex align-items-center gap-2"
                       style="background: var(--primary); border-radius: 10px; font-size: 15px; padding: 12px 28px;">
                        <span class="material-symbols-outlined" style="font-size: 20px;">directions_car</span>
                        Lihat Armada Rekomendasi Terbaik
                        <span class="material-symbols-outlined" style="font-size: 18px;">arrow_forward</span>
                    </a>
                </div>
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
            color: '#187a5b',
            weight: 4,
            dashArray: '6, 8',
            opacity: 0.85
        }).addTo(map);
    }

    if (bounds.length > 1) {
        map.fitBounds(bounds, { padding: [40, 40] });
    }
});
</script>
@endif
@endpush
