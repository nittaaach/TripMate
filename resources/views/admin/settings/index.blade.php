@extends('layouts.admin')

@section('title', 'Pengaturan Sistem — TripMate Automotive Admin')
@section('page_title', 'Pengaturan Sistem')
@section('page_subtitle', 'Konfigurasi informasi rental, kebijakan booking, deposit, denda keterlambatan, dan pembayaran')

@section('content')
<form action="{{ route('admin.settings.update') }}" method="POST" class="grid grid-cols-1 lg:grid-cols-12 gap-4 items-start">
    @csrf
    @method('PUT')

    <!-- Left Section Navigation (3 cols) -->
    <aside class="tm-card p-3 lg:col-span-3 space-y-1 lg:sticky lg:top-24">
        @foreach([
            'sec-general' => ['icon' => 'storefront', 'label' => 'Informasi Rental'],
            'sec-booking' => ['icon' => 'calendar_month', 'label' => 'Kebijakan Booking'],
            'sec-cancel' => ['icon' => 'event_busy', 'label' => 'Kebijakan Pembatalan'],
            'sec-deposit' => ['icon' => 'shield', 'label' => 'Deposit'],
            'sec-penalty' => ['icon' => 'timer_off', 'label' => 'Denda Keterlambatan'],
            'sec-payment' => ['icon' => 'account_balance', 'label' => 'Konfigurasi Pembayaran'],
            'sec-access' => ['icon' => 'admin_panel_settings', 'label' => 'Admin & Akses'],
        ] as $secId => $meta)
            <a href="#{{ $secId }}" class="flex items-center gap-2.5 px-3 py-2.5 rounded-lg text-xs font-semibold text-text-secondary hover:bg-app-bg hover:text-primary transition-colors">
                <span class="material-symbols-outlined text-[18px]">{{ $meta['icon'] }}</span>
                <span>{{ $meta['label'] }}</span>
            </a>
        @endforeach
    </aside>

    <!-- Right Settings Cards (9 cols) -->
    <div class="lg:col-span-9 space-y-4">
        <!-- 1. Informasi Rental -->
        <section id="sec-general" class="tm-card p-6 scroll-mt-24">
            <h2 class="font-headline font-bold text-base text-text-primary pb-3 mb-4 border-b border-card-border">Informasi Rental</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="tm-label">Nama Perusahaan / Brand *</label>
                    <input type="text" name="company_name" value="{{ old('company_name', $settings['company_name']) }}" required class="tm-input">
                </div>
                <div>
                    <label class="tm-label">Tagline</label>
                    <input type="text" name="company_tagline" value="{{ old('company_tagline', $settings['company_tagline']) }}" class="tm-input">
                </div>
                <div>
                    <label class="tm-label">Email Operasional *</label>
                    <input type="email" name="company_email" value="{{ old('company_email', $settings['company_email']) }}" required class="tm-input">
                </div>
                <div>
                    <label class="tm-label">Telepon Hotline</label>
                    <input type="text" name="company_phone" value="{{ old('company_phone', $settings['company_phone']) }}" class="tm-input">
                </div>
                <div class="sm:col-span-2">
                    <label class="tm-label">Alamat Kantor / Hub Utama</label>
                    <input type="text" name="company_address" value="{{ old('company_address', $settings['company_address']) }}" class="tm-input">
                </div>
                <div class="sm:col-span-2">
                    <label class="tm-label">Jam Operasional</label>
                    <input type="text" name="operating_hours" value="{{ old('operating_hours', $settings['operating_hours']) }}" class="tm-input">
                </div>
            </div>
        </section>

        <!-- 2. Kebijakan Booking -->
        <section id="sec-booking" class="tm-card p-6 scroll-mt-24">
            <h2 class="font-headline font-bold text-base text-text-primary pb-3 mb-4 border-b border-card-border">Kebijakan Booking</h2>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-4">
                <div>
                    <label class="tm-label">Minimal Durasi (Hari)</label>
                    <input type="number" name="min_rental_days" value="{{ old('min_rental_days', $settings['min_rental_days']) }}" min="1" class="tm-input">
                </div>
                <div>
                    <label class="tm-label">Maksimal Durasi (Hari)</label>
                    <input type="number" name="max_rental_days" value="{{ old('max_rental_days', $settings['max_rental_days']) }}" min="1" class="tm-input">
                </div>
                <div>
                    <label class="tm-label">Batas Hold Pembayaran (Jam)</label>
                    <input type="number" name="booking_hold_hours" value="{{ old('booking_hold_hours', $settings['booking_hold_hours']) }}" min="1" class="tm-input">
                </div>
            </div>
            <div class="space-y-2.5">
                <label class="flex items-center gap-2.5 text-xs font-semibold text-text-primary cursor-pointer">
                    <input type="checkbox" name="require_ktp_sim_verification" value="1" @checked(old('require_ktp_sim_verification', $settings['require_ktp_sim_verification']) == '1') class="rounded border-card-border text-primary">
                    Wajibkan verifikasi e-KTP &amp; SIM A sebelum serah terima unit
                </label>
                <label class="flex items-center gap-2.5 text-xs font-semibold text-text-primary cursor-pointer">
                    <input type="checkbox" name="auto_approve_verified_customer" value="1" @checked(old('auto_approve_verified_customer', $settings['auto_approve_verified_customer']) == '1') class="rounded border-card-border text-primary">
                    Setujui otomatis booking pelanggan yang sudah terverifikasi penuh
                </label>
            </div>
        </section>

        <!-- 3. Kebijakan Pembatalan -->
        <section id="sec-cancel" class="tm-card p-6 scroll-mt-24">
            <h2 class="font-headline font-bold text-base text-text-primary pb-3 mb-4 border-b border-card-border">Kebijakan Pembatalan</h2>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="tm-label">Batas Batal Gratis (Jam Sebelum Ambil)</label>
                    <input type="number" name="free_cancel_hours_before_pickup" value="{{ old('free_cancel_hours_before_pickup', $settings['free_cancel_hours_before_pickup']) }}" min="0" class="tm-input">
                </div>
                <div>
                    <label class="tm-label">Potongan Batal Mendadak (%)</label>
                    <input type="number" name="late_cancel_fee_percent" value="{{ old('late_cancel_fee_percent', $settings['late_cancel_fee_percent']) }}" min="0" max="100" class="tm-input">
                </div>
                <div>
                    <label class="tm-label">Potongan No-Show (%)</label>
                    <input type="number" name="no_show_fee_percent" value="{{ old('no_show_fee_percent', $settings['no_show_fee_percent']) }}" min="0" max="100" class="tm-input">
                </div>
            </div>
        </section>

        <!-- 4. Deposit -->
        <section id="sec-deposit" class="tm-card p-6 scroll-mt-24">
            <h2 class="font-headline font-bold text-base text-text-primary pb-3 mb-4 border-b border-card-border">Deposit Jaminan</h2>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="tm-label">Persentase Deposit Default (%)</label>
                    <input type="number" name="default_deposit_percent" value="{{ old('default_deposit_percent', $settings['default_deposit_percent']) }}" min="0" max="100" class="tm-input">
                </div>
                <div>
                    <label class="tm-label">Minimal Deposit (Rp)</label>
                    <input type="number" name="min_deposit_amount" value="{{ old('min_deposit_amount', $settings['min_deposit_amount']) }}" min="0" class="tm-input">
                </div>
                <div>
                    <label class="tm-label">SLA Refund Deposit (Hari Kerja)</label>
                    <input type="number" name="deposit_refund_sla_days" value="{{ old('deposit_refund_sla_days', $settings['deposit_refund_sla_days']) }}" min="1" class="tm-input">
                </div>
            </div>
        </section>

        <!-- 5. Denda Keterlambatan -->
        <section id="sec-penalty" class="tm-card p-6 scroll-mt-24">
            <h2 class="font-headline font-bold text-base text-text-primary pb-3 mb-4 border-b border-card-border">Denda Keterlambatan</h2>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="tm-label">Toleransi Keterlambatan (Menit)</label>
                    <input type="number" name="late_return_grace_minutes" value="{{ old('late_return_grace_minutes', $settings['late_return_grace_minutes']) }}" min="0" class="tm-input">
                </div>
                <div>
                    <label class="tm-label">Denda per Jam (Rp)</label>
                    <input type="number" name="late_return_hourly_fee" value="{{ old('late_return_hourly_fee', $settings['late_return_hourly_fee']) }}" min="0" class="tm-input">
                </div>
                <div>
                    <label class="tm-label">Batas Hitung 1 Hari Penuh (Jam)</label>
                    <input type="number" name="late_return_full_day_threshold_hours" value="{{ old('late_return_full_day_threshold_hours', $settings['late_return_full_day_threshold_hours']) }}" min="1" class="tm-input">
                </div>
            </div>
        </section>

        <!-- 6. Konfigurasi Pembayaran -->
        <section id="sec-payment" class="tm-card p-6 scroll-mt-24">
            <h2 class="font-headline font-bold text-base text-text-primary pb-3 mb-4 border-b border-card-border">Konfigurasi Pembayaran</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="tm-label">Nama Bank Utama *</label>
                    <input type="text" name="bank_name" value="{{ old('bank_name', $settings['bank_name']) }}" required class="tm-input">
                </div>
                <div>
                    <label class="tm-label">Nomor Rekening *</label>
                    <input type="text" name="bank_account_number" value="{{ old('bank_account_number', $settings['bank_account_number']) }}" required class="tm-input">
                </div>
                <div>
                    <label class="tm-label">Atas Nama Rekening *</label>
                    <input type="text" name="bank_account_holder" value="{{ old('bank_account_holder', $settings['bank_account_holder']) }}" required class="tm-input">
                </div>
                <div>
                    <label class="tm-label">SLA Verifikasi Pembayaran (Jam)</label>
                    <input type="number" name="payment_verification_sla_hours" value="{{ old('payment_verification_sla_hours', $settings['payment_verification_sla_hours']) }}" min="1" class="tm-input">
                </div>
            </div>
            <div class="flex flex-wrap gap-6">
                <label class="flex items-center gap-2 text-xs font-semibold cursor-pointer">
                    <input type="checkbox" name="manual_transfer_enabled" value="1" @checked(old('manual_transfer_enabled', $settings['manual_transfer_enabled']) == '1') class="rounded border-card-border text-primary">
                    Aktifkan Transfer Bank Manual
                </label>
                <label class="flex items-center gap-2 text-xs font-semibold cursor-pointer">
                    <input type="checkbox" name="ewallet_enabled" value="1" @checked(old('ewallet_enabled', $settings['ewallet_enabled']) == '1') class="rounded border-card-border text-primary">
                    Aktifkan E-Wallet / QRIS
                </label>
            </div>
        </section>

        <!-- 7. Admin & Akses -->
        <section id="sec-access" class="tm-card p-6 scroll-mt-24">
            <h2 class="font-headline font-bold text-base text-text-primary pb-3 mb-4 border-b border-card-border">Admin &amp; Akses</h2>
            <p class="text-xs text-text-secondary mb-4">Kelola profil administrator, keamanan password, serta akun staff operasional melalui manajemen akses terpusat.</p>
            <div class="flex flex-wrap gap-3">
                <a href="{{ route('admin.profile.index') }}" class="tm-btn-secondary text-xs">
                    <span class="material-symbols-outlined text-[16px]">person</span>
                    Edit Profile &amp; Password
                </a>
                <a href="{{ route('admin.staff.index') }}" class="tm-btn-primary text-xs">
                    <span class="material-symbols-outlined text-[16px]">manage_accounts</span>
                    Manage Staff &amp; Access
                </a>
            </div>
        </section>

        <!-- Sticky Action Footer -->
        <div class="tm-card p-4 flex items-center justify-end gap-3">
            <a href="{{ route('admin.settings.index') }}" class="tm-btn-secondary text-xs">Cancel Changes</a>
            <button type="submit" class="tm-btn-primary text-xs">
                <span class="material-symbols-outlined text-[18px]">save</span>
                Save Changes
            </button>
        </div>
    </div>
</form>
@endsection
