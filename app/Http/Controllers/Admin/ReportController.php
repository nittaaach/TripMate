<?php

namespace App\Http\Controllers\Admin;

use App\Enums\BookingStatus;
use App\Enums\PaymentStatus;
use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Payment;
use App\Models\Vehicle;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $from = $request->filled('from')
            ? Carbon::parse($request->input('from'))->startOfDay()
            : now()->startOfMonth()->subMonths(5);
        $to = $request->filled('to')
            ? Carbon::parse($request->input('to'))->endOfDay()
            : now()->endOfDay();
        $period = $request->input('period', 'monthly');

        $bookings = Booking::with('vehicle')
            ->whereBetween('created_at', [$from, $to])
            ->get();

        $payments = Payment::whereBetween('created_at', [$from, $to])->get();

        $paidPayments = $payments->where('status', PaymentStatus::Paid);
        $totalRevenue = (float) $paidPayments->sum('amount');
        $totalBookings = $bookings->count();
        $completedBookings = $bookings->where('status', BookingStatus::Completed)->count();
        $avgBookingValue = $totalBookings > 0 ? (float) $bookings->avg('total_amount') : 0;
        $completionRate = $totalBookings > 0 ? round(($completedBookings / $totalBookings) * 100, 1) : 0;

        // Time-bucketed chart data in PHP for SQLite + MySQL parity
        $bucketFormat = match ($period) {
            'daily' => 'Y-m-d',
            'weekly' => 'o-\WW',
            'yearly' => 'Y',
            default => 'Y-m',
        };
        $bucketLabelFormat = match ($period) {
            'daily' => 'd M',
            'weekly' => '\MW Y',
            'yearly' => 'Y',
            default => 'M Y',
        };

        $revenueBuckets = [];
        $bookingBuckets = [];
        $bucketLabels = [];

        foreach ($bookings->sortBy('created_at') as $b) {
            $k = $b->created_at->format($bucketFormat);
            $bucketLabels[$k] = $b->created_at->translatedFormat($bucketLabelFormat);
            $bookingBuckets[$k] = ($bookingBuckets[$k] ?? 0) + 1;
            $revenueBuckets[$k] = $revenueBuckets[$k] ?? 0;
        }
        foreach ($paidPayments->sortBy('created_at') as $p) {
            $k = $p->created_at->format($bucketFormat);
            $bucketLabels[$k] = $p->created_at->translatedFormat($bucketLabelFormat);
            $revenueBuckets[$k] = ($revenueBuckets[$k] ?? 0) + (float) $p->amount;
            $bookingBuckets[$k] = $bookingBuckets[$k] ?? 0;
        }
        ksort($bucketLabels);

        $chartData = [
            'labels' => array_values($bucketLabels),
            'revenue' => array_map(fn ($k) => $revenueBuckets[$k] ?? 0, array_keys($bucketLabels)),
            'bookings' => array_map(fn ($k) => $bookingBuckets[$k] ?? 0, array_keys($bucketLabels)),
        ];

        // Vehicle performance leaderboard (paginated with dedicated page param)
        $vehiclePerformance = Vehicle::withCount(['bookings' => fn ($q) => $q->whereBetween('created_at', [$from, $to])])
            ->withSum(['bookings as gross_revenue' => fn ($q) => $q->whereBetween('created_at', [$from, $to])], 'total_amount')
            ->orderByDesc('bookings_count')
            ->orderBy('brand')
            ->paginate($this->resolvePerPage($request, 5, 'vehicle_per_page'), ['*'], 'vehicle_page')
            ->withQueryString();

        // Payment summary table grouped by payment_type & status (paginated with dedicated page param)
        $paymentSummaryCollection = collect([
            [
                'type' => 'Pembayaran Rental (Terverifikasi)',
                'count' => $payments->where('payment_type', 'rental')->where('status', PaymentStatus::Paid)->count(),
                'amount' => (float) $payments->where('payment_type', 'rental')->where('status', PaymentStatus::Paid)->sum('amount'),
                'status' => 'Lunas',
                'tone' => 'emerald',
            ],
            [
                'type' => 'Pembayaran Deposit (Terverifikasi)',
                'count' => $payments->where('payment_type', 'deposit')->where('status', PaymentStatus::Paid)->count(),
                'amount' => (float) $payments->where('payment_type', 'deposit')->where('status', PaymentStatus::Paid)->sum('amount'),
                'status' => 'Terproteksi',
                'tone' => 'blue',
            ],
            [
                'type' => 'Transaksi Menunggu Verifikasi',
                'count' => $payments->where('status', PaymentStatus::Pending)->count(),
                'amount' => (float) $payments->where('status', PaymentStatus::Pending)->sum('amount'),
                'status' => 'Pending',
                'tone' => 'amber',
            ],
            [
                'type' => 'Refund / Dibatalkan',
                'count' => $payments->whereIn('status', [PaymentStatus::Refunded, PaymentStatus::Failed])->count(),
                'amount' => (float) $payments->whereIn('status', [PaymentStatus::Refunded, PaymentStatus::Failed])->sum('amount'),
                'status' => 'Ditolak / Refund',
                'tone' => 'red',
            ],
        ]);

        $paymentPage = max(1, (int) $request->input('payment_page', 1));
        $paymentPerPage = $this->resolvePerPage($request, 5, 'payment_per_page');
        $paymentSummary = new LengthAwarePaginator(
            $paymentSummaryCollection->forPage($paymentPage, $paymentPerPage)->values(),
            $paymentSummaryCollection->count(),
            $paymentPerPage,
            $paymentPage,
            [
                'path' => $request->url(),
                'pageName' => 'payment_page',
                'query' => $request->except('payment_page'),
            ]
        );

        return view('admin.reports.index', compact(
            'from',
            'to',
            'period',
            'totalRevenue',
            'totalBookings',
            'avgBookingValue',
            'completionRate',
            'chartData',
            'vehiclePerformance',
            'paymentSummary'
        ));
    }

    public function exportCsv(Request $request): StreamedResponse
    {
        $from = $request->filled('from') ? Carbon::parse($request->input('from'))->startOfDay() : now()->startOfMonth();
        $to = $request->filled('to') ? Carbon::parse($request->input('to'))->endOfDay() : now()->endOfDay();

        $bookings = Booking::with(['user', 'vehicle', 'latestPayment'])
            ->whereBetween('created_at', [$from, $to])
            ->latest()
            ->get();

        $filename = 'tripmate-report-' . $from->format('Ymd') . '-' . $to->format('Ymd') . '.csv';

        return response()->streamDownload(function () use ($bookings) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['Booking Code', 'Customer', 'Vehicle', 'Pickup', 'Return', 'Total Amount', 'Deposit', 'Status', 'Payment Status']);
            foreach ($bookings as $b) {
                fputcsv($out, [
                    $b->booking_code,
                    $b->user?->name ?? '-',
                    trim(($b->vehicle?->brand ?? '') . ' ' . ($b->vehicle?->model ?? '')),
                    $b->pickup_datetime?->format('Y-m-d H:i'),
                    $b->return_datetime?->format('Y-m-d H:i'),
                    $b->total_amount,
                    $b->deposit_amount,
                    $b->status->label(),
                    $b->latestPayment?->status?->label() ?? 'Belum Bayar',
                ]);
            }
            fclose($out);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}
