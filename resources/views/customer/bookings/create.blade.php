@extends('layouts.customer')

@section('title', 'Form Pemesanan Rental – TripMate')

@push('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>
<style>
    .leaflet-container {
        z-index: 10 !important;
        font-family: inherit;
    }
    .form-section-title {
        font-size: .95rem;
        font-weight: 700;
        color: #0f172a;
        margin-bottom: .85rem;
        display: flex;
        align-items: center;
        gap: .5rem;
    }
    .form-step-num {
        width: 24px;
        height: 24px;
        background: #fee2e2;
        color: var(--primary);
        font-weight: 800;
        font-size: .75rem;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }
    .regional-box {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 1rem;
    }
</style>
@endpush

@section('content')
<div class="mb-4">
    <a href="{{ route('customer.vehicles.index') }}" class="text-decoration-none fw-semibold" style="color:var(--primary);font-size:.875rem;">
        <i class="fas fa-arrow-left me-1"></i>Kembali ke Katalog Armada
    </a>
</div>

<div class="row g-4 align-items-start">
    <!-- Formulir Pemesanan (Kolom Kiri) -->
    <div class="col-12 col-lg-8">
        <div class="card border-0 shadow-sm p-4 p-md-5" style="border-radius:20px;">
            <div class="border-bottom pb-3 mb-4">
                <h1 class="fw-bold mb-1" style="font-size:1.75rem;">Formulir Pemesanan</h1>
                <p class="text-muted mb-0" style="font-size:.85rem;">Lengkapi jadwal sewa, titik peta, dan alamat detail serah terima kendaraan</p>
            </div>

            <form id="booking-form" action="{{ route('customer.bookings.store') }}" method="POST">
                @csrf
                <input type="hidden" name="vehicle_id" value="{{ $vehicle->id }}">
                @if($plan)
                    <input type="hidden" name="vacation_plan_id" value="{{ $plan->id }}">
                @endif

                <!-- Section 1: Jadwal Sewa -->
                <div class="mb-4">
                    <div class="form-section-title">
                        <span class="form-step-num">1</span> Jadwal Sewa Kendaraan
                    </div>
                    <div class="regional-box">
                        <div class="row g-3">
                            <div class="col-12 col-sm-6">
                                <label for="pickup_datetime" class="form-label fw-semibold" style="font-size:.8rem;">
                                    Waktu Penjemputan / Ambil <span class="text-danger">*</span>
                                </label>
                                <input type="datetime-local" name="pickup_datetime" id="pickup_datetime"
                                    value="{{ old('pickup_datetime', $pickupDatetime->format('Y-m-d\TH:i')) }}" required
                                    class="form-control form-control-sm" style="border-radius:8px;">
                            </div>
                            <div class="col-12 col-sm-6">
                                <label for="return_datetime" class="form-label fw-semibold" style="font-size:.8rem;">
                                    Waktu Pengembalian <span class="text-danger">*</span>
                                </label>
                                <input type="datetime-local" name="return_datetime" id="return_datetime"
                                    value="{{ old('return_datetime', $returnDatetime->format('Y-m-d\TH:i')) }}" required
                                    class="form-control form-control-sm" style="border-radius:8px;">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Section 2: Titik Maps & Alamat Penjemputan -->
                <div class="mb-4 pt-3 border-top">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <div class="form-section-title mb-0">
                            <span class="form-step-num">2</span> Lokasi Penjemputan (Titik Maps & Alamat) <span class="text-danger">*</span>
                        </div>
                        <button type="button" id="btn-pickup-gps" class="btn btn-sm btn-link text-decoration-none fw-semibold p-0" style="color:var(--primary);font-size:.8rem;">
                            <i class="fas fa-location-arrow me-1"></i>Lokasi Saya
                        </button>
                    </div>

                    <!-- Map Container -->
                    <div class="mb-3 position-relative">
                        <div id="pickup-map" class="w-100 rounded-3 border" style="height:260px;border-color:#e2e8f0!important;"></div>
                        <div class="position-absolute bottom-0 start-0 m-2 px-3 py-1 bg-white rounded-2 border shadow-sm" style="font-size:.7rem;z-index:400;">
                            <span>Geser marker untuk memilih lokasi.</span>
                            <span class="fw-bold font-monospace ms-2 text-dark" id="pickup-coords-display">
                                Lat: {{ old('pickup_latitude', '-7.7956') }}, Lng: {{ old('pickup_longitude', '110.3695') }}
                            </span>
                        </div>
                        <input type="hidden" name="pickup_latitude" id="pickup_latitude" value="{{ old('pickup_latitude', '-7.7956000') }}">
                        <input type="hidden" name="pickup_longitude" id="pickup_longitude" value="{{ old('pickup_longitude', '110.3695000') }}">
                    </div>

                    <!-- Regional Cascades -->
                    <div class="regional-box">
                        <div class="fw-semibold text-secondary mb-2" style="font-size:.78rem;">
                            <i class="fas fa-city me-1 text-primary"></i>Wilayah Administratif Indonesia:
                        </div>

                        <div class="row g-2 mb-2">
                            <div class="col-12 col-sm-6">
                                <label for="pickup_province_id" class="form-label" style="font-size:.75rem;">Provinsi</label>
                                <select name="pickup_province_id" id="pickup_province_id" class="form-select form-select-sm" style="border-radius:8px;">
                                    <option value="">-- Pilih Provinsi --</option>
                                    @foreach($provinces as $prov)
                                        <option value="{{ $prov->id }}" {{ old('pickup_province_id', '34') == $prov->id ? 'selected' : '' }}>
                                            {{ $prov->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-12 col-sm-6">
                                <label for="pickup_regency_id" class="form-label" style="font-size:.75rem;">Kota / Kabupaten</label>
                                <select name="pickup_regency_id" id="pickup_regency_id" class="form-select form-select-sm" style="border-radius:8px;">
                                    <option value="">-- Pilih Kota / Kabupaten --</option>
                                </select>
                            </div>
                        </div>

                        <div class="row g-2 mb-2">
                            <div class="col-12 col-sm-6">
                                <label for="pickup_district_id" class="form-label" style="font-size:.75rem;">Kecamatan</label>
                                <select name="pickup_district_id" id="pickup_district_id" class="form-select form-select-sm" style="border-radius:8px;">
                                    <option value="">-- Pilih Kecamatan --</option>
                                </select>
                            </div>
                            <div class="col-12 col-sm-6">
                                <label for="pickup_village_id" class="form-label" style="font-size:.75rem;">Kelurahan / Desa</label>
                                <select name="pickup_village_id" id="pickup_village_id" class="form-select form-select-sm" style="border-radius:8px;">
                                    <option value="">-- Pilih Kelurahan / Desa --</option>
                                </select>
                            </div>
                        </div>

                        <div class="row g-2 mb-2">
                            <div class="col-12 col-sm-6">
                                <label for="pickup_rt_rw" class="form-label" style="font-size:.75rem;">RT / RW (Opsional)</label>
                                <input type="text" name="pickup_rt_rw" id="pickup_rt_rw" value="{{ old('pickup_rt_rw') }}" placeholder="Contoh: RT 03 / RW 05"
                                    class="form-control form-control-sm" style="border-radius:8px;">
                            </div>
                            <div class="col-12 col-sm-6">
                                <label for="pickup_postal_code" class="form-label" style="font-size:.75rem;">Kode Pos</label>
                                <input type="text" name="pickup_postal_code" id="pickup_postal_code" value="{{ old('pickup_postal_code') }}" placeholder="Contoh: 55271"
                                    class="form-control form-control-sm" style="border-radius:8px;">
                            </div>
                        </div>

                        <div class="mt-2">
                            <label for="pickup_address" class="form-label fw-semibold" style="font-size:.75rem;">
                                Detail Alamat Jalan, Gedung / Patokan <span class="text-danger">*</span>
                            </label>
                            <textarea name="pickup_address" id="pickup_address" rows="2" required placeholder="Contoh: Jl. Malioboro No. 45, depan lobby barat Hotel Grand Inna"
                                class="form-control form-control-sm" style="border-radius:8px;">{{ old('pickup_address', $pickupAddress) }}</textarea>
                        </div>
                    </div>
                </div>

                <!-- Section 3: Lokasi Pengembalian (Return) -->
                <div class="mb-4 pt-3 border-top">
                    <div class="form-section-title">
                        <span class="form-step-num">3</span> Lokasi Pengembalian Mobil <span class="text-danger">*</span>
                    </div>

                    <!-- Checkbox Lokasi Sama -->
                    <div class="p-3 mb-3 rounded-3 d-flex align-items-center justify-content-between" style="background:#f0fdf4;border:1px solid #bbf7d0;">
                        <div class="form-check mb-0">
                            <input class="form-check-input" type="checkbox" id="same_as_pickup" name="same_as_pickup" value="1" checked style="accent-color:var(--primary);">
                            <label class="form-check-label fw-semibold text-dark" for="same_as_pickup" style="font-size:.82rem;cursor:pointer;">
                                Lokasi pengembalian sama dengan titik penjemputan
                            </label>
                        </div>
                        <span class="badge bg-success-subtle text-success" style="font-size:.7rem;">Sinkron Otomatis</span>
                    </div>

                    <!-- Return Address Container (Toggled via checkbox) -->
                    <div id="return-address-container" class="d-none">
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <span class="text-muted" style="font-size:.75rem;">Tentukan titik peta pengembalian armada:</span>
                            <button type="button" id="btn-return-gps" class="btn btn-sm btn-link text-decoration-none fw-semibold p-0" style="color:var(--primary);font-size:.8rem;">
                                <i class="fas fa-location-arrow me-1"></i>Lokasi Saya
                            </button>
                        </div>

                        <!-- Map Container for Return -->
                        <div class="mb-3 position-relative">
                            <div id="return-map" class="w-100 rounded-3 border" style="height:260px;border-color:#e2e8f0!important;"></div>
                            <div class="position-absolute bottom-0 start-0 m-2 px-3 py-1 bg-white rounded-2 border shadow-sm" style="font-size:.7rem;z-index:400;">
                                <span>Titik pengembalian armada.</span>
                                <span class="fw-bold font-monospace ms-2 text-dark" id="return-coords-display">
                                    Lat: {{ old('return_latitude', '-7.7956') }}, Lng: {{ old('return_longitude', '110.3695') }}
                                </span>
                            </div>
                            <input type="hidden" name="return_latitude" id="return_latitude" value="{{ old('return_latitude', '-7.7956000') }}">
                            <input type="hidden" name="return_longitude" id="return_longitude" value="{{ old('return_longitude', '110.3695000') }}">
                        </div>

                        <!-- Regional Cascade for Return -->
                        <div class="regional-box">
                            <div class="row g-2 mb-2">
                                <div class="col-12 col-sm-6">
                                    <label for="return_province_id" class="form-label" style="font-size:.75rem;">Provinsi</label>
                                    <select name="return_province_id" id="return_province_id" class="form-select form-select-sm" style="border-radius:8px;">
                                        <option value="">-- Pilih Provinsi --</option>
                                        @foreach($provinces as $prov)
                                            <option value="{{ $prov->id }}">{{ $prov->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-12 col-sm-6">
                                    <label for="return_regency_id" class="form-label" style="font-size:.75rem;">Kota / Kabupaten</label>
                                    <select name="return_regency_id" id="return_regency_id" class="form-select form-select-sm" style="border-radius:8px;">
                                        <option value="">-- Pilih Kota / Kabupaten --</option>
                                    </select>
                                </div>
                            </div>

                            <div class="row g-2 mb-2">
                                <div class="col-12 col-sm-6">
                                    <label for="return_district_id" class="form-label" style="font-size:.75rem;">Kecamatan</label>
                                    <select name="return_district_id" id="return_district_id" class="form-select form-select-sm" style="border-radius:8px;">
                                        <option value="">-- Pilih Kecamatan --</option>
                                    </select>
                                </div>
                                <div class="col-12 col-sm-6">
                                    <label for="return_village_id" class="form-label" style="font-size:.75rem;">Kelurahan / Desa</label>
                                    <select name="return_village_id" id="return_village_id" class="form-select form-select-sm" style="border-radius:8px;">
                                        <option value="">-- Pilih Kelurahan / Desa --</option>
                                    </select>
                                </div>
                            </div>

                            <div class="row g-2 mb-2">
                                <div class="col-12 col-sm-6">
                                    <label for="return_rt_rw" class="form-label" style="font-size:.75rem;">RT / RW (Opsional)</label>
                                    <input type="text" name="return_rt_rw" id="return_rt_rw" value="{{ old('return_rt_rw') }}" placeholder="Contoh: RT 01 / RW 02"
                                        class="form-control form-control-sm" style="border-radius:8px;">
                                </div>
                                <div class="col-12 col-sm-6">
                                    <label for="return_postal_code" class="form-label" style="font-size:.75rem;">Kode Pos</label>
                                    <input type="text" name="return_postal_code" id="return_postal_code" value="{{ old('return_postal_code') }}" placeholder="Contoh: 55271"
                                        class="form-control form-control-sm" style="border-radius:8px;">
                                </div>
                            </div>

                            <div class="mt-2">
                                <label for="return_address" class="form-label fw-semibold" style="font-size:.75rem;">
                                    Detail Alamat Pengembalian <span class="text-danger">*</span>
                                </label>
                                <textarea name="return_address" id="return_address" rows="2" placeholder="Alamat lengkap lokasi pengembalian mobil"
                                    class="form-control form-control-sm" style="border-radius:8px;">{{ old('return_address', $returnAddress) }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Section 4: Layanan Sopir & Catatan -->
                <div class="mb-4 pt-3 border-top">
                    <div class="p-3 rounded-3 mb-3 d-flex align-items-center gap-3" style="background:#f8fafc;border:1px solid #e2e8f0;">
                        <input class="form-check-input mt-0" type="checkbox" name="needs_driver" id="needs_driver" value="1" {{ old('needs_driver', $needsDriver) ? 'checked' : '' }} style="width:1.25rem;height:1.25rem;accent-color:var(--primary);">
                        <label class="form-check-label cursor-pointer" for="needs_driver">
                            <span class="fw-bold d-block text-dark" style="font-size:.85rem;">Gunakan Layanan Sopir (+ Rp 150.000 / hari)</span>
                            <span class="text-muted" style="font-size:.75rem;">Sopir profesional berpengalaman siap mengantar Anda selama sewa.</span>
                        </label>
                    </div>

                    <div class="mb-3">
                        <label for="notes" class="form-label fw-semibold" style="font-size:.8rem;">Catatan Tambahan (Opsional)</label>
                        <textarea name="notes" id="notes" rows="2" placeholder="Informasi khusus untuk staf serah terima"
                            class="form-control form-control-sm" style="border-radius:8px;">{{ old('notes') }}</textarea>
                    </div>
                </div>

                <div class="pt-3 border-top d-flex flex-column flex-sm-row align-items-center justify-content-between gap-3">
                    <span class="text-muted" style="font-size:.75rem;"><i class="fas fa-shield-alt text-success me-1"></i>Pemesanan aman dengan sistem anti double-booking.</span>
                    <button type="submit" class="btn btn-lg fw-bold text-white shadow-sm px-4 py-2"
                            style="background:var(--primary);border-radius:12px;font-size:.95rem;">
                        Konfirmasi & Lanjut Pembayaran <i class="fas fa-arrow-right ms-1"></i>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Ringkasan Armada & Harga (Kolom Kanan) -->
    <div class="col-12 col-lg-4">
        <div class="card border-0 shadow-sm p-4 position-sticky" style="top:90px;border-radius:20px;">
            <h5 class="fw-bold text-dark border-bottom pb-3 mb-3" style="font-size:1.1rem;">Ringkasan Armada</h5>

            <!-- Info Mobil -->
            <div class="d-flex align-items-center gap-3 mb-3">
                <div class="overflow-hidden rounded-3 flex-shrink-0" style="width:70px;height:52px;background:#f1f5f9;">
                    @if($vehicle->primaryImage)
                        <img src="{{ asset('storage/' . $vehicle->primaryImage->image_path) }}" class="w-100 h-100 object-fit-cover">
                    @else
                        <div class="d-flex align-items-center justify-content-center h-100">
                            <i class="fas fa-car text-muted"></i>
                        </div>
                    @endif
                </div>
                <div class="min-w-0 flex-grow-1">
                    <strong class="text-dark d-block text-truncate" style="font-size:.9rem;">{{ $vehicle->brand }} {{ $vehicle->model }}</strong>
                    <span class="text-muted d-block text-truncate" style="font-size:.75rem;">{{ $vehicle->category->label() }} &bull; {{ $vehicle->seats }} Kursi</span>
                </div>
            </div>

            <!-- Rincian Biaya -->
            <div class="p-3 rounded-3 mb-3" style="background:#f8fafc;font-size:.8rem;">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="text-muted">Tarif Dasar / Hari:</span>
                    <strong class="text-dark text-nowrap">Rp {{ number_format($pricing['daily_rate_snapshot'], 0, ',', '.') }}</strong>
                </div>
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="text-muted">Durasi Sewa:</span>
                    <strong class="text-dark text-nowrap">{{ $pricing['rental_days'] }} Hari</strong>
                </div>
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="text-muted">Subtotal Sewa:</span>
                    <strong class="text-dark text-nowrap">Rp {{ number_format($pricing['subtotal'], 0, ',', '.') }}</strong>
                </div>
                @if($pricing['additional_fee'] > 0)
                    <div class="d-flex align-items-center justify-content-between mb-2 text-primary">
                        <span>Biaya Sopir ({{ $pricing['rental_days'] }} hr):</span>
                        <strong class="text-nowrap">+ Rp {{ number_format($pricing['additional_fee'], 0, ',', '.') }}</strong>
                    </div>
                @endif
                <div class="d-flex align-items-center justify-content-between pt-2 border-top text-secondary">
                    <span>Deposit Jaminan (Kembali):</span>
                    <strong class="text-nowrap">Rp {{ number_format($pricing['deposit_amount'], 0, ',', '.') }}</strong>
                </div>
            </div>

            <!-- TOTAL PEMBAYARAN: STRICTLY INLINE, NO WRAP -->
            <div class="pt-3 border-top d-flex align-items-baseline justify-content-between gap-2" style="white-space:nowrap;">
                <span class="fw-bold text-dark text-nowrap" style="font-size:.9rem;">Total Pembayaran:</span>
                <span class="fw-bold text-nowrap text-end" style="font-size:1.45rem;color:var(--primary);letter-spacing:-.5px;">
                    Rp {{ number_format($pricing['total_amount'], 0, ',', '.') }}
                </span>
            </div>

            <!-- Tip Info -->
            <div class="p-3 rounded-3 mt-3" style="background:#eff6ff;border:1px solid #bfdbfe;font-size:.75rem;color:#1e40af;">
                <div class="fw-bold mb-1"><i class="fas fa-info-circle me-1"></i>Info Serah Terima</div>
                <p class="mb-0 text-muted" style="line-height:1.5;">
                    Staf pengantaran kami akan menghubungi Anda sebelum waktu penjemputan dan menyesuaikan titik temu sesuai pin peta.
                </p>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    // -------------------------------------------------------------
    // Helper: Dynamic Cascading Dropdowns
    // -------------------------------------------------------------
    async function loadRegencies(provinceId, regencySelectId, selectedValue = '') {
        const select = document.getElementById(regencySelectId);
        select.innerHTML = '<option value="">-- Memuat Kota / Kabupaten... --</option>';
        if (!provinceId) {
            select.innerHTML = '<option value="">-- Pilih Kota / Kabupaten --</option>';
            return;
        }

        try {
            const res = await fetch(`/regional/regencies?province_id=${provinceId}`);
            const data = await res.json();
            let html = '<option value="">-- Pilih Kota / Kabupaten --</option>';
            data.forEach(item => {
                const sel = (item.id === selectedValue) ? 'selected' : '';
                html += `<option value="${item.id}" ${sel}>${item.name}</option>`;
            });
            select.innerHTML = html;
        } catch (e) {
            select.innerHTML = '<option value="">-- Gagal memuat data --</option>';
        }
    }

    async function loadDistricts(regencyId, districtSelectId, selectedValue = '') {
        const select = document.getElementById(districtSelectId);
        select.innerHTML = '<option value="">-- Memuat Kecamatan... --</option>';
        if (!regencyId) {
            select.innerHTML = '<option value="">-- Pilih Kecamatan --</option>';
            return;
        }

        try {
            const res = await fetch(`/regional/districts?regency_id=${regencyId}`);
            const data = await res.json();
            let html = '<option value="">-- Pilih Kecamatan --</option>';
            data.forEach(item => {
                const sel = (item.id === selectedValue) ? 'selected' : '';
                html += `<option value="${item.id}" ${sel}>${item.name}</option>`;
            });
            select.innerHTML = html;
        } catch (e) {
            select.innerHTML = '<option value="">-- Gagal memuat data --</option>';
        }
    }

    async function loadVillages(districtId, villageSelectId, selectedValue = '') {
        const select = document.getElementById(villageSelectId);
        select.innerHTML = '<option value="">-- Memuat Kelurahan / Desa... --</option>';
        if (!districtId) {
            select.innerHTML = '<option value="">-- Pilih Kelurahan / Desa --</option>';
            return;
        }

        try {
            const res = await fetch(`/regional/villages?district_id=${districtId}`);
            const data = await res.json();
            let html = '<option value="">-- Pilih Kelurahan / Desa --</option>';
            data.forEach(item => {
                const sel = (item.id === selectedValue) ? 'selected' : '';
                html += `<option value="${item.id}" data-postal="${item.postal_code || ''}" ${sel}>${item.name}</option>`;
            });
            select.innerHTML = html;
        } catch (e) {
            select.innerHTML = '<option value="">-- Gagal memuat data --</option>';
        }
    }

    // Reverse geocode via Nominatim OSM
    async function reverseGeocode(lat, lng, targetTextareaId) {
        try {
            const response = await fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lng}&zoom=18&addressdetails=1`, {
                headers: { 'Accept-Language': 'id' }
            });
            const data = await response.json();
            if (data && data.display_name) {
                const textarea = document.getElementById(targetTextareaId);
                textarea.value = data.display_name;
            }
        } catch (e) {
            console.warn('Geocoding error:', e);
        }
    }

    // -------------------------------------------------------------
    // Pickup Map
    // -------------------------------------------------------------
    const initialPickupLat = parseFloat(document.getElementById('pickup_latitude').value) || -7.7956;
    const initialPickupLng = parseFloat(document.getElementById('pickup_longitude').value) || 110.3695;

    const pickupMap = L.map('pickup-map').setView([initialPickupLat, initialPickupLng], 14);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '© OpenStreetMap'
    }).addTo(pickupMap);

    const pickupMarker = L.marker([initialPickupLat, initialPickupLng], {
        draggable: true
    }).addTo(pickupMap);

    function updatePickupCoords(lat, lng, geocode = false) {
        document.getElementById('pickup_latitude').value = lat.toFixed(7);
        document.getElementById('pickup_longitude').value = lng.toFixed(7);
        document.getElementById('pickup-coords-display').innerText = `Lat: ${lat.toFixed(5)}, Lng: ${lng.toFixed(5)}`;
        if (geocode) {
            reverseGeocode(lat, lng, 'pickup_address');
        }
    }

    pickupMarker.on('dragend', function (e) {
        const pos = e.target.getLatLng();
        updatePickupCoords(pos.lat, pos.lng, true);
    });

    pickupMap.on('click', function (e) {
        pickupMarker.setLatLng(e.latlng);
        updatePickupCoords(e.latlng.lat, e.latlng.lng, true);
    });

    document.getElementById('btn-pickup-gps').addEventListener('click', function () {
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(function (position) {
                const lat = position.coords.latitude;
                const lng = position.coords.longitude;
                pickupMap.setView([lat, lng], 16);
                pickupMarker.setLatLng([lat, lng]);
                updatePickupCoords(lat, lng, true);
            });
        }
    });

    // Cascades for Pickup
    const pickupProv = document.getElementById('pickup_province_id');
    const pickupReg = document.getElementById('pickup_regency_id');
    const pickupDist = document.getElementById('pickup_district_id');
    const pickupVill = document.getElementById('pickup_village_id');
    const pickupPostal = document.getElementById('pickup_postal_code');

    if (pickupProv.value) {
        loadRegencies(pickupProv.value, 'pickup_regency_id', '{{ old("pickup_regency_id", "3471") }}').then(() => {
            if (pickupReg.value) {
                loadDistricts(pickupReg.value, 'pickup_district_id', '{{ old("pickup_district_id") }}').then(() => {
                    if (pickupDist.value) {
                        loadVillages(pickupDist.value, 'pickup_village_id', '{{ old("pickup_village_id") }}');
                    }
                });
            }
        });
    }

    pickupProv.addEventListener('change', function () {
        loadRegencies(this.value, 'pickup_regency_id');
        pickupDist.innerHTML = '<option value="">-- Pilih Kecamatan --</option>';
        pickupVill.innerHTML = '<option value="">-- Pilih Kelurahan / Desa --</option>';
    });

    pickupReg.addEventListener('change', function () {
        loadDistricts(this.value, 'pickup_district_id');
        pickupVill.innerHTML = '<option value="">-- Pilih Kelurahan / Desa --</option>';
    });

    pickupDist.addEventListener('change', function () {
        loadVillages(this.value, 'pickup_village_id');
    });

    pickupVill.addEventListener('change', function () {
        const opt = this.options[this.selectedIndex];
        if (opt && opt.dataset.postal && !pickupPostal.value.trim()) {
            pickupPostal.value = opt.dataset.postal;
        }
    });

    // -------------------------------------------------------------
    // Return Map & Cascades
    // -------------------------------------------------------------
    const sameCheckbox = document.getElementById('same_as_pickup');
    const returnContainer = document.getElementById('return-address-container');
    let returnMap = null;
    let returnMarker = null;

    function initReturnMap() {
        if (returnMap) {
            setTimeout(() => returnMap.invalidateSize(), 200);
            return;
        }

        const initialReturnLat = parseFloat(document.getElementById('return_latitude').value) || initialPickupLat;
        const initialReturnLng = parseFloat(document.getElementById('return_longitude').value) || initialPickupLng;

        returnMap = L.map('return-map').setView([initialReturnLat, initialReturnLng], 14);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '© OpenStreetMap'
        }).addTo(returnMap);

        returnMarker = L.marker([initialReturnLat, initialReturnLng], {
            draggable: true
        }).addTo(returnMap);

        function updateReturnCoords(lat, lng, geocode = false) {
            document.getElementById('return_latitude').value = lat.toFixed(7);
            document.getElementById('return_longitude').value = lng.toFixed(7);
            document.getElementById('return-coords-display').innerText = `Lat: ${lat.toFixed(5)}, Lng: ${lng.toFixed(5)}`;
            if (geocode) {
                reverseGeocode(lat, lng, 'return_address');
            }
        }

        returnMarker.on('dragend', function (e) {
            const pos = e.target.getLatLng();
            updateReturnCoords(pos.lat, pos.lng, true);
        });

        returnMap.on('click', function (e) {
            returnMarker.setLatLng(e.latlng);
            updateReturnCoords(e.latlng.lat, e.latlng.lng, true);
        });

        document.getElementById('btn-return-gps').addEventListener('click', function () {
            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(function (position) {
                    const lat = position.coords.latitude;
                    const lng = position.coords.longitude;
                    returnMap.setView([lat, lng], 16);
                    returnMarker.setLatLng([lat, lng]);
                    updateReturnCoords(lat, lng, true);
                });
            }
        });

        // Return Regional Cascades
        const returnProv = document.getElementById('return_province_id');
        const returnReg = document.getElementById('return_regency_id');
        const returnDist = document.getElementById('return_district_id');
        const returnVill = document.getElementById('return_village_id');
        const returnPostal = document.getElementById('return_postal_code');

        returnProv.addEventListener('change', function () {
            loadRegencies(this.value, 'return_regency_id');
            returnDist.innerHTML = '<option value="">-- Pilih Kecamatan --</option>';
            returnVill.innerHTML = '<option value="">-- Pilih Kelurahan / Desa --</option>';
        });

        returnReg.addEventListener('change', function () {
            loadDistricts(this.value, 'return_district_id');
            returnVill.innerHTML = '<option value="">-- Pilih Kelurahan / Desa --</option>';
        });

        returnDist.addEventListener('change', function () {
            loadVillages(this.value, 'return_village_id');
        });

        returnVill.addEventListener('change', function () {
            const opt = this.options[this.selectedIndex];
            if (opt && opt.dataset.postal && !returnPostal.value.trim()) {
                returnPostal.value = opt.dataset.postal;
            }
        });
    }

    sameCheckbox.addEventListener('change', function () {
        if (this.checked) {
            returnContainer.classList.add('d-none');
        } else {
            returnContainer.classList.remove('d-none');
            initReturnMap();
        }
    });

    // Form submit handler: if same_as_pickup is checked, clone pickup values to return values
    document.getElementById('booking-form').addEventListener('submit', function () {
        if (sameCheckbox.checked) {
            document.getElementById('return_address').value = document.getElementById('pickup_address').value;
            document.getElementById('return_latitude').value = document.getElementById('pickup_latitude').value;
            document.getElementById('return_longitude').value = document.getElementById('pickup_longitude').value;
            document.getElementById('return_province_id').value = document.getElementById('pickup_province_id').value;
            document.getElementById('return_regency_id').value = document.getElementById('pickup_regency_id').value;
            document.getElementById('return_district_id').value = document.getElementById('pickup_district_id').value;
            document.getElementById('return_village_id').value = document.getElementById('pickup_village_id').value;
            document.getElementById('return_rt_rw').value = document.getElementById('pickup_rt_rw').value;
            document.getElementById('return_postal_code').value = document.getElementById('pickup_postal_code').value;
        }
    });
});
</script>
@endpush
