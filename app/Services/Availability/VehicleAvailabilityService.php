<?php

namespace App\Services\Availability;

use App\Enums\BookingStatus;
use App\Enums\MaintenanceStatus;
use App\Enums\VehicleStatus;
use App\Models\Booking;
use App\Models\Vehicle;
use App\Models\VehicleMaintenance;
use Carbon\Carbon;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Collection;

class VehicleAvailabilityService
{
    public const INSPECTION_BUFFER_DAYS = 7;

    /**
     * Check if a vehicle is available for the given date/time range,
     * including a 7-day staff inspection buffer after each active booking return.
     */
    public function isAvailable(
        int|Vehicle $vehicle,
        CarbonInterface|string $pickupDatetime,
        CarbonInterface|string $returnDatetime,
        ?int $excludeBookingId = null,
    ): bool {
        $vehicleModel = $vehicle instanceof Vehicle ? $vehicle : Vehicle::find($vehicle);

        if (!$vehicleModel || $vehicleModel->status !== VehicleStatus::Active || !$vehicleModel->is_available) {
            return false;
        }

        $start = Carbon::parse($pickupDatetime);
        $end = Carbon::parse($returnDatetime);

        if ($end->lessThanOrEqualTo($start)) {
            return false;
        }

        $bufferDays = self::INSPECTION_BUFFER_DAYS;

        // 1. Check conflicting bookings (booking period + 7-day post-return staff inspection buffer)
        $conflictingBookings = Booking::query()
            ->where('vehicle_id', $vehicleModel->id)
            ->when($excludeBookingId, fn ($q) => $q->where('id', '!=', $excludeBookingId))
            ->where(function ($query) {
                $query->whereIn('status', [BookingStatus::Confirmed, BookingStatus::Ongoing])
                      ->orWhere(function ($q) {
                          // Pending holds unit for max 24 hours
                          $q->where('status', BookingStatus::Pending)
                            ->where('created_at', '>=', now()->subHours(24));
                      });
            })
            ->get(['id', 'pickup_datetime', 'return_datetime']);

        foreach ($conflictingBookings as $booking) {
            $bookingStart = Carbon::parse($booking->pickup_datetime);
            $blockedUntil = Carbon::parse($booking->return_datetime)->copy()->addDays($bufferDays)->endOfDay();

            if ($bookingStart->lt($end) && $blockedUntil->gt($start)) {
                return false;
            }
        }

        // 2. Check conflicting maintenance
        $hasMaintenanceConflict = VehicleMaintenance::query()
            ->where('vehicle_id', $vehicleModel->id)
            ->whereIn('status', [MaintenanceStatus::Scheduled, MaintenanceStatus::InProgress])
            ->where(function ($query) use ($start, $end) {
                $query->where('start_datetime', '<', $end)
                      ->where(function ($sub) use ($start) {
                          $sub->whereNull('end_datetime')
                              ->orWhere('end_datetime', '>', $start);
                      });
            })
            ->exists();

        return !$hasMaintenanceConflict;
    }

