<?php

namespace App\Http\Controllers\Admin;

use App\Enums\BookingStatus;
use App\Http\Controllers\Controller;
use App\Models\AdminActivityLog;
use App\Models\Booking;
use App\Models\VehicleInspection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class InspectionController extends Controller
{
    public const CHECKLIST_ITEMS = [
        'exterior_body' => 'Bodi Eksterior & Cat',
        'tires_wheels' => 'Ban & Velg',
        'interior_cabin' => 'Kebersihan Interior & Kabin',
        'engine_fluids' => 'Mesin, Oli & Cairan',
        'lights_electronics' => 'Lampu, AC & Kelistrikan',
        'documents_tools' => 'STNK, Dongkrak & P3K',
    ];

    public function index(Request $request): View
    {
        $tab = $request->input('tab', 'all');

        $inspections = VehicleInspection::query()
            ->with(['booking.user', 'vehicle', 'inspector', 'photos'])
            ->when(in_array($tab, ['pre_rental', 'post_rental'], true), fn ($q) => $q->where('type', $tab))
            ->when($request->filled('condition'), fn ($q) => $q->where('overall_condition', $request->input('condition')))
            ->when($request->filled('search'), function ($q) use ($request) {
                $search = $request->input('search');
                $q->where(function ($sub) use ($search) {
                    $sub->where('inspection_code', 'like', "%{$search}%")
                        ->orWhereHas('booking', fn ($b) => $b->where('booking_code', 'like', "%{$search}%")
                            ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%{$search}%")))
                        ->orWhereHas('vehicle', fn ($v) => $v->where('brand', 'like', "%{$search}%")->orWhere('model', 'like', "%{$search}%"));
                });
            })
            ->latest('inspected_at')
            ->paginate($this->resolvePerPage($request, 10))
            ->withQueryString();

        $summary = [
            'total' => VehicleInspection::count(),
            'good' => VehicleInspection::where('overall_condition', 'good')->count(),
            'attention' => VehicleInspection::where('overall_condition', 'attention')->count(),
            'damaged' => VehicleInspection::where('overall_condition', 'damaged')->count(),
        ];

        $eligibleBookings = Booking::with(['user', 'vehicle'])
            ->whereIn('status', [BookingStatus::Confirmed, BookingStatus::Ongoing, BookingStatus::Completed])
            ->latest()
            ->limit(40)
            ->get();

        return view('admin.inspections.index', [
            'inspections' => $inspections,
            'summary' => $summary,
            'tab' => $tab,
            'eligibleBookings' => $eligibleBookings,
            'checklistItems' => self::CHECKLIST_ITEMS,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'booking_id' => ['required', 'exists:bookings,id'],
            'type' => ['required', 'in:pre_rental,post_rental'],
            'overall_condition' => ['required', 'in:good,attention,damaged'],
            'odometer_km' => ['nullable', 'integer', 'min:0'],
            'fuel_level' => ['nullable', 'string', 'max:30'],
            'checklist' => ['nullable', 'array'],
            'estimated_damage_cost' => ['nullable', 'numeric', 'min:0'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'photos' => ['nullable', 'array'],
            'photos.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);

        $booking = Booking::findOrFail($validated['booking_id']);
        $nextSeq = VehicleInspection::count() + 1;
        $code = 'INS-' . date('Y') . '-' . str_pad((string) $nextSeq, 5, '0', STR_PAD_LEFT);
        while (VehicleInspection::where('inspection_code', $code)->exists()) {
            $nextSeq++;
            $code = 'INS-' . date('Y') . '-' . str_pad((string) $nextSeq, 5, '0', STR_PAD_LEFT);
        }

        $inspection = VehicleInspection::create([
            'inspection_code' => $code,
            'booking_id' => $booking->id,
            'vehicle_id' => $booking->vehicle_id,
            'inspector_id' => $request->user()->id,
            'type' => $validated['type'],
            'inspected_at' => now(),
            'overall_condition' => $validated['overall_condition'],
            'status' => $validated['overall_condition'] === 'damaged' ? 'needs_action' : 'completed',
            'odometer_km' => $validated['odometer_km'] ?? null,
            'fuel_level' => $validated['fuel_level'] ?? 'Full (100%)',
            'checklist' => $validated['checklist'] ?? [],
            'estimated_damage_cost' => (float) ($validated['estimated_damage_cost'] ?? 0),
            'notes' => $validated['notes'] ?? null,
        ]);

        if ($request->hasFile('photos')) {
            foreach ($request->file('photos') as $file) {
                $path = $file->store('inspections', 'public');
                $inspection->photos()->create([
                    'photo_path' => $path,
                    'caption' => $inspection->type_label . ' — ' . $inspection->condition_label,
                ]);
            }
        }

        AdminActivityLog::record(
            $request->user(),
            'Catat Inspeksi Armada',
            'Inspeksi & Kerusakan',
            "Mencatat {$inspection->inspection_code} ({$inspection->type_label}) dengan hasil {$inspection->condition_label}."
        );

        return back()->with('success', "Laporan inspeksi {$inspection->inspection_code} berhasil disimpan.");
    }

    public function updateStatus(Request $request, VehicleInspection $inspection): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:pending,completed,needs_action'],
            'estimated_damage_cost' => ['nullable', 'numeric', 'min:0'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $inspection->update([
            'status' => $validated['status'],
            'estimated_damage_cost' => $validated['estimated_damage_cost'] ?? $inspection->estimated_damage_cost,
            'notes' => $validated['notes'] ?? $inspection->notes,
        ]);

        return back()->with('success', "Status inspeksi {$inspection->inspection_code} berhasil diperbarui.");
    }
}
