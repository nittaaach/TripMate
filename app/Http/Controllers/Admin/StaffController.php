<?php

namespace App\Http\Controllers\Admin;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\AdminActivityLog;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class StaffController extends Controller
{
    public const JOB_TITLES = [
        'Ops Manager',
        'Staff Verifikasi',
        'Staff Inspeksi',
        'Staff Operasional',
        'Customer Service',
        'Staff Keuangan',
    ];

    public const DEPARTMENTS = [
        'Operasional & Serah Terima',
        'Verifikasi Dokumen',
        'Inspeksi Armada',
        'Keuangan & Settlement',
        'Layanan Pelanggan',
        'Manajemen Armada & Destinasi',
    ];

    public function index(Request $request): View
    {
        $query = User::query()
            ->where('role', UserRole::Staff)
            ->orderByDesc('created_at');

        if ($search = trim((string) $request->input('search', ''))) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('staff_code', 'like', "%{$search}%");
            });
        }

        if ($jobTitle = $request->input('job_title')) {
            $query->where('job_title', $jobTitle);
        }

        $status = $request->input('status');
        if ($status === 'active') {
            $query->where('is_active', true)->where('staff_status', '!=', 'on_leave');
        } elseif ($status === 'on_leave') {
            $query->where('staff_status', 'on_leave');
        } elseif ($status === 'inactive') {
            $query->where('is_active', false);
        }

        $staffMembers = $query->paginate($this->resolvePerPage($request, 10))->withQueryString();

        $totalStaff = User::where('role', UserRole::Staff)->count();
        $activeStaffCount = User::where('role', UserRole::Staff)->where('is_active', true)->where('staff_status', '!=', 'on_leave')->count();
        $onDutyCount = User::where('role', UserRole::Staff)
            ->where('is_active', true)
            ->where('staff_status', '!=', 'on_leave')
            ->where(fn ($q) => $q->whereDate('last_active_at', today())->orWhereNull('last_active_at'))
            ->count();
        $inactiveStaffCount = $totalStaff - $activeStaffCount;

        return view('admin.staff.index', [
            'staffMembers' => $staffMembers,
            'permissionCatalog' => User::STAFF_PERMISSIONS,
            'defaultPermissions' => User::DEFAULT_STAFF_PERMISSIONS,
            'jobTitles' => self::JOB_TITLES,
            'departments' => self::DEPARTMENTS,
            'totalStaff' => $totalStaff,
            'activeStaffCount' => $activeStaffCount,
            'onDutyCount' => $onDutyCount,
            'inactiveStaffCount' => $inactiveStaffCount,
        ]);
    }

    public function create(): View
    {
        return view('admin.staff.create', [
            'permissionCatalog' => User::STAFF_PERMISSIONS,
            'defaultPermissions' => User::DEFAULT_STAFF_PERMISSIONS,
            'jobTitles' => self::JOB_TITLES,
            'departments' => self::DEPARTMENTS,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $permissionKeys = array_keys(User::STAFF_PERMISSIONS);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'max:20'],
            'job_title' => ['nullable', 'string', 'max:80'],
            'department' => ['nullable', 'string', 'max:100'],
            'staff_status' => ['nullable', 'in:active,on_leave,inactive'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'is_active' => ['nullable', 'boolean'],
            'permissions' => ['nullable', 'array'],
            'permissions.*' => ['string', Rule::in($permissionKeys)],
        ], [
            'name.required' => 'Nama staff wajib diisi.',
            'email.required' => 'Email staff wajib diisi.',
            'email.unique' => 'Email ini sudah terdaftar pada akun lain.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        $staffStatus = $validated['staff_status'] ?? 'active';
        $isActive = $request->has('is_active')
            ? $request->boolean('is_active', true)
            : ($staffStatus !== 'inactive');

        $nextNumber = (int) User::where('role', UserRole::Staff)->count() + 1;
        $staffCode = 'STF-' . str_pad((string) $nextNumber, 3, '0', STR_PAD_LEFT);
        while (User::where('staff_code', $staffCode)->exists()) {
            $nextNumber++;
            $staffCode = 'STF-' . str_pad((string) $nextNumber, 3, '0', STR_PAD_LEFT);
        }

        $staff = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'job_title' => $validated['job_title'] ?? 'Staff Operasional',
            'department' => $validated['department'] ?? 'Operasional & Serah Terima',
            'staff_code' => $staffCode,
            'staff_status' => $isActive ? ($staffStatus === 'inactive' ? 'active' : $staffStatus) : 'inactive',
            'password' => Hash::make($validated['password']),
            'role' => UserRole::Staff,
            'is_active' => $isActive,
            'staff_permissions' => array_values(array_unique($validated['permissions'] ?? [])),
        ]);

        AdminActivityLog::record($request->user(), 'Tambah Akun Staff', 'Manajemen Staff', "Membuat akun staff {$staff->name} ({$staff->staff_code}).");

        return redirect()
            ->route('admin.staff.index')
            ->with('success', "Akun staff {$staff->name} berhasil dibuat beserta hak aksesnya.");
    }

    public function edit(User $staff): View
    {
        abort_unless($staff->isStaff(), 404);

        return view('admin.staff.edit', [
            'staff' => $staff,
            'permissionCatalog' => User::STAFF_PERMISSIONS,
            'assignedPermissions' => $staff->resolvedPermissions(),
            'jobTitles' => self::JOB_TITLES,
            'departments' => self::DEPARTMENTS,
        ]);
    }

    public function update(Request $request, User $staff): RedirectResponse
    {
        abort_unless($staff->isStaff(), 404);

        $permissionKeys = array_keys(User::STAFF_PERMISSIONS);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users', 'email')->ignore($staff->id)],
            'phone' => ['nullable', 'string', 'max:20'],
            'job_title' => ['nullable', 'string', 'max:80'],
            'department' => ['nullable', 'string', 'max:100'],
            'staff_status' => ['nullable', 'in:active,on_leave,inactive'],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
            'is_active' => ['nullable', 'boolean'],
            'permissions' => ['nullable', 'array'],
            'permissions.*' => ['string', Rule::in($permissionKeys)],
        ], [
            'name.required' => 'Nama staff wajib diisi.',
            'email.required' => 'Email staff wajib diisi.',
            'email.unique' => 'Email ini sudah digunakan akun lain.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        $isActive = $request->boolean('is_active');
        $staffStatus = $validated['staff_status'] ?? ($isActive ? 'active' : 'inactive');

        $updateData = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'job_title' => $validated['job_title'] ?? $staff->job_title,
            'department' => $validated['department'] ?? $staff->department,
            'is_active' => $isActive,
            'staff_status' => $isActive ? ($staffStatus === 'inactive' ? 'active' : $staffStatus) : 'inactive',
            'staff_permissions' => array_values(array_unique($validated['permissions'] ?? [])),
        ];

        if (! empty($validated['password'])) {
            $updateData['password'] = Hash::make($validated['password']);
        }

        $staff->update($updateData);
        AdminActivityLog::record($request->user(), 'Update Staff & Hak Akses', 'Manajemen Staff', "Memperbarui profil & izin {$staff->name}.");

        return redirect()
            ->route('admin.staff.index')
            ->with('success', "Data dan hak akses staff {$staff->name} berhasil diperbarui.");
    }

    public function toggleActive(Request $request, User $staff): RedirectResponse
    {
        abort_unless($staff->isStaff(), 404);

        $nextActive = ! $staff->is_active;
        $staff->update([
            'is_active' => $nextActive,
            'staff_status' => $nextActive ? 'active' : 'inactive',
        ]);

        $statusLabel = $nextActive ? 'diaktifkan' : 'dinonaktifkan';
        AdminActivityLog::record($request->user(), 'Toggle Status Staff', 'Manajemen Staff', "Akun {$staff->name} {$statusLabel}.");

        return redirect()
            ->route('admin.staff.index')
            ->with('success', "Akun staff {$staff->name} berhasil {$statusLabel}.");
    }

    public function destroy(Request $request, User $staff): RedirectResponse
    {
        abort_unless($staff->isStaff(), 404);

        $name = $staff->name;
        $staff->delete();
        AdminActivityLog::record($request->user(), 'Hapus Akun Staff', 'Manajemen Staff', "Menghapus akun staff {$name}.");

        return redirect()
            ->route('admin.staff.index')
            ->with('success', "Akun staff {$name} berhasil dihapus.");
    }
}
