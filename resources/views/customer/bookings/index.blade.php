@extends('layouts.customer')

@section('title', 'Riwayat Pesanan Saya – TripMate')

@section('content')
<div class="d-flex flex-column flex-sm-row align-items-start align-items-sm-center justify-content-between gap-3 mb-4">
    <div>
        <h1 class="fw-bold mb-1" style="font-size:1.85rem;">Riwayat Pesanan Saya</h1>
        <p class="text-muted mb-0" style="font-size:.875rem;">Daftar seluruh reservasi kendaraan Anda di TripMate</p>
    </div>
    <a href="{{ route('customer.vehicles.index') }}" class="btn btn-sm fw-bold text-white shadow-sm"
       style="background:var(--primary);border-radius:10px;padding:.5rem 1.25rem;">
        <i class="fas fa-plus me-1"></i>Pesan Mobil Baru
    </a>
</div>

<div class="d-flex flex-column gap-3">
    @forelse($bookings as $b)
        <div class="card border-0 shadow-sm p-4" style="border-radius:16px;">
            <div class="d-flex flex-column flex-md-row align-items-start align-items-md-center justify-content-between gap-3">
                <div>
                    <div class="d-flex align-items-center gap-2 mb-2">
                        <span class="font-monospace fw-bold" style="color:var(--primary);font-size:.9rem;">{{ $b->booking_code }}</span>
                        @php
                            $badgeStyle = match($b->status->value) {
                                'pending' => 'background:#fef3c7;color:#92400e;',
                                'confirmed' => 'background:#dbeafe;color:#1e40af;',
                                'ongoing' => 'background:#f3e8ff;color:#6b21a8;',
                                'completed' => 'background:#dcfce7;color:#15803d;',
                                'cancelled' => 'background:#fee2e2;color:#991b1b;',
                                default => 'background:#f1f5f9;color:#475569;'
                            };
                        @endphp
                        <span class="badge rounded-pill" style="{{ $badgeStyle }}font-size:.72rem;font-weight:600;">
                            {{ $b->status->label() }}
                        </span>
                    </div>

                    <h4 class="fw-bold text-dark mb-2" style="font-size:1.15rem;">
                        {{ $b->vehicle->brand }} {{ $b->vehicle->model }}
                    </h4>

                    <div class="d-flex flex-wrap gap-3 text-secondary" style="font-size:.8rem;">
                        <span><i class="fas fa-calendar-alt me-1 text-primary"></i>{{ $b->pickup_datetime->format('d M Y H:i') }} s/d {{ $b->return_datetime->format('d M Y H:i') }}</span>
                        <span><i class="fas fa-clock me-1 text-primary"></i>{{ $b->rental_days }} Hari</span>
                        <span class="text-nowrap"><i class="fas fa-receipt me-1 text-primary"></i>Total: <strong class="text-dark text-nowrap">Rp {{ number_format((float) $b->total_amount, 0, ',', '.') }}</strong></span>
                    </div>
                </div>

                <div class="d-flex align-items-center gap-2 pt-3 pt-md-0 border-top border-md-0 w-100 w-md-auto justify-content-end">
                    <a href="{{ route('customer.bookings.show', $b) }}" class="btn btn-sm btn-outline-secondary fw-semibold"
                       style="border-radius:8px;font-size:.8rem;">
                        Lihat Rincian
                    </a>

                    @if($b->status->value === 'pending')
                        <a href="{{ route('customer.bookings.payment', $b) }}" class="btn btn-sm fw-bold text-white shadow-sm"
                           style="background:var(--primary);border-radius:8px;font-size:.8rem;">
                            <i class="fas fa-credit-card me-1"></i>Bayar Sekarang
                        </a>
                    @endif
                </div>
            </div>
        </div>
    @empty
        <div class="card border-0 text-center py-5 shadow-sm" style="border-radius:16px;">
            <div class="card-body">
                <i class="fas fa-calendar-times mb-3 text-muted" style="font-size:3rem;"></i>
                <h5 class="fw-bold text-dark mb-1">Belum ada riwayat pesanan.</h5>
                <p class="text-muted mb-4" style="font-size:.85rem;">Pilih kendaraan dari katalog atau gunakan rekomendasi perjalanan cerdas.</p>
                <a href="{{ route('customer.vehicles.index') }}" class="btn btn-sm fw-bold text-white"
                   style="background:var(--primary);border-radius:10px;padding:.5rem 1.25rem;">
                    Jelajahi Mobil Sekarang
                </a>
            </div>
        </div>
    @endforelse
</div>

<div class="mt-4">
    {{ $bookings->links() }}
</div>
@endsection
