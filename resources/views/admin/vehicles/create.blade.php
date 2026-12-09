@extends('layouts.admin')

@section('title', 'Tambah Kendaraan — TripMate Automotive Admin')
@section('page_title', 'Tambah Kendaraan')
@section('page_subtitle', 'Lengkapi informasi kendaraan, harga sewa, spesifikasi medan, dan foto armada')

@section('topbar_actions')
    <a href="{{ route('admin.vehicles.index') }}" class="tm-btn-secondary text-xs">
        <span class="material-symbols-outlined text-[16px]">arrow_back</span>
        Kembali
    </a>
@endsection

@section('content')
<form action="{{ route('admin.vehicles.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6 max-w-5xl">
    @csrf

    <!-- Section 1: Informasi Kendaraan -->
    <section class="tm-card p-6">
        <h2 class="font-headline font-bold text-base text-text-primary pb-3 mb-5 border-b border-card-border">Informasi Kendaraan</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
            <div>
                <label class="tm-label">Kode Unit *</label>
                <input type="text" name="vehicle_code" value="{{ old('vehicle_code') }}" required placeholder="Contoh: TM-SUV-01" class="tm-input">
            </div>
            <div>
                <label class="tm-label">Nomor Polisi</label>
                <input type="text" name="license_plate" value="{{ old('license_plate') }}" placeholder="Contoh: B 1234 ABC" class="tm-input">
            </div>
            <div>
                <label class="tm-label">Tahun</label>
                <input type="number" name="year" value="{{ old('year', date('Y')) }}" min="1990" max="2035" class="tm-input">
            </div>
            <div>
                <label class="tm-label">Merek (Brand) *</label>
                <input type="text" name="brand" value="{{ old('brand') }}" required placeholder="Contoh: Toyota" class="tm-input">
            </div>
            <div class="sm:col-span-2">
                <label class="tm-label">Model &amp; Tipe *</label>
                <input type="text" name="model" value="{{ old('model') }}" required placeholder="Contoh: Innova Zenix 2.0 V Hybrid" class="tm-input">
            </div>
            <div>
                <label class="tm-label">Kategori *</label>
                <select name="category" required class="tm-select">
                    @foreach(\App\Enums\VehicleCategory::cases() as $cat)
                        <option value="{{ $cat->value }}" @selected(old('category') === $cat->value)>{{ $cat->label() }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="tm-label">Transmisi *</label>
                <select name="transmission" required class="tm-select">
                    @foreach(\App\Enums\TransmissionType::cases() as $tr)
                        <option value="{{ $tr->value }}" @selected(old('transmission') === $tr->value)>{{ $tr->label() }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="tm-label">Bahan Bakar *</label>
                <select name="fuel_type" required class="tm-select">
                    @foreach(\App\Enums\FuelType::cases() as $fl)
                        <option value="{{ $fl->value }}" @selected(old('fuel_type') === $fl->value)>{{ $fl->label() }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="tm-label">Jumlah Kursi *</label>
                <input type="number" name="seats" value="{{ old('seats', 7) }}" min="1" max="30" required class="tm-input">
            </div>
            <div>
                <label class="tm-label">Kapasitas Bagasi (Liter)</label>
                <input type="number" name="luggage_capacity_l" value="{{ old('luggage_capacity_l', 450) }}" min="0" class="tm-input">
            </div>
            <div>
                <label class="tm-label">Ground Clearance (mm)</label>
                <input type="number" name="ground_clearance_mm" value="{{ old('ground_clearance_mm', 190) }}" min="0" class="tm-input">
            </div>
            <div>
                <label class="tm-label">Efisiensi BBM (km/L)</label>
                <input type="number" step="0.1" name="fuel_efficiency_km_per_l" value="{{ old('fuel_efficiency_km_per_l') }}" class="tm-input">
            </div>
            <div>
                <label class="tm-label">Jarak Tempuh Baterai EV (km)</label>
                <input type="number" step="1" name="battery_range_km" value="{{ old('battery_range_km') }}" class="tm-input">
            </div>
        </div>
    </section>

    <!-- Section 2: Harga dan Fasilitas -->
    <section class="tm-card p-6">
        <h2 class="font-headline font-bold text-base text-text-primary pb-3 mb-5 border-b border-card-border">Harga dan Fasilitas</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-5">
            <div>
                <label class="tm-label">Harga Sewa / Hari (Rp) *</label>
                <input type="number" name="daily_rate" value="{{ old('daily_rate') }}" required min="0" placeholder="Contoh: 750000" class="tm-input">
            </div>
            <div>
                <label class="tm-label">Deposit Jaminan (Rp) *</label>
                <input type="number" name="deposit_amount" value="{{ old('deposit_amount', 500000) }}" required min="0" class="tm-input">
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mb-5">
            <div>
                <label class="tm-label">Kesesuaian Medan (Suitable Terrain) *</label>
                <div class="grid grid-cols-2 gap-2 p-3.5 rounded-xl bg-app-bg border border-card-border">
                    @foreach(\App\Enums\TerrainType::cases() as $terrain)
                        <label class="flex items-center gap-2 text-xs font-medium text-text-primary cursor-pointer">
                            <input type="checkbox" name="suitable_terrain[]" value="{{ $terrain->value }}"
                                   @checked(in_array($terrain->value, old('suitable_terrain', ['city', 'highway']), true))
                                   class="rounded border-card-border text-primary focus:ring-primary">
                            <span>{{ $terrain->label() }}</span>
                        </label>
                    @endforeach
                </div>
            </div>
            <div>
                <label class="tm-label">Kondisi Jalan yang Didukung *</label>
                <div class="grid grid-cols-2 gap-2 p-3.5 rounded-xl bg-app-bg border border-card-border">
                    @foreach(\App\Enums\RoadCondition::cases() as $road)
                        <label class="flex items-center gap-2 text-xs font-medium text-text-primary cursor-pointer">
                            <input type="checkbox" name="suitable_road_conditions[]" value="{{ $road->value }}"
                                   @checked(in_array($road->value, old('suitable_road_conditions', ['good', 'moderate']), true))
                                   class="rounded border-card-border text-primary focus:ring-primary">
                            <span>{{ $road->label() }}</span>
                        </label>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="flex flex-wrap gap-6 mb-4">
            <label class="flex items-center gap-2 text-xs font-semibold text-text-primary cursor-pointer">
                <input type="checkbox" name="has_ac" value="1" @checked(old('has_ac', true)) class="rounded border-card-border text-primary focus:ring-primary">
                Dilengkapi AC
            </label>
            <label class="flex items-center gap-2 text-xs font-semibold text-text-primary cursor-pointer">
                <input type="checkbox" name="requires_driver" value="1" @checked(old('requires_driver', false)) class="rounded border-card-border text-primary focus:ring-primary">
                Wajib dengan Pengemudi
            </label>
            <label class="flex items-center gap-2 text-xs font-semibold text-text-primary cursor-pointer">
                <input type="checkbox" name="is_available" value="1" @checked(old('is_available', true)) class="rounded border-card-border text-primary focus:ring-primary">
                Tersedia untuk Dipesan
            </label>
        </div>

        <div>
            <label class="tm-label">Deskripsi &amp; Keunggulan Unit</label>
            <textarea name="description" rows="3" placeholder="Catatan kondisi atau keunggulan unit..." class="tm-textarea">{{ old('description') }}</textarea>
        </div>
    </section>

    <!-- Section 3: Foto Armada Mobil & Status -->
    <section class="tm-card p-6">
        <h2 class="font-headline font-bold text-base text-text-primary pb-3 mb-5 border-b border-card-border">Foto Armada Mobil &amp; Status</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="tm-label">Foto Utama Armada</label>
                <input type="file" name="primary_image" accept="image/*" class="tm-input py-2 text-xs">
            </div>
            <div>
                <label class="tm-label">Galeri Foto Tambahan (Opsional, Multiple)</label>
                <input type="file" name="images[]" accept="image/*" multiple class="tm-input py-2 text-xs">
            </div>
            <div>
                <label class="tm-label">Status Kendaraan *</label>
                <select name="status" required class="tm-select">
                    @foreach(\App\Enums\VehicleStatus::cases() as $st)
                        <option value="{{ $st->value }}" @selected(old('status', 'active') === $st->value)>{{ $st->label() }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="tm-label">Keterangan Foto (Alt Text)</label>
                <input type="text" name="alt_text" value="{{ old('alt_text') }}" placeholder="Contoh: Tampak depan Toyota Innova Zenix" class="tm-input">
            </div>
        </div>
    </section>

    <div class="flex items-center justify-end gap-3">
        <a href="{{ route('admin.vehicles.index') }}" class="tm-btn-secondary">Batal</a>
        <button type="submit" class="tm-btn-primary">
            <span class="material-symbols-outlined text-[18px]">save</span>
            Simpan Kendaraan
        </button>
    </div>
</form>
@endsection
