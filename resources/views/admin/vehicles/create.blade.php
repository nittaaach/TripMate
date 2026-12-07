@extends('layouts.admin')

@section('title', 'Tambah Armada — Admin TripMate')
@section('page_title', 'Tambah Unit Armada Mobil Baru')
@section('page_subtitle', 'Daftarkan unit mobil baru beserta spesifikasi teknis, tarif, dan medan yang didukung')

@section('content')
<div class="row justify-content-center">
    <div class="col-12 col-lg-10">
        <div class="adm-card p-4 p-md-5 mb-4">
            <form action="{{ route('admin.vehicles.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="row g-3 mb-3">
                    <div class="col-12 col-md-4">
                        <label class="adm-label">Kode Unit <span class="text-danger">*</span></label>
                        <input type="text" name="vehicle_code" value="{{ old('vehicle_code', 'TM-' . rand(100, 999)) }}" required class="form-control adm-input">
                    </div>
                    <div class="col-12 col-md-4">
                        <label class="adm-label">Merek (Brand) <span class="text-danger">*</span></label>
                        <input type="text" name="brand" value="{{ old('brand') }}" placeholder="Toyota / Honda / Mitsubishi" required class="form-control adm-input">
                    </div>
                    <div class="col-12 col-md-4">
                        <label class="adm-label">Model / Varian <span class="text-danger">*</span></label>
                        <input type="text" name="model" value="{{ old('model') }}" placeholder="Innova Zenix / Pajero Sport" required class="form-control adm-input">
                    </div>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-6 col-md-3">
                        <label class="adm-label">Tahun</label>
                        <input type="number" name="year" value="{{ old('year', date('Y')) }}" class="form-control adm-input">
                    </div>
                    <div class="col-6 col-md-3">
                        <label class="adm-label">Kategori <span class="text-danger">*</span></label>
                        <select name="category" required class="form-select adm-select">
                            @foreach(\App\Enums\VehicleCategory::cases() as $cat)
                                <option value="{{ $cat->value }}" {{ old('category') === $cat->value ? 'selected' : '' }}>{{ $cat->label() }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-6 col-md-3">
                        <label class="adm-label">Transmisi <span class="text-danger">*</span></label>
                        <select name="transmission" required class="form-select adm-select">
                            @foreach(\App\Enums\TransmissionType::cases() as $tr)
                                <option value="{{ $tr->value }}" {{ old('transmission') === $tr->value ? 'selected' : '' }}>{{ $tr->label() }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-6 col-md-3">
                        <label class="adm-label">Bahan Bakar <span class="text-danger">*</span></label>
                        <select name="fuel_type" required class="form-select adm-select">
                            @foreach(\App\Enums\FuelType::cases() as $f)
                                <option value="{{ $f->value }}" {{ old('fuel_type') === $f->value ? 'selected' : '' }}>{{ $f->label() }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-12 col-md-4">
                        <label class="adm-label">Kapasitas Kursi (Termasuk Sopir) <span class="text-danger">*</span></label>
                        <input type="number" name="seats" value="{{ old('seats', 7) }}" min="1" max="30" required class="form-control adm-input">
                    </div>
                    <div class="col-12 col-md-4">
                        <label class="adm-label">Volume Bagasi (Liter)</label>
                        <input type="number" name="luggage_capacity_l" value="{{ old('luggage_capacity_l', 400) }}" class="form-control adm-input">
                    </div>
                    <div class="col-12 col-md-4">
                        <label class="adm-label">Ground Clearance (mm)</label>
                        <input type="number" name="ground_clearance_mm" value="{{ old('ground_clearance_mm', 190) }}" class="form-control adm-input">
                    </div>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-12 col-md-6">
                        <label class="adm-label">Tarif Sewa Harian (Rp) <span class="text-danger">*</span></label>
                        <input type="number" name="daily_rate" value="{{ old('daily_rate', 500000) }}" required class="form-control adm-input">
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="adm-label">Deposit Jaminan (Rp) <span class="text-danger">*</span></label>
                        <input type="number" name="deposit_amount" value="{{ old('deposit_amount', 1000000) }}" required class="form-control adm-input">
                    </div>
                </div>

                <!-- Suitable Terrain -->
                <div class="mb-3">
                    <label class="adm-label">Karakteristik Medan yang Didukung <span class="text-danger">*</span></label>
                    <div class="row g-2 p-3 rounded-3" style="background: var(--surface-container-low); border: 1px solid var(--adm-border);">
                        @foreach(\App\Enums\TerrainType::cases() as $ter)
                            <div class="col-6 col-md-4">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="suitable_terrain[]" value="{{ $ter->value }}" id="terrain_{{ $ter->value }}"
                                        {{ in_array($ter->value, old('suitable_terrain', ['city', 'highway'])) ? 'checked' : '' }} style="accent-color: var(--primary-container);">
                                    <label class="form-check-label" for="terrain_{{ $ter->value }}" style="font-size: 13px; cursor: pointer;">
                                        {{ $ter->label() }}
                                    </label>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Suitable Road Conditions -->
                <div class="mb-3">
                    <label class="adm-label">Kondisi Jalan yang Sesuai <span class="text-danger">*</span></label>
                    <div class="row g-2 p-3 rounded-3" style="background: var(--surface-container-low); border: 1px solid var(--adm-border);">
                        @foreach(\App\Enums\RoadCondition::cases() as $rc)
                            <div class="col-6 col-md-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="suitable_road_conditions[]" value="{{ $rc->value }}" id="road_{{ $rc->value }}"
                                        {{ in_array($rc->value, old('suitable_road_conditions', ['good', 'moderate'])) ? 'checked' : '' }} style="accent-color: var(--primary-container);">
                                    <label class="form-check-label" for="road_{{ $rc->value }}" style="font-size: 13px; cursor: pointer;">
                                        {{ $rc->label() }}
                                    </label>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="row g-3 mb-3 align-items-center">
                    <div class="col-12 col-md-4">
                        <label class="adm-label">Status Operasional</label>
                        <select name="status" class="form-select adm-select">
                            @foreach(\App\Enums\VehicleStatus::cases() as $st)
                                <option value="{{ $st->value }}" {{ old('status') === $st->value ? 'selected' : '' }}>{{ $st->label() }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-6 col-md-4">
                        <div class="form-check mt-md-4">
                            <input class="form-check-input" type="checkbox" name="is_available" value="1" id="is_available" {{ old('is_available', true) ? 'checked' : '' }} style="accent-color: var(--primary-container);">
                            <label class="form-check-label fw-semibold" for="is_available" style="font-size: 13px; cursor: pointer;">
                                Tersedia untuk disewa
                            </label>
                        </div>
                    </div>
                    <div class="col-6 col-md-4">
                        <div class="form-check mt-md-4">
                            <input class="form-check-input" type="checkbox" name="has_ac" value="1" id="has_ac" {{ old('has_ac', true) ? 'checked' : '' }} style="accent-color: var(--primary-container);">
                            <label class="form-check-label fw-semibold" for="has_ac" style="font-size: 13px; cursor: pointer;">
                                Fasilitas AC Dingin
                            </label>
                        </div>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="adm-label">Deskripsi Tambahan</label>
                    <textarea name="description" rows="3" class="form-control adm-textarea">{{ old('description') }}</textarea>
                </div>

                <!-- Foto Armada Mobil -->
                <div class="mb-4 pt-3 border-top" style="border-color: var(--adm-border) !important;">
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <div class="rounded-2 d-flex align-items-center justify-content-center" style="width: 34px; height: 34px; background: var(--primary-soft); color: var(--primary-container);">
                            <span class="material-symbols-outlined" style="font-size: 19px;">add_a_photo</span>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-0" style="font-family: var(--font-heading); font-size: 15px; color: var(--on-surface);">Foto Armada Mobil</h6>
                            <p class="mb-0" style="font-size: 12px; color: var(--text-muted);">Unggah foto utama &amp; foto galeri tambahan langsung saat mendaftarkan unit (JPG, PNG, WebP maks. 4 MB)</p>
                        </div>
                    </div>

                    <div class="p-3 p-md-4 rounded-3" style="background: var(--surface-container-low); border: 1px dashed var(--outline-variant);">
                        <div class="row g-3">
                            <div class="col-12 col-md-6">
                                <label for="primary_image" class="adm-label">Foto Utama (Thumbnail Katalog)</label>
                                <input type="file" name="primary_image" id="primary_image" accept="image/*" class="form-control adm-input" onchange="previewPrimaryImage(event)">
                                <div id="primary-preview-box" class="mt-2 d-none">
                                    <img id="primary-preview-img" src="" alt="Preview Foto Utama" class="rounded-3 border object-fit-cover" style="width: 100%; max-width: 240px; height: 140px; border-color: var(--adm-border) !important;">
                                </div>
                            </div>

                            <div class="col-12 col-md-6">
                                <label for="gallery_images" class="adm-label">Foto Galeri Tambahan (Opsional, Bisa Banyak)</label>
                                <input type="file" name="images[]" id="gallery_images" accept="image/*" multiple class="form-control adm-input" onchange="previewGalleryImages(event)">
                                <div id="gallery-preview-box" class="mt-2 d-flex flex-wrap gap-2"></div>
                            </div>

                            <div class="col-12">
                                <label for="alt_text" class="adm-label">Keterangan / Alt Text Foto (Opsional)</label>
                                <input type="text" name="alt_text" id="alt_text" value="{{ old('alt_text') }}" placeholder="Contoh: Toyota Innova Zenix tampak depan & interior" class="form-control adm-input">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="pt-3 border-top d-flex align-items-center justify-content-between" style="border-color: var(--adm-border) !important;">
                    <a href="{{ route('admin.vehicles.index') }}" class="adm-btn-ghost">Batal</a>
                    <button type="submit" class="adm-btn-primary">
                        <span class="material-symbols-outlined" style="font-size: 17px;">save</span>
                        <span>Simpan Unit Armada</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function previewPrimaryImage(event) {
    const file = event.target.files[0];
    const box = document.getElementById('primary-preview-box');
    const img = document.getElementById('primary-preview-img');
    if (file) {
        img.src = URL.createObjectURL(file);
        box.classList.remove('d-none');
    } else {
        img.src = '';
        box.classList.add('d-none');
    }
}

function previewGalleryImages(event) {
    const container = document.getElementById('gallery-preview-box');
    container.innerHTML = '';
    Array.from(event.target.files).forEach(function (file) {
        const img = document.createElement('img');
        img.src = URL.createObjectURL(file);
        img.className = 'rounded-2 border object-fit-cover';
        img.style.width = '76px';
        img.style.height = '56px';
        container.appendChild(img);
    });
}
</script>
@endpush