    /**
     * Return structured blocked date ranges for a vehicle (active bookings + 7-day inspection buffer, plus maintenance)
     * so the booking UI & calendar picker can disable unavailable dates.
     *
     * @return array<int, array{
     *     type: string,
     *     status: string,
     *     start_date: string,
     *     return_date: string,
     *     blocked_until_date: string,
     *     available_from_date: string,
     *     label: string
     * }>
     */
    public function getBlockedRanges(int|Vehicle $vehicle, ?int $excludeBookingId = null): array
    {
        $vehicleId = $vehicle instanceof Vehicle ? $vehicle->id : $vehicle;
        $bufferDays = self::INSPECTION_BUFFER_DAYS;
        $ranges = [];

        $bookings = Booking::query()
            ->where('vehicle_id', $vehicleId)
            ->when($excludeBookingId, fn ($q) => $q->where('id', '!=', $excludeBookingId))
            ->where(function ($query) {
                $query->whereIn('status', [BookingStatus::Confirmed, BookingStatus::Ongoing])
                      ->orWhere(function ($q) {
                          $q->where('status', BookingStatus::Pending)
                            ->where('created_at', '>=', now()->subHours(24));
                      });
            })
            ->orderBy('pickup_datetime')
            ->get();

        foreach ($bookings as $booking) {
            $pickup = Carbon::parse($booking->pickup_datetime);
            $return = Carbon::parse($booking->return_datetime);
            $blockedUntil = $return->copy()->addDays($bufferDays)->endOfDay();
            $availableFrom = $blockedUntil->copy()->addDay()->startOfDay();

            // Skip completely historical blocks
            if ($blockedUntil->lt(now()->startOfDay())) {
                continue;
            }

            $ranges[] = [
                'type' => 'booking',
                'status' => $booking->status->label(),
                'start_date' => $pickup->format('Y-m-d'),
                'return_date' => $return->format('Y-m-d'),
                'blocked_until_date' => $blockedUntil->format('Y-m-d'),
                'available_from_date' => $availableFrom->format('Y-m-d'),
                'label' => sprintf(
                    'Disewa %s – %s (+%d hari inspeksi staf s/d %s)',
                    $pickup->translatedFormat('d M Y'),
                    $return->translatedFormat('d M Y'),
                    $bufferDays,
                    $blockedUntil->translatedFormat('d M Y')
                ),
            ];
        }

        $maintenances = VehicleMaintenance::query()
            ->where('vehicle_id', $vehicleId)
            ->whereIn('status', [MaintenanceStatus::Scheduled, MaintenanceStatus::InProgress])
            ->orderBy('start_datetime')
            ->get();

        foreach ($maintenances as $maint) {
            $mStart = Carbon::parse($maint->start_datetime);
            $mEnd = $maint->end_datetime ? Carbon::parse($maint->end_datetime)->endOfDay() : $mStart->copy()->addDays(7)->endOfDay();
            if ($mEnd->lt(now()->startOfDay())) {
                continue;
            }

            $ranges[] = [
                'type' => 'maintenance',
                'status' => 'Perawatan Armada',
                'start_date' => $mStart->format('Y-m-d'),
                'return_date' => $mEnd->format('Y-m-d'),
                'blocked_until_date' => $mEnd->format('Y-m-d'),
                'available_from_date' => $mEnd->copy()->addDay()->format('Y-m-d'),
                'label' => sprintf(
                    'Jadwal perawatan / servis %s – %s',
                    $mStart->translatedFormat('d M Y'),
                    $mEnd->translatedFormat('d M Y')
                ),
            ];
        }

        return $ranges;
    }

    /**
     * Find the earliest available pickup datetime starting from $desiredStart for $durationDays.
     */
    public function findNextAvailableWindow(
        Vehicle $vehicle,
        CarbonInterface $desiredStart,
        int $durationDays = 1,
    ): array {
        $durationDays = max(1, $durationDays);
        $candidatePickup = Carbon::instance($desiredStart->toDateTime())->copy();
        if ($candidatePickup->lt(now()->addHour())) {
            $candidatePickup = now()->addDay()->setHour(8)->setMinute(0)->setSecond(0);
        }

        for ($attempt = 0; $attempt < 90; $attempt++) {
            $candidateReturn = $candidatePickup->copy()->addDays($durationDays)->setHour(18)->setMinute(0)->setSecond(0);
            if ($this->isAvailable($vehicle, $candidatePickup, $candidateReturn)) {
                return [$candidatePickup, $candidateReturn];
            }
            $candidatePickup->addDay()->setHour(8)->setMinute(0)->setSecond(0);
        }

        return [
            $candidatePickup,
            $candidatePickup->copy()->addDays($durationDays)->setHour(18)->setMinute(0)->setSecond(0),
        ];
    }

    /**
     * Filter a collection of vehicles, returning only those available in the date range.
     *
     * @param  \Illuminate\Support\Collection<int, Vehicle>  $vehicles
     * @return \Illuminate\Support\Collection<int, Vehicle>
     */
    public function removeConflicts(
        $vehicles,
        CarbonInterface|string $pickupDatetime,
        CarbonInterface|string $returnDatetime,
        ?int $excludeBookingId = null,
    ) {
        return $vehicles->filter(
            fn (Vehicle $v) => $this->isAvailable($v, $pickupDatetime, $returnDatetime, $excludeBookingId)
        );
    }
}
