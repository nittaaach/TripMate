<?php

namespace App\Http\Controllers\Admin;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\AdminActivityLog;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CustomerController extends Controller
{
    public function index(Request $request): View
    {
        $customers = User::query()
            ->where('role', UserRole::Customer)
            ->withCount('bookings')
            ->withSum('bookings as total_spent', 'total_amount')
            ->with(['bookings' => fn ($q) => $q->with('vehicle')->latest()->limit(5)])
            ->when($request->filled('search'), function ($q) use ($request) {
                $search = $request->input('search');
                $q->where(function ($sub) use ($search) {
                    $sub->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%");
                });
            })
            ->when($request->input('status') === 'active', fn ($q) => $q->where('is_active', true))
            ->when($request->input('status') === 'inactive', fn ($q) => $q->where('is_active', false))
            ->when($request->input('verification') === 'verified', fn ($q) => $q->where('ktp_status', 'verified')->where('sim_status', 'verified'))
            ->when($request->input('verification') === 'unverified', fn ($q) => $q->where(fn ($sub) => $sub->where('ktp_status', '!=', 'verified')->orWhere('sim_status', '!=', 'verified')))
            ->latest()
            ->paginate($this->resolvePerPage($request, 10))
            ->withQueryString();

        $summary = [
            'total' => User::where('role', UserRole::Customer)->count(),
            'active' => User::where('role', UserRole::Customer)->where('is_active', true)->count(),
            'verified' => User::where('role', UserRole::Customer)->where('ktp_status', 'verified')->where('sim_status', 'verified')->count(),
            'inactive' => User::where('role', UserRole::Customer)->where('is_active', false)->count(),
        ];

        return view('admin.customers.index', compact('customers', 'summary'));
    }

    public function toggleActive(Request $request, User $customer): RedirectResponse
    {
        abort_unless($customer->isCustomer(), 404);

        $customer->update(['is_active' => ! $customer->is_active]);
        $label = $customer->is_active ? 'diaktifkan' : 'dinonaktifkan';

        AdminActivityLog::record(
            $request->user(),
            'Update Status Pelanggan',
            'Data Pelanggan',
            "Akun pelanggan {$customer->name} berhasil {$label}."
        );

        return back()->with('success', "Akun pelanggan {$customer->name} berhasil {$label}.");
    }
}
