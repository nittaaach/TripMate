<?php

namespace App\Http\Controllers\Admin;

use App\Enums\VehicleStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreVehicleRequest;
use App\Models\AdminActivityLog;
use App\Models\Vehicle;
use App\Models\VehicleImage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class VehicleController extends Controller
{
    public function index(Request $request): View
    {
        $vehicles = Vehicle::query()
            ->with(['primaryImage'])
            ->withCount('bookings')
            ->whereNull('archived_at')
            ->when($request->filled('search'), function ($q) use ($request) {
                $search = $request->input('search');
                $q->where(function ($sub) use ($search) {
                    $sub->where('brand', 'like', "%{$search}%")
                        ->orWhere('model', 'like', "%{$search}%")
                        ->orWhere('vehicle_code', 'like', "%{$search}%")
                        ->orWhere('license_plate', 'like', "%{$search}%");
                });
            })
            ->when($request->filled('category'), fn ($q) => $q->where('category', $request->input('category')))
            ->when($request->filled('transmission'), fn ($q) => $q->where('transmission', $request->input('transmission')))
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->input('status')))
            ->latest()
            ->paginate($this->resolvePerPage($request, 10))
            ->withQueryString();

        $summary = [
            'total' => Vehicle::whereNull('archived_at')->count(),
            'active' => Vehicle::whereNull('archived_at')->where('status', VehicleStatus::Active)->count(),
            'maintenance' => Vehicle::whereNull('archived_at')->where('status', VehicleStatus::Maintenance)->count(),
            'inactive' => Vehicle::whereNull('archived_at')->where('status', VehicleStatus::Inactive)->count(),
        ];

        return view('admin.vehicles.index', compact('vehicles', 'summary'));
    }

    public function create(): View
    {
        return view('admin.vehicles.create');
    }

    public function store(StoreVehicleRequest $request): RedirectResponse
    {
        $validated = Arr::except($request->validated(), ['primary_image', 'images', 'alt_text']);
        $validated['requires_driver'] = $request->boolean('requires_driver', false);
        $validated['has_ac'] = $request->boolean('has_ac', true);
        $validated['is_available'] = $request->boolean('is_available', true);

        $vehicle = Vehicle::create($validated);

        $sortOrder = 1;
        $altText = $request->input('alt_text');

        if ($request->hasFile('primary_image')) {
            $path = $request->file('primary_image')->store('vehicles', 'public');
            $vehicle->images()->create([
                'image_path' => $path,
                'alt_text' => $altText ?: ($vehicle->brand . ' ' . $vehicle->model),
                'is_primary' => true,
                'sort_order' => $sortOrder++,
            ]);
        }

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $file) {
                $path = $file->store('vehicles', 'public');
                $vehicle->images()->create([
                    'image_path' => $path,
                    'alt_text' => $altText ?: ($vehicle->brand . ' ' . $vehicle->model),
                    'is_primary' => $vehicle->images()->count() === 0,
                    'sort_order' => $sortOrder++,
                ]);
            }
        }

        AdminActivityLog::record($request->user(), 'Tambah Kendaraan', 'Manajemen Armada', "Menambahkan unit {$vehicle->brand} {$vehicle->model} ({$vehicle->vehicle_code}).");

        return redirect()->route('admin.vehicles.edit', $vehicle)
            ->with('success', 'Kendaraan berhasil ditambahkan' . ($sortOrder > 1 ? ' beserta foto armada.' : '. Anda dapat mengunggah foto armada di bawah.'));
    }

    public function edit(Vehicle $vehicle): View
    {
        $vehicle->load('images');

        return view('admin.vehicles.edit', compact('vehicle'));
    }

    public function update(StoreVehicleRequest $request, Vehicle $vehicle): RedirectResponse
    {
        $validated = Arr::except($request->validated(), ['primary_image', 'images', 'alt_text']);
        $validated['requires_driver'] = $request->boolean('requires_driver', false);
        $validated['has_ac'] = $request->boolean('has_ac', true);
        $validated['is_available'] = $request->boolean('is_available', true);

        $vehicle->update($validated);
        AdminActivityLog::record($request->user(), 'Update Kendaraan', 'Manajemen Armada', "Memperbarui unit {$vehicle->brand} {$vehicle->model}.");

        return redirect()->route('admin.vehicles.index')
            ->with('success', 'Data armada kendaraan berhasil diperbarui.');
    }

    public function updateStatus(Request $request, Vehicle $vehicle): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:active,maintenance,inactive'],
        ]);

        $vehicle->update([
            'status' => VehicleStatus::from($validated['status']),
            'is_available' => $validated['status'] === 'active',
        ]);

        return back()->with('success', "Status kendaraan {$vehicle->brand} {$vehicle->model} berhasil diperbarui.");
    }

    public function destroy(Vehicle $vehicle): RedirectResponse
    {
        if ($vehicle->bookings()->exists()) {
            $vehicle->update([
                'archived_at' => now(),
                'status' => VehicleStatus::Inactive,
                'is_available' => false,
            ]);

            return redirect()->route('admin.vehicles.index')
                ->with('success', 'Kendaraan memiliki riwayat sewa sehingga diarsipkan secara aman.');
        }

        $vehicle->delete();

        return redirect()->route('admin.vehicles.index')
            ->with('success', 'Kendaraan berhasil dihapus.');
    }

    public function storeImage(Request $request, Vehicle $vehicle): RedirectResponse
    {
        $request->validate([
            'image' => ['required', 'image', 'mimes:jpeg,png,jpg,webp', 'max:4096'],
            'alt_text' => ['nullable', 'string', 'max:150'],
            'is_primary' => ['nullable', 'boolean'],
        ]);

        $path = $request->file('image')->store('vehicles', 'public');

        $isPrimary = $request->boolean('is_primary');
        if ($isPrimary) {
            $vehicle->images()->update(['is_primary' => false]);
        }

        $sortOrder = (int) $vehicle->images()->max('sort_order') + 1;

        $vehicle->images()->create([
            'image_path' => $path,
            'alt_text' => $request->input('alt_text'),
            'is_primary' => $isPrimary || $vehicle->images()->count() === 0,
            'sort_order' => $sortOrder,
        ]);

        return back()->with('success', 'Foto kendaraan berhasil diunggah.');
    }

    public function destroyImage(Vehicle $vehicle, VehicleImage $image): RedirectResponse
    {
        if ($image->vehicle_id !== $vehicle->id) {
            abort(404);
        }

        Storage::disk('public')->delete($image->image_path);
        $image->delete();

        return back()->with('success', 'Foto kendaraan berhasil dihapus.');
    }
}
