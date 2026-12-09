@extends('layouts.admin')

@section('title', 'Tambah Jadwal Maintenance — TripMate Admin')
@section('page_title', 'Tambah Jadwal Maintenance')
@section('page_subtitle', 'Jadwalkan servis berkala atau perbaikan armada')

@section('topbar_actions')
    <a href="{{ route('admin.maintenance.index') }}" class="tm-btn-secondary text-xs">
        <span class="material-symbols-outlined text-[16px]">arrow_back</span>
        Kembali
    </a>
@endsection

@section('content')
<form action="{{ route('admin.maintenance.store') }}" method="POST" class="tm-card p-6 max-w-3xl space-y-4">
    @csrf
    <div>
        <label class="tm-label">Armada Kendaraan *</label>
        <select name="vehicle_id" required class="tm-select">
            <option value="">-- Pilih Kendaraan --</option>
            @foreach($vehicles as $v)
                <option value="{{ $v->id }}" @selected(old('vehicle_id', $selectedVehicleId) == $v->id)>
                    {{ $v->brand }} {{ $v->model }} ({{ $v->license_plate ?: $v->vehicle_code }})
                </option>
            @endforeach
        </select>
    </div>
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
            <label class="tm-label">Waktu Mulai *</label>
            <input type="datetime-local" name="start_datetime" value="{{ old('start_datetime') }}" required class="tm-input">
        </div>
        <div>
            <label class="tm-label">Estimasi Selesai</label>
            <input type="datetime-local" name="end_datetime" value="{{ old('end_datetime') }}" class="tm-input">
        </div>
    </div>
    <div>
        <label class="tm-label">Status *</label>
        <select name="status" required class="tm-select">
            @foreach(\App\Enums\MaintenanceStatus::cases() as $st)
                <option value="{{ $st->value }}" @selected(old('status', 'scheduled') === $st->value)>{{ $st->label() }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="tm-label">Deskripsi Pekerjaan Perawatan *</label>
        <textarea name="description" rows="3" required placeholder="Contoh: Servis berkala 10.000 km, ganti oli & pengecekan rem..." class="tm-textarea">{{ old('description') }}</textarea>
    </div>
    <div class="flex justify-end gap-3 pt-4 border-t border-card-border">
        <a href="{{ route('admin.maintenance.index') }}" class="tm-btn-secondary">Batal</a>
        <button type="submit" class="tm-btn-primary">Simpan Jadwal</button>
    </div>
</form>
@endsection
