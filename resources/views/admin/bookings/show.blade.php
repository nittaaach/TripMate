@extends('layouts.admin')

@section('title', 'Detail Booking ' . $booking->booking_code . ' — TripMate Admin')
@section('page_title', 'Detail Booking ' . $booking->booking_code)
@section('page_subtitle', 'Rincian reservasi, lokasi penjemputan, pembayaran, dan pembaruan status')

@section('topbar_actions')
    <a href="{{ route('admin.bookings.index') }}" class="tm-btn-secondary text-xs">
        <span class="material-symbols-outlined text-[16px]">arrow_back</span>
        Kembali
    </a>
@endsection

@section('content')
@php
    $bTone = match($booking->status->value) {
        'pending' => 'amber',
        'confirmed' => 'blue',
        'ongoing' => 'emerald',
        'completed' => 'green',
        default => 'red',
    };
@endphp

<div class="grid grid-cols-1 lg:grid-cols-12 gap-4 items-start">
    <!-- Left 8 Cols -->
    <div class="lg:col-span-8 space-y-4">
        <!-- Header Status & Vehicle -->
        <section class="tm-card p-6">
            <div class="flex flex-wrap items-center justify-between gap-3 pb-4 mb-5 border-b border-card-border">
                <div>
                    <div class="text-xs text-text-secondary">Kode Reservasi</div>
                    <div class="font-headline font-extrabold text-xl text-text-primary font-mono">{{ $booking->booking_code }}</div>
                </div>
                <x-admin.status-badge :tone="$bTone" dot>{{ $booking->status->label() }}</x-admin.status-badge>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                <div class="p-4 rounded-xl bg-app-bg border border-card-border">
                    <div class="text-xs font-bold uppercase tracking-wider text-text-secondary mb-2">Armada Kendaraan</div>
                    <div class="font-headline font-bold text-base text-text-primary">{{ $booking->vehicle?->brand }} {{ $booking->vehicle?->model }}</div>
                    <div class="text-xs text-text-secondary mt-1">
                        {{ $booking->vehicle?->license_plate ?: $booking->vehicle?->vehicle_code }} &bull;
                        {{ $booking->vehicle?->category?->label() }} &bull;
                        {{ $booking->vehicle?->transmission?->label() }}
                    </div>
                </div>
                <div class="p-4 rounded-xl bg-app-bg border border-card-border">
                    <div class="text-xs font-bold uppercase tracking-wider text-text-secondary mb-2">Jadwal Penyewaan</div>
                    <div class="text-xs text-text-secondary">Ambil: <span class="font-semibold text-text-primary">{{ $booking->pickup_datetime?->translatedFormat('d M Y, H:i') }} WIB</span></div>
                    <div class="text-xs text-text-secondary mt-1">Kembali: <span class="font-semibold text-text-primary">{{ $booking->return_datetime?->translatedFormat('d M Y, H:i') }} WIB</span></div>
                    <div class="text-xs font-semibold text-primary mt-1.5">Durasi: {{ (int) $booking->rental_days }} Hari</div>
                </div>
            </div>

            <!-- Addresses -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mt-4 text-xs">
                <div class="p-4 rounded-xl border border-card-border">
                    <div class="font-bold text-text-primary mb-1 flex items-center gap-1.5">
                        <span class="material-symbols-outlined text-[16px] text-primary">location_on</span>
                        Lokasi Penjemputan
                    </div>
                    <p class="text-text-secondary leading-relaxed">{{ $booking->formatted_pickup_address }}</p>
                    @if($booking->pickup_maps_url)
                        <a href="{{ $booking->pickup_maps_url }}" target="_blank" class="inline-flex items-center gap-1 text-primary font-semibold hover:underline mt-2">
                            Buka Google Maps <span class="material-symbols-outlined text-[14px]">open_in_new</span>
                        </a>
                    @endif
                </div>
                <div class="p-4 rounded-xl border border-card-border">
                    <div class="font-bold text-text-primary mb-1 flex items-center gap-1.5">
                        <span class="material-symbols-outlined text-[16px] text-primary">flag</span>
                        Lokasi Pengembalian
                    </div>
                    <p class="text-text-secondary leading-relaxed">{{ $booking->formatted_return_address }}</p>
                    @if($booking->return_maps_url)
                        <a href="{{ $booking->return_maps_url }}" target="_blank" class="inline-flex items-center gap-1 text-primary font-semibold hover:underline mt-2">
                            Buka Google Maps <span class="material-symbols-outlined text-[14px]">open_in_new</span>
                        </a>
                    @endif
                </div>
            </div>
        </section>

        <!-- Pricing Breakdown & Payments -->
        <section class="tm-card p-6">
            <h2 class="font-headline font-bold text-base text-text-primary mb-4">Rincian Biaya &amp; Riwayat Pembayaran</h2>
            <div class="space-y-2 text-sm border-b border-card-border pb-4 mb-5">
                <div class="flex justify-between"><span class="text-text-secondary">Tarif Harian ({{ (int) $booking->rental_days }} hari)</span><span class="font-semibold">Rp {{ number_format($booking->subtotal, 0, ',', '.') }}</span></div>
                @if($booking->discount_amount > 0)
                    <div class="flex justify-between"><span class="text-text-secondary">Diskon</span><span class="font-semibold text-primary">- Rp {{ number_format($booking->discount_amount, 0, ',', '.') }}</span></div>
                @endif
                @if($booking->additional_fee > 0)
                    <div class="flex justify-between"><span class="text-text-secondary">Biaya Tambahan</span><span class="font-semibold">Rp {{ number_format($booking->additional_fee, 0, ',', '.') }}</span></div>
                @endif
                <div class="flex justify-between"><span class="text-text-secondary">Deposit Jaminan</span><span class="font-semibold">Rp {{ number_format($booking->deposit_amount, 0, ',', '.') }}</span></div>
                <div class="flex justify-between font-headline font-bold text-base pt-2 border-t border-card-border">
                    <span>Total Pembayaran</span>
                    <span class="text-primary">Rp {{ number_format($booking->total_amount, 0, ',', '.') }}</span>
                </div>
            </div>

            <div class="space-y-3">
                @forelse($booking->payments as $payment)
                    <div class="p-3.5 rounded-xl border border-card-border flex flex-wrap items-center justify-between gap-3">
                        <div>
                            <div class="font-mono font-bold text-xs text-text-primary">{{ $payment->formatted_transaction_code }}</div>
                            <div class="text-xs text-text-secondary">{{ $payment->payment_method?->label() }} &bull; Rp {{ number_format($payment->amount, 0, ',', '.') }}</div>
                        </div>
                        <div class="flex items-center gap-2">
                            <x-admin.status-badge :tone="$payment->status->value === 'paid' ? 'emerald' : ($payment->status->value === 'pending' ? 'amber' : 'red')">
                                {{ $payment->status->label() }}
                            </x-admin.status-badge>
                            @if($payment->proof_url)
                                <a href="{{ $payment->proof_url }}" target="_blank" class="tm-btn-secondary py-1 px-2.5 text-xs">Bukti Bayar</a>
                            @endif
                        </div>
                    </div>
                @empty
                    <p class="text-xs text-text-secondary">Belum ada catatan pembayaran untuk booking ini.</p>
                @endforelse
            </div>
        </section>
    </div>

    <!-- Right 4 Cols: Customer + Update Status -->
    <div class="lg:col-span-4 space-y-4">
        <!-- Customer Info -->
        <section class="tm-card p-5">
            <h2 class="font-headline font-bold text-sm text-text-primary mb-3.5">Informasi Penyewa</h2>
            <div class="flex items-center gap-3 mb-4">
                <div class="w-11 h-11 rounded-full bg-primary-subtle text-primary font-headline font-bold flex items-center justify-center">
                    {{ $booking->user?->initials ?? 'CS' }}
                </div>
                <div class="min-w-0">
                    <div class="font-semibold text-sm text-text-primary truncate">{{ $booking->user?->name ?? '-' }}</div>
                    <div class="text-xs text-text-secondary truncate">{{ $booking->user?->email ?? '-' }}</div>
                </div>
            </div>
            <div class="space-y-2 text-xs border-t border-card-border pt-3">
                <div class="flex justify-between"><span class="text-text-secondary">Telepon</span><span class="font-semibold">{{ $booking->user?->phone ?? '-' }}</span></div>
                <div class="flex justify-between"><span class="text-text-secondary">Status KTP</span>
                    <x-admin.status-badge :tone="$booking->user?->ktp_status === 'verified' ? 'emerald' : 'amber'">{{ ucfirst($booking->user?->ktp_status ?? 'unverified') }}</x-admin.status-badge>
                </div>
                <div class="flex justify-between"><span class="text-text-secondary">Status SIM A</span>
                    <x-admin.status-badge :tone="$booking->user?->sim_status === 'verified' ? 'emerald' : 'amber'">{{ ucfirst($booking->user?->sim_status ?? 'unverified') }}</x-admin.status-badge>
                </div>
            </div>
        </section>

        <!-- Status Update Card -->
        <section class="tm-card p-5">
            <h2 class="font-headline font-bold text-sm text-text-primary mb-3.5">Perbarui Status Booking</h2>
            <form action="{{ route('admin.bookings.update-status', $booking) }}" method="POST" class="space-y-3.5">
                @csrf
                @method('PATCH')
                <div>
                    <label for="status" class="tm-label">Status Baru</label>
                    <select name="status" id="status" class="tm-select">
                        @foreach(\App\Enums\BookingStatus::cases() as $st)
                            <option value="{{ $st->value }}" @selected($booking->status === $st)>{{ $st->label() }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="rejection_reason" class="tm-label">Catatan / Alasan (Jika Dibatalkan)</label>
                    <textarea name="rejection_reason" id="rejection_reason" rows="2" class="tm-textarea" placeholder="Opsional...">{{ old('rejection_reason', $booking->rejection_reason) }}</textarea>
                </div>
                <button type="submit" class="tm-btn-primary w-full text-xs">Simpan Status Booking</button>
            </form>
        </section>
    </div>
</div>
@endsection
