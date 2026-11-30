<?php

namespace App\Http\Controllers\Customer;

use App\Enums\BookingStatus;
use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Destination;
use App\Models\VacationPlan;
use App\Models\Vehicle;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $user = Auth::user();

        // Statistik ringkasan pesanan & rencana liburan
        $stats = [
            'active_bookings' => Booking::where('user_id', $user->id)
                ->whereIn('status', [BookingStatus::Confirmed, BookingStatus::Ongoing])
                ->count(),
            'pending_bookings' => Booking::where('user_id', $user->id)
                ->where('status', BookingStatus::Pending)
                ->count(),
            'total_bookings' => Booking::where('user_id', $user->id)->count(),
            'vacation_plans' => VacationPlan::where('user_id', $user->id)->count(),
        ];

        // Pesanan yang paling mendesak / aktif
        $urgentBooking = Booking::where('user_id', $user->id)
            ->whereIn('status', [BookingStatus::Pending, BookingStatus::Confirmed, BookingStatus::Ongoing])
            ->with(['vehicle.primaryImage', 'latestPayment'])
            ->latest()
            ->first();

        // 5 pesanan terbaru
        $recentBookings = Booking::where('user_id', $user->id)
            ->with(['vehicle.primaryImage', 'latestPayment'])
            ->latest()
            ->take(5)
            ->get();

        // 3 rencana liburan terbaru
        $recentPlans = VacationPlan::where('user_id', $user->id)
            ->with(['destination', 'recommendations'])
            ->latest()
            ->take(3)
            ->get();

        // Rekomendasi armada mobil pilihan
        $featuredVehicles = Vehicle::active()
            ->with(['primaryImage'])
            ->latest()
            ->take(4)
            ->get();

        // Destinasi wisata populer
        $popularDestinations = Destination::active()
            ->latest()
            ->take(3)
            ->get();

        return view('customer.dashboard', compact(
            'user',
            'stats',
            'urgentBooking',
            'recentBookings',
            'recentPlans',
            'featuredVehicles',
            'popularDestinations'
        ));
    }
}
