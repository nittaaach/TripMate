<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminActivityLog;
use App\Models\SystemSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SettingController extends Controller
{
    private const KEY_GROUPS = [
        'company_name' => 'general',
        'company_tagline' => 'general',
        'company_email' => 'general',
        'company_phone' => 'general',
        'company_address' => 'general',
        'operating_hours' => 'general',
        'min_rental_days' => 'booking',
        'max_rental_days' => 'booking',
        'booking_hold_hours' => 'booking',
        'auto_approve_verified_customer' => 'booking',
        'require_ktp_sim_verification' => 'booking',
        'free_cancel_hours_before_pickup' => 'cancellation',
        'late_cancel_fee_percent' => 'cancellation',
        'no_show_fee_percent' => 'cancellation',
        'default_deposit_percent' => 'deposit',
        'min_deposit_amount' => 'deposit',
        'deposit_refund_sla_days' => 'deposit',
        'late_return_grace_minutes' => 'penalty',
        'late_return_hourly_fee' => 'penalty',
        'late_return_full_day_threshold_hours' => 'penalty',
        'bank_name' => 'payment',
        'bank_account_number' => 'payment',
        'bank_account_holder' => 'payment',
        'ewallet_enabled' => 'payment',
        'manual_transfer_enabled' => 'payment',
        'payment_verification_sla_hours' => 'payment',
    ];

    public function index(): View
    {
        $settings = SystemSetting::allWithDefaults();

        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request): RedirectResponse
    {
        $booleanKeys = [
            'auto_approve_verified_customer',
            'require_ktp_sim_verification',
            'ewallet_enabled',
            'manual_transfer_enabled',
        ];

        $validated = $request->validate([
            'company_name' => ['required', 'string', 'max:150'],
            'company_tagline' => ['nullable', 'string', 'max:200'],
            'company_email' => ['required', 'email', 'max:150'],
            'company_phone' => ['nullable', 'string', 'max:40'],
            'company_address' => ['nullable', 'string', 'max:300'],
            'operating_hours' => ['nullable', 'string', 'max:120'],
            'min_rental_days' => ['required', 'integer', 'min:1', 'max:30'],
            'max_rental_days' => ['required', 'integer', 'min:1', 'max:365'],
            'booking_hold_hours' => ['required', 'integer', 'min:1', 'max:72'],
            'free_cancel_hours_before_pickup' => ['required', 'integer', 'min:0', 'max:168'],
            'late_cancel_fee_percent' => ['required', 'numeric', 'min:0', 'max:100'],
            'no_show_fee_percent' => ['required', 'numeric', 'min:0', 'max:100'],
            'default_deposit_percent' => ['required', 'numeric', 'min:0', 'max:100'],
            'min_deposit_amount' => ['required', 'numeric', 'min:0'],
            'deposit_refund_sla_days' => ['required', 'integer', 'min:1', 'max:30'],
            'late_return_grace_minutes' => ['required', 'integer', 'min:0', 'max:360'],
            'late_return_hourly_fee' => ['required', 'numeric', 'min:0'],
            'late_return_full_day_threshold_hours' => ['required', 'integer', 'min:1', 'max:24'],
            'bank_name' => ['required', 'string', 'max:120'],
            'bank_account_number' => ['required', 'string', 'max:80'],
            'bank_account_holder' => ['required', 'string', 'max:150'],
            'payment_verification_sla_hours' => ['required', 'integer', 'min:1', 'max:48'],
        ]);

        foreach (self::KEY_GROUPS as $key => $group) {
            $value = in_array($key, $booleanKeys, true)
                ? ($request->boolean($key) ? '1' : '0')
                : (string) ($validated[$key] ?? '');

            SystemSetting::updateOrCreate(
                ['key' => $key],
                [
                    'group' => $group,
                    'value' => $value,
                    'updated_by' => $request->user()->id,
                ]
            );
        }

        AdminActivityLog::record(
            $request->user(),
            'Perbarui Pengaturan Sistem',
            'Pengaturan Sistem',
            'Memperbarui konfigurasi rental, kebijakan booking, deposit, denda, dan pembayaran.'
        );

        return back()->with('success', 'Pengaturan sistem berhasil disimpan.');
    }
}
