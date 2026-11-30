@extends('layouts.admin')

@section('title', 'Jadwal Perawatan Armada – Admin TripMate')
@section('page_title', 'Jadwal Perawatan (Maintenance) Armada')

@section('content')
<div class="d-flex flex-column flex-sm-row align-items-start align-items-sm-center justify-content-between gap-3 mb-4">
    <p class="text-muted mb-0" style="font-size:.875rem;">Unit dalam periode perawatan aktif otomatis diblokir dari reservasi sistem</p>
    <a href="{{ route('admin.maintenance.create') }}" class="btn btn-sm fw-bold text-white shadow-sm"
       style="background:var(--primary);border-radius:10px;padding:.5rem 1.25rem;">
        <i class="fas fa-plus me-1"></i>Jadwalkan Perawatan
    </a>
</div>

<div class="card border-0" style="border-radius:12px;box-shadow:0 1px 4px rgba(0,0,0,.06);">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover table-sm mb-0" style="font-size:.78rem;min-width:700px;">
                <thead style="background:#f8fafc;">
                    <tr style="color:#64748b;font-weight:700;text-transform:uppercase;font-size:.68rem;white-space:nowrap;">
                        <th class="px-4 py-3">Kendaraan</th>
                        <th class="px-4 py-3">Uraian / Jenis Perawatan</th>
                        <th class="px-4 py-3">Mulai Perawatan</th>
                        <th class="px-4 py-3">Selesai Perawatan</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3 text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($maintenances as $m)
                        <tr>
                            <td class="px-4 py-3" style="white-space:nowrap;">
                                <strong class="text-dark d-block" style="font-size:.85rem;">{{ $m->vehicle->brand }} {{ $m->vehicle->model }}</strong>
                                <span class="text-muted font-monospace" style="font-size:.72rem;">{{ $m->vehicle->vehicle_code }}</span>
                            </td>
                            <td class="px-4 py-3 text-secondary">
                                {{ $m->description }}
                            </td>
                            <td class="px-4 py-3 text-muted text-nowrap">
                                {{ $m->start_datetime->format('d M Y, H:i') }}
                            </td>
                            <td class="px-4 py-3 text-muted text-nowrap">
                                {{ $m->end_datetime ? $m->end_datetime->format('d M Y, H:i') : 'Sampai selesai' }}
                            </td>
                            <td class="px-4 py-3 text-nowrap">
                                @php
                                    $badgeStyle = match($m->status->value) {
                                        'in_progress' => 'background:#fef3c7;color:#92400e;',
                                        'completed' => 'background:#dcfce7;color:#15803d;',
                                        default => 'background:#f1f5f9;color:#475569;'
                                    };
                                @endphp
                                <span class="badge rounded-pill" style="{{ $badgeStyle }}font-size:.72rem;font-weight:600;">
                                    {{ $m->status->label() }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-end text-nowrap">
                                <a href="{{ route('admin.maintenance.edit', $m) }}" class="btn btn-sm btn-outline-secondary" style="font-size:.72rem;border-radius:6px;">
                                    Edit
                                </a>
                                <form action="{{ route('admin.maintenance.destroy', $m) }}" method="POST" class="d-inline ms-1" onsubmit="return confirm('Hapus jadwal perawatan ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" style="font-size:.72rem;border-radius:6px;">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-5 text-center text-muted">Tidak ada jadwal perawatan armada.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-3 border-top">
            {{ $maintenances->links() }}
        </div>
    </div>
</div>
@endsection
