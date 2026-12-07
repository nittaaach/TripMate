@php
    $isEdit = isset($staff);
    $selectedPermissions = old('permissions', $assignedPermissions ?? $defaultPermissions ?? []);
    if (!is_array($selectedPermissions)) {
        $selectedPermissions = [];
    }
    $isActiveChecked = old('is_active', $isEdit ? $staff->is_active : true);
@endphp

@push('styles')
<style>
    .perm-card {
        border: 1.5px solid var(--adm-border);
        border-radius: 12px;
        padding: 1rem;
        background: var(--surface-container-lowest);
        cursor: pointer;
        transition: border-color 0.16s ease, background 0.16s ease, box-shadow 0.16s ease;
        height: 100%;
    }
    .perm-card:hover {
        border-color: var(--primary-container);
        background: #f9fcfb;
    }
    .perm-card.is-selected {
        border-color: var(--primary-container);
        background: #f0faf6;
        box-shadow: 0 4px 14px rgba(24, 122, 91, 0.10);
    }
    .perm-icon-box {
        width: 38px;
        height: 38px;
        border-radius: 10px;
        background: var(--surface-container-low);
        color: var(--text-muted);
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        transition: all 0.16s ease;
    }
    .perm-card.is-selected .perm-icon-box {
        background: var(--primary-container);
        color: #fff;
    }
</style>
@endpush

