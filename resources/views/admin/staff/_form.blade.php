@php
    $isEdit = isset($staff);
    $selectedPermissions = old('permissions', $isEdit ? $assignedPermissions : $defaultPermissions);
    $groupedPermissions = collect($permissionCatalog)->groupBy('group', preserveKeys: true);
@endphp

<div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
    <!-- Left 5 Cols: Biodata & Akun Staff -->
    <section class="tm-card p-6 lg:col-span-5 space-y-4">
        <div class="pb-3 border-b border-card-border">
            <h2 class="font-headline font-bold text-base text-text-primary">Informasi Akun Staff</h2>
            <p class="text-xs text-text-secondary mt-0.5">Identitas login, jabatan, dan status operasional staff.</p>
        </div>

        <div>
            <label for="name" class="tm-label">Nama Lengkap *</label>
            <input id="name" name="name" type="text" value="{{ old('name', $staff->name ?? '') }}" required placeholder="Contoh: Rizky Pratama" class="tm-input">
        </div>

        <div>
            <label for="email" class="tm-label">Alamat Email *</label>
            <input id="email" name="email" type="email" value="{{ old('email', $staff->email ?? '') }}" required placeholder="rizky.pratama@tripmate.id" class="tm-input">
        </div>

        <div>
            <label for="phone" class="tm-label">Nomor Telepon</label>
            <input id="phone" name="phone" type="text" value="{{ old('phone', $staff->phone ?? '') }}" placeholder="0812xxxxxxxx" class="tm-input">
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <div>
                <label for="job_title" class="tm-label">Role / Jabatan</label>
                <select id="job_title" name="job_title" class="tm-select">
                    @foreach($jobTitles as $jt)
                        <option value="{{ $jt }}" @selected(old('job_title', $staff->job_title ?? 'Staff Operasional') === $jt)>{{ $jt }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="department" class="tm-label">Departemen / Area</label>
                <select id="department" name="department" class="tm-select">
                    @foreach($departments as $dept)
                        <option value="{{ $dept }}" @selected(old('department', $staff->department ?? 'Operasional & Serah Terima') === $dept)>{{ $dept }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <div>
                <label for="staff_status" class="tm-label">Status Tugas</label>
                <select id="staff_status" name="staff_status" class="tm-select">
                    <option value="active" @selected(old('staff_status', $staff->staff_status ?? 'active') === 'active')>Aktif</option>
                    <option value="on_leave" @selected(old('staff_status', $staff->staff_status ?? '') === 'on_leave')>Cuti</option>
                    <option value="inactive" @selected(old('staff_status', $staff->staff_status ?? '') === 'inactive')>Nonaktif</option>
                </select>
            </div>
            <div class="flex items-end pb-2">
                <label class="flex items-center gap-2 text-xs font-semibold text-text-primary cursor-pointer">
                    <input type="hidden" name="is_active" value="0">
                    <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $staff->is_active ?? true)) class="rounded border-card-border text-primary focus:ring-primary">
                    <span>Izinkan Login Panel</span>
                </label>
            </div>
        </div>

        <div class="pt-3 border-t border-card-border space-y-3">
            <div>
                <label for="password" class="tm-label">Password {{ $isEdit ? '(Kosongkan jika tidak diubah)' : '*' }}</label>
                <input id="password" name="password" type="password" @required(!$isEdit) placeholder="Minimal 8 karakter" class="tm-input">
            </div>
            <div>
                <label for="password_confirmation" class="tm-label">Konfirmasi Password</label>
                <input id="password_confirmation" name="password_confirmation" type="password" @required(!$isEdit) placeholder="Ulangi password" class="tm-input">
            </div>
        </div>
    </section>

    <!-- Right 7 Cols: Matrix Hak Akses Modul -->
    <section class="tm-card p-6 lg:col-span-7 space-y-5">
        <div class="flex flex-wrap items-center justify-between gap-2 pb-3 border-b border-card-border">
            <div>
                <h2 class="font-headline font-bold text-base text-text-primary">Hak Akses Modul Staff</h2>
                <p class="text-xs text-text-secondary mt-0.5">Pilih modul yang boleh diakses staff ini. Menu sidebar otomatis menyesuaikan.</p>
            </div>
            <div class="flex items-center gap-2">
                <button type="button" onclick="toggleAllPerms(true)" class="text-xs font-semibold text-primary hover:underline">Pilih Semua</button>
                <span class="text-card-border">|</span>
                <button type="button" onclick="toggleAllPerms(false)" class="text-xs font-semibold text-text-secondary hover:underline">Kosongkan</button>
            </div>
        </div>

        @foreach($groupedPermissions as $groupName => $items)
            <div class="space-y-2.5">
                <div class="text-[11px] font-bold uppercase tracking-wider text-text-secondary">{{ $groupName }}</div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    @foreach($items as $key => $meta)
                        <label class="p-3.5 rounded-xl border border-card-border hover:border-primary/50 hover:bg-primary-subtle/20 flex items-start gap-3 cursor-pointer transition-colors">
                            <input type="checkbox" name="permissions[]" value="{{ $key }}"
                                   @checked(in_array($key, $selectedPermissions, true))
                                   class="mt-0.5 rounded border-card-border text-primary focus:ring-primary perm-checkbox">
                            <div class="min-w-0">
                                <div class="flex items-center gap-1.5 text-xs font-bold text-text-primary">
                                    <span class="material-symbols-outlined text-[16px] text-primary">{{ $meta['icon'] }}</span>
                                    <span>{{ $meta['label'] }}</span>
                                </div>
                                <p class="text-[11px] text-text-secondary mt-1 leading-snug">{{ $meta['description'] }}</p>
                            </div>
                        </label>
                    @endforeach
                </div>
            </div>
        @endforeach

        <div class="flex items-center justify-end gap-3 pt-4 border-t border-card-border">
            <a href="{{ route('admin.staff.index') }}" class="tm-btn-secondary">Batal</a>
            <button type="submit" class="tm-btn-primary">
                <span class="material-symbols-outlined text-[18px]">save</span>
                {{ $isEdit ? 'Simpan Perubahan Staff' : 'Simpan Staff' }}
            </button>
        </div>
    </section>
</div>

@push('scripts')
<script>
    function toggleAllPerms(checked) {
        document.querySelectorAll('.perm-checkbox').forEach(el => el.checked = checked);
    }
</script>
@endpush
