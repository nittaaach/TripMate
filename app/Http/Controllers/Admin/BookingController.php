<?php

namespace App\Http\Controllers\Admin;

use App\Enums\BookingStatus;
use App\Http\Controllers\Controller;
use App\Models\AdminActivityLog;
use App\Models\Booking;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BookingController extends Controller
{
    public function index(Request $request): View
    {
        $bookings = Booking::query()
            ->with(['user', 'vehicle', 'latestPayment'])
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->input('status')))
            ->when($request->filled('date'), fn ($q) => $q->whereDate('pickup_datetime', $request->input('date')))
            ->when($request->filled('search'), function ($q) use ($request) {
                $search = $request->input('search');
                $q->where(function ($sub) use ($search) {
                    $sub->where('booking_code', 'like', "%{$search}%")
                        ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%{$search}%")->orWhere('email', 'like', "%{$search}%"))
                        ->orWhereHas('vehicle', fn ($v) => $v->where('brand', 'like', "%{$search}%")->orWhere('model', 'like', "%{$search}%"));
                });
            })
            ->latest()
            ->paginate($this->resolvePerPage($request, 10))
            ->withQueryString();

        $summary = [
            'total' => Booking::count(),
            'pending' => Booking::where('status', BookingStatus::Pending)->count(),
            'confirmed' => Booking::where('status', BookingStatus::Confirmed)->count(),
            'ongoing' => Booking::where('status', BookingStatus::Ongoing)->count(),
        ];

        return view('admin.bookings.index', compact('bookings', 'summary'));
    }

    public function show(Booking $booking): View
    {
        $booking->load([
            'user',
            'vehicle.images',
            'payments',
            'vacationPlan.destination',
            'review',
            'inspections',
            'settlement',
            'pickupProvince',
            'pickupRegency',
            'pickupDistrict',
            'pickupVillage',
            'returnProvince',
            'returnRegency',
            'returnDistrict',
            'returnVillage',
        ]);

        return view('admin.bookings.show', compact('booking'));
    }

    public function updateStatus(Request $request, Booking $booking): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:pending,confirmed,ongoing,completed,cancelled'],
            'rejection_reason' => ['nullable', 'string', 'max:500'],
        ]);

        $newStatus = BookingStatus::from($validated['status']);

        $booking->update([
            'status' => $newStatus,
            'rejection_reason' => $newStatus === BookingStatus::Cancelled ? ($validated['rejection_reason'] ?? $booking->rejection_reason) : $booking->rejection_reason,
        ]);

        AdminActivityLog::record(
            $request->user(),
            'Update Status Booking',
            'Booking Management',
            "Booking {$booking->booking_code} diubah menjadi {$newStatus->label()}."
        );

        return back()->with('success', 'Status booking berhasil diubah menjadi: ' . $booking->status->label());
    }
}
