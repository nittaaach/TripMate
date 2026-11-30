@extends('layouts.admin')

@section('title', 'Tambah Armada – Admin TripMate')
@section('page_title', 'Tambah Unit Armada Mobil Baru')

@section('content')
<div class="row justify-content-center">
    <div class="col-12 col-lg-10">
        <div class="card border-0 mb-4" style="border-radius:12px;box-shadow:0 1px 4px rgba(0,0,0,.06);">
            <div class="card-body p-4 p-md-5">
                <form action="{{ route('admin.vehicles.store') }}" method="POST">
                    @csrf

                    <div class="row g-3 mb-3">
                        <div class="col-12 col-md-4">
                            <label class="form-label fw-bold" style="font-size:.8rem;">Kode Unit <span class="text-danger">*</span></label>
                            <input type="text" name="vehicle_code" value="{{ old('vehicle_code', 'TM-' . rand(100, 999)) }}" required
                                class="form-control form-control-sm" style="border-radius:8px;">
                        </div>
                        <div class="col-12 col-md-4">
                            <label class="form-label fw-bold" style="font-size:.8rem;">Merek (Brand) <span class="text-danger">*</span></label>
                            <input type="text" name="brand" value="{{ old('brand') }}" placeholder="Toyota / Honda / Mitsubishi" required
                                class="form-control form-control-sm" style="border-radius:8px;">
                        </div>
                        <div class="col-12 col-md-4">
                            <label class="form-label fw-bold" style="font-size:.8rem;">Model / Varian <span class="text-danger">*</span></label>
                            <input type="text" name="model" value="{{ old('model') }}" placeholder="Innova Zenix / Pajero Sport" required
                                class="form-control form-control-sm" style="border-radius:8px;">
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-6 col-md-3">
                            <label class="form-label fw-bold" style="font-size:.8rem;">Tahun</label>
                            <input type="number" name="year" value="{{ old('year', date('Y')) }}"
                                class="form-control form-control-sm" style="border-radius:8px;">
                        </div>
                        <div class="col-6 col-md-3">
                            <label class="form-label fw-bold" style="font-size:.8rem;">Kategori <span class="text-danger">*</span></label>
                            <select name="category" required class="form-select form-select-sm" style="border-radius:8px;">
                                @foreach(\App\Enums\VehicleCategory::cases() as $cat)
                                    <option value="{{ $cat->value }}" {{ old('category') === $cat->value ? 'selected' : '' }}>{{ $cat->label() }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-6 col-md-3">
                            <label class="form-label fw-bold" style="font-size:.8rem;">Transmisi <span class="text-danger">*</span></label>
                            <select name="transmission" required class="form-select form-select-sm" style="border-radius:8px;">
                                @foreach(\App\Enums\TransmissionType::cases() as $tr)
                                    <option value="{{ $tr->value }}" {{ old('transmission') === $tr->value ? 'selected' : '' }}>{{ $tr->label() }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-6 col-md-3">
                            <label class="form-label fw-bold" style="font-size:.8rem;">Bahan Bakar <span class="text-danger">*</span></label>
                            <select name="fuel_type" required class="form-select form-select-sm" style="border-radius:8px;">
                                @foreach(\App\Enums\FuelType::cases() as $f)
                                    <option value="{{ $f->value }}" {{ old('fuel_type') === $f->value ? 'selected' : '' }}>{{ $f->label() }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-12 col-md-4">
                            <label class="form-label fw-bold" style="font-size:.8rem;">Kapasitas Kursi (Termasuk Sopir) <span class="text-danger">*</span></label>
                            <input type="number" name="seats" value="{{ old('seats', 7) }}" min="1" max="30" required
                                class="form-control form-control-sm" style="border-radius:8px;">
                        </div>
                        <div class="col-12 col-md-4">
                            <label class="form-label fw-bold" style="font-size:.8rem;">Volume Bagasi (Liter)</label>
                            <input type="number" name="luggage_capacity_l" value="{{ old('luggage_capacity_l', 400) }}"
                                class="form-control form-control-sm" style="border-radius:8px;">
                        </div>
                        <div class="col-12 col-md-4">
                            <label class="form-label fw-bold" style="font-size:.8rem;">Ground Clearance (mm)</label>
                            <input type="number" name="ground_clearance_mm" value="{{ old('ground_clearance_mm', 190) }}"
                                class="form-control form-control-sm" style="border-radius:8px;">
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-12 col-md-6">
                            <label class="form-label fw-bold" style="font-size:.8rem;">Tarif Sewa Harian (Rp) <span class="text-danger">*</span></label>
                            <input type="number" name="daily_rate" value="{{ old('daily_rate', 500000) }}" required
                                class="form-control form-control-sm" style="border-radius:8px;">
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label fw-bold" style="font-size:.8rem;">Deposit Jaminan (Rp) <span class="text-danger">*</span></label>
                            <input type="number" name="deposit_amount" value="{{ old('deposit_amount', 1000000) }}" required
                                class="form-control form-control-sm" style="border-radius:8px;">
                        </div>
                    </div>

                    <!-- Suitable Terrain -->
                    <div class="mb-3">
                        <label class="form-label fw-bold d-block" style="font-size:.8rem;">Karakteristik Medan yang Didukung <span class="text-danger">*</span></label>
                        <div class="row g-2 p-3 rounded-3" style="background:#f8fafc;border:1px solid #e2e8f0;">
                            @foreach(\App\Enums\TerrainType::cases() as $ter)
                                <div class="col-6 col-md-4">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="suitable_terrain[]" value="{{ $ter->value }}" id="terrain_{{ $ter->value }}"
                                            {{ in_array($ter->value, old('suitable_terrain', ['city', 'highway'])) ? 'checked' : '' }} style="accent-color:var(--primary);">
                                        <label class="form-check-label" for="terrain_{{ $ter->value }}" style="font-size:.8rem;cursor:pointer;">
                                            {{ $ter->label() }}
                                        </label>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- Suitable Road Conditions -->
                    <div class="mb-3">
                        <label class="form-label fw-bold d-block" style="font-size:.8rem;">Kondisi Jalan yang Sesuai <span class="text-danger">*</span></label>
                        <div class="row g-2 p-3 rounded-3" style="background:#f8fafc;border:1px solid #e2e8f0;">
                            @foreach(\App\Enums\RoadCondition::cases() as $rc)
                                <div class="col-6 col-md-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="suitable_road_conditions[]" value="{{ $rc->value }}" id="road_{{ $rc->value }}"
                                            {{ in_array($rc->value, old('suitable_road_conditions', ['good', 'moderate'])) ? 'checked' : '' }} style="accent-color:var(--primary);">
                                        <label class="form-check-label" for="road_{{ $rc->value }}" style="font-size:.8rem;cursor:pointer;">
                                            {{ $rc->label() }}
                                        </label>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="row g-3 mb-3 align-items-center">
                        <div class="col-12 col-md-4">
                            <label class="form-label fw-bold" style="font-size:.8rem;">Status Operasional</label>
                            <select name="status" class="form-select form-select-sm" style="border-radius:8px;">
                                @foreach(\App\Enums\VehicleStatus::cases() as $st)
                                    <option value="{{ $st->value }}" {{ old('status') === $st->value ? 'selected' : '' }}>{{ $st->label() }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-6 col-md-4">
                            <div class="form-check mt-md-4">
                                <input class="form-check-input" type="checkbox" name="is_available" value="1" id="is_available" {{ old('is_available', true) ? 'checked' : '' }} style="accent-color:var(--primary);">
                                <label class="form-check-label fw-bold text-dark" for="is_available" style="font-size:.8rem;cursor:pointer;">
                                    Tersedia untuk disewa
                                </label>
                            </div>
                        </div>
                        <div class="col-6 col-md-4">
                            <div class="form-check mt-md-4">
                                <input class="form-check-input" type="checkbox" name="has_ac" value="1" id="has_ac" {{ old('has_ac', true) ? 'checked' : '' }} style="accent-color:var(--primary);">
                                <label class="form-check-label fw-bold text-dark" for="has_ac" style="font-size:.8rem;cursor:pointer;">
                                    Fasilitas AC Dingin
                                </label>
                            </div>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold" style="font-size:.8rem;">Deskripsi Tambahan</label>
                        <textarea name="description" rows="3" class="form-control form-control-sm" style="border-radius:8px;">{{ old('description') }}</textarea>
                    </div>

                    <div class="pt-3 border-top d-flex align-items-center justify-content-between">
                        <a href="{{ route('admin.vehicles.index') }}" class="text-muted text-decoration-none" style="font-size:.85rem;">Batal</a>
                        <button type="submit" class="btn btn-sm fw-bold text-white shadow-sm px-4 py-2"
                                style="background:var(--primary);border-radius:8px;font-size:.85rem;">
                            Simpan & Tambah Foto →
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
