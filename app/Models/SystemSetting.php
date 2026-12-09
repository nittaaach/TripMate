<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SystemSetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'group',
        'key',
        'value',
        'updated_by',
    ];

    public const DEFAULTS = [
        // Informasi Rental
        'company_name' => 'TripMate Executive Mobility',
        'company_tagline' => 'Premium Automotive Rental & Vacation Fleet',
        'company_email' => 'ops@tripmate.id',
        'company_phone' => '+62 21 5088 2400',
        'company_address' => 'Jl. Jend. Sudirman Kav. 52-53, SCBD, Jakarta Selatan',
        'operating_hours' => '07:00 - 22:00 WIB (Senin - Minggu)',

        // Kebijakan Booking
        'min_rental_days' => '1',
        'max_rental_days' => '30',
        'booking_hold_hours' => '24',
        'auto_approve_verified_customer' => '0',
        'require_ktp_sim_verification' => '1',

        // Kebijakan Pembatalan
        'free_cancel_hours_before_pickup' => '24',
        'late_cancel_fee_percent' => '25',
        'no_show_fee_percent' => '50',

        // Deposit
        'default_deposit_percent' => '20',
        'min_deposit_amount' => '500000',
        'deposit_refund_sla_days' => '3',

        // Denda Keterlambatan
        'late_return_grace_minutes' => '60',
        'late_return_hourly_fee' => '100000',
        'late_return_full_day_threshold_hours' => '6',

        // Pembayaran
        'bank_name' => 'Bank Central Asia (BCA)',
        'bank_account_number' => '8840-9210-4401',
        'bank_account_holder' => 'PT TripMate Mobilitas Nusantara',
        'ewallet_enabled' => '1',
        'manual_transfer_enabled' => '1',
        'payment_verification_sla_hours' => '2',
    ];

    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public static function getValue(string $key, ?string $default = null): ?string
    {
        $row = static::where('key', $key)->first();
        if ($row !== null) {
            return $row->value;
        }

        return $default ?? (self::DEFAULTS[$key] ?? null);
    }

    /**
     * @return array<string, string>
     */
    public static function allWithDefaults(): array
    {
        $stored = static::query()->pluck('value', 'key')->toArray();

        return array_merge(self::DEFAULTS, $stored);
    }
}
