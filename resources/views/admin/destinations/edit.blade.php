@extends('layouts.admin')

@section('title', 'Edit Destinasi — Admin TripMate')
@section('page_title', 'Edit Destinasi: ' . $destination->name)
@section('page_subtitle', 'Perbarui lokasi koordinat, galeri gambar destinasi, karakteristik medan, dan informasi wisata')

@push('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>
<style>
    .leaflet-container {
        z-index: 10 !important;
        font-family: inherit;
        border-radius: 12px;
    }
    .carousel-control-prev-icon,
    .carousel-control-next-icon {
        background-color: rgba(22, 28, 34, 0.65);
        border-radius: 50%;
        padding: 12px;
        background-size: 55%;
    }
    .dest-saved-item {
        position: relative;
        border-radius: 10px;
        overflow: hidden;
        border: 2px solid var(--adm-border);
        background: #fff;
        transition: opacity 0.2s ease, border-color 0.2s ease;
    }
    .dest-saved-item.marked-delete {
        opacity: 0.45;
        border-color: var(--error);
    }
    .dest-form-thumb {
        position: relative;
        width: 82px;
        height: 58px;
        border-radius: 8px;
        overflow: hidden;
        border: 2px solid var(--adm-border);
        flex-shrink: 0;
        cursor: pointer;
    }
    .dest-form-thumb.active {
        border-color: var(--primary-container);
    }
    .dest-form-thumb img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    .dest-form-thumb-remove {
        position: absolute;
        top: 2px;
        right: 2px;
        width: 20px;
        height: 20px;
        border-radius: 50%;
        border: none;
        background: rgba(186, 26, 26, 0.9);
        color: #fff;
        font-size: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        line-height: 1;
    }
</style>
@endpush

@section('content')
<div class="row justify-content-center">
    <div class="col-12 col-lg-10">
        <div class="adm-card p-4 p-md-5 mb-4">
            <form action="{{ route('admin.destinations.update', $destination) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="adm-label">Nama Destinasi <span class="text-danger">*</span></label>
                    <input type="text" name="name" value="{{ old('name', $destination->name) }}" required class="form-control adm-input">
                </div>

                <div class="mb-3">
                    <label class="adm-label">Slug URL</label>
                    <input type="text" name="slug" value="{{ old('slug', $destination->slug) }}" required class="form-control adm-input">
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-12 col-sm-6">
                        <label class="adm-label">Kota / Kabupaten <span class="text-danger">*</span></label>
                        <input type="text" name="city" value="{{ old('city', $destination->city) }}" required class="form-control adm-input">
                    </div>
                    <div class="col-12 col-sm-6">
                        <label class="adm-label">Provinsi</label>
                        <input type="text" name="province" value="{{ old('province', $destination->province) }}" class="form-control adm-input">
                    </div>
                </div>

                <!-- Interactive Map for Destination Coordinate Pinning -->
                <div class="mb-3 pt-3 border-top" style="border-color: var(--adm-border) !important;">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <label class="adm-label mb-0">Titik Koordinat Peta Destinasi</label>
                        <span style="font-size: 12px; color: var(--text-muted);">Klik atau geser pin marker pada peta</span>
                    </div>
                    <div class="mb-3 position-relative">
                        <div id="dest-picker-map" class="w-100 border" style="height: 260px; border-color: var(--adm-border) !important;"></div>
                    </div>
                    <div class="row g-3">
                        <div class="col-12 col-sm-6">
                            <label class="adm-label">Latitude</label>
                            <input type="number" step="any" name="latitude" id="dest_latitude" value="{{ old('latitude', $destination->latitude) }}" class="form-control adm-input">
                        </div>
                        <div class="col-12 col-sm-6">
                            <label class="adm-label">Longitude</label>
                            <input type="number" step="any" name="longitude" id="dest_longitude" value="{{ old('longitude', $destination->longitude) }}" class="form-control adm-input">
                        </div>
                    </div>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-12 col-sm-6">
                        <label class="adm-label">Tipe Karakteristik Medan <span class="text-danger">*</span></label>
                        <select name="terrain_type" required class="form-select adm-select">
                            @foreach(\App\Enums\TerrainType::cases() as $t)
                                <option value="{{ $t->value }}" {{ old('terrain_type', $destination->terrain_type->value) === $t->value ? 'selected' : '' }}>{{ $t->label() }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12 col-sm-6">
                        <label class="adm-label">Kondisi Jalan <span class="text-danger">*</span></label>
                        <select name="road_condition" required class="form-select adm-select">
                            @foreach(\App\Enums\RoadCondition::cases() as $r)
                                <option value="{{ $r->value }}" {{ old('road_condition', $destination->road_condition->value) === $r->value ? 'selected' : '' }}>{{ $r->label() }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="adm-label">Deskripsi Singkat</label>
                    <textarea name="description" rows="3" class="form-control adm-textarea">{{ old('description', $destination->description) }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="adm-label">Catatan Akses Jalan &amp; Tips</label>
                    <textarea name="accessibility_notes" rows="2" class="form-control adm-textarea">{{ old('accessibility_notes', $destination->accessibility_notes) }}</textarea>
                </div>

                <!-- Saved Images Carousel + Multi-Image Upload -->
                <div class="mb-4 pt-3 border-top" style="border-color: var(--adm-border) !important;">
                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-2">
                        <div>
                            <label class="adm-label mb-0">Galeri Gambar Destinasi (Bisa Lebih dari 5 Foto)</label>
                            <span style="font-size: 12px; color: var(--text-muted);">Kelola foto tersimpan dan tambahkan foto baru ke carousel destinasi.</span>
                        </div>
                    </div>

                    @php
                        $savedImages = $destination->images;
                    @endphp

                    @if($savedImages->isNotEmpty())
                        <!-- Carousel Preview for Existing Images -->
                        <div class="mb-3">
                            <div id="destSavedCarousel" class="carousel slide rounded-3 overflow-hidden border mb-2" data-bs-ride="false" style="background: #161c22; border-color: var(--adm-border) !important;">
                                @if($savedImages->count() > 1)
                                    <div class="carousel-indicators">
                                        @foreach($savedImages as $idx => $img)
                                            <button type="button" data-bs-target="#destSavedCarousel" data-bs-slide-to="{{ $idx }}" class="{{ $idx === 0 ? 'active' : '' }}" aria-current="{{ $idx === 0 ? 'true' : 'false' }}"></button>
                                        @endforeach
                                    </div>
                                @endif
                                <div class="carousel-inner">
                                    @foreach($savedImages as $idx => $img)
                                        <div class="carousel-item {{ $idx === 0 ? 'active' : '' }}">
                                            <img src="{{ asset('storage/' . $img->image_path) }}" class="d-block w-100" style="height: 260px; object-fit: contain;" alt="{{ $destination->name }}">
                                        </div>
                                    @endforeach
                                </div>
                                @if($savedImages->count() > 1)
                                    <button class="carousel-control-prev" type="button" data-bs-target="#destSavedCarousel" data-bs-slide="prev">
                                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                    </button>
                                    <button class="carousel-control-next" type="button" data-bs-target="#destSavedCarousel" data-bs-slide="next">
                                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                    </button>
                                @endif
                            </div>

                            <!-- Individual Manage Thumbnails -->
                            <div class="row g-2">
                                @foreach($savedImages as $idx => $img)
                                    <div class="col-4 col-sm-3 col-md-2">
                                        <div class="dest-saved-item p-1" id="saved-item-{{ $img->id }}">
                                            <img src="{{ asset('storage/' . $img->image_path) }}" class="w-100 rounded-2 object-fit-cover" style="height: 68px;" alt="Foto {{ $idx + 1 }}">
                                            @if($img->is_primary)
                                                <span class="badge position-absolute top-0 start-0 m-1" style="background: var(--primary-container); font-size: 9.5px;">Utama</span>
                                            @endif
                                            <label class="d-flex align-items-center justify-content-center gap-1 mt-1 mb-0" style="font-size: 11px; color: var(--error); cursor: pointer; font-weight: 600;">
                                                <input type="checkbox" name="remove_image_ids[]" value="{{ $img->id }}" style="accent-color: var(--error);"
                                                       onchange="document.getElementById('saved-item-{{ $img->id }}').classList.toggle('marked-delete', this.checked)">
                                                <span>Hapus</span>
                                            </label>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @elseif($destination->image_path)
                        <div class="mb-3 d-flex flex-column flex-sm-row align-items-start align-items-sm-center gap-3 p-3 rounded-3" style="background: var(--surface-container-low); border: 1px solid var(--adm-border);">
                            <img src="{{ asset('storage/' . $destination->image_path) }}" alt="{{ $destination->name }}" class="rounded-3 border object-fit-cover" style="width: 180px; height: 115px;">
                            <div>
                                <span class="d-block fw-semibold mb-1" style="font-size: 12.5px; color: var(--on-surface);">Gambar tersimpan</span>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="remove_image" value="1" id="remove_image" style="accent-color: var(--error);">
                                    <label class="form-check-label text-danger fw-semibold" for="remove_image" style="font-size: 12.5px; cursor: pointer;">
                                        Hapus gambar saat ini
                                    </label>
                                </div>
                            </div>
                        </div>
                    @endif

                    <!-- Add New Multi-Images Upload -->
                    <div class="p-3 p-md-4 rounded-3" style="background: var(--surface-container-low); border: 1px dashed var(--outline-variant);">
                        <label for="dest_images" class="adm-label">Tambah Foto Baru ke Galeri (Bisa Pilih Lebih dari 5 Foto)</label>
                        <div class="d-flex flex-wrap align-items-center gap-2">
                            <input type="file" name="images[]" id="dest_images" accept="image/*" multiple class="form-control adm-input" style="max-width: 460px;">
                            <span id="destSelectedCount" class="adm-pill d-none" style="background: var(--primary-soft); color: var(--primary);">0 Foto Baru</span>
                            <button type="button" id="clearAllSelectedBtn" class="adm-btn-ghost d-none" onclick="clearAllSelectedImages()">
                                <span class="material-symbols-outlined" style="font-size: 16px;">delete_sweep</span>
                                <span>Reset Pilihan</span>
                            </button>
                        </div>
                        <small class="d-block mt-1" style="font-size: 11.5px; color: var(--text-muted);">Format JPG, PNG, atau WebP maksimal 4 MB per foto.</small>

                        <!-- Live Carousel Preview for Newly Added Images -->
                        <div id="destFormPreviewWrap" class="mt-3 d-none">
                            <div id="destFormCarousel" class="carousel slide rounded-3 overflow-hidden border" data-bs-ride="false" style="background: #161c22; border-color: var(--adm-border) !important;">
                                <div class="carousel-indicators" id="destFormCarouselIndicators"></div>
                                <div class="carousel-inner" id="destFormCarouselInner"></div>
                                <button class="carousel-control-prev" type="button" data-bs-target="#destFormCarousel" data-bs-slide="prev" id="destFormPrev">
                                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                </button>
                                <button class="carousel-control-next" type="button" data-bs-target="#destFormCarousel" data-bs-slide="next" id="destFormNext">
                                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                </button>
                            </div>
                            <div id="destFormThumbStrip" class="d-flex flex-wrap gap-2 mt-2"></div>
                        </div>
                    </div>
                </div>

                <div class="mb-4">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="is_active" value="1" id="is_active" {{ old('is_active', $destination->is_active) ? 'checked' : '' }} style="accent-color: var(--primary-container);">
                        <label class="form-check-label fw-semibold" for="is_active" style="font-size: 13px; cursor: pointer;">
                            Aktifkan destinasi ini untuk dipilih customer
                        </label>
                    </div>
                </div>

                <div class="pt-3 border-top d-flex align-items-center justify-content-between" style="border-color: var(--adm-border) !important;">
                    <a href="{{ route('admin.destinations.index') }}" class="adm-btn-ghost">Batal</a>
                    <button type="submit" class="adm-btn-primary">
                        <span class="material-symbols-outlined" style="font-size: 17px;">save</span>
                        <span>Perbarui Destinasi</span>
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

let selectedDT = new DataTransfer();
let formCarouselInstance = null;

document.getElementById('dest_images').addEventListener('change', function (e) {
    Array.from(e.target.files).forEach(function (file) {
        selectedDT.items.add(file);
    });
    e.target.files = selectedDT.files;
    renderDestFormCarousel();
});

function removeSelectedFile(idx) {
    const newDT = new DataTransfer();
    Array.from(selectedDT.files).forEach(function (file, i) {
        if (i !== idx) newDT.items.add(file);
    });
    selectedDT = newDT;
    document.getElementById('dest_images').files = selectedDT.files;
    renderDestFormCarousel();
}

function clearAllSelectedImages() {
    selectedDT = new DataTransfer();
    document.getElementById('dest_images').value = '';
    renderDestFormCarousel();
}

function renderDestFormCarousel() {
    const files = Array.from(selectedDT.files);
    const wrap = document.getElementById('destFormPreviewWrap');
    const countBadge = document.getElementById('destSelectedCount');
    const clearBtn = document.getElementById('clearAllSelectedBtn');
    const indicators = document.getElementById('destFormCarouselIndicators');
    const inner = document.getElementById('destFormCarouselInner');
    const thumbs = document.getElementById('destFormThumbStrip');
    const prevBtn = document.getElementById('destFormPrev');
    const nextBtn = document.getElementById('destFormNext');

    indicators.innerHTML = '';
    inner.innerHTML = '';
    thumbs.innerHTML = '';

    if (formCarouselInstance) {
        formCarouselInstance.dispose();
        formCarouselInstance = null;
    }

    if (files.length === 0) {
        wrap.classList.add('d-none');
        countBadge.classList.add('d-none');
        clearBtn.classList.add('d-none');
        return;
    }

    wrap.classList.remove('d-none');
    countBadge.classList.remove('d-none');
    clearBtn.classList.remove('d-none');
    countBadge.textContent = files.length + ' Foto Baru';

    const showControls = files.length > 1;
    prevBtn.classList.toggle('d-none', !showControls);
    nextBtn.classList.toggle('d-none', !showControls);
    indicators.classList.toggle('d-none', !showControls);

    const carouselEl = document.getElementById('destFormCarousel');

    files.forEach(function (file, idx) {
        const url = URL.createObjectURL(file);

        const ind = document.createElement('button');
        ind.type = 'button';
        ind.setAttribute('data-bs-target', '#destFormCarousel');
        ind.setAttribute('data-bs-slide-to', String(idx));
        if (idx === 0) ind.className = 'active';
        indicators.appendChild(ind);

        const slide = document.createElement('div');
        slide.className = 'carousel-item' + (idx === 0 ? ' active' : '');
        const img = document.createElement('img');
        img.src = url;
        img.className = 'd-block w-100';
        img.style.height = '260px';
        img.style.objectFit = 'contain';
        slide.appendChild(img);
        inner.appendChild(slide);

        const thumbWrap = document.createElement('div');
        thumbWrap.className = 'dest-form-thumb' + (idx === 0 ? ' active' : '');
        thumbWrap.onclick = function () {
            if (formCarouselInstance) formCarouselInstance.to(idx);
        };
        const tImg = document.createElement('img');
        tImg.src = url;
        const rmBtn = document.createElement('button');
        rmBtn.type = 'button';
        rmBtn.className = 'dest-form-thumb-remove';
        rmBtn.innerHTML = '&times;';
        rmBtn.title = 'Hapus foto ini';
        rmBtn.onclick = function (ev) {
            ev.stopPropagation();
            removeSelectedFile(idx);
        };
        thumbWrap.appendChild(tImg);
        thumbWrap.appendChild(rmBtn);
        thumbs.appendChild(thumbWrap);
    });

    formCarouselInstance = new bootstrap.Carousel(carouselEl, { interval: false, ride: false });
    carouselEl.addEventListener('slid.bs.carousel', function (event) {
        thumbs.querySelectorAll('.dest-form-thumb').forEach(function (el, i) {
            el.classList.toggle('active', i === event.to);
        });
    });
}
</script>
@endpush
