@extends('layouts.admin')

@section('title', 'Edit Jadwal Maintenance — TripMate Admin')
@section('page_title', 'Edit Jadwal Maintenance')
@section('page_subtitle', 'Perbarui status dan rincian perawatan kendaraan')

@section('topbar_actions')
    <a href="{{ route('admin.maintenance.index') }}" class="tm-btn-secondary text-xs">
        <span class="material-symbols-outlined text-[16px]">arrow_back</span>
        Kembali
    </a>
@endsection

@section('content')
<form action="{{ route('admin.maintenance.update', $maintenance) }}" method="POST" class="tm-card p-6 max-w-3xl space-y-4">
    @csrf
    @method('PUT')
    <div>
        <label class="tm-label">Armada Kendaraan *</label>
        <select name="vehicle_id" required class="tm-select">
            @foreach($vehicles as $v)
                <option value="{{ $v->id }}" @selected(old('vehicle_id', $maintenance->vehicle_id) == $v->id)>
                    {{ $v->brand }} {{ $v->model }} ({{ $v->license_plate ?: $v->vehicle_code }})
                </option>
            @endforeach
        </select>
    </div>
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
            <label class="tm-label">Waktu Mulai *</label>
            <input type="datetime-local" name="start_datetime" value="{{ old('start_datetime', $maintenance->start_datetime?->format('Y-m-d\TH:i')) }}" required class="tm-input">
        </div>
        <div>
            <label class="tm-label">Estimasi Selesai</label>
            <input type="datetime-local" name="end_datetime" value="{{ old('end_datetime', $maintenance->end_datetime?->format('Y-m-d\TH:i')) }}" class="tm-input">
        </div>
    </div>
    <div>
        <label class="tm-label">Status *</label>
        <select name="status" required class="tm-select">
            @foreach(\App\Enums\MaintenanceStatus::cases() as $st)
                <option value="{{ $st->value }}" @selected(old('status', $maintenance->status->value) === $st->value)>{{ $st->label() }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="tm-label">Deskripsi Pekerjaan *</label>
        <textarea name="description" rows="3" required class="tm-textarea">{{ old('description', $maintenance->description) }}</textarea>
    </div>
    <div class="flex justify-end gap-3 pt-4 border-t border-card-border">
        <a href="{{ route('admin.maintenance.index') }}" class="tm-btn-secondary">Batal</a>
        <button type="submit" class="tm-btn-primary">Simpan Perubahan</button>
    </div>
</form>
@endsection
