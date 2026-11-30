@extends('layouts.admin')

@section('title', 'Jadwalkan Perawatan – Admin TripMate')
@section('page_title', 'Jadwalkan Perawatan Kendaraan Baru')

@section('content')
<div class="row justify-content-center">
    <div class="col-12 col-md-8 col-lg-6">
        <div class="card border-0 mb-4" style="border-radius:12px;box-shadow:0 1px 4px rgba(0,0,0,.06);">
            <div class="card-body p-4 p-md-5">
                <form action="{{ route('admin.maintenance.store') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label fw-bold" style="font-size:.8rem;">Pilih Unit Kendaraan <span class="text-danger">*</span></label>
                        <select name="vehicle_id" required class="form-select form-select-sm" style="border-radius:8px;">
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
                            <label class="form-label fw-bold" style="font-size:.8rem;">Mulai Perawatan <span class="text-danger">*</span></label>
                            <input type="datetime-local" name="start_datetime" value="{{ old('start_datetime', now()->format('Y-m-d\TH:i')) }}" required
                                class="form-control form-control-sm" style="border-radius:8px;">
                        </div>
                        <div class="col-12 col-sm-6">
                            <label class="form-label fw-bold" style="font-size:.8rem;">Selesai Perawatan (Estimasi)</label>
                            <input type="datetime-local" name="end_datetime" value="{{ old('end_datetime', now()->addDays(2)->format('Y-m-d\TH:i')) }}"
                                class="form-control form-control-sm" style="border-radius:8px;">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold" style="font-size:.8rem;">Uraian / Deskripsi Perawatan <span class="text-danger">*</span></label>
                        <textarea name="description" rows="3" required placeholder="Contoh: Servis berkala 20.000 km, ganti oli mesin dan kampas rem"
                            class="form-control form-control-sm" style="border-radius:8px;">{{ old('description') }}</textarea>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold" style="font-size:.8rem;">Status Perawatan <span class="text-danger">*</span></label>
                        <select name="status" required class="form-select form-select-sm" style="border-radius:8px;">
                            @foreach(\App\Enums\MaintenanceStatus::cases() as $ms)
                                <option value="{{ $ms->value }}" {{ old('status') === $ms->value ? 'selected' : '' }}>{{ $ms->label() }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="pt-3 border-top d-flex align-items-center justify-content-between">
                        <a href="{{ route('admin.maintenance.index') }}" class="text-muted text-decoration-none" style="font-size:.85rem;">Batal</a>
                        <button type="submit" class="btn btn-sm fw-bold text-white shadow-sm px-4 py-2"
                                style="background:var(--primary);border-radius:8px;font-size:.85rem;">
                            Simpan Jadwal Perawatan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
