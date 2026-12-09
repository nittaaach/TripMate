<?php

namespace App\Http\Controllers\Admin;

use App\Enums\BookingStatus;
use App\Enums\PaymentStatus;
use App\Http\Controllers\Controller;
use App\Models\AdminActivityLog;
use App\Models\Booking;
use App\Models\RentalSettlement;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RentalOperationController extends Controller
{
    public function index(Request $request): View
    {
        $tab = $request->input('tab', 'handover');

        $query = Booking::query()
            ->with(['user', 'vehicle', 'latestPayment', 'inspections', 'settlement'])
            ->when($request->filled('search'), function ($q) use ($request) {
                $search = $request->input('search');
                $q->where(function ($sub) use ($search) {
                    $sub->where('booking_code', 'like', "%{$search}%")
                        ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%{$search}%"))
                        ->orWhereHas('vehicle', fn ($v) => $v->where('brand', 'like', "%{$search}%")->orWhere('model', 'like', "%{$search}%"));
                });
            });

        if ($tab === 'handover') {
            $query->where('status', BookingStatus::Confirmed);
        } elseif ($tab === 'ongoing') {
            $query->where('status', BookingStatus::Ongoing);
        } elseif ($tab === 'return') {
            $query->whereIn('status', [BookingStatus::Ongoing, BookingStatus::Completed]);
        }

        $rentals = $query->latest('pickup_datetime')->paginate($this->resolvePerPage($request, 10))->withQueryString();

        $counts = [
            'handover' => Booking::where('status', BookingStatus::Confirmed)->count(),
            'ongoing' => Booking::where('status', BookingStatus::Ongoing)->count(),
            'completed' => Booking::where('status', BookingStatus::Completed)->count(),
            'overdue' => Booking::where('status', BookingStatus::Ongoing)->where('return_datetime', '<', now())->count(),
        ];

        return view('admin.operations.index', compact('rentals', 'tab', 'counts'));
    }

    public function handover(Request $request, Booking $booking): RedirectResponse
    {
        $validated = $request->validate([
            'odometer_start' => ['nullable', 'integer', 'min:0'],
            'fuel_level_start' => ['nullable', 'string', 'max:30'],
            'handover_notes' => ['nullable', 'string', 'max:500'],
        ]);

        $booking->update([
            'status' => BookingStatus::Ongoing,
            'handover_at' => now(),
            'handover_by' => $request->user()->id,
            'odometer_start' => $validated['odometer_start'] ?? $booking->odometer_start,
            'fuel_level_start' => $validated['fuel_level_start'] ?? 'Full (100%)',
            'handover_notes' => $validated['handover_notes'] ?? $booking->handover_notes,
        ]);

        AdminActivityLog::record(
            $request->user(),
            'Serah Terima Kendaraan',
            'Operasional Rental',
            "Menyerahkan unit untuk {$booking->rental_code} ({$booking->booking_code})."
        );

        return back()->with('success', "Kendaraan untuk {$booking->rental_code} berhasil diserahkan. Status rental kini Berlangsung.");
    }

    public function completeReturn(Request $request, Booking $booking): RedirectResponse
    {
        $validated = $request->validate([
            'odometer_end' => ['nullable', 'integer', 'min:0'],
            'fuel_level_end' => ['nullable', 'string', 'max:30'],
            'handover_notes' => ['nullable', 'string', 'max:500'],
        ]);

        $booking->update([
            'status' => BookingStatus::Completed,
            'returned_at' => now(),
            'odometer_end' => $validated['odometer_end'] ?? $booking->odometer_end,
            'fuel_level_end' => $validated['fuel_level_end'] ?? 'Full (100%)',
            'handover_notes' => $validated['handover_notes'] ?? $booking->handover_notes,
        ]);

        // Auto-generate draft settlement record if none exists yet
        if (! $booking->settlement()->exists()) {
            $depositPaid = (float) $booking->deposit_amount;
            $damageFee = (float) $booking->inspections()->where('type', 'post_rental')->sum('estimated_damage_cost');
            $totalDeduction = $damageFee;
            $refund = max(0, $depositPaid - $totalDeduction);
            $additional = max(0, $totalDeduction - $depositPaid);

            RentalSettlement::create([
                'settlement_code' => 'STL-' . date('Y') . '-' . str_pad((string) (RentalSettlement::count() + 1), 5, '0', STR_PAD_LEFT),
                'booking_id' => $booking->id,
                'deposit_paid' => $depositPaid,
                'damage_fee' => $damageFee,
                'total_deduction' => $totalDeduction,
                'refund_amount' => $refund,
                'additional_charge' => $additional,
                'type' => $additional > 0 ? 'additional_charge' : ($refund > 0 ? 'refund' : 'settled_zero'),
                'status' => 'pending',
                'notes' => 'Dibuat otomatis saat pengembalian kendaraan.',
            ]);
        }

        AdminActivityLog::record(
            $request->user(),
            'Pengembalian Kendaraan',
            'Operasional Rental',
            "Menyelesaikan pengembalian unit {$booking->rental_code} ({$booking->booking_code})."
        );

        return back()->with('success', "Pengembalian {$booking->rental_code} berhasil dicatat dan siap untuk proses settlement.");
    }
}
