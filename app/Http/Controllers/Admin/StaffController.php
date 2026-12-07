<?php

namespace App\Http\Controllers\Admin;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class StaffController extends Controller
{
    public function index(Request $request)
    {
        $query = User::query()
            ->where('role', UserRole::Staff)
            ->orderByDesc('created_at');

        if ($search = trim((string) $request->input('search', ''))) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        $status = $request->input('status');
        if ($status === 'active') {
            $query->where('is_active', true);
        } elseif ($status === 'inactive') {
            $query->where('is_active', false);
        }

        $staffMembers = $query->paginate(12)->withQueryString();

        $totalStaff = User::where('role', UserRole::Staff)->count();
        $activeStaffCount = User::where('role', UserRole::Staff)->where('is_active', true)->count();
        $inactiveStaffCount = $totalStaff - $activeStaffCount;

        return view('admin.staff.index', [
            'staffMembers' => $staffMembers,
            'permissionCatalog' => User::STAFF_PERMISSIONS,
            'totalStaff' => $totalStaff,
            'activeStaffCount' => $activeStaffCount,
            'inactiveStaffCount' => $inactiveStaffCount,
        ]);
    }

    public function create()
    {
        return view('admin.staff.create', [
            'permissionCatalog' => User::STAFF_PERMISSIONS,
            'defaultPermissions' => User::DEFAULT_STAFF_PERMISSIONS,
        ]);
    }

    public function store(Request $request)
    {
        $permissionKeys = array_keys(User::STAFF_PERMISSIONS);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'max:20'],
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

        $staff = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'password' => Hash::make($validated['password']),
            'role' => UserRole::Staff,
            'is_active' => $request->boolean('is_active', true),
            'staff_permissions' => array_values(array_unique($validated['permissions'] ?? [])),
        ]);

        return redirect()
            ->route('admin.staff.index')
            ->with('success', "Akun staff {$staff->name} berhasil dibuat beserta hak aksesnya.");
    }

    public function edit(User $staff)
    {
        abort_unless($staff->isStaff(), 404);

        return view('admin.staff.edit', [
            'staff' => $staff,
            'permissionCatalog' => User::STAFF_PERMISSIONS,
            'assignedPermissions' => $staff->resolvedPermissions(),
        ]);
    }

    public function update(Request $request, User $staff)
    {
        abort_unless($staff->isStaff(), 404);

        $permissionKeys = array_keys(User::STAFF_PERMISSIONS);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users', 'email')->ignore($staff->id)],
            'phone' => ['nullable', 'string', 'max:20'],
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

        $updateData = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'is_active' => $request->boolean('is_active'),
            'staff_permissions' => array_values(array_unique($validated['permissions'] ?? [])),
        ];

        if (! empty($validated['password'])) {
            $updateData['password'] = Hash::make($validated['password']);
        }

        $staff->update($updateData);

        return redirect()
            ->route('admin.staff.index')
            ->with('success', "Data dan hak akses staff {$staff->name} berhasil diperbarui.");
    }

    public function toggleActive(User $staff)
    {
        abort_unless($staff->isStaff(), 404);

        $staff->update([
            'is_active' => ! $staff->is_active,
        ]);

        $statusLabel = $staff->is_active ? 'diaktifkan' : 'dinonaktifkan';

        return redirect()
            ->route('admin.staff.index')
            ->with('success', "Akun staff {$staff->name} berhasil {$statusLabel}.");
    }

    public function destroy(User $staff)
    {
        abort_unless($staff->isStaff(), 404);

        $name = $staff->name;
        $staff->delete();

        return redirect()
            ->route('admin.staff.index')
            ->with('success', "Akun staff {$name} berhasil dihapus.");
    }
}
