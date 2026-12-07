<?php

namespace App\Http\Controllers\Admin;

use App\Enums\BookingStatus;
use App\Enums\PaymentStatus;
use App\Enums\VehicleCategory;
use App\Enums\VehicleStatus;
use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Destination;
use App\Models\Payment;
use App\Models\Vehicle;
use Carbon\Carbon;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'total_vehicles' => Vehicle::count(),
            'active_vehicles' => Vehicle::where('status', VehicleStatus::Active)->count(),
            'total_destinations' => Destination::count(),
            'pending_bookings' => Booking::where('status', BookingStatus::Pending)->count(),
            'active_bookings' => Booking::where('status', BookingStatus::Ongoing)->count(),
            'pending_payments' => Payment::where('status', PaymentStatus::Pending)->count(),
            'total_revenue' => (float) Payment::where('status', PaymentStatus::Paid)->sum('amount'),
        ];

        $recentBookings = Booking::with(['user', 'vehicle'])
            ->latest()
            ->take(5)
            ->get();

        $pendingPayments = Payment::with(['booking.user', 'booking.vehicle'])
            ->where('status', PaymentStatus::Pending)
            ->whereNotNull('proof_path')
            ->latest()
            ->take(5)
            ->get();

        // Active bookings formatted for operational monitoring map
        $activeMapBookings = Booking::with(['user', 'vehicle'])
            ->whereIn('status', [BookingStatus::Pending, BookingStatus::Confirmed, BookingStatus::Ongoing])
            ->whereNotNull('pickup_latitude')
            ->whereNotNull('pickup_longitude')
            ->latest()
            ->take(25)
            ->get()
            ->map(fn ($b) => [
                'code' => $b->booking_code,
                'customer' => $b->user->name,
                'vehicle' => $b->vehicle->brand . ' ' . $b->vehicle->model,
                'status' => $b->status->label(),
                'status_val' => $b->status->value,
                'lat' => (float) $b->pickup_latitude,
                'lng' => (float) $b->pickup_longitude,
                'address' => $b->pickup_address,
                'url' => route('admin.bookings.show', $b->id),
            ]);

        // Monthly trend (last 6 months) aggregated in PHP for cross-DB compatibility (MySQL + SQLite)
        $startMonth = Carbon::now()->startOfMonth()->subMonths(5);
        $months = collect(range(0, 5))->map(fn (int $offset) => $startMonth->copy()->addMonths($offset));

        $recentSixMonthBookings = Booking::where('created_at', '>=', $startMonth)->get(['id', 'created_at']);
        $recentSixMonthPayments = Payment::where('status', PaymentStatus::Paid)
            ->where('created_at', '>=', $startMonth)
            ->get(['id', 'amount', 'created_at']);

        $monthlyLabels = [];
        $monthlyBookingCounts = [];
        $monthlyRevenueTotals = [];

        foreach ($months as $month) {
            $key = $month->format('Y-m');
            $monthlyLabels[] = $month->translatedFormat('M Y');
            $monthlyBookingCounts[] = $recentSixMonthBookings
                ->filter(fn ($b) => $b->created_at?->format('Y-m') === $key)
                ->count();
            $monthlyRevenueTotals[] = (float) $recentSixMonthPayments
                ->filter(fn ($p) => $p->created_at?->format('Y-m') === $key)
                ->sum('amount');
        }

        $monthlyTrendChart = [
            'labels' => $monthlyLabels,
            'bookings' => $monthlyBookingCounts,
            'revenue' => $monthlyRevenueTotals,
        ];

        // Booking status breakdown
        $bookingCountsByStatus = Booking::selectRaw('status, COUNT(*) as aggregate')
            ->groupBy('status')
            ->pluck('aggregate', 'status');

        $bookingStatusMeta = [
            BookingStatus::Pending->value => ['label' => BookingStatus::Pending->label(), 'color' => '#f59e0b'],
            BookingStatus::Confirmed->value => ['label' => BookingStatus::Confirmed->label(), 'color' => '#0284c7'],
            BookingStatus::Ongoing->value => ['label' => BookingStatus::Ongoing->label(), 'color' => '#187a5b'],
            BookingStatus::Completed->value => ['label' => BookingStatus::Completed->label(), 'color' => '#059669'],
            BookingStatus::Cancelled->value => ['label' => BookingStatus::Cancelled->label(), 'color' => '#dc2626'],
        ];

        $bookingStatusChart = [
            'labels' => array_map(fn ($m) => $m['label'], array_values($bookingStatusMeta)),
            'colors' => array_map(fn ($m) => $m['color'], array_values($bookingStatusMeta)),
            'counts' => array_map(
                fn ($statusKey) => (int) ($bookingCountsByStatus[$statusKey] ?? 0),
                array_keys($bookingStatusMeta)
            ),
        ];

        // Fleet status & category distribution
        $vehicleCountsByStatus = Vehicle::selectRaw('status, COUNT(*) as aggregate')
            ->groupBy('status')
            ->pluck('aggregate', 'status');

        $vehicleStatusChart = [
            'labels' => [
                VehicleStatus::Active->label(),
                VehicleStatus::Maintenance->label(),
                VehicleStatus::Inactive->label(),
            ],
            'colors' => ['#187a5b', '#f59e0b', '#94a3b8'],
            'counts' => [
                (int) ($vehicleCountsByStatus[VehicleStatus::Active->value] ?? 0),
                (int) ($vehicleCountsByStatus[VehicleStatus::Maintenance->value] ?? 0),
                (int) ($vehicleCountsByStatus[VehicleStatus::Inactive->value] ?? 0),
            ],
        ];

        $vehicleCountsByCategory = Vehicle::selectRaw('category, COUNT(*) as aggregate')
            ->groupBy('category')
            ->pluck('aggregate', 'category');

        $vehicleCategoryChart = [
            'labels' => array_map(fn (VehicleCategory $c) => $c->label(), VehicleCategory::cases()),
            'counts' => array_map(
                fn (VehicleCategory $c) => (int) ($vehicleCountsByCategory[$c->value] ?? 0),
                VehicleCategory::cases()
            ),
        ];

        return view('admin.dashboard', compact(
            'stats',
            'recentBookings',
            'pendingPayments',
            'activeMapBookings',
            'monthlyTrendChart',
            'bookingStatusChart',
            'vehicleStatusChart',
            'vehicleCategoryChart'
        ));
    }
}
