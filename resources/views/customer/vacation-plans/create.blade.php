@extends('layouts.customer')

@section('title', 'Bantu Pilihkan Mobil – Wizard Rekomendasi TripMate')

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
    .stitch-step-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 4px 12px;
        border-radius: 9999px;
        background: var(--primary-fixed);
        color: var(--on-primary-fixed-variant);
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 0.05em;
        text-transform: uppercase;
    }
    .stitch-input, .stitch-select, .stitch-textarea {
        background: var(--surface-lowest);
        border: 1px solid var(--outline-variant);
        border-radius: 8px;
        font-family: var(--font-body);
        font-size: 14px;
        color: var(--on-surface);
        transition: border-color .2s, box-shadow .2s;
    }
    .stitch-input:focus, .stitch-select:focus, .stitch-textarea:focus {
        border-color: var(--primary);
        box-shadow: 0 0 0 3px rgba(0, 96, 69, 0.12);
        outline: none;
    }
    .stitch-input-h {
        height: 48px;
        padding: 0 14px;
    }
</style>
@endpush

@section('content')
<div class="container py-4">
    <!-- Header Section -->
    <div class="row justify-content-center mb-4 text-center">
        <div class="col-12 col-md-8 col-lg-7">
            <span class="stitch-step-badge mb-2">
                <span class="material-symbols-outlined" style="font-size: 15px;">auto_awesome</span>
                Rekomendasi Cerdas
            </span>
            <h1 class="fw-bold mb-2" style="font-family: var(--font-heading); font-size: 2.1rem; color: var(--on-surface); letter-spacing: -0.02em;">
                Bantu Pilihkan Mobil Liburan
            </h1>
            <p class="mb-0" style="color: var(--on-surface-variant); font-size: 14px; line-height: 1.6;">
                Tentukan destinasi dan titik keberangkatan Anda. Algoritma cerdas kami akan menganalisis kecocokan medan jalan, jarak rute, kapasitas kabin, dan preferensi perjalanan Anda.
            </p>
        </div>
    </div>

    <!-- Wizard Form Card -->
    <div class="row justify-content-center">
        <div class="col-12 col-lg-9">
            <div class="stitch-card p-4 p-md-5 shadow-sm">
                <form action="{{ route('customer.vacation-plans.store') }}" method="POST">
                    @csrf

                    <!-- 1. Destinasi Wisata Tujuan -->
                    <div class="mb-4">
                        <label for="destination_id" class="form-label fw-bold d-flex align-items-center gap-1.5 mb-2" style="font-size: 13px; color: var(--on-surface);">
                            <span class="material-symbols-outlined" style="font-size: 18px; color: var(--primary);">location_on</span>
                            Destinasi Wisata Tujuan <span class="text-danger">*</span>
                        </label>
                        <select name="destination_id" id="destination_id" required class="form-select stitch-select stitch-input-h">
                            <option value="">-- Pilih Destinasi Wisata Tujuan --</option>
                            @foreach($destinations as $dest)
                                <option value="{{ $dest->id }}" {{ (old('destination_id', request('destination_id')) == $dest->id) ? 'selected' : '' }}>
                                    {{ $dest->name }} ({{ $dest->city }}, {{ $dest->province }}) — Medan: {{ $dest->terrain_type->label() }}, Jalan: {{ $dest->road_condition->label() }}
                                </option>
                            @endforeach
                        </select>
                        <small class="d-block mt-1.5" style="color: var(--tertiary); font-size: 12px;">
                            Pilihan destinasi menentukan analisis elevasi, medan, dan jenis suspensi yang disarankan.
                        </small>
                    </div>

                    <!-- 2. Titik Keberangkatan & Maps Penjemputan -->
                    <div class="mb-4 pt-3 border-top" style="border-color: var(--outline-variant) !important;">
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <label for="origin_address" class="form-label fw-bold d-flex align-items-center gap-1.5 mb-0" style="font-size: 13px; color: var(--on-surface);">
                                <span class="material-symbols-outlined" style="font-size: 18px; color: var(--primary);">my_location</span>
                                Titik Awal / Alamat Penjemputan <span class="text-danger">*</span>
                            </label>
                            <button type="button" id="btn-origin-gps" class="btn btn-sm d-inline-flex align-items-center gap-1 p-0 fw-semibold text-decoration-none" style="color: var(--primary); font-size: 13px;">
                                <span class="material-symbols-outlined" style="font-size: 16px;">near_me</span>
                                Gunakan Lokasi GPS Saya
                            </button>
                        </div>

                        <!-- Leaflet Interactive Map -->
                        <div class="mb-3 position-relative">
                            <div id="origin-map" class="w-100 border" style="height: 280px; border-color: var(--outline-variant) !important; border-radius: 12px;"></div>
                            <div class="position-absolute bottom-0 start-0 m-2.5 px-3 py-1.5 bg-white rounded-2 border shadow-sm" style="font-size: 11px; z-index: 400; color: var(--on-surface-variant);">
                                <span>Geser pin atau klik peta untuk mengatur titik penjemputan</span>
                                <span class="fw-bold font-monospace ms-2 text-dark" id="origin-coords-display">
                                    Lat: {{ old('origin_latitude', '-7.7956') }}, Lng: {{ old('origin_longitude', '110.3695') }}
                                </span>
                            </div>
                            <input type="hidden" name="origin_latitude" id="origin_latitude" value="{{ old('origin_latitude', '-7.7956000') }}">
                            <input type="hidden" name="origin_longitude" id="origin_longitude" value="{{ old('origin_longitude', '110.3695000') }}">
                        </div>

                        <textarea name="origin_address" id="origin_address" rows="2" required placeholder="Contoh: Hotel Tentrem, Jl. P. Mangkubumi No.72, Kota Yogyakarta"
                            class="form-control stitch-textarea p-3" style="font-size: 14px;">{{ old('origin_address') }}</textarea>
                        <small class="d-block mt-1" style="color: var(--tertiary); font-size: 12px;">
                            Sistem akan menghitung estimasi jarak berkendara secara otomatis dari titik ini ke destinasi.
                        </small>
                    </div>

                    <!-- 3. Tanggal Sewa -->
                    <div class="mb-4 pt-3 border-top" style="border-color: var(--outline-variant) !important;">
                        <div class="row g-3">
                            <div class="col-12 col-sm-6">
                                <label for="start_date" class="form-label fw-bold d-flex align-items-center gap-1.5 mb-1.5" style="font-size: 13px; color: var(--on-surface);">
                                    <span class="material-symbols-outlined" style="font-size: 18px; color: var(--primary);">event</span>
                                    Tanggal Mulai Sewa <span class="text-danger">*</span>
                                </label>
                                <input type="date" name="start_date" id="start_date" value="{{ old('start_date', date('Y-m-d', strtotime('+1 day'))) }}" required
                                    class="form-control stitch-input stitch-input-h">
                            </div>
                            <div class="col-12 col-sm-6">
                                <label for="end_date" class="form-label fw-bold d-flex align-items-center gap-1.5 mb-1.5" style="font-size: 13px; color: var(--on-surface);">
                                    <span class="material-symbols-outlined" style="font-size: 18px; color: var(--primary);">event_available</span>
                                    Tanggal Selesai Sewa <span class="text-danger">*</span>
                                </label>
                                <input type="date" name="end_date" id="end_date" value="{{ old('end_date', date('Y-m-d', strtotime('+2 days'))) }}" required
                                    class="form-control stitch-input stitch-input-h">
                            </div>
                        </div>
                    </div>

                    <!-- 4. Penumpang, Bagasi & Tipe Trip -->
                    <div class="mb-4 pt-3 border-top" style="border-color: var(--outline-variant) !important;">
                        <div class="row g-3">
                            <div class="col-12 col-sm-6 col-lg-4">
                                <label for="passenger_count" class="form-label fw-bold d-flex align-items-center gap-1.5 mb-1.5" style="font-size: 13px; color: var(--on-surface);">
                                    <span class="material-symbols-outlined" style="font-size: 18px; color: var(--primary);">group</span>
                                    Jumlah Penumpang <span class="text-danger">*</span>
                                </label>
                                <input type="number" name="passenger_count" id="passenger_count" value="{{ old('passenger_count', 4) }}" min="1" max="25" required
                                    class="form-control stitch-input stitch-input-h">
                                <small class="d-block mt-1" style="color: var(--tertiary); font-size: 11px;">Termasuk anak-anak & rombongan.</small>
                            </div>

                            <div class="col-12 col-sm-6 col-lg-4">
                                <label for="luggage_level" class="form-label fw-bold d-flex align-items-center gap-1.5 mb-1.5" style="font-size: 13px; color: var(--on-surface);">
                                    <span class="material-symbols-outlined" style="font-size: 18px; color: var(--primary);">luggage</span>
                                    Tingkat Bagasi <span class="text-danger">*</span>
                                </label>
                                <select name="luggage_level" id="luggage_level" required class="form-select stitch-select stitch-input-h">
                                    @foreach(\App\Enums\LuggageLevel::cases() as $luggage)
                                        <option value="{{ $luggage->value }}" {{ old('luggage_level', 'medium') === $luggage->value ? 'selected' : '' }}>
                                            {{ $luggage->label() }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-12 col-sm-12 col-lg-4">
                                <label for="trip_type" class="form-label fw-bold d-flex align-items-center gap-1.5 mb-1.5" style="font-size: 13px; color: var(--on-surface);">
                                    <span class="material-symbols-outlined" style="font-size: 18px; color: var(--primary);">route</span>
                                    Tipe Perjalanan <span class="text-danger">*</span>
                                </label>
                                <select name="trip_type" id="trip_type" required class="form-select stitch-select stitch-input-h">
                                    @foreach(\App\Enums\TripType::cases() as $type)
                                        <option value="{{ $type->value }}" {{ old('trip_type', 'round_trip') === $type->value ? 'selected' : '' }}>
                                            {{ $type->label() }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- 5. Budget & Driver -->
                    <div class="mb-4 pt-3 border-top" style="border-color: var(--outline-variant) !important;">
                        <div class="row g-3 align-items-center">
                            <div class="col-12 col-sm-6">
                                <label for="budget_per_day" class="form-label fw-bold d-flex align-items-center gap-1.5 mb-1.5" style="font-size: 13px; color: var(--on-surface);">
                                    <span class="material-symbols-outlined" style="font-size: 18px; color: var(--primary);">payments</span>
                                    Batas Anggaran Harian (Opsional)
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text fw-bold" style="background: var(--surface-container-high); border: 1px solid var(--outline-variant); border-right: none; border-radius: 8px 0 0 8px; font-size: 13px; color: var(--on-surface-variant);">Rp</span>
                                    <input type="number" name="budget_per_day" id="budget_per_day" value="{{ old('budget_per_day') }}" placeholder="Contoh: 600000"
                                        class="form-control stitch-input" style="height: 48px; border-left: none; border-radius: 0 8px 8px 0;">
                                </div>
                            </div>

                            <div class="col-12 col-sm-6">
                                <div class="p-3 rounded-3 d-flex align-items-center gap-3 mt-sm-4" style="background: var(--surface-container-low); border: 1px solid var(--outline-variant);">
                                    <input class="form-check-input mt-0" type="checkbox" name="needs_driver" id="needs_driver" value="1" {{ old('needs_driver') ? 'checked' : '' }} style="width: 1.3rem; height: 1.3rem; accent-color: var(--primary);">
                                    <label class="form-check-label cursor-pointer" for="needs_driver">
                                        <span class="fw-bold d-block" style="font-size: 13px; color: var(--on-surface);">Butuh Sopir (Driver)</span>
                                        <span style="font-size: 12px; color: var(--tertiary);">Kapasitas customer disesuaikan (-1 kursi).</span>
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- 6. Kebutuhan Khusus -->
                    <div class="mb-4 pt-3 border-top" style="border-color: var(--outline-variant) !important;">
                        <label for="special_requirements" class="form-label fw-bold d-flex align-items-center gap-1.5 mb-1.5" style="font-size: 13px; color: var(--on-surface);">
                            <span class="material-symbols-outlined" style="font-size: 18px; color: var(--primary);">notes</span>
                            Kebutuhan Tambahan (Opsional)
                        </label>
                        <textarea name="special_requirements" id="special_requirements" rows="2" placeholder="Contoh: butuh mobil dengan ground clearance tinggi, atau ada lansia yang membutuhkan kursi rendah"
                            class="form-control stitch-textarea p-3" style="font-size: 14px;">{{ old('special_requirements') }}</textarea>
                    </div>

                    <!-- Action Buttons -->
                    <div class="pt-4 border-top d-flex flex-column flex-sm-row align-items-center justify-content-between gap-3" style="border-color: var(--outline-variant) !important;">
                        <a href="{{ route('home') }}" class="d-inline-flex align-items-center gap-1 text-decoration-none" style="font-size: 14px; color: var(--tertiary);">
                            <span class="material-symbols-outlined" style="font-size: 16px;">close</span>
                            Batal
                        </a>
                        <button type="submit" class="btn btn-lg fw-bold text-white shadow-sm d-inline-flex align-items-center justify-content-center gap-2 w-100 w-sm-auto"
                                style="background: var(--primary); border-radius: 10px; font-size: 15px; padding: 12px 28px;">
                            <span class="material-symbols-outlined" style="font-size: 20px;">auto_awesome</span>
                            Generate Rekomendasi Mobil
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
    const initialLat = parseFloat(document.getElementById('origin_latitude').value) || -7.7956;
    const initialLng = parseFloat(document.getElementById('origin_longitude').value) || 110.3695;

    const originMap = L.map('origin-map').setView([initialLat, initialLng], 13);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '© OpenStreetMap'
    }).addTo(originMap);

    const originMarker = L.marker([initialLat, initialLng], {
        draggable: true
    }).addTo(originMap);

    async function reverseGeocode(lat, lng) {
        try {
            const res = await fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lng}&zoom=18&addressdetails=1`, {
                headers: { 'Accept-Language': 'id' }
            });
            if (res.ok) {
                const data = await res.json();
                if (data && data.display_name) {
                    const txt = document.getElementById('origin_address');
                    if (!txt.value.trim()) {
                        txt.value = data.display_name;
                    }
                }
            }
        } catch (e) {}
    }

    function updateCoords(lat, lng, geocode = false) {
        document.getElementById('origin_latitude').value = lat.toFixed(7);
        document.getElementById('origin_longitude').value = lng.toFixed(7);
        document.getElementById('origin-coords-display').innerText = `Lat: ${lat.toFixed(5)}, Lng: ${lng.toFixed(5)}`;
        if (geocode) {
            reverseGeocode(lat, lng);
        }
    }

    originMarker.on('dragend', function (e) {
        const pos = e.target.getLatLng();
        updateCoords(pos.lat, pos.lng, true);
    });

    originMap.on('click', function (e) {
        originMarker.setLatLng(e.latlng);
        updateCoords(e.latlng.lat, e.latlng.lng, true);
    });

    document.getElementById('btn-origin-gps').addEventListener('click', function () {
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(function (pos) {
                const lat = pos.coords.latitude;
                const lng = pos.coords.longitude;
                originMap.setView([lat, lng], 16);
                originMarker.setLatLng([lat, lng]);
                updateCoords(lat, lng, true);
            }, function () {
                alert('Tidak dapat mendeteksi lokasi GPS Anda. Pastikan izin lokasi browser aktif.');
            });
        }
    });
});
</script>
@endpush
