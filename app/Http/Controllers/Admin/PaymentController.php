<?php

namespace App\Http\Controllers\Admin;

use App\Enums\PaymentStatus;
use App\Http\Controllers\Controller;
use App\Models\AdminActivityLog;
use App\Models\Payment;
use App\Services\Payments\PaymentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PaymentController extends Controller
{
    public function __construct(
        protected PaymentService $paymentService,
    ) {}

    public function index(Request $request): View
    {
        $tab = $request->input('type', 'all');

        $payments = Payment::query()
            ->with(['booking.user', 'booking.vehicle', 'verifier'])
            ->when(in_array($tab, ['rental', 'deposit'], true), fn ($q) => $q->where('payment_type', $tab))
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->input('status')))
            ->when($request->filled('method'), fn ($q) => $q->where('payment_method', $request->input('method')))
            ->when($request->filled('search'), function ($q) use ($request) {
                $search = $request->input('search');
                $q->where(function ($sub) use ($search) {
                    $sub->where('transaction_code', 'like', "%{$search}%")
                        ->orWhere('provider_reference', 'like', "%{$search}%")
                        ->orWhereHas('booking', fn ($b) => $b->where('booking_code', 'like', "%{$search}%")
                            ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%{$search}%")));
                });
            })
            ->latest()
            ->paginate($this->resolvePerPage($request, 10))
            ->withQueryString();

        $summary = [
            'total_paid' => (float) Payment::where('status', PaymentStatus::Paid)->sum('amount'),
            'pending_count' => Payment::where('status', PaymentStatus::Pending)->count(),
            'rental_count' => Payment::where('payment_type', 'rental')->count(),
            'deposit_count' => Payment::where('payment_type', 'deposit')->count(),
        ];

        return view('admin.payments.index', compact('payments', 'summary', 'tab'));
    }

    public function show(Payment $payment): View
    {
        $payment->load(['booking.user', 'booking.vehicle', 'verifier']);

        return view('admin.payments.show', compact('payment'));
    }

    public function verify(Request $request, Payment $payment): RedirectResponse
    {
        $this->paymentService->verifyPayment($payment, $request->user());
        $payment->forceFill(['verified_by' => $request->user()->id])->saveQuietly();

        AdminActivityLog::record(
            $request->user(),
            'Verifikasi Pembayaran',
            'Manajemen Pembayaran',
            "Memverifikasi transaksi {$payment->formatted_transaction_code} sebesar Rp " . number_format((float) $payment->amount, 0, ',', '.')
        );

        return back()->with('success', 'Pembayaran berhasil diverifikasi! Status booking otomatis menjadi Terkonfirmasi.');
    }

    public function reject(Request $request, Payment $payment): RedirectResponse
    {
        $reason = $request->input('reason');
        $this->paymentService->rejectPayment($payment, $request->user(), $reason);
        $payment->forceFill([
            'rejection_reason' => $reason,
            'verified_by' => $request->user()->id,
        ])->saveQuietly();

        AdminActivityLog::record(
            $request->user(),
            'Tolak Pembayaran',
            'Manajemen Pembayaran',
            "Menolak transaksi {$payment->formatted_transaction_code}" . ($reason ? " ({$reason})" : '.')
        );

        return back()->with('success', 'Pembayaran ditolak / ditandai gagal.');
    }
}
