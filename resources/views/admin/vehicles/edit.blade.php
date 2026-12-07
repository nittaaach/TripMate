@extends('layouts.admin')

@section('title', 'Edit Armada — Admin TripMate')
@section('page_title', 'Edit Data Armada: ' . $vehicle->brand . ' ' . $vehicle->model)
@section('page_subtitle', 'Perbarui informasi unit mobil, tarif, kecocokan medan, serta galeri foto armada')

@section('content')
<div class="row g-4">
    <!-- Vehicle Edit Form (2 Columns) -->
    <div class="col-12 col-lg-8">
        <div class="adm-card p-4 p-md-5 mb-4">
            <form action="{{ route('admin.vehicles.update', $vehicle) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row g-3 mb-3">
                    <div class="col-12 col-md-4">
                        <label class="adm-label">Kode Unit <span class="text-danger">*</span></label>
                        <input type="text" name="vehicle_code" value="{{ old('vehicle_code', $vehicle->vehicle_code) }}" required class="form-control adm-input">
                    </div>
                    <div class="col-12 col-md-4">
                        <label class="adm-label">Merek <span class="text-danger">*</span></label>
                        <input type="text" name="brand" value="{{ old('brand', $vehicle->brand) }}" required class="form-control adm-input">
                    </div>
                    <div class="col-12 col-md-4">
                        <label class="adm-label">Model <span class="text-danger">*</span></label>
                        <input type="text" name="model" value="{{ old('model', $vehicle->model) }}" required class="form-control adm-input">
                    </div>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-6 col-md-3">
                        <label class="adm-label">Tahun</label>
                        <input type="number" name="year" value="{{ old('year', $vehicle->year) }}" class="form-control adm-input">
                    </div>
                    <div class="col-6 col-md-3">
                        <label class="adm-label">Kategori <span class="text-danger">*</span></label>
                        <select name="category" required class="form-select adm-select">
                            @foreach(\App\Enums\VehicleCategory::cases() as $cat)
                                <option value="{{ $cat->value }}" {{ old('category', $vehicle->category->value) === $cat->value ? 'selected' : '' }}>{{ $cat->label() }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-6 col-md-3">
                        <label class="adm-label">Transmisi <span class="text-danger">*</span></label>
                        <select name="transmission" required class="form-select adm-select">
                            @foreach(\App\Enums\TransmissionType::cases() as $tr)
                                <option value="{{ $tr->value }}" {{ old('transmission', $vehicle->transmission->value) === $tr->value ? 'selected' : '' }}>{{ $tr->label() }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-6 col-md-3">
                        <label class="adm-label">Bahan Bakar <span class="text-danger">*</span></label>
                        <select name="fuel_type" required class="form-select adm-select">
                            @foreach(\App\Enums\FuelType::cases() as $f)
                                <option value="{{ $f->value }}" {{ old('fuel_type', $vehicle->fuel_type->value) === $f->value ? 'selected' : '' }}>{{ $f->label() }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-12 col-md-4">
                        <label class="adm-label">Kursi (Termasuk Sopir) <span class="text-danger">*</span></label>
                        <input type="number" name="seats" value="{{ old('seats', $vehicle->seats) }}" min="1" max="30" required class="form-control adm-input">
                    </div>
                    <div class="col-12 col-md-4">
                        <label class="adm-label">Volume Bagasi (Liter)</label>
                        <input type="number" name="luggage_capacity_l" value="{{ old('luggage_capacity_l', $vehicle->luggage_capacity_l) }}" class="form-control adm-input">
                    </div>
                    <div class="col-12 col-md-4">
                        <label class="adm-label">Ground Clearance (mm)</label>
                        <input type="number" name="ground_clearance_mm" value="{{ old('ground_clearance_mm', $vehicle->ground_clearance_mm) }}" class="form-control adm-input">
                    </div>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-12 col-md-6">
                        <label class="adm-label">Tarif Sewa Harian (Rp) <span class="text-danger">*</span></label>
                        <input type="number" name="daily_rate" value="{{ old('daily_rate', $vehicle->daily_rate) }}" required class="form-control adm-input">
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="adm-label">Deposit Jaminan (Rp) <span class="text-danger">*</span></label>
                        <input type="number" name="deposit_amount" value="{{ old('deposit_amount', $vehicle->deposit_amount) }}" required class="form-control adm-input">
                    </div>
                </div>

                <!-- Suitable Terrain -->
                <div class="mb-3">
                    <label class="adm-label">Karakteristik Medan yang Didukung <span class="text-danger">*</span></label>
                    <div class="row g-2 p-3 rounded-3" style="background: var(--surface-container-low); border: 1px solid var(--adm-border);">
                        @php $currentTerrains = (array) $vehicle->suitable_terrain; @endphp
                        @foreach(\App\Enums\TerrainType::cases() as $ter)
                            <div class="col-6 col-md-4">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="suitable_terrain[]" value="{{ $ter->value }}" id="terrain_{{ $ter->value }}"
                                        {{ in_array($ter->value, old('suitable_terrain', $currentTerrains)) ? 'checked' : '' }} style="accent-color: var(--primary-container);">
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
                        @php $currentRoads = (array) $vehicle->suitable_road_conditions; @endphp
                        @foreach(\App\Enums\RoadCondition::cases() as $rc)
                            <div class="col-6 col-md-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="suitable_road_conditions[]" value="{{ $rc->value }}" id="road_{{ $rc->value }}"
                                        {{ in_array($rc->value, old('suitable_road_conditions', $currentRoads)) ? 'checked' : '' }} style="accent-color: var(--primary-container);">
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
                                <option value="{{ $st->value }}" {{ old('status', $vehicle->status->value) === $st->value ? 'selected' : '' }}>{{ $st->label() }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-6 col-md-4">
                        <div class="form-check mt-md-4">
                            <input class="form-check-input" type="checkbox" name="is_available" value="1" id="is_available" {{ old('is_available', $vehicle->is_available) ? 'checked' : '' }} style="accent-color: var(--primary-container);">
                            <label class="form-check-label fw-semibold" for="is_available" style="font-size: 13px; cursor: pointer;">
                                Tersedia untuk disewa
                            </label>
                        </div>
                    </div>
                    <div class="col-6 col-md-4">
                        <div class="form-check mt-md-4">
                            <input class="form-check-input" type="checkbox" name="has_ac" value="1" id="has_ac" {{ old('has_ac', $vehicle->has_ac) ? 'checked' : '' }} style="accent-color: var(--primary-container);">
                            <label class="form-check-label fw-semibold" for="has_ac" style="font-size: 13px; cursor: pointer;">
                                Fasilitas AC Dingin
                            </label>
                        </div>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="adm-label">Deskripsi Tambahan</label>
                    <textarea name="description" rows="3" class="form-control adm-textarea">{{ old('description', $vehicle->description) }}</textarea>
                </div>

                <div class="pt-3 border-top d-flex align-items-center justify-content-between" style="border-color: var(--adm-border) !important;">
                    <a href="{{ route('admin.vehicles.index') }}" class="adm-btn-ghost">Batal</a>
                    <button type="submit" class="adm-btn-primary">
                        <span class="material-symbols-outlined" style="font-size: 17px;">save</span>
                        <span>Perbarui Data Unit</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Images Management (1 Column) -->
    <div class="col-12 col-lg-4">
        <div class="adm-card p-4 mb-4">
            <h6 class="fw-bold mb-3 pb-2 border-bottom" style="font-family: var(--font-heading); font-size: 15.5px; border-color: var(--adm-border) !important;">
                Foto Armada
            </h6>

            <!-- Upload Photo Form -->
            <form action="{{ route('admin.vehicles.images.store', $vehicle) }}" method="POST" enctype="multipart/form-data"
                  class="p-3 rounded-3 mb-3" style="background: var(--surface-container-low); border: 1px solid var(--adm-border);">
                @csrf
                <div class="mb-2">
                    <label class="adm-label" style="font-size: 12px;">Unggah Foto Baru</label>
                    <input type="file" name="image" required accept="image/*" class="form-control form-control-sm adm-input">
                </div>
                <div class="mb-2">
                    <label class="adm-label" style="font-size: 12px;">Alt Text (Aksesibilitas)</label>
                    <input type="text" name="alt_text" placeholder="Foto tampak depan" class="form-control form-control-sm adm-input">
                </div>
                <div class="form-check mb-3">
                    <input class="form-check-input" type="checkbox" name="is_primary" value="1" id="is_primary" style="accent-color: var(--primary-container);">
                    <label class="form-check-label" for="is_primary" style="font-size: 12.5px;">Jadikan Foto Utama</label>
                </div>
                <button type="submit" class="adm-btn-primary w-100" style="padding: 7px 14px; font-size: 12.5px;">
                    <span class="material-symbols-outlined" style="font-size: 16px;">upload</span>
                    <span>Unggah Foto</span>
                </button>
            </form>

            <!-- Existing Photos List -->
            <div class="d-flex flex-column gap-2">
                @forelse($vehicle->images as $img)
                    <div class="p-2 rounded-2 d-flex align-items-center justify-content-between" style="background: var(--surface-container-low); border: 1px solid var(--adm-border);">
                        <div class="d-flex align-items-center gap-2 min-w-0">
                            <img src="{{ asset('storage/' . $img->image_path) }}" class="rounded object-fit-cover flex-shrink-0" style="width: 52px; height: 40px;">
                            <div class="min-w-0">
                                @if($img->is_primary)
                                    <span class="badge" style="background: var(--primary-container); color: #fff; font-size: 10px;">Utama</span>
                                @endif
                                <span class="d-block text-truncate" style="font-size: 12px; color: var(--text-muted); max-width: 130px;">{{ $img->alt_text ?? 'Foto Unit' }}</span>
                            </div>
                        </div>
                        <form action="{{ route('admin.vehicles.images.destroy', [$vehicle, $img]) }}" method="POST" onsubmit="return confirm('Hapus foto ini?');" class="m-0">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm text-danger p-1" style="font-size: 14px;">
                                <span class="material-symbols-outlined" style="font-size: 18px;">close</span>
                            </button>
                        </form>
                    </div>
                @empty
                    <p class="text-center py-3 mb-0" style="font-size: 12.5px; color: var(--text-muted);">Belum ada foto yang diunggah.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
