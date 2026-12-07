@extends('layouts.admin')

@section('title', 'Kelola Armada Kendaraan — Admin TripMate')
@section('page_title', 'Master Data: Armada Mobil')
@section('page_subtitle', 'Kelola spesifikasi unit, tarif sewa harian, kapasitas kabin, dan galeri foto armada')

@section('content')
<div class="d-flex flex-column flex-sm-row align-items-start align-items-sm-center justify-content-between gap-3 mb-4">
    <p class="mb-0" style="font-size: 13.5px; color: var(--text-muted);">
        Total <strong>{{ $vehicles->total() }}</strong> unit terdaftar dalam armada TripMate
    </p>
    <a href="{{ route('admin.vehicles.create') }}" class="adm-btn-primary">
        <span class="material-symbols-outlined" style="font-size: 18px;">add_circle</span>
        <span>Tambah Unit Mobil</span>
    </a>
</div>

<div class="adm-card overflow-hidden">
    <div class="table-responsive">
        <table class="table adm-table mb-0" style="min-width: 820px;">
            <thead>
                <tr>
                    <th>Unit Mobil</th>
                    <th>Kategori &amp; Transmisi</th>
                    <th>Kapasitas</th>
                    <th>Tarif / Hari</th>
                    <th>Ketersediaan</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($vehicles as $v)
                    <tr>
                        <td style="white-space: nowrap;">
                            <div class="d-flex align-items-center gap-3">
                                <div class="overflow-hidden rounded-2 flex-shrink-0" style="width: 56px; height: 42px; background: var(--surface-container-low); border: 1px solid var(--adm-border);">
                                    @if($v->primaryImage)
                                        <img src="{{ asset('storage/' . $v->primaryImage->image_path) }}" class="w-100 h-100 object-fit-cover" alt="{{ $v->brand }} {{ $v->model }}">
                                    @else
                                        <div class="d-flex align-items-center justify-content-center h-100" style="color: var(--outline);">
                                            <span class="material-symbols-outlined" style="font-size: 20px;">directions_car</span>
                                        </div>
                                    @endif
                                </div>
                                <div>
                                    <strong class="d-block" style="font-family: var(--font-heading); font-size: 14px; color: var(--on-surface);">{{ $v->brand }} {{ $v->model }}</strong>
                                    <span class="font-monospace" style="font-size: 11.5px; color: var(--text-muted);">{{ $v->vehicle_code }} &bull; Thn {{ $v->year ?? '—' }}</span>
                                </div>
                            </div>
                        </td>
                        <td class="text-nowrap">
                            <span class="badge rounded-2 fw-semibold mb-1 d-inline-block" style="background: var(--surface-container-low); color: var(--on-surface); font-size: 11px;">
                                {{ $v->category->label() }}
                            </span><br>
                            <span style="font-size: 12px; color: var(--text-muted);">{{ $v->transmission->label() }} &bull; {{ $v->fuel_type->label() }}</span>
                        </td>
                        <td class="text-nowrap" style="font-size: 12.5px; color: var(--on-surface-variant);">
                            <div class="d-flex align-items-center gap-1">
                                <span class="material-symbols-outlined" style="font-size: 15px; color: var(--primary-container);">group</span>
                                <strong>{{ $v->seats }} Kursi</strong>
                            </div>
                            <div class="d-flex align-items-center gap-1 mt-0.5">
                                <span class="material-symbols-outlined" style="font-size: 15px; color: var(--outline);">luggage</span>
                                <span>{{ $v->luggage_capacity_l ?? '—' }} L</span>
                            </div>
                        </td>
                        <td class="text-nowrap">
                            <strong class="d-block" style="font-family: var(--font-heading); font-size: 14px; color: var(--on-surface);">
                                Rp {{ number_format((float) $v->daily_rate, 0, ',', '.') }}
                            </strong>
                            <span style="font-size: 11.5px; color: var(--text-muted);">Dep: Rp {{ number_format((float) $v->deposit_amount, 0, ',', '.') }}</span>
                        </td>
                        <td class="text-nowrap">
                            <span class="adm-pill" style="{{ $v->is_available ? 'background: #dcfce7; color: #166534;' : 'background: #fee2e2; color: #991b1b;' }}">
                                {{ $v->is_available ? 'Tersedia' : 'Non-Tersedia' }}
                            </span>
                        </td>
                        <td class="text-nowrap">
                            <span class="adm-pill" style="{{ $v->status->value === 'active' ? 'background: #e0f2fe; color: #0369a1;' : 'background: #f1f5f9; color: #475569;' }}">
                                {{ $v->status->label() }}
                            </span>
                        </td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('customer.vehicles.show', $v) }}" target="_blank" class="adm-btn-ghost" style="padding: 5px 11px; font-size: 12px;">
                                Lihat
                            </a>
                            <a href="{{ route('admin.vehicles.edit', $v) }}" class="adm-btn-primary ms-1" style="padding: 5px 12px; font-size: 12px;">
                                Edit
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="py-5 text-center" style="color: var(--text-muted);">
                            <span class="material-symbols-outlined d-block mb-1" style="font-size: 36px; color: var(--outline);">directions_car</span>
                            Belum ada armada mobil yang ditambahkan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($vehicles->hasPages())
        <div class="p-3 border-top" style="border-color: var(--adm-border) !important;">
            {{ $vehicles->links() }}
        </div>
    @endif
</div>
@endsection
