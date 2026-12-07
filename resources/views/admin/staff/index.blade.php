@extends('layouts.admin')

@section('title', 'Kelola Staff & Hak Akses — Admin TripMate')
@section('page_title', 'Administrasi: Kelola Staff & Hak Akses')
@section('page_subtitle', 'Atur akun staff operasional serta tentukan modul yang boleh diakses oleh setiap staff')

@section('content')
<!-- Summary KPI Strip -->
<div class="row g-3 mb-4">
    <div class="col-12 col-sm-4">
        <div class="adm-card p-3 d-flex align-items-center justify-content-between">
            <div>
                <div class="text-uppercase fw-bold" style="font-size: 11px; letter-spacing: 0.06em; color: var(--text-muted);">Total Akun Staff</div>
                <div class="fw-extrabold mt-1" style="font-family: var(--font-heading); font-size: 26px; font-weight: 800; color: var(--on-surface);">{{ $totalStaff }}</div>
            </div>
            <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 42px; height: 42px; background: var(--primary-soft); color: var(--primary-container);">
                <span class="material-symbols-outlined" style="font-size: 21px;">group</span>
            </div>
        </div>
    </div>
    <div class="col-12 col-sm-4">
        <div class="adm-card p-3 d-flex align-items-center justify-content-between">
            <div>
                <div class="text-uppercase fw-bold" style="font-size: 11px; letter-spacing: 0.06em; color: var(--text-muted);">Staff Aktif</div>
                <div class="fw-extrabold mt-1" style="font-family: var(--font-heading); font-size: 26px; font-weight: 800; color: var(--primary-container);">{{ $activeStaffCount }}</div>
            </div>
            <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 42px; height: 42px; background: #dcfce7; color: #166534;">
                <span class="material-symbols-outlined" style="font-size: 21px;">verified_user</span>
            </div>
        </div>
    </div>
    <div class="col-12 col-sm-4">
        <div class="adm-card p-3 d-flex align-items-center justify-content-between">
            <div>
                <div class="text-uppercase fw-bold" style="font-size: 11px; letter-spacing: 0.06em; color: var(--text-muted);">Staff Nonaktif</div>
                <div class="fw-extrabold mt-1" style="font-family: var(--font-heading); font-size: 26px; font-weight: 800; color: #b91c1c;">{{ $inactiveStaffCount }}</div>
            </div>
            <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 42px; height: 42px; background: #fee2e2; color: #b91c1c;">
                <span class="material-symbols-outlined" style="font-size: 21px;">person_off</span>
            </div>
        </div>
    </div>
</div>

<!-- Toolbar & Filters -->
<div class="adm-card p-3 mb-4">
    <form method="GET" action="{{ route('admin.staff.index') }}" class="d-flex flex-column flex-md-row align-items-stretch align-items-md-center gap-2">
        <div class="position-relative flex-grow-1">
            <span class="material-symbols-outlined position-absolute" style="left: 12px; top: 50%; transform: translateY(-50%); font-size: 18px; color: var(--text-muted);">search</span>
            <input type="text" name="search" value="{{ request('search') }}" class="adm-input w-100" style="padding-left: 38px;" placeholder="Cari nama, email, atau nomor telepon staff...">
        </div>
        <div class="d-flex align-items-center gap-2">
            <select name="status" class="adm-select" style="min-width: 155px;">
                <option value="">Semua Status</option>
                <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Hanya Aktif</option>
                <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Hanya Nonaktif</option>
            </select>
            <button type="submit" class="adm-btn-ghost flex-shrink-0" style="width: 40px; height: 40px; padding: 0;" title="Filter Staff" aria-label="Filter Staff">
                <span class="material-symbols-outlined" style="font-size: 19px;">filter_alt</span>
            </button>
            <a href="{{ route('admin.staff.create') }}" class="adm-btn-primary flex-shrink-0" style="white-space: nowrap; padding: 8px 14px; font-size: 13px;">
                <span class="material-symbols-outlined" style="font-size: 17px;">person_add</span>
                <span>Tambah Staff</span>
            </a>
        </div>
    </form>
</div>

