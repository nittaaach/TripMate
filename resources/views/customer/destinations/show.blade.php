@extends('layouts.customer')

@section('title', $destination->name . ' — TripMate')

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
        <div class="mb-4">
            <a href="{{ route('customer.destinations.index') }}" class="text-decoration-none fw-semibold" style="color:var(--primary);font-size:.875rem;">
                <i class="fas fa-arrow-left me-1"></i>Kembali ke Katalog Destinasi
            </a>
        </div>

        <div class="card border-0 shadow-sm p-4 p-md-5" style="border-radius:20px;">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 border-bottom pb-4 mb-4">
                <div>
                    <span class="badge rounded-pill mb-2 px-3 py-2" style="background:#fff1f2;color:var(--primary);font-weight:600;font-size:.75rem;">
                        <i class="fas fa-map-marker-alt me-1"></i>{{ $destination->city }}, {{ $destination->province }}
                    </span>
                    <h1 class="fw-bold mb-0 text-dark" style="font-size:2rem;">{{ $destination->name }}</h1>
                </div>
                <div class="d-flex flex-wrap gap-2">
                    <span class="badge rounded-pill px-3 py-2" style="background:#eff6ff;color:#1d4ed8;font-size:.8rem;font-weight:600;">
                        Medan: {{ $destination->terrain_type->label() }}
                    </span>
                    <span class="badge rounded-pill px-3 py-2" style="background:#fffbeb;color:#b45309;font-size:.8rem;font-weight:600;">
                        Jalan: {{ $destination->road_condition->label() }}
                    </span>
                </div>
            </div>

            <div class="text-secondary mb-4" style="font-size:.9rem;line-height:1.7;">
                <h5 class="fw-bold text-dark mb-2">Tentang Destinasi</h5>
                <p>{{ $destination->description ?? 'Tidak ada deskripsi detail.' }}</p>

                @if($destination->address)
                    <h6 class="fw-bold text-dark mt-4 mb-1"><i class="fas fa-location-dot me-1 text-danger"></i>Alamat Lengkap</h6>
                    <p class="text-muted">{{ $destination->address }}</p>
                @endif

                @if($destination->accessibility_notes)
                    <div class="p-3 rounded-3 mt-3" style="background:#fef3c7;border-left:4px solid #f59e0b;">
                        <h6 class="fw-bold text-dark mb-1" style="font-size:.85rem;"><i class="fas fa-exclamation-triangle text-warning me-1"></i>Catatan Aksesibilitas Jalan</h6>
                        <p class="mb-0 text-dark" style="font-size:.8rem;">{{ $destination->accessibility_notes }}</p>
                    </div>
                @endif
            </div>

            <!-- Destination Map Section -->
            @if(!is_null($destination->latitude) && !is_null($destination->longitude))
                <div class="mb-4">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="fw-bold text-uppercase text-muted" style="font-size:.75rem;letter-spacing:.05em;">
                            <i class="fas fa-map me-1 text-primary"></i>Lokasi Peta Destinasi:
                        </span>
                        <a href="https://www.google.com/maps?q={{ $destination->latitude }},{{ $destination->longitude }}" target="_blank" class="fw-semibold text-decoration-none" style="font-size:.8rem;color:var(--primary);">
                            Buka Petunjuk Arah Google Maps <i class="fas fa-external-link-alt ms-1"></i>
                        </a>
                    </div>
                    <div id="destination-map" class="w-100 rounded-3 border" style="height:320px;border-color:#e2e8f0!important;"></div>
                </div>
            @endif

            <div class="pt-4 border-top d-flex flex-column flex-sm-row align-items-center justify-content-between gap-3">
                <div class="text-muted" style="font-size:.8rem;">
                    <i class="fas fa-crosshairs me-1"></i>Koordinat: {{ $destination->latitude ?? '—' }}, {{ $destination->longitude ?? '—' }}
                </div>
                <a href="{{ route('customer.vacation-plans.create', ['destination_id' => $destination->id]) }}"
                    class="btn btn-lg fw-bold px-4 py-2 text-white shadow-sm"
                    style="background:var(--primary);border-radius:12px;font-size:.95rem;">
                    <i class="fas fa-magic me-2"></i>Buat Rencana Liburan ke Sini
                </a>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
@if(!is_null($destination->latitude) && !is_null($destination->longitude))
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const lat = {{ $destination->latitude }};
    const lng = {{ $destination->longitude }};

    const map = L.map('destination-map').setView([lat, lng], 14);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '© OpenStreetMap'
    }).addTo(map);

    L.marker([lat, lng]).addTo(map)
        .bindPopup('<strong>📍 {{ addslashes($destination->name) }}</strong><br>{{ addslashes($destination->city) }}, {{ addslashes($destination->province) }}')
        .openPopup();
});
</script>
@endif
@endpush
