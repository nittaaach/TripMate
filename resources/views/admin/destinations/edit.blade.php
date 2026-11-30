@extends('layouts.admin')

@section('title', 'Edit Destinasi – Admin TripMate')
@section('page_title', 'Edit Destinasi: ' . $destination->name)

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
        <div class="card border-0 mb-4" style="border-radius:12px;box-shadow:0 1px 4px rgba(0,0,0,.06);">
            <div class="card-body p-4 p-md-5">
                <form action="{{ route('admin.destinations.update', $destination) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label fw-bold" style="font-size:.8rem;">Nama Destinasi <span class="text-danger">*</span></label>
                        <input type="text" name="name" value="{{ old('name', $destination->name) }}" required
                            class="form-control form-control-sm" style="border-radius:8px;">
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold" style="font-size:.8rem;">Slug URL</label>
                        <input type="text" name="slug" value="{{ old('slug', $destination->slug) }}" required
                            class="form-control form-control-sm" style="border-radius:8px;">
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-12 col-sm-6">
                            <label class="form-label fw-bold" style="font-size:.8rem;">Kota / Kabupaten <span class="text-danger">*</span></label>
                            <input type="text" name="city" value="{{ old('city', $destination->city) }}" required
                                class="form-control form-control-sm" style="border-radius:8px;">
                        </div>
                        <div class="col-12 col-sm-6">
                            <label class="form-label fw-bold" style="font-size:.8rem;">Provinsi</label>
                            <input type="text" name="province" value="{{ old('province', $destination->province) }}"
                                class="form-control form-control-sm" style="border-radius:8px;">
                        </div>
                    </div>

                    <!-- Interactive Map for Destination Coordinate Pinning -->
                    <div class="mb-3 pt-2 border-top">
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <label class="form-label fw-bold mb-0" style="font-size:.8rem;">Titik Koordinat Peta Destinasi</label>
                            <span class="text-muted" style="font-size:.72rem;">Klik atau geser pin marker pada peta</span>
                        </div>
                        <div class="mb-3 position-relative">
                            <div id="dest-picker-map" class="w-100 rounded-3 border" style="height:260px;border-color:#e2e8f0!important;"></div>
                        </div>
                        <div class="row g-3">
                            <div class="col-12 col-sm-6">
                                <label class="form-label fw-bold" style="font-size:.8rem;">Latitude</label>
                                <input type="number" step="any" name="latitude" id="dest_latitude" value="{{ old('latitude', $destination->latitude) }}"
                                    class="form-control form-control-sm" style="border-radius:8px;">
                            </div>
                            <div class="col-12 col-sm-6">
                                <label class="form-label fw-bold" style="font-size:.8rem;">Longitude</label>
                                <input type="number" step="any" name="longitude" id="dest_longitude" value="{{ old('longitude', $destination->longitude) }}"
                                    class="form-control form-control-sm" style="border-radius:8px;">
                            </div>
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-12 col-sm-6">
                            <label class="form-label fw-bold" style="font-size:.8rem;">Tipe Karakteristik Medan <span class="text-danger">*</span></label>
                            <select name="terrain_type" required class="form-select form-select-sm" style="border-radius:8px;">
                                @foreach(\App\Enums\TerrainType::cases() as $t)
                                    <option value="{{ $t->value }}" {{ old('terrain_type', $destination->terrain_type->value) === $t->value ? 'selected' : '' }}>{{ $t->label() }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-12 col-sm-6">
                            <label class="form-label fw-bold" style="font-size:.8rem;">Kondisi Jalan <span class="text-danger">*</span></label>
                            <select name="road_condition" required class="form-select form-select-sm" style="border-radius:8px;">
                                @foreach(\App\Enums\RoadCondition::cases() as $r)
                                    <option value="{{ $r->value }}" {{ old('road_condition', $destination->road_condition->value) === $r->value ? 'selected' : '' }}>{{ $r->label() }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold" style="font-size:.8rem;">Deskripsi Singkat</label>
                        <textarea name="description" rows="3" class="form-control form-control-sm" style="border-radius:8px;">{{ old('description', $destination->description) }}</textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold" style="font-size:.8rem;">Catatan Akses Jalan & Tips</label>
                        <textarea name="accessibility_notes" rows="2" class="form-control form-control-sm" style="border-radius:8px;">{{ old('accessibility_notes', $destination->accessibility_notes) }}</textarea>
                    </div>

                    <div class="mb-4">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="is_active" value="1" id="is_active" {{ old('is_active', $destination->is_active) ? 'checked' : '' }} style="accent-color:var(--primary);">
                            <label class="form-check-label fw-bold text-dark" for="is_active" style="font-size:.8rem;cursor:pointer;">
                                Aktifkan destinasi ini untuk dipilih customer
                            </label>
                        </div>
                    </div>

                    <div class="pt-3 border-top d-flex align-items-center justify-content-between">
                        <a href="{{ route('admin.destinations.index') }}" class="text-muted text-decoration-none" style="font-size:.85rem;">Batal</a>
                        <button type="submit" class="btn btn-sm fw-bold text-white shadow-sm px-4 py-2"
                                style="background:var(--primary);border-radius:8px;font-size:.85rem;">
                            Perbarui Destinasi
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const latInput = document.getElementById('dest_latitude');
    const lngInput = document.getElementById('dest_longitude');

    const initialLat = parseFloat(latInput.value) || -7.7520;
    const initialLng = parseFloat(lngInput.value) || 110.4915;

    const map = L.map('dest-picker-map').setView([initialLat, initialLng], 13);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '© OpenStreetMap'
    }).addTo(map);

    const marker = L.marker([initialLat, initialLng], { draggable: true }).addTo(map);

    function setCoords(lat, lng) {
        latInput.value = lat.toFixed(6);
        lngInput.value = lng.toFixed(6);
    }

    marker.on('dragend', function (e) {
        const pos = e.target.getLatLng();
        setCoords(pos.lat, pos.lng);
    });

    map.on('click', function (e) {
        marker.setLatLng(e.latlng);
        setCoords(e.latlng.lat, e.latlng.lng);
    });

    latInput.addEventListener('input', function () {
        const lat = parseFloat(this.value);
        const lng = parseFloat(lngInput.value);
        if (!isNaN(lat) && !isNaN(lng)) {
            marker.setLatLng([lat, lng]);
            map.setView([lat, lng]);
        }
    });

    lngInput.addEventListener('input', function () {
        const lat = parseFloat(latInput.value);
        const lng = parseFloat(this.value);
        if (!isNaN(lat) && !isNaN(lng)) {
            marker.setLatLng([lat, lng]);
            map.setView([lat, lng]);
        }
    });
});
</script>
@endpush
