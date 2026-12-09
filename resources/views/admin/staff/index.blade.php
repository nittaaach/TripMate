@extends('layouts.admin')

@section('title', 'Manajemen Staff — TripMate Automotive Admin')
@section('page_title', 'Manajemen Staff')
@section('page_subtitle', 'Kelola akun staff operasional, hak akses modul, departemen, dan status keaktifan')

@section('topbar_actions')
    <a href="{{ route('admin.staff.create') }}" class="tm-btn-primary text-xs">
        <span class="material-symbols-outlined text-[18px]">person_add</span>
        Tambah Staff
    </a>
@endsection

@section('content')
<!-- 4 KPI Cards (Exact Stitch Manajemen Staff) -->
<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-3 mb-3">
    <x-admin.kpi-card label="Total Staff" :value="$totalStaff" icon="groups" icon-bg="bg-app-bg text-text-primary" />
    <x-admin.kpi-card label="Staff Aktif" :value="$activeStaffCount" icon="verified_user" icon-bg="bg-badge-emerald-bg text-badge-emerald-text" />
    <x-admin.kpi-card label="Sedang Bertugas" :value="$onDutyCount" icon="work_history" icon-bg="bg-primary-subtle text-primary" />
    <x-admin.kpi-card label="Nonaktif / Cuti" :value="$inactiveStaffCount" icon="person_off" icon-bg="bg-badge-gray-bg text-badge-gray-text" />
</div>

<!-- Filter Bar -->
<form method="GET" action="{{ route('admin.staff.index') }}" class="tm-card p-4 mb-3 flex flex-col lg:flex-row items-stretch lg:items-center gap-3">
    <div class="relative flex-1">
        <span class="material-symbols-outlined text-[18px] text-text-secondary absolute left-3.5 top-1/2 -translate-y-1/2">search</span>
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama, email, atau ID staff..." class="tm-input pl-10 h-10">
    </div>
    <select name="job_title" class="tm-select lg:w-48 h-10">
        <option value="">Semua Role / Jabatan</option>
        @foreach($jobTitles as $jt)
            <option value="{{ $jt }}" @selected(request('job_title') === $jt)>{{ $jt }}</option>
        @endforeach
    </select>
    <select name="status" class="tm-select lg:w-44 h-10">
        <option value="">Semua Status</option>
        <option value="active" @selected(request('status') === 'active')>Aktif</option>
        <option value="on_leave" @selected(request('status') === 'on_leave')>Cuti</option>
        <option value="inactive" @selected(request('status') === 'inactive')>Nonaktif</option>
    </select>
    <div class="flex items-center gap-2">
        <button type="submit" class="tm-btn-primary h-10 px-4 text-xs">Filter</button>
        @if(request()->hasAny(['search', 'job_title', 'status']))
            <a href="{{ route('admin.staff.index') }}" class="tm-btn-secondary h-10 px-3.5 text-xs">Reset</a>
        @endif
    </div>
</form>

<!-- Staff Table -->
<section class="tm-card overflow-hidden">
    @if($staffMembers->isEmpty())
        <x-admin.empty-state icon="manage_accounts" title="Belum ada akun staff" description="Tambahkan akun staff operasional dan atur izin akses modul mereka.">
            <a href="{{ route('admin.staff.create') }}" class="tm-btn-primary text-xs">Tambah Staff Pertama</a>
        </x-admin.empty-state>
    @else
        <div class="overflow-x-auto overflow-y-auto max-h-[480px]">
            <table class="tm-table min-w-[860px]">
                <thead class="sticky top-0 z-10">
                    <tr>
                        <th>Nama &amp; Email</th>
                        <th>Role / Jabatan</th>
                        <th>Departemen / Area</th>
                        <th>Hak Akses</th>
                        <th>Status</th>
                        <th>Terakhir Aktif</th>
                        <th class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($staffMembers as $member)
                        @php
                            $effStatus = $member->effective_staff_status;
                            $stTone = match($effStatus) {
                                'active' => 'emerald',
                                'on_leave' => 'amber',
                                default => 'gray',
                            };
                            $stLabel = match($effStatus) {
                                'active' => 'Aktif',
                                'on_leave' => 'Cuti',
                                default => 'Nonaktif',
                            };
                            $perms = $member->resolvedPermissions();
                        @endphp
                        <tr>
                            <td>
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-full {{ $member->is_active ? 'bg-primary-subtle text-primary' : 'bg-app-bg text-text-secondary' }} font-headline font-bold text-xs flex items-center justify-center shrink-0">
                                        {{ $member->initials }}
                                    </div>
                                    <div class="min-w-0">
                                        <div class="font-semibold text-text-primary truncate">{{ $member->name }}</div>
                                        <div class="text-xs text-text-secondary truncate">
                                            {{ $member->email }} &bull; <span class="font-mono text-primary font-semibold">{{ $member->staff_code_formatted }}</span>
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="px-3 py-1 rounded-full bg-primary-subtle text-primary text-xs font-semibold whitespace-nowrap">
                                    {{ $member->job_title ?: 'Staff Operasional' }}
                                </span>
                            </td>
                            <td class="text-xs text-text-secondary">{{ $member->department ?: 'Operasional & Serah Terima' }}</td>
                            <td>
                                <span class="text-xs font-semibold text-text-primary">{{ count($perms) }} / {{ count($permissionCatalog) }} Modul</span>
                            </td>
                            <td>
                                <x-admin.status-badge :tone="$stTone" dot>{{ $stLabel }}</x-admin.status-badge>
                            </td>
                            <td class="text-xs text-text-secondary whitespace-nowrap">
                                {{ $member->last_active_at ? $member->last_active_at->translatedFormat('d M Y, H:i') . ' WIB' : 'Belum login' }}
                            </td>
                            <td class="text-right">
                                <div class="inline-flex items-center justify-end gap-1">
                                    <a href="{{ route('admin.staff.edit', $member) }}" title="Edit Staff & Hak Akses"
                                       class="tm-action-icon-btn hover:bg-app-bg hover:text-primary">
                                        <span class="material-symbols-outlined">edit</span>
                                    </a>
                                    <form action="{{ route('admin.staff.toggle-active', $member) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" title="{{ $member->is_active ? 'Nonaktifkan Akun' : 'Aktifkan Akun' }}"
                                                class="tm-action-icon-btn hover:bg-app-bg {{ $member->is_active ? 'hover:text-warning' : 'hover:text-primary' }}">
                                            <span class="material-symbols-outlined">{{ $member->is_active ? 'person_off' : 'check_circle' }}</span>
                                        </button>
                                    </form>
                                    <form action="{{ route('admin.staff.destroy', $member) }}" method="POST"
                                          onsubmit="return confirm('Hapus akun staff {{ addslashes($member->name) }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" title="Hapus Staff"
                                                class="tm-action-icon-btn hover:bg-danger-bg hover:text-danger">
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
            <span>Menampilkan {{ $staffMembers->firstItem() ?? 0 }}–{{ $staffMembers->lastItem() ?? 0 }} dari {{ $staffMembers->total() }} staff</span>
            <div>{{ $staffMembers->onEachSide(1)->links() }}</div>
        </div>
    @endif
</section>
@endsection