<div class="row g-4">
    <!-- Left Column: Account Details -->
    <div class="col-lg-5">
        <div class="adm-card p-4 h-100">
            <div class="d-flex align-items-center gap-2 mb-3 pb-3 border-bottom" style="border-color: var(--adm-border) !important;">
                <span class="material-symbols-outlined" style="color: var(--primary-container); font-size: 20px;">badge</span>
                <h6 class="fw-bold mb-0" style="font-family: var(--font-heading); font-size: 15.5px;">Identitas &amp; Kredensial Staff</h6>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold" style="font-size: 13px;">Nama Lengkap <span class="text-danger">*</span></label>
                <input type="text" name="name" value="{{ old('name', $staff->name ?? '') }}" class="adm-input" placeholder="Contoh: Raka Pratama" required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold" style="font-size: 13px;">Alamat Email <span class="text-danger">*</span></label>
                <input type="email" name="email" value="{{ old('email', $staff->email ?? '') }}" class="adm-input" placeholder="staff.nama@tripmate.com" required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold" style="font-size: 13px;">Nomor Telepon / WhatsApp</label>
                <input type="text" name="phone" value="{{ old('phone', $staff->phone ?? '') }}" class="adm-input" placeholder="0812xxxxxxxx">
            </div>

            <div class="row g-3 mb-3">
                <div class="col-sm-6">
                    <label class="form-label fw-semibold" style="font-size: 13px;">
                        Password @if(!$isEdit)<span class="text-danger">*</span>@endif
                    </label>
                    <input type="password" name="password" class="adm-input" placeholder="{{ $isEdit ? 'Kosongkan jika tetap' : 'Min. 8 karakter' }}" {{ $isEdit ? '' : 'required' }}>
                </div>
                <div class="col-sm-6">
                    <label class="form-label fw-semibold" style="font-size: 13px;">
                        Konfirmasi Password @if(!$isEdit)<span class="text-danger">*</span>@endif
                    </label>
                    <input type="password" name="password_confirmation" class="adm-input" placeholder="Ulangi password" {{ $isEdit ? '' : 'required' }}>
                </div>
            </div>

            <div class="p-3 rounded-3 mt-4" style="background: var(--surface-container-low); border: 1px solid var(--adm-border);">
                <input type="hidden" name="is_active" value="0">
                <div class="form-check form-switch d-flex align-items-center justify-content-between ps-0 m-0">
                    <div>
                        <label class="form-check-label fw-bold d-block" for="is_active_switch" style="font-size: 13px; color: var(--on-surface);">Status Akun Aktif</label>
                        <span style="font-size: 11.5px; color: var(--text-muted);">Nonaktifkan sementara jika staff tidak sedang bertugas.</span>
                    </div>
                    <input class="form-check-input ms-3" type="checkbox" role="switch" id="is_active_switch" name="is_active" value="1"
                           style="width: 44px; height: 22px; cursor: pointer;"
                           {{ $isActiveChecked ? 'checked' : '' }}>
                </div>
            </div>
        </div>
    </div>

    <!-- Right Column: Granular Permissions -->
    <div class="col-lg-7">
        <div class="adm-card p-4 h-100 d-flex flex-column justify-content-between">
            <div>
                <div class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-2 mb-3 pb-3 border-bottom" style="border-color: var(--adm-border) !important;">
                    <div class="d-flex align-items-center gap-2">
                        <span class="material-symbols-outlined" style="color: var(--primary-container); font-size: 20px;">admin_panel_settings</span>
                        <div>
                            <h6 class="fw-bold mb-0" style="font-family: var(--font-heading); font-size: 15.5px;">Hak Akses Modul Staff</h6>
                            <p class="mb-0" style="font-size: 12px; color: var(--text-muted);">Pilih halaman dan tindakan apa saja yang boleh dijalankan oleh staff ini</p>
                        </div>
                    </div>
                    <div class="d-flex align-items-center gap-2 flex-shrink-0">
                        <button type="button" class="adm-btn-ghost" style="padding: 5px 10px; font-size: 11.5px;" onclick="selectAllPermissions(true)">Pilih Semua</button>
                        <button type="button" class="adm-btn-ghost" style="padding: 5px 10px; font-size: 11.5px;" onclick="selectDefaultPermissions()">Default Ops</button>
                        <button type="button" class="adm-btn-ghost" style="padding: 5px 10px; font-size: 11.5px;" onclick="selectAllPermissions(false)">Kosongkan</button>
                    </div>
                </div>

                <div class="row g-3">
                    @foreach($permissionCatalog as $permKey => $permMeta)
                        @php
                            $checked = in_array($permKey, $selectedPermissions, true);
                        @endphp
                        <div class="col-md-6">
                            <label class="perm-card d-block {{ $checked ? 'is-selected' : '' }}" data-perm-card>
                                <div class="d-flex align-items-start justify-content-between gap-2 mb-2">
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="perm-icon-box">
                                            <span class="material-symbols-outlined" style="font-size: 19px;">{{ $permMeta['icon'] }}</span>
                                        </div>
                                        <div>
                                            <span class="d-inline-block text-uppercase fw-bold" style="font-size: 10px; letter-spacing: 0.06em; color: var(--primary-container);">
                                                {{ $permMeta['group'] }}
                                            </span>
                                            <div class="fw-bold" style="font-size: 13.5px; color: var(--on-surface); line-height: 1.25;">
                                                {{ $permMeta['label'] }}
                                            </div>
                                        </div>
                                    </div>
                                    <input type="checkbox"
                                           name="permissions[]"
                                           value="{{ $permKey }}"
                                           class="form-check-input perm-checkbox flex-shrink-0 mt-1"
                                           style="width: 18px; height: 18px; cursor: pointer;"
                                           {{ $checked ? 'checked' : '' }}>
                                </div>
                                <p class="mb-0" style="font-size: 12px; color: var(--text-muted); line-height: 1.45;">
                                    {{ $permMeta['description'] }}
                                </p>
                            </label>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="d-flex align-items-center justify-content-between gap-2 pt-4 mt-4 border-top" style="border-color: var(--adm-border) !important;">
                <a href="{{ route('admin.staff.index') }}" class="adm-btn-ghost">
                    <span class="material-symbols-outlined" style="font-size: 18px;">arrow_back</span>
                    <span>Kembali</span>
                </a>
                <button type="submit" class="adm-btn-primary">
                    <span class="material-symbols-outlined" style="font-size: 18px;">save</span>
                    <span>{{ $isEdit ? 'Simpan Perubahan Staff' : 'Buat Akun Staff' }}</span>
                </button>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    function syncPermCardStyles() {
        document.querySelectorAll('[data-perm-card]').forEach(function (card) {
            const cb = card.querySelector('.perm-checkbox');
            if (cb) {
                card.classList.toggle('is-selected', cb.checked);
            }
        });
    }

    function selectAllPermissions(state) {
        document.querySelectorAll('.perm-checkbox').forEach(function (cb) {
            cb.checked = state;
        });
        syncPermCardStyles();
    }

    function selectDefaultPermissions() {
        const defaults = @json(\App\Models\User::DEFAULT_STAFF_PERMISSIONS);
        document.querySelectorAll('.perm-checkbox').forEach(function (cb) {
            cb.checked = defaults.includes(cb.value);
        });
        syncPermCardStyles();
    }

    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('.perm-checkbox').forEach(function (cb) {
            cb.addEventListener('change', syncPermCardStyles);
        });
        syncPermCardStyles();
    });
</script>
@endpush