<!-- Staff Table -->
<div class="adm-card overflow-hidden">
    <div class="table-responsive">
        <table class="adm-table">
            <thead>
                <tr>
                    <th>Nama Staff</th>
                    <th>Kontak</th>
                    <th>Hak Akses Modul</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($staffMembers as $staff)
                    @php
                        $assigned = $staff->resolvedPermissions();
                    @endphp
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-3">
                                <div class="rounded-circle text-white d-flex align-items-center justify-content-center fw-bold flex-shrink-0"
                                     style="width: 38px; height: 38px; background: {{ $staff->is_active ? 'var(--primary-container)' : '#94a3b8' }}; font-size: 13px;">
                                    {{ $staff->initials }}
                                </div>
                                <div>
                                    <div class="fw-bold" style="color: var(--on-surface);">{{ $staff->name }}</div>
                                    <div style="font-size: 11.5px; color: var(--text-muted);">
                                        Bergabung {{ $staff->created_at?->translatedFormat('d M Y') ?? '-' }}
                                    </div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <div class="fw-medium" style="color: var(--on-surface); font-size: 13px;">{{ $staff->email }}</div>
                            <div style="font-size: 12px; color: var(--text-muted);">{{ $staff->phone ?: 'Belum ada no. telepon' }}</div>
                        </td>
                        <td style="max-width: 380px;">
                            @if(count($assigned) > 0)
                                <div class="d-flex flex-wrap gap-1">
                                    @foreach($assigned as $permKey)
                                        @if(isset($permissionCatalog[$permKey]))
                                            <span class="adm-pill" style="background: var(--primary-soft); color: var(--primary); font-size: 11px;">
                                                <span class="material-symbols-outlined" style="font-size: 13px;">{{ $permissionCatalog[$permKey]['icon'] }}</span>
                                                {{ $permissionCatalog[$permKey]['label'] }}
                                            </span>
                                        @endif
                                    @endforeach
                                </div>
                            @else
                                <span class="adm-pill" style="background: #f1f5f9; color: #64748b; font-size: 11px;">
                                    <span class="material-symbols-outlined" style="font-size: 13px;">block</span>
                                    Belum ada modul diizinkan
                                </span>
                            @endif
                        </td>
                        <td>
                            @if($staff->is_active)
                                <span class="adm-pill" style="background: #dcfce7; color: #166534;">
                                    <span class="material-symbols-outlined" style="font-size: 14px;">check_circle</span>
                                    Aktif
                                </span>
                            @else
                                <span class="adm-pill" style="background: #fee2e2; color: #991b1b;">
                                    <span class="material-symbols-outlined" style="font-size: 14px;">pause_circle</span>
                                    Nonaktif
                                </span>
                            @endif
                        </td>
                        <td class="text-end">
                            <div class="d-inline-flex align-items-center gap-2">
                                <a href="{{ route('admin.staff.edit', $staff) }}"
                                   class="adm-btn-ghost"
                                   style="padding: 6px 10px; font-size: 12px; color: var(--primary-container);"
                                   title="Edit Profil &amp; Hak Akses">
                                    <span class="material-symbols-outlined" style="font-size: 16px;">edit</span>
                                </a>

                                <form action="{{ route('admin.staff.toggle-active', $staff) }}" method="POST" class="m-0">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit"
                                            class="adm-btn-ghost"
                                            style="padding: 6px 10px; font-size: 12px; color: {{ $staff->is_active ? '#b45309' : '#166534' }};"
                                            title="{{ $staff->is_active ? 'Nonaktifkan Staff' : 'Aktifkan Staff' }}">
                                        <span class="material-symbols-outlined" style="font-size: 16px;">{{ $staff->is_active ? 'person_off' : 'person_check' }}</span>
                                    </button>
                                </form>

                                <form action="{{ route('admin.staff.destroy', $staff) }}" method="POST" class="m-0"
                                      onsubmit="return confirm('Hapus akun staff {{ addslashes($staff->name) }} secara permanen?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="adm-btn-ghost" style="padding: 6px 10px; font-size: 12px; color: var(--error);" title="Hapus Staff">
                                        <span class="material-symbols-outlined" style="font-size: 16px;">delete</span>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center py-5" style="color: var(--text-muted);">
                            <span class="material-symbols-outlined d-block mb-2" style="font-size: 36px; color: var(--outline);">group_off</span>
                            <div class="fw-semibold">Belum ada akun staff yang sesuai kriteria.</div>
                            <div style="font-size: 12.5px;" class="mt-1">Klik tombol <strong>Tambah Staff</strong> untuk mendaftarkan anggota tim baru.</div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($staffMembers->hasPages())
        <div class="p-3 border-top" style="border-color: var(--adm-border) !important;">
            {{ $staffMembers->links() }}
        </div>
    @endif
</div>
@endsection
