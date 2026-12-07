@extends('layouts.admin')

@section('title', 'Jadwalkan Perawatan — Admin TripMate')
@section('page_title', 'Jadwalkan Perawatan Kendaraan Baru')
@section('page_subtitle', 'Atur jadwal servis rutin atau perbaikan agar unit terkunci otomatis dari reservasi baru')

@section('content')
<div class="row justify-content-center">
    <div class="col-12 col-md-9 col-lg-7">
        <div class="adm-card p-4 p-md-5 mb-4">
            <form action="{{ route('admin.maintenance.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="adm-label">Pilih Unit Kendaraan <span class="text-danger">*</span></label>
                    <select name="vehicle_id" required class="form-select adm-select">
                        <option value="">Pilih Mobil</option>
                        @foreach($vehicles as $veh)
                            <option value="{{ $veh->id }}" {{ (old('vehicle_id', $selectedVehicleId) == $veh->id) ? 'selected' : '' }}>
                                {{ $veh->brand }} {{ $veh->model }} ({{ $veh->vehicle_code }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-12 col-sm-6">
                        <label class="adm-label">Mulai Perawatan <span class="text-danger">*</span></label>
                        <input type="datetime-local" name="start_datetime" value="{{ old('start_datetime', now()->format('Y-m-d\TH:i')) }}" required class="form-control adm-input">
                    </div>
                    <div class="col-12 col-sm-6">
                        <label class="adm-label">Selesai Perawatan (Estimasi)</label>
                        <input type="datetime-local" name="end_datetime" value="{{ old('end_datetime', now()->addDays(2)->format('Y-m-d\TH:i')) }}" class="form-control adm-input">
                    </div>
                </div>

                <div class="mb-3">
                    <label class="adm-label">Uraian / Deskripsi Perawatan <span class="text-danger">*</span></label>
                    <textarea name="description" rows="3" required placeholder="Contoh: Servis berkala 20.000 km, ganti oli mesin dan kampas rem" class="form-control adm-textarea">{{ old('description') }}</textarea>
                </div>

                <div class="mb-4">
                    <label class="adm-label">Status Perawatan <span class="text-danger">*</span></label>
                    <select name="status" required class="form-select adm-select">
                        @foreach(\App\Enums\MaintenanceStatus::cases() as $ms)
                            <option value="{{ $ms->value }}" {{ old('status') === $ms->value ? 'selected' : '' }}>{{ $ms->label() }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="pt-3 border-top d-flex align-items-center justify-content-between" style="border-color: var(--adm-border) !important;">
                    <a href="{{ route('admin.maintenance.index') }}" class="adm-btn-ghost">Batal</a>
                    <button type="submit" class="adm-btn-primary">
                        <span class="material-symbols-outlined" style="font-size: 17px;">save</span>
                        <span>Simpan Jadwal Perawatan</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
