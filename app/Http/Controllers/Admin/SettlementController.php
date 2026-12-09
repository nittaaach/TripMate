<?php

namespace App\Http\Controllers\Admin;

use App\Enums\BookingStatus;
use App\Http\Controllers\Controller;
use App\Models\AdminActivityLog;
use App\Models\Booking;
use App\Models\RentalSettlement;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SettlementController extends Controller
{
    public function index(Request $request): View
    {
        $tab = $request->input('tab', 'all');

        $settlements = RentalSettlement::query()
            ->with(['booking.user', 'booking.vehicle', 'processor'])
            ->when(in_array($tab, ['refund', 'additional_charge'], true), fn ($q) => $q->where('type', $tab))
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->input('status')))
            ->when($request->filled('search'), function ($q) use ($request) {
                $search = $request->input('search');
                $q->where(function ($sub) use ($search) {
                    $sub->where('settlement_code', 'like', "%{$search}%")
                        ->orWhereHas('booking', fn ($b) => $b->where('booking_code', 'like', "%{$search}%")
                            ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%{$search}%")));
                });
            })
            ->latest()
            ->paginate($this->resolvePerPage($request, 10))
            ->withQueryString();

        $summary = [
            'pending' => RentalSettlement::where('status', 'pending')->count(),
            'total_refund' => (float) RentalSettlement::where('status', 'refunded')->sum('refund_amount'),
            'total_additional' => (float) RentalSettlement::sum('additional_charge'),
            'completed' => RentalSettlement::whereIn('status', ['approved', 'refunded', 'billed'])->count(),
        ];

        $eligibleBookings = Booking::with(['user', 'vehicle'])
            ->whereIn('status', [BookingStatus::Ongoing, BookingStatus::Completed])
            ->whereDoesntHave('settlement')
            ->latest()
            ->limit(30)
            ->get();

        return view('admin.settlements.index', compact('settlements', 'summary', 'tab', 'eligibleBookings'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'booking_id' => ['required', 'exists:bookings,id'],
            'deposit_paid' => ['required', 'numeric', 'min:0'],
            'late_fee' => ['nullable', 'numeric', 'min:0'],
            'damage_fee' => ['nullable', 'numeric', 'min:0'],
            'other_fee' => ['nullable', 'numeric', 'min:0'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $deposit = (float) $validated['deposit_paid'];
        $lateFee = (float) ($validated['late_fee'] ?? 0);
        $damageFee = (float) ($validated['damage_fee'] ?? 0);
        $otherFee = (float) ($validated['other_fee'] ?? 0);
        $deduction = $lateFee + $damageFee + $otherFee;
        $refund = max(0, $deposit - $deduction);
        $additional = max(0, $deduction - $deposit);
        $type = $additional > 0 ? 'additional_charge' : ($refund > 0 ? 'refund' : 'settled_zero');

        $seq = RentalSettlement::count() + 1;
        $code = 'STL-' . date('Y') . '-' . str_pad((string) $seq, 5, '0', STR_PAD_LEFT);
        while (RentalSettlement::where('settlement_code', $code)->exists()) {
            $seq++;
            $code = 'STL-' . date('Y') . '-' . str_pad((string) $seq, 5, '0', STR_PAD_LEFT);
        }

        $settlement = RentalSettlement::create([
            'settlement_code' => $code,
            'booking_id' => $validated['booking_id'],
            'deposit_paid' => $deposit,
            'late_fee' => $lateFee,
            'damage_fee' => $damageFee,
            'other_fee' => $otherFee,
            'total_deduction' => $deduction,
            'refund_amount' => $refund,
            'additional_charge' => $additional,
            'type' => $type,
            'status' => 'pending',
            'notes' => $validated['notes'] ?? null,
        ]);

        AdminActivityLog::record($request->user(), 'Buat Settlement', 'Settlement & Refund', "Membuat settlement {$settlement->settlement_code}.");

        return back()->with('success', "Settlement {$settlement->settlement_code} berhasil dibuat.");
    }

    public function approve(Request $request, RentalSettlement $settlement): RedirectResponse
    {
        $settlement->update([
            'status' => $settlement->additional_charge > 0 ? 'billed' : 'approved',
            'processed_by' => $request->user()->id,
            'processed_at' => now(),
        ]);

        AdminActivityLog::record($request->user(), 'Setujui Settlement', 'Settlement & Refund', "Menyetujui settlement {$settlement->settlement_code}.");

        return back()->with('success', "Settlement {$settlement->settlement_code} berhasil disetujui.");
    }

    public function processRefund(Request $request, RentalSettlement $settlement): RedirectResponse
    {
        $settlement->update([
            'status' => 'refunded',
            'processed_by' => $request->user()->id,
            'processed_at' => now(),
        ]);

        AdminActivityLog::record(
            $request->user(),
            'Proses Refund Deposit',
            'Settlement & Refund',
            "Memproses refund {$settlement->settlement_code} sebesar Rp " . number_format((float) $settlement->refund_amount, 0, ',', '.')
        );

        return back()->with('success', "Refund deposit untuk {$settlement->settlement_code} berhasil ditandai selesai.");
    }
}
