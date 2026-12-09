@extends('layouts.admin')

@section('title', 'Jadwal Maintenance — TripMate Automotive Admin')
@section('page_title', 'Jadwal Maintenance')
@section('page_subtitle', 'Pantau servis berkala, perbaikan unit, dan kesiapan teknis armada')

@section('topbar_actions')
    <a href="{{ route('admin.maintenance.create') }}" class="tm-btn-primary text-xs">
        <span class="material-symbols-outlined text-[18px]">build</span>
        Tambah Jadwal
    </a>
@endsection

@section('content')
<form method="GET" action="{{ route('admin.maintenance.index') }}" class="tm-card p-4 mb-5 flex flex-wrap items-center gap-3">
    <select name="status" class="tm-select sm:w-56 h-10">
        <option value="">Semua Status Perawatan</option>
        @foreach(\App\Enums\MaintenanceStatus::cases() as $st)
            <option value="{{ $st->value }}" @selected(request('status') === $st->value)>{{ $st->label() }}</option>
        @endforeach
    </select>
    <button type="submit" class="tm-btn-primary h-10 px-4 text-xs">Filter</button>
    @if(request()->filled('status'))
        <a href="{{ route('admin.maintenance.index') }}" class="tm-btn-secondary h-10 px-3.5 text-xs">Reset</a>
    @endif
</form>

<section class="tm-card overflow-hidden">
    @if($maintenances->isEmpty())
        <x-admin.empty-state icon="build" title="Belum ada jadwal maintenance" description="Jadwalkan perawatan berkala untuk menjaga performa dan keselamatan armada.">
            <a href="{{ route('admin.maintenance.create') }}" class="tm-btn-primary text-xs">Buat Jadwal Maintenance</a>
        </x-admin.empty-state>
    @else
        <div class="overflow-x-auto overflow-y-auto max-h-[480px]">
            <table class="tm-table min-w-[780px]">
                <thead class="sticky top-0 z-10">
                    <tr>
                        <th>Kendaraan</th>
                        <th>Jadwal Mulai</th>
                        <th>Estimasi Selesai</th>
                        <th>Keterangan Perawatan</th>
                        <th>Status</th>
                        <th class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($maintenances as $item)
                        @php
                            $mTone = match($item->status->value) {
                                'completed' => 'emerald',
                                'in_progress' => 'blue',
                                'scheduled' => 'amber',
                                default => 'gray',
                            };
                        @endphp
                        <tr>
                            <td>
                                <div class="font-semibold text-text-primary">{{ $item->vehicle?->brand }} {{ $item->vehicle?->model }}</div>
                                <div class="text-[11px] font-mono text-text-secondary">{{ $item->vehicle?->license_plate ?: $item->vehicle?->vehicle_code }}</div>
                            </td>
                            <td class="text-xs text-text-secondary whitespace-nowrap">{{ $item->start_datetime?->translatedFormat('d M Y, H:i') }}</td>
                            <td class="text-xs text-text-secondary whitespace-nowrap">{{ $item->end_datetime?->translatedFormat('d M Y, H:i') ?? '-' }}</td>
                            <td class="text-xs text-text-primary max-w-sm">{{ $item->description }}</td>
                            <td>
                                <x-admin.status-badge :tone="$mTone" dot>{{ $item->status->label() }}</x-admin.status-badge>
                            </td>
                            <td class="text-right">
                                <div class="inline-flex items-center justify-end gap-1">
                                    <a href="{{ route('admin.maintenance.edit', $item) }}" class="tm-action-icon-btn hover:bg-app-bg hover:text-primary">
                                        <span class="material-symbols-outlined">edit</span>
                                    </a>
                                    <form action="{{ route('admin.maintenance.destroy', $item) }}" method="POST" onsubmit="return confirm('Hapus jadwal maintenance ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="tm-action-icon-btn hover:bg-danger-bg hover:text-danger">
                                            <span class="material-symbols-outlined">delete</span>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="px-6 py-3.5 border-t border-card-border bg-[#FAFBFD] flex flex-wrap items-center justify-between gap-3 text-xs text-text-secondary">
            <span>Menampilkan {{ $maintenances->firstItem() ?? 0 }}–{{ $maintenances->lastItem() ?? 0 }} dari {{ $maintenances->total() }} jadwal</span>
            <div>{{ $maintenances->onEachSide(1)->links() }}</div>
        </div>
    @endif
</section>
@endsection
