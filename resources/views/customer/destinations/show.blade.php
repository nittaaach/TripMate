@extends('layouts.customer')

@section('title', $destination->name . ' — TripMate Executive Mobility')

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
    .stitch-tag {
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        padding: 0.25rem 0.65rem;
        border-radius: 9999px;
        font-size: 12px;
        font-weight: 600;
    }
</style>
@endpush

@section('content')
<div class="container py-4">
    <!-- Breadcrumb & Back Action -->
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
        <nav class="d-flex align-items-center gap-2" style="font-size: 13px; color: var(--tertiary);">
            <a href="{{ route('home') }}" class="text-decoration-none d-flex align-items-center gap-1" style="color: var(--tertiary);">
                <span class="material-symbols-outlined" style="font-size: 16px;">home</span>
                Beranda
            </a>
            <span style="color: var(--outline-variant);">/</span>
            <a href="{{ route('customer.destinations.index') }}" class="text-decoration-none" style="color: var(--tertiary);">
                Katalog Destinasi
            </a>
            <span style="color: var(--outline-variant);">/</span>
            <span class="fw-semibold" style="color: var(--primary);">{{ $destination->name }}</span>
        </nav>

        <a href="{{ route('customer.destinations.index') }}" class="btn btn-sm d-inline-flex align-items-center gap-1" style="background: var(--surface-container-low); color: var(--on-surface-variant); border-radius: 8px; font-size: 13px; font-weight: 600; padding: 6px 14px;">
            <span class="material-symbols-outlined" style="font-size: 16px;">arrow_back</span>
            Kembali ke Katalog
        </a>
    </div>

    <div class="row justify-content-center">
        <div class="col-12 col-lg-10">
            <div class="stitch-card p-4 p-md-5 shadow-sm">
                <!-- Header Banner Info -->
                <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 pb-4 mb-4 border-bottom" style="border-color: var(--outline-variant) !important;">
                    <div>
                        <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                            <span class="stitch-tag" style="background: var(--primary-fixed); color: var(--on-primary-fixed-variant);">
                                <span class="material-symbols-outlined" style="font-size: 14px;">location_on</span>
                                {{ $destination->city }}, {{ $destination->province }}
                            </span>
                            <span class="stitch-tag" style="background: var(--surface-container-high); color: var(--on-surface-variant);">
                                <span class="material-symbols-outlined" style="font-size: 14px;">terrain</span>
                                Medan: {{ $destination->terrain_type->label() }}
                            </span>
                            <span class="stitch-tag" style="background: var(--surface-container-high); color: var(--on-surface-variant);">
                                <span class="material-symbols-outlined" style="font-size: 14px;">alt_route</span>
                                Jalan: {{ $destination->road_condition->label() }}
                            </span>
                        </div>
                        <h1 class="fw-bold mb-1" style="font-family: var(--font-heading); font-size: 2rem; color: var(--on-surface); letter-spacing: -0.02em;">
                            {{ $destination->name }}
                        </h1>
                    </div>

                    <div>
                        <a href="{{ route('customer.vacation-plans.create', ['destination_id' => $destination->id]) }}"
                            class="btn btn-lg fw-bold d-inline-flex align-items-center gap-2 text-white shadow-sm"
                            style="background: var(--primary); border-radius: 10px; font-size: 14px; padding: 10px 20px;">
                            <span class="material-symbols-outlined" style="font-size: 18px;">auto_awesome</span>
                            Buat Rencana Liburan
                        </a>
                    </div>
                </div>

                @php
                    $destShowImages = $destination->images->map(fn ($img) => asset('storage/' . $img->image_path))->values()->all();
                    if (empty($destShowImages) && $destination->image_path) {
                        $destShowImages = [asset('storage/' . $destination->image_path)];
                    }
                @endphp

                @if(count($destShowImages) > 0)
                    <!-- Destination Image Carousel Gallery -->
                    <div class="mb-4">
                        <div id="destShowCarousel" class="carousel slide rounded-3 overflow-hidden border" data-bs-ride="false" style="background: #161c22; border-color: var(--outline-variant) !important;">
                            @if(count($destShowImages) > 1)
                                <div class="carousel-indicators">
                                    @foreach($destShowImages as $idx => $url)
                                        <button type="button" data-bs-target="#destShowCarousel" data-bs-slide-to="{{ $idx }}" class="{{ $idx === 0 ? 'active' : '' }}" aria-current="{{ $idx === 0 ? 'true' : 'false' }}"></button>
                                    @endforeach
                                </div>
                            @endif
                            <div class="carousel-inner">
                                @foreach($destShowImages as $idx => $url)
                                    <div class="carousel-item {{ $idx === 0 ? 'active' : '' }}">
                                        <img src="{{ $url }}" alt="{{ $destination->name }} - Foto {{ $idx + 1 }}" class="d-block w-100" style="height: 360px; object-fit: cover;">
                                    </div>
                                @endforeach
                            </div>
                            @if(count($destShowImages) > 1)
                                <button class="carousel-control-prev" type="button" data-bs-target="#destShowCarousel" data-bs-slide="prev">
                                    <span class="carousel-control-prev-icon rounded-circle bg-dark bg-opacity-50 p-3" aria-hidden="true"></span>
                                    <span class="visually-hidden">Sebelumnya</span>
                                </button>
                                <button class="carousel-control-next" type="button" data-bs-target="#destShowCarousel" data-bs-slide="next">
                                    <span class="carousel-control-next-icon rounded-circle bg-dark bg-opacity-50 p-3" aria-hidden="true"></span>
                                    <span class="visually-hidden">Berikutnya</span>
                                </button>
                            @endif
                        </div>
                        @if(count($destShowImages) > 1)
                            <div class="d-flex gap-2 overflow-auto mt-2 pb-1">
                                @foreach($destShowImages as $idx => $url)
                                    <button type="button" class="p-0 border rounded-2 overflow-hidden flex-shrink-0" style="width: 76px; height: 52px; border-color: var(--outline-variant) !important;"
                                            data-bs-target="#destShowCarousel" data-bs-slide-to="{{ $idx }}">
                                        <img src="{{ $url }}" class="w-100 h-100 object-fit-cover" alt="Thumbnail {{ $idx + 1 }}">
                                    </button>
                                @endforeach
                            </div>
                        @endif
                    </div>
                @endif

                <!-- Content Body -->
                <div class="mb-4">
                    <h5 class="fw-bold mb-2" style="font-family: var(--font-heading); font-size: 1.1rem; color: var(--on-surface);">
                        Tentang Destinasi
                    </h5>
                    <p style="color: var(--on-surface-variant); font-size: 15px; line-height: 1.7;">
                        {{ $destination->description ?? 'Tidak ada deskripsi detail untuk destinasi ini.' }}
                    </p>

                    @if($destination->address)
                        <div class="mt-4 p-3 rounded-3 d-flex align-items-start gap-2.5" style="background: var(--surface-container-low);">
                            <span class="material-symbols-outlined text-danger mt-0.5" style="font-size: 20px;">place</span>
                            <div>
                                <span class="d-block fw-semibold" style="font-size: 13px; color: var(--on-surface);">Alamat Lengkap</span>
                                <span style="font-size: 14px; color: var(--on-surface-variant);">{{ $destination->address }}</span>
                            </div>
                        </div>
                    @endif

                    @if($destination->accessibility_notes)
                        <div class="p-3 rounded-3 mt-3 d-flex align-items-start gap-2.5" style="background: #fffbeb; border-left: 4px solid #f59e0b;">
                            <span class="material-symbols-outlined text-warning mt-0.5" style="font-size: 20px;">warning</span>
                            <div>
                                <h6 class="fw-bold mb-1" style="font-size: 13px; color: #92400e;">Catatan Aksesibilitas Jalan</h6>
                                <p class="mb-0" style="font-size: 13px; color: #78350f; line-height: 1.5;">{{ $destination->accessibility_notes }}</p>
                            </div>
                        </div>
                    @endif
                </div>

                <!-- Destination Map Section -->
                @if(!is_null($destination->latitude) && !is_null($destination->longitude))
                    <div class="mb-4 pt-2">
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <span class="fw-bold d-inline-flex align-items-center gap-1.5" style="font-size: 13px; color: var(--on-surface); text-transform: uppercase; letter-spacing: 0.05em;">
                                <span class="material-symbols-outlined" style="font-size: 18px; color: var(--primary);">map</span>
                                Lokasi Peta Destinasi
                            </span>
                            <a href="https://www.google.com/maps?q={{ $destination->latitude }},{{ $destination->longitude }}" target="_blank" class="fw-semibold text-decoration-none d-inline-flex align-items-center gap-1" style="font-size: 13px; color: var(--primary);">
                                Buka di Google Maps
                                <span class="material-symbols-outlined" style="font-size: 14px;">open_in_new</span>
                            </a>
                        </div>
                        <div id="destination-map" class="w-100 border" style="height: 320px; border-color: var(--outline-variant) !important;"></div>
                    </div>
                @endif

                <!-- Bottom Bar -->
                <div class="pt-4 border-top d-flex flex-column flex-sm-row align-items-center justify-content-between gap-3" style="border-color: var(--outline-variant) !important;">
                    <div style="font-size: 13px; color: var(--tertiary);" class="d-flex align-items-center gap-1">
                        <span class="material-symbols-outlined" style="font-size: 16px;">my_location</span>
                        Koordinat: <span class="font-monospace text-dark">{{ $destination->latitude ?? '—' }}, {{ $destination->longitude ?? '—' }}</span>
                    </div>
                    <a href="{{ route('customer.vacation-plans.create', ['destination_id' => $destination->id]) }}"
                        class="btn btn-lg fw-bold d-inline-flex align-items-center gap-2 text-white shadow-sm"
                        style="background: var(--primary); border-radius: 10px; font-size: 14px; padding: 10px 22px;">
                        <span class="material-symbols-outlined" style="font-size: 18px;">auto_awesome</span>
                        Buat Rencana Liburan ke Sini
                    </a>
                </div>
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
