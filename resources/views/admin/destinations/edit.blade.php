@extends('layouts.admin')

@section('title', 'Edit Destinasi — TripMate Automotive Admin')
@section('page_title', 'Edit Destinasi: ' . $destination->name)
@section('page_subtitle', 'Perbarui informasi lokasi, medan, dan galeri foto destinasi')

@section('topbar_actions')
    <a href="{{ route('admin.destinations.index') }}" class="tm-btn-secondary text-xs">
        <span class="material-symbols-outlined text-[16px]">arrow_back</span>
        Kembali
    </a>
@endsection

@section('content')
<form action="{{ route('admin.destinations.update', $destination) }}" method="POST" enctype="multipart/form-data" class="tm-card p-6 max-w-4xl space-y-5">
    @csrf
    @method('PUT')
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
            <label class="tm-label">Nama Destinasi *</label>
            <input type="text" name="name" value="{{ old('name', $destination->name) }}" required class="tm-input">
        </div>
        <div>
            <label class="tm-label">Slug</label>
            <input type="text" name="slug" value="{{ old('slug', $destination->slug) }}" class="tm-input">
        </div>
        <div>
            <label class="tm-label">Kota / Kabupaten *</label>
            <input type="text" name="city" value="{{ old('city', $destination->city) }}" required class="tm-input">
        </div>
        <div>
            <label class="tm-label">Provinsi</label>
            <input type="text" name="province" value="{{ old('province', $destination->province) }}" class="tm-input">
        </div>
        <div>
            <label class="tm-label">Tipe Medan *</label>
            <select name="terrain_type" required class="tm-select">
                @foreach(\App\Enums\TerrainType::cases() as $t)
                    <option value="{{ $t->value }}" @selected(old('terrain_type', $destination->terrain_type?->value) === $t->value)>{{ $t->label() }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="tm-label">Kondisi Jalan *</label>
            <select name="road_condition" required class="tm-select">
                @foreach(\App\Enums\RoadCondition::cases() as $r)
                    <option value="{{ $r->value }}" @selected(old('road_condition', $destination->road_condition?->value) === $r->value)>{{ $r->label() }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="tm-label">Latitude</label>
            <input type="number" step="0.0000001" id="destLat" name="latitude" value="{{ old('latitude', $destination->latitude) }}" class="tm-input">
        </div>
        <div>
            <label class="tm-label">Longitude</label>
            <input type="number" step="0.0000001" id="destLng" name="longitude" value="{{ old('longitude', $destination->longitude) }}" class="tm-input">
        </div>
        <div class="sm:col-span-2">
            <label class="tm-label">Pilih Titik Koordinat di Peta (Klik Peta)</label>
            <div id="dest-picker-map" class="w-full h-60 rounded-xl border border-card-border overflow-hidden"></div>
        </div>
        <div class="sm:col-span-2">
            <label class="tm-label">Alamat Lengkap</label>
            <input type="text" name="address" value="{{ old('address', $destination->address) }}" class="tm-input">
        </div>
        <div class="sm:col-span-2">
            <label class="tm-label">Deskripsi</label>
            <textarea name="description" rows="3" class="tm-textarea">{{ old('description', $destination->description) }}</textarea>
        </div>
        <div class="sm:col-span-2">
            <label class="tm-label">Catatan Aksesibilitas</label>
            <textarea name="accessibility_notes" rows="2" class="tm-textarea">{{ old('accessibility_notes', $destination->accessibility_notes) }}</textarea>
        </div>
    </div>

    @if($destination->images->isNotEmpty())
        <div>
            <div class="tm-label">Galeri Foto Saat Ini (Centang untuk menghapus)</div>
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                @foreach($destination->images as $img)
                    <label class="relative block rounded-xl overflow-hidden border border-card-border cursor-pointer">
                        <img src="{{ asset('storage/' . $img->image_path) }}" class="w-full h-24 object-cover">
                        <span class="absolute bottom-1.5 left-1.5 bg-white/95 px-2 py-0.5 rounded text-[10.5px] font-semibold flex items-center gap-1">
                            <input type="checkbox" name="remove_image_ids[]" value="{{ $img->id }}" class="rounded text-danger">
                            Hapus
                        </span>
                    </label>
                @endforeach
            </div>
        </div>
    @endif

    <div>
        <label class="tm-label">Tambah Foto Baru (Multiple)</label>
        <input type="file" name="images[]" accept="image/*" multiple class="tm-input py-2 text-xs">
    </div>

    <label class="flex items-center gap-2 text-xs font-semibold cursor-pointer">
        <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $destination->is_active)) class="rounded border-card-border text-primary">
        Aktifkan destinasi
    </label>

    <div class="flex justify-end gap-3 pt-4 border-t border-card-border">
        <a href="{{ route('admin.destinations.index') }}" class="tm-btn-secondary">Batal</a>
        <button type="submit" class="tm-btn-primary">Simpan Perubahan</button>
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
        const map = L.map('dest-picker-map').setView([startLat, startLng], latInput.value ? 12 : 6);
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
