@extends('layouts.admin')

@section('title', 'Kelola Destinasi Wisata – Admin TripMate')
@section('page_title', 'Master Data: Destinasi Wisata')

@section('content')
<div class="d-flex flex-column flex-sm-row align-items-start align-items-sm-center justify-content-between gap-3 mb-4">
    <p class="text-muted mb-0" style="font-size:.875rem;">Kelola master lokasi wisata, koordinat, dan kondisi jalan untuk mesin rekomendasi</p>
    <a href="{{ route('admin.destinations.create') }}" class="btn btn-sm fw-bold text-white shadow-sm"
       style="background:var(--primary);border-radius:10px;padding:.5rem 1.25rem;">
        <i class="fas fa-plus me-1"></i>Tambah Destinasi
    </a>
</div>

<div class="card border-0" style="border-radius:12px;box-shadow:0 1px 4px rgba(0,0,0,.06);">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover table-sm mb-0" style="font-size:.78rem;min-width:700px;">
                <thead style="background:#f8fafc;">
                    <tr style="color:#64748b;font-weight:700;text-transform:uppercase;font-size:.68rem;white-space:nowrap;">
                        <th class="px-4 py-3">Nama Destinasi</th>
                        <th class="px-4 py-3">Kota / Provinsi</th>
                        <th class="px-4 py-3">Tipe Medan</th>
                        <th class="px-4 py-3">Kondisi Jalan</th>
                        <th class="px-4 py-3">Koordinat</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3 text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($destinations as $dest)
                        <tr>
                            <td class="px-4 py-3" style="white-space:nowrap;">
                                <strong class="text-dark d-block" style="font-size:.85rem;">{{ $dest->name }}</strong>
                                <span class="text-muted font-monospace" style="font-size:.72rem;">{{ $dest->slug }}</span>
                            </td>
                            <td class="px-4 py-3 text-secondary text-nowrap">{{ $dest->city }}, {{ $dest->province ?? '—' }}</td>
                            <td class="px-4 py-3 text-nowrap">
                                <span class="badge rounded-pill" style="background:#eff6ff;color:#1d4ed8;font-size:.72rem;">{{ $dest->terrain_type->label() }}</span>
                            </td>
                            <td class="px-4 py-3 text-nowrap">
                                <span class="badge rounded-pill" style="background:#fffbeb;color:#b45309;font-size:.72rem;">{{ $dest->road_condition->label() }}</span>
                            </td>
                            <td class="px-4 py-3 font-monospace text-muted text-nowrap" style="font-size:.72rem;">
                                @if($dest->latitude && $dest->longitude)
                                    {{ number_format($dest->latitude, 4) }}, {{ number_format($dest->longitude, 4) }}
                                @else
                                    —
                                @endif
                            </td>
                            <td class="px-4 py-3 text-nowrap">
                                <span class="badge rounded-pill" style="{{ $dest->is_active ? 'background:#dcfce7;color:#15803d;' : 'background:#f1f5f9;color:#475569;' }}font-size:.72rem;">
                                    {{ $dest->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-end text-nowrap">
                                <a href="{{ route('admin.destinations.edit', $dest) }}" class="btn btn-sm btn-outline-secondary" style="font-size:.72rem;border-radius:6px;">
                                    Edit
                                </a>
                                <form action="{{ route('admin.destinations.destroy', $dest) }}" method="POST" class="d-inline ms-1" onsubmit="return confirm('Hapus destinasi ini?');">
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
                            <td colspan="7" class="px-4 py-5 text-center text-muted">Belum ada data destinasi wisata.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-3 border-top">
            {{ $destinations->links() }}
        </div>
    </div>
</div>
@endsection
