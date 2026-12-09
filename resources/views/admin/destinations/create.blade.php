@extends('layouts.admin')

@section('title', 'Tambah Destinasi — TripMate Automotive Admin')
@section('page_title', 'Tambah Destinasi Wisata')
@section('page_subtitle', 'Tambahkan lokasi destinasi, karakter medan, dan galeri foto')

@section('topbar_actions')
    <a href="{{ route('admin.destinations.index') }}" class="tm-btn-secondary text-xs">
        <span class="material-symbols-outlined text-[16px]">arrow_back</span>
        Kembali
    </a>
@endsection

@section('content')
<form action="{{ route('admin.destinations.store') }}" method="POST" enctype="multipart/form-data" class="tm-card p-6 max-w-4xl space-y-5">
    @csrf
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
            <label class="tm-label">Nama Destinasi *</label>
            <input type="text" name="name" value="{{ old('name') }}" required placeholder="Contoh: Kawah Putih Ciwidey" class="tm-input">
        </div>
        <div>
            <label class="tm-label">Slug (Opsional)</label>
            <input type="text" name="slug" value="{{ old('slug') }}" placeholder="otomatis-dari-nama" class="tm-input">
        </div>
        <div>
            <label class="tm-label">Kota / Kabupaten *</label>
            <input type="text" name="city" value="{{ old('city') }}" required class="tm-input">
        </div>
        <div>
            <label class="tm-label">Provinsi</label>
            <input type="text" name="province" value="{{ old('province') }}" class="tm-input">
        </div>
        <div>
            <label class="tm-label">Tipe Medan *</label>
            <select name="terrain_type" required class="tm-select">
                @foreach(\App\Enums\TerrainType::cases() as $t)
                    <option value="{{ $t->value }}" @selected(old('terrain_type') === $t->value)>{{ $t->label() }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="tm-label">Kondisi Jalan *</label>
            <select name="road_condition" required class="tm-select">
                @foreach(\App\Enums\RoadCondition::cases() as $r)
                    <option value="{{ $r->value }}" @selected(old('road_condition') === $r->value)>{{ $r->label() }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="tm-label">Latitude</label>
            <input type="number" step="0.0000001" id="destLat" name="latitude" value="{{ old('latitude') }}" class="tm-input">
        </div>
        <div>
            <label class="tm-label">Longitude</label>
            <input type="number" step="0.0000001" id="destLng" name="longitude" value="{{ old('longitude') }}" class="tm-input">
        </div>
        <div class="sm:col-span-2">
            <label class="tm-label">Pilih Titik Koordinat di Peta (Klik Peta)</label>
            <div id="dest-picker-map" class="w-full h-60 rounded-xl border border-card-border overflow-hidden"></div>
        </div>
        <div class="sm:col-span-2">
            <label class="tm-label">Alamat Lengkap</label>
            <input type="text" name="address" value="{{ old('address') }}" class="tm-input">
        </div>
        <div class="sm:col-span-2">
            <label class="tm-label">Deskripsi</label>
            <textarea name="description" rows="3" class="tm-textarea">{{ old('description') }}</textarea>
        </div>
        <div class="sm:col-span-2">
            <label class="tm-label">Catatan Aksesibilitas</label>
            <textarea name="accessibility_notes" rows="2" class="tm-textarea">{{ old('accessibility_notes') }}</textarea>
        </div>
        <div class="sm:col-span-2">
            <label class="tm-label">Foto Destinasi (Multiple)</label>
            <input type="file" name="images[]" accept="image/*" multiple class="tm-input py-2 text-xs">
        </div>
    </div>
    <label class="flex items-center gap-2 text-xs font-semibold cursor-pointer">
        <input type="checkbox" name="is_active" value="1" @checked(old('is_active', true)) class="rounded border-card-border text-primary">
        Aktifkan destinasi di katalog pelanggan
    </label>
    <div class="flex justify-end gap-3 pt-4 border-t border-card-border">
        <a href="{{ route('admin.destinations.index') }}" class="tm-btn-secondary">Batal</a>
        <button type="submit" class="tm-btn-primary">Simpan Destinasi</button>
    </div>
</form>
@endsection

@push('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin=""/>
@endpush

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>
<script>
    if (typeof L !== 'undefined') {
        const latInput = document.getElementById('destLat');
        const lngInput = document.getElementById('destLng');
        const startLat = parseFloat(latInput.value) || -7.2504;
        const startLng = parseFloat(lngInput.value) || 112.7688;
        const map = L.map('dest-picker-map').setView([startLat, startLng], 6);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { attribution: '&copy; OpenStreetMap' }).addTo(map);
        let marker = latInput.value && lngInput.value ? L.marker([startLat, startLng]).addTo(map) : null;
        map.on('click', (e) => {
            latInput.value = e.latlng.lat.toFixed(6);
            lngInput.value = e.latlng.lng.toFixed(6);
            if (marker) marker.setLatLng(e.latlng);
            else marker = L.marker(e.latlng).addTo(map);
        });
    }
</script>
@endpush
