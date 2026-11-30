@extends('layouts.admin')

@section('title', 'Kelola Armada Kendaraan – Admin TripMate')
@section('page_title', 'Master Data: Armada Mobil')

@section('content')
<div class="d-flex flex-column flex-sm-row align-items-start align-items-sm-center justify-content-between gap-3 mb-4">
    <p class="text-muted mb-0" style="font-size:.875rem;">Kelola spesifikasi, tarif harian, kapasitas, dan foto armada kendaraan</p>
    <a href="{{ route('admin.vehicles.create') }}" class="btn btn-sm fw-bold text-white shadow-sm"
       style="background:var(--primary);border-radius:10px;padding:.5rem 1.25rem;">
        <i class="fas fa-plus me-1"></i>Tambah Unit Mobil
    </a>
</div>

<div class="card border-0" style="border-radius:12px;box-shadow:0 1px 4px rgba(0,0,0,.06);">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover table-sm mb-0" style="font-size:.78rem;min-width:780px;">
                <thead style="background:#f8fafc;">
                    <tr style="color:#64748b;font-weight:700;text-transform:uppercase;font-size:.68rem;white-space:nowrap;">
                        <th class="px-4 py-3">Unit Mobil</th>
                        <th class="px-4 py-3">Kategori & Transmisi</th>
                        <th class="px-4 py-3">Kapasitas</th>
                        <th class="px-4 py-3">Tarif / Hari</th>
                        <th class="px-4 py-3">Ketersediaan</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3 text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($vehicles as $v)
                        <tr>
                            <td class="px-4 py-3" style="white-space:nowrap;">
                                <div class="d-flex align-items-center gap-3">
                                    <div class="overflow-hidden rounded flex-shrink-0" style="width:50px;height:38px;background:#f1f5f9;">
                                        @if($v->primaryImage)
                                            <img src="{{ asset('storage/' . $v->primaryImage->image_path) }}" class="w-100 h-100 object-fit-cover">
                                        @else
                                            <div class="d-flex align-items-center justify-content-center h-100">
                                                <i class="fas fa-car text-muted"></i>
                                            </div>
                                        @endif
                                    </div>
                                    <div>
                                        <strong class="text-dark d-block" style="font-size:.85rem;">{{ $v->brand }} {{ $v->model }}</strong>
                                        <span class="font-monospace text-muted" style="font-size:.72rem;">{{ $v->vehicle_code }} &bull; Thn {{ $v->year ?? '—' }}</span>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-3 text-secondary text-nowrap">
                                <span class="badge bg-light text-dark fw-semibold mb-1 d-inline-block">{{ $v->category->label() }}</span><br>
                                <span style="font-size:.72rem;">{{ $v->transmission->label() }} &bull; {{ $v->fuel_type->label() }}</span>
                            </td>
                            <td class="px-4 py-3 text-secondary text-nowrap">
                                <i class="fas fa-users me-1 text-primary"></i><strong>{{ $v->seats }} Kursi</strong><br>
                                <i class="fas fa-suitcase me-1 text-primary"></i>{{ $v->luggage_capacity_l ?? '—' }} L
                            </td>
                            <td class="px-4 py-3 text-nowrap">
                                <strong class="text-dark fw-bold d-block" style="font-size:.85rem;">Rp {{ number_format((float) $v->daily_rate, 0, ',', '.') }}</strong>
                                <span class="text-muted" style="font-size:.7rem;">Dep: Rp {{ number_format((float) $v->deposit_amount, 0, ',', '.') }}</span>
                            </td>
                            <td class="px-4 py-3 text-nowrap">
                                <span class="badge rounded-pill" style="{{ $v->is_available ? 'background:#dcfce7;color:#15803d;' : 'background:#fee2e2;color:#991b1b;' }}font-size:.72rem;">
                                    {{ $v->is_available ? 'Tersedia' : 'Non-Tersedia' }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-nowrap">
                                <span class="badge rounded-pill" style="{{ $v->status->value === 'active' ? 'background:#dbeafe;color:#1e40af;' : 'background:#f1f5f9;color:#475569;' }}font-size:.72rem;">
                                    {{ $v->status->label() }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-end text-nowrap">
                                <a href="{{ route('customer.vehicles.show', $v) }}" target="_blank" class="btn btn-sm btn-outline-secondary" style="font-size:.72rem;border-radius:6px;">
                                    Lihat
                                </a>
                                <a href="{{ route('admin.vehicles.edit', $v) }}" class="btn btn-sm text-white ms-1 fw-semibold" style="background:var(--primary);font-size:.72rem;border-radius:6px;">
                                    Edit
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-5 text-center text-muted">Belum ada armada mobil yang ditambahkan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-3 border-top">
            {{ $vehicles->links() }}
        </div>
    </div>
</div>
@endsection
