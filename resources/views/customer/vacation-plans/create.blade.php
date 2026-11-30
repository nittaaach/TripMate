@extends('layouts.customer')

@section('title', 'Bantu Pilihkan Mobil – Wizard Rekomendasi TripMate')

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
    <div class="col-12 col-lg-8">
        <div class="mb-4 text-center">
            <span class="badge rounded-pill mb-2 px-3 py-1" style="background:#fee2e2;color:var(--primary);font-size:.75rem;font-weight:700;">
                <i class="fas fa-magic me-1"></i>REKOMENDASI CERDAS
            </span>
            <h1 class="fw-bold text-dark mb-2" style="font-size:2rem;">Bantu Pilihkan Mobil Liburan</h1>
            <p class="text-muted mx-auto" style="max-width:540px;font-size:.875rem;">
                Tentukan destinasi dan titik keberangkatan Anda. Algoritma kami akan menganalisis kecocokan medan jalan, jarak rute, kapasitas penumpang, dan anggaran harian Anda.
            </p>
        </div>

        <div class="card border-0 shadow-sm p-4 p-md-5" style="border-radius:20px;">
            <form action="{{ route('customer.vacation-plans.store') }}" method="POST">
                @csrf

                <!-- 1. Destinasi Wisata Tujuan -->
                <div class="mb-4">
                    <label for="destination_id" class="form-label fw-bold text-dark" style="font-size:.85rem;">
                        Destinasi Wisata Tujuan <span class="text-danger">*</span>
                    </label>
                    <select name="destination_id" id="destination_id" required class="form-select" style="border-radius:10px;padding:.65rem .9rem;font-size:.88rem;">
                        <option value="">-- Pilih Destinasi Wisata Tujuan --</option>
                        @foreach($destinations as $dest)
                            <option value="{{ $dest->id }}" {{ (old('destination_id', request('destination_id')) == $dest->id) ? 'selected' : '' }}>
                                {{ $dest->name }} ({{ $dest->city }}, {{ $dest->province }}) — Medan: {{ $dest->terrain_type->label() }}, Jalan: {{ $dest->road_condition->label() }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- 2. Titik Keberangkatan & Maps Penjemputan -->
                <div class="mb-4 pt-3 border-top">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <label for="origin_address" class="form-label fw-bold text-dark mb-0" style="font-size:.85rem;">
                            Titik Awal / Alamat Penjemputan (Maps & Alamat) <span class="text-danger">*</span>
                        </label>
                        <button type="button" id="btn-origin-gps" class="btn btn-sm btn-link text-decoration-none fw-semibold p-0" style="color:var(--primary);font-size:.8rem;">
                            <i class="fas fa-location-arrow me-1"></i>Lokasi Saya
                        </button>
                    </div>

                    <!-- Leaflet Interactive Map -->
                    <div class="mb-3 position-relative">
                        <div id="origin-map" class="w-100 rounded-3 border" style="height:260px;border-color:#e2e8f0!important;"></div>
                        <div class="position-absolute bottom-0 start-0 m-2 px-3 py-1 bg-white rounded-2 border shadow-sm" style="font-size:.7rem;z-index:400;">
                            <span>Geser pin atau klik di peta untuk menentukan titik awal Anda</span>
                            <span class="fw-bold font-monospace ms-2 text-dark" id="origin-coords-display">
                                Lat: {{ old('origin_latitude', '-7.7956') }}, Lng: {{ old('origin_longitude', '110.3695') }}
                            </span>
                        </div>
                        <input type="hidden" name="origin_latitude" id="origin_latitude" value="{{ old('origin_latitude', '-7.7956000') }}">
                        <input type="hidden" name="origin_longitude" id="origin_longitude" value="{{ old('origin_longitude', '110.3695000') }}">
                    </div>

                    <textarea name="origin_address" id="origin_address" rows="2" required placeholder="Contoh: Hotel Tentrem, Jl. P. Mangkubumi No.72, Kota Yogyakarta"
                        class="form-control" style="border-radius:10px;font-size:.85rem;">{{ old('origin_address') }}</textarea>
                    <small class="text-muted d-block mt-1" style="font-size:.72rem;">Sistem akan menghitung estimasi jarak rute berkendara menuju destinasi secara otomatis.</small>
                </div>

                <!-- 3. Tanggal Sewa -->
                <div class="mb-4 pt-3 border-top">
                    <div class="row g-3">
                        <div class="col-12 col-sm-6">
                            <label for="start_date" class="form-label fw-bold text-dark" style="font-size:.85rem;">
                                Tanggal Mulai Sewa <span class="text-danger">*</span>
                            </label>
                            <input type="date" name="start_date" id="start_date" value="{{ old('start_date', date('Y-m-d', strtotime('+1 day'))) }}" required
                                class="form-control" style="border-radius:10px;font-size:.85rem;">
                        </div>
                        <div class="col-12 col-sm-6">
                            <label for="end_date" class="form-label fw-bold text-dark" style="font-size:.85rem;">
                                Tanggal Selesai Sewa <span class="text-danger">*</span>
                            </label>
                            <input type="date" name="end_date" id="end_date" value="{{ old('end_date', date('Y-m-d', strtotime('+2 days'))) }}" required
                                class="form-control" style="border-radius:10px;font-size:.85rem;">
                        </div>
                    </div>
                </div>

                <!-- 4. Penumpang, Bagasi & Tipe Trip -->
                <div class="mb-4 pt-3 border-top">
                    <div class="row g-3">
                        <div class="col-12 col-sm-6 col-lg-4">
                            <label for="passenger_count" class="form-label fw-bold text-dark" style="font-size:.85rem;">
                                Jumlah Penumpang <span class="text-danger">*</span>
                            </label>
                            <input type="number" name="passenger_count" id="passenger_count" value="{{ old('passenger_count', 4) }}" min="1" max="25" required
                                class="form-control" style="border-radius:10px;font-size:.85rem;">
                            <small class="text-muted" style="font-size:.72rem;">Jumlah penumpang customer.</small>
                        </div>

                        <div class="col-12 col-sm-6 col-lg-4">
                            <label for="luggage_level" class="form-label fw-bold text-dark" style="font-size:.85rem;">
                                Tingkat Bagasi <span class="text-danger">*</span>
                            </label>
                            <select name="luggage_level" id="luggage_level" required class="form-select" style="border-radius:10px;font-size:.85rem;">
                                @foreach(\App\Enums\LuggageLevel::cases() as $luggage)
                                    <option value="{{ $luggage->value }}" {{ old('luggage_level', 'medium') === $luggage->value ? 'selected' : '' }}>
                                        {{ $luggage->label() }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-12 col-sm-12 col-lg-4">
                            <label for="trip_type" class="form-label fw-bold text-dark" style="font-size:.85rem;">
                                Tipe Perjalanan <span class="text-danger">*</span>
                            </label>
                            <select name="trip_type" id="trip_type" required class="form-select" style="border-radius:10px;font-size:.85rem;">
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
                <div class="mb-4 pt-3 border-top">
                    <div class="row g-3 align-items-center">
                        <div class="col-12 col-sm-6">
                            <label for="budget_per_day" class="form-label fw-bold text-dark" style="font-size:.85rem;">
                                Batas Anggaran Harian (Opsional)
                            </label>
                            <div class="input-group">
                                <span class="input-group-text bg-light text-muted fw-bold" style="border-radius:10px 0 0 10px;font-size:.85rem;">Rp</span>
                                <input type="number" name="budget_per_day" id="budget_per_day" value="{{ old('budget_per_day') }}" placeholder="Contoh: 600000"
                                    class="form-control" style="border-radius:0 10px 10px 0;font-size:.85rem;">
                            </div>
                        </div>

                        <div class="col-12 col-sm-6">
                            <div class="p-3 rounded-3 d-flex align-items-center gap-3 mt-sm-4" style="background:#f8fafc;border:1px solid #e2e8f0;">
                                <input class="form-check-input mt-0" type="checkbox" name="needs_driver" id="needs_driver" value="1" {{ old('needs_driver') ? 'checked' : '' }} style="width:1.2rem;height:1.2rem;accent-color:var(--primary);">
                                <label class="form-check-label cursor-pointer" for="needs_driver">
                                    <span class="fw-bold d-block text-dark" style="font-size:.82rem;">Butuh Sopir (Driver)</span>
                                    <span class="text-muted" style="font-size:.72rem;">Kapasitas customer disesuaikan (-1 kursi).</span>
                                </label>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 6. Kebutuhan Khusus -->
                <div class="mb-4 pt-3 border-top">
                    <label for="special_requirements" class="form-label fw-bold text-dark" style="font-size:.85rem;">
                        Kebutuhan Tambahan (Opsional)
                    </label>
                    <textarea name="special_requirements" id="special_requirements" rows="2" placeholder="Contoh: butuh mobil dengan ground clearance tinggi, atau ada lansia yang membutuhkan kursi rendah"
                        class="form-control" style="border-radius:10px;font-size:.85rem;">{{ old('special_requirements') }}</textarea>
                </div>

                <div class="pt-4 border-top d-flex flex-column flex-sm-row align-items-center justify-content-between gap-3">
                    <a href="{{ route('home') }}" class="text-muted text-decoration-none" style="font-size:.85rem;">
                        <i class="fas fa-times me-1"></i>Batal
                    </a>
                    <button type="submit" class="btn btn-lg fw-bold text-white shadow-sm px-4 py-2 w-100 w-sm-auto"
                            style="background:var(--primary);border-radius:12px;font-size:.95rem;">
                        <i class="fas fa-magic me-2"></i>Generate Rekomendasi Mobil
                    </button>
                </div>
            </form>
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
