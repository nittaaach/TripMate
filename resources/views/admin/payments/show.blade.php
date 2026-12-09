@extends('layouts.admin')

@section('title', 'Detail Pembayaran ' . $payment->formatted_transaction_code . ' — TripMate Admin')
@section('page_title', 'Detail Transaksi ' . $payment->formatted_transaction_code)
@section('page_subtitle', 'Rincian verifikasi mutasi dan bukti transfer pelanggan')

@section('topbar_actions')
    <a href="{{ route('admin.payments.index') }}" class="tm-btn-secondary text-xs">
        <span class="material-symbols-outlined text-[16px]">arrow_back</span>
        Kembali
    </a>
@endsection

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start max-w-5xl">
    <section class="tm-card p-6 lg:col-span-7 space-y-4">
        <div class="flex items-center justify-between pb-4 border-b border-card-border">
            <div>
                <div class="text-xs text-text-secondary">Kode Transaksi</div>
                <div class="font-mono font-bold text-lg text-text-primary">{{ $payment->formatted_transaction_code }}</div>
            </div>
            <x-admin.status-badge :tone="$payment->status->value === 'paid' ? 'emerald' : ($payment->status->value === 'pending' ? 'amber' : 'red')" dot>
                {{ $payment->status->label() }}
            </x-admin.status-badge>
        </div>

        <div class="grid grid-cols-2 gap-4 text-sm">
            <div><div class="text-xs text-text-secondary">ID Booking</div><div class="font-mono font-bold text-primary">{{ $payment->booking?->booking_code ?? '-' }}</div></div>
            <div><div class="text-xs text-text-secondary">Customer</div><div class="font-semibold">{{ $payment->booking?->user?->name ?? '-' }}</div></div>
            <div><div class="text-xs text-text-secondary">Metode Pembayaran</div><div class="font-semibold">{{ $payment->payment_method?->label() }}</div></div>
            <div><div class="text-xs text-text-secondary">Nominal</div><div class="font-headline font-bold text-primary text-lg">Rp {{ number_format($payment->amount, 0, ',', '.') }}</div></div>
        </div>

        @if($payment->proof_url)
            <div class="pt-3 border-t border-card-border">
                <div class="text-xs font-bold mb-2">Bukti Transfer</div>
                <img src="{{ $payment->proof_url }}" alt="Bukti Transfer" class="w-full max-h-96 object-contain rounded-xl border border-card-border bg-app-bg">
            </div>
        @endif
    </section>

    <section class="tm-card p-6 lg:col-span-5 space-y-4">
        <h2 class="font-headline font-bold text-base text-text-primary">Tindakan Verifikasi</h2>
        @if($payment->status->value === 'pending')
            <form action="{{ route('admin.payments.verify', $payment) }}" method="POST">
                @csrf
                @method('PATCH')
                <button type="submit" class="tm-btn-primary w-full text-xs">Verifikasi Pembayaran</button>
            </form>
            <form action="{{ route('admin.payments.reject', $payment) }}" method="POST" class="space-y-3 pt-3 border-t border-card-border">
                @csrf
                @method('PATCH')
                <label class="tm-label">Alasan Penolakan</label>
                <textarea name="reason" rows="3" class="tm-textarea" placeholder="Tuliskan alasan penolakan..."></textarea>
                <button type="submit" class="tm-btn-danger w-full text-xs">Tolak Pembayaran</button>
            </form>
        @else
            <p class="text-xs text-text-secondary">Transaksi ini sudah diproses dengan status <strong>{{ $payment->status->label() }}</strong>.</p>
            @if($payment->verifier)
                <p class="text-xs text-text-secondary">Diproses oleh: <strong>{{ $payment->verifier->name }}</strong></p>
            @endif
        @endif
    </section>
</div>
@endsection
