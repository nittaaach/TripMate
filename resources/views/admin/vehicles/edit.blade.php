@extends('layouts.admin')

@section('title', 'Edit Kendaraan — TripMate Automotive Admin')
@section('page_title', 'Edit Kendaraan')
@section('page_subtitle', $vehicle->brand . ' ' . $vehicle->model . ' (' . ($vehicle->license_plate ?: $vehicle->vehicle_code) . ')')

@section('topbar_actions')
    <a href="{{ route('admin.vehicles.index') }}" class="tm-btn-secondary text-xs">
        <span class="material-symbols-outlined text-[16px]">arrow_back</span>
        Kembali
    </a>
@endsection

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
    <form action="{{ route('admin.vehicles.update', $vehicle) }}" method="POST" class="lg:col-span-8 space-y-6">
        @csrf
        @method('PUT')

        <section class="tm-card p-6">
            <h2 class="font-headline font-bold text-base text-text-primary pb-3 mb-5 border-b border-card-border">Informasi Kendaraan</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                <div>
                    <label class="tm-label">Kode Unit *</label>
                    <input type="text" name="vehicle_code" value="{{ old('vehicle_code', $vehicle->vehicle_code) }}" required class="tm-input">
                </div>
                <div>
                    <label class="tm-label">Nomor Polisi</label>
                    <input type="text" name="license_plate" value="{{ old('license_plate', $vehicle->license_plate) }}" placeholder="B 1234 ABC" class="tm-input">
                </div>
                <div>
                    <label class="tm-label">Tahun</label>
                    <input type="number" name="year" value="{{ old('year', $vehicle->year) }}" class="tm-input">
                </div>
                <div>
                    <label class="tm-label">Merek *</label>
                    <input type="text" name="brand" value="{{ old('brand', $vehicle->brand) }}" required class="tm-input">
                </div>
                <div class="sm:col-span-2">
                    <label class="tm-label">Model *</label>
                    <input type="text" name="model" value="{{ old('model', $vehicle->model) }}" required class="tm-input">
                </div>
                <div>
                    <label class="tm-label">Kategori *</label>
                    <select name="category" required class="tm-select">
                        @foreach(\App\Enums\VehicleCategory::cases() as $cat)
                            <option value="{{ $cat->value }}" @selected(old('category', $vehicle->category->value) === $cat->value)>{{ $cat->label() }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="tm-label">Transmisi *</label>
                    <select name="transmission" required class="tm-select">
                        @foreach(\App\Enums\TransmissionType::cases() as $tr)
                            <option value="{{ $tr->value }}" @selected(old('transmission', $vehicle->transmission->value) === $tr->value)>{{ $tr->label() }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="tm-label">Bahan Bakar *</label>
                    <select name="fuel_type" required class="tm-select">
                        @foreach(\App\Enums\FuelType::cases() as $fl)
                            <option value="{{ $fl->value }}" @selected(old('fuel_type', $vehicle->fuel_type->value) === $fl->value)>{{ $fl->label() }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="tm-label">Jumlah Kursi *</label>
                    <input type="number" name="seats" value="{{ old('seats', $vehicle->seats) }}" required class="tm-input">
                </div>
                <div>
                    <label class="tm-label">Bagasi (L)</label>
                    <input type="number" name="luggage_capacity_l" value="{{ old('luggage_capacity_l', $vehicle->luggage_capacity_l) }}" class="tm-input">
                </div>
                <div>
                    <label class="tm-label">Ground Clearance (mm)</label>
                    <input type="number" name="ground_clearance_mm" value="{{ old('ground_clearance_mm', $vehicle->ground_clearance_mm) }}" class="tm-input">
                </div>
                <div>
                    <label class="tm-label">Efisiensi BBM (km/L)</label>
                    <input type="number" step="0.1" name="fuel_efficiency_km_per_l" value="{{ old('fuel_efficiency_km_per_l', $vehicle->fuel_efficiency_km_per_l) }}" class="tm-input">
                </div>
                <div>
                    <label class="tm-label">Jarak Baterai (km)</label>
                    <input type="number" step="1" name="battery_range_km" value="{{ old('battery_range_km', $vehicle->battery_range_km) }}" class="tm-input">
                </div>
                <div>
                    <label class="tm-label">Status *</label>
                    <select name="status" required class="tm-select">
                        @foreach(\App\Enums\VehicleStatus::cases() as $st)
                            <option value="{{ $st->value }}" @selected(old('status', $vehicle->status->value) === $st->value)>{{ $st->label() }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </section>

        <section class="tm-card p-6">
            <h2 class="font-headline font-bold text-base text-text-primary pb-3 mb-5 border-b border-card-border">Harga, Medan &amp; Fasilitas</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-5">
                <div>
                    <label class="tm-label">Harga Sewa / Hari (Rp) *</label>
                    <input type="number" name="daily_rate" value="{{ old('daily_rate', (int) $vehicle->daily_rate) }}" required class="tm-input">
                </div>
                <div>
                    <label class="tm-label">Deposit Jaminan (Rp) *</label>
                    <input type="number" name="deposit_amount" value="{{ old('deposit_amount', (int) $vehicle->deposit_amount) }}" required class="tm-input">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-5">
                <div>
                    <label class="tm-label">Medan yang Didukung *</label>
                    <div class="grid grid-cols-2 gap-2 p-3 rounded-xl bg-app-bg border border-card-border">
                        @foreach(\App\Enums\TerrainType::cases() as $terrain)
                            <label class="flex items-center gap-2 text-xs font-medium cursor-pointer">
                                <input type="checkbox" name="suitable_terrain[]" value="{{ $terrain->value }}"
                                       @checked(in_array($terrain->value, old('suitable_terrain', $vehicle->suitable_terrain ?? []), true))
                                       class="rounded border-card-border text-primary focus:ring-primary">
                                <span>{{ $terrain->label() }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>
                <div>
                    <label class="tm-label">Kondisi Jalan *</label>
                    <div class="grid grid-cols-2 gap-2 p-3 rounded-xl bg-app-bg border border-card-border">
                        @foreach(\App\Enums\RoadCondition::cases() as $road)
                            <label class="flex items-center gap-2 text-xs font-medium cursor-pointer">
                                <input type="checkbox" name="suitable_road_conditions[]" value="{{ $road->value }}"
                                       @checked(in_array($road->value, old('suitable_road_conditions', $vehicle->suitable_road_conditions ?? []), true))
                                       class="rounded border-card-border text-primary focus:ring-primary">
                                <span>{{ $road->label() }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="flex flex-wrap gap-6 mb-4">
                <label class="flex items-center gap-2 text-xs font-semibold cursor-pointer">
                    <input type="checkbox" name="has_ac" value="1" @checked(old('has_ac', $vehicle->has_ac)) class="rounded border-card-border text-primary">
                    Dilengkapi AC
                </label>
                <label class="flex items-center gap-2 text-xs font-semibold cursor-pointer">
                    <input type="checkbox" name="requires_driver" value="1" @checked(old('requires_driver', $vehicle->requires_driver)) class="rounded border-card-border text-primary">
                    Wajib Sopir
                </label>
                <label class="flex items-center gap-2 text-xs font-semibold cursor-pointer">
                    <input type="checkbox" name="is_available" value="1" @checked(old('is_available', $vehicle->is_available)) class="rounded border-card-border text-primary">
                    Tersedia
                </label>
            </div>

            <div>
                <label class="tm-label">Deskripsi</label>
                <textarea name="description" rows="3" class="tm-textarea">{{ old('description', $vehicle->description) }}</textarea>
            </div>

            <div class="flex justify-end gap-3 mt-5 pt-4 border-t border-card-border">
                <a href="{{ route('admin.vehicles.index') }}" class="tm-btn-secondary">Batal</a>
                <button type="submit" class="tm-btn-primary">Simpan Perubahan</button>
            </div>
        </section>
    </form>

    <!-- Right 4 Cols: Galeri Foto Armada -->
    <div class="lg:col-span-4 space-y-6">
        <section class="tm-card p-5">
            <h2 class="font-headline font-bold text-base text-text-primary mb-4">Foto Kendaraan ({{ $vehicle->images->count() }})</h2>

            <div class="grid grid-cols-2 gap-3 mb-5">
                @forelse($vehicle->images as $img)
                    <div class="relative rounded-xl overflow-hidden border border-card-border bg-app-bg group">
                        <img src="{{ asset('storage/' . $img->image_path) }}" alt="{{ $img->alt_text }}" class="w-full h-28 object-cover">
                        @if($img->is_primary)
                            <span class="absolute top-1.5 left-1.5 px-2 py-0.5 rounded bg-primary text-white text-[10px] font-bold">Utama</span>
                        @endif
                        <form action="{{ route('admin.vehicles.images.destroy', [$vehicle, $img]) }}" method="POST"
                              class="absolute top-1.5 right-1.5" onsubmit="return confirm('Hapus foto ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="w-7 h-7 rounded-lg bg-white/90 text-danger hover:bg-danger hover:text-white flex items-center justify-center shadow-xs">
                                <span class="material-symbols-outlined text-[15px]">delete</span>
                            </button>
                        </form>
                    </div>
                @empty
                    <div class="col-span-2 text-xs text-text-secondary py-6 text-center bg-app-bg rounded-xl border border-dashed border-card-border">
                        Belum ada foto armada diunggah.
                    </div>
                @endforelse
            </div>

            <form action="{{ route('admin.vehicles.images.store', $vehicle) }}" method="POST" enctype="multipart/form-data" class="space-y-3 pt-4 border-t border-card-border">
                @csrf
                <div>
                    <label class="tm-label">Unggah Foto Baru</label>
                    <input type="file" name="image" accept="image/*" required class="tm-input py-2 text-xs">
                </div>
                <div>
                    <label class="tm-label">Keterangan Foto</label>
                    <input type="text" name="alt_text" placeholder="Contoh: Interior kabin" class="tm-input text-xs">
                </div>
                <label class="flex items-center gap-2 text-xs font-medium cursor-pointer">
                    <input type="checkbox" name="is_primary" value="1" class="rounded border-card-border text-primary">
                    Jadikan foto utama
                </label>
                <button type="submit" class="tm-btn-primary w-full text-xs">Unggah Foto</button>
            </form>
        </section>
    </div>
</div>
@endsection
