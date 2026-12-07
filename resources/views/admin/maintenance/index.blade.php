@extends('layouts.admin')

@section('title', 'Jadwal Perawatan Armada — Admin TripMate')
@section('page_title', 'Jadwal Perawatan (Maintenance) Armada')
@section('page_subtitle', 'Unit dalam periode perawatan aktif otomatis diblokir dari kalender reservasi sistem')

@section('content')
<div class="d-flex flex-column flex-sm-row align-items-start align-items-sm-center justify-content-between gap-3 mb-4">
    <p class="mb-0" style="font-size: 13.5px; color: var(--text-muted);">
        Total <strong>{{ $maintenances->total() }}</strong> jadwal perawatan armada
    </p>
    <a href="{{ route('admin.maintenance.create') }}" class="adm-btn-primary">
        <span class="material-symbols-outlined" style="font-size: 18px;">build_circle</span>
        <span>Jadwalkan Perawatan</span>
    </a>
</div>

<div class="adm-card overflow-hidden">
    <div class="table-responsive">
        <table class="table adm-table mb-0" style="min-width: 740px;">
            <thead>
                <tr>
                    <th>Kendaraan</th>
                    <th>Uraian / Jenis Perawatan</th>
                    <th>Mulai Perawatan</th>
                    <th>Selesai Perawatan</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($maintenances as $m)
                    <tr>
                        <td style="white-space: nowrap;">
                            <strong class="d-block" style="font-family: var(--font-heading); font-size: 14px; color: var(--on-surface);">{{ $m->vehicle->brand }} {{ $m->vehicle->model }}</strong>
                            <span class="font-monospace" style="font-size: 11.5px; color: var(--text-muted);">{{ $m->vehicle->vehicle_code }}</span>
                        </td>
                        <td style="color: var(--on-surface-variant);">
                            {{ $m->description }}
                        </td>
                        <td class="text-nowrap" style="color: var(--text-muted); font-size: 12.5px;">
                            {{ $m->start_datetime->format('d M Y, H:i') }}
                        </td>
                        <td class="text-nowrap" style="color: var(--text-muted); font-size: 12.5px;">
                            {{ $m->end_datetime ? $m->end_datetime->format('d M Y, H:i') : 'Sampai selesai' }}
                        </td>
                        <td class="text-nowrap">
                            @php
                                $badgeStyle = match($m->status->value) {
                                    'in_progress' => 'background: #fef3c7; color: #92400e;',
                                    'completed' => 'background: #dcfce7; color: #166534;',
                                    default => 'background: #f1f5f9; color: #475569;'
                                };
                            @endphp
                            <span class="adm-pill" style="{{ $badgeStyle }}">
                                {{ $m->status->label() }}
                            </span>
                        </td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('admin.maintenance.edit', $m) }}" class="adm-btn-ghost" style="padding: 5px 11px; font-size: 12px;">
                                Edit
                            </a>
                            <form action="{{ route('admin.maintenance.destroy', $m) }}" method="POST" class="d-inline ms-1" onsubmit="return confirm('Hapus jadwal perawatan ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger fw-semibold" style="font-size: 12px; border-radius: 8px; padding: 5px 11px;">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="py-5 text-center" style="color: var(--text-muted);">
                            <span class="material-symbols-outlined d-block mb-1" style="font-size: 36px; color: var(--outline);">handyman</span>
                            Tidak ada jadwal perawatan armada.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($maintenances->hasPages())
        <div class="p-3 border-top" style="border-color: var(--adm-border) !important;">
            {{ $maintenances->links() }}
        </div>
    @endif
</div>
@endsection
