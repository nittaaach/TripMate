@extends('layouts.admin')

@section('title', 'Verifikasi Pembayaran – Admin TripMate')
@section('page_title', 'Verifikasi Pembayaran Manual')

@section('content')
<div class="card border-0" style="border-radius:12px;box-shadow:0 1px 4px rgba(0,0,0,.06);">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover table-sm mb-0" style="font-size:.78rem;min-width:760px;">
                <thead style="background:#f8fafc;">
                    <tr style="color:#64748b;font-weight:700;text-transform:uppercase;font-size:.68rem;white-space:nowrap;">
                        <th class="px-4 py-3">Kode Booking</th>
                        <th class="px-4 py-3">Customer</th>
                        <th class="px-4 py-3">Nominal</th>
                        <th class="px-4 py-3">Metode</th>
                        <th class="px-4 py-3">Waktu Bayar</th>
                        <th class="px-4 py-3">Bukti Transfer</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3 text-end">Aksi Verifikasi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($payments as $p)
                        <tr>
                            <td class="px-4 py-3 font-monospace fw-bold" style="white-space:nowrap;">
                                <a href="{{ route('admin.bookings.show', $p->booking) }}" class="text-decoration-none" style="color:var(--primary);">
                                    {{ $p->booking->booking_code }}
                                </a>
                            </td>
                            <td class="px-4 py-3" style="white-space:nowrap;">
                                <strong class="text-dark d-block">{{ $p->booking->user->name }}</strong>
                                <span class="text-muted" style="font-size:.72rem;">{{ $p->booking->vehicle->brand }} {{ $p->booking->vehicle->model }}</span>
                            </td>
                            <td class="px-4 py-3 fw-bold text-dark text-nowrap" style="font-size:.85rem;">
                                Rp {{ number_format((float) $p->amount, 0, ',', '.') }}
                            </td>
                            <td class="px-4 py-3 text-secondary text-nowrap">{{ $p->payment_method->label() }}</td>
                            <td class="px-4 py-3 text-muted text-nowrap">
                                {{ $p->paid_at ? $p->paid_at->format('d M Y, H:i') : '—' }}
                            </td>
                            <td class="px-4 py-3 text-nowrap">
                                @if($p->proof_path)
                                    <a href="{{ asset('storage/' . $p->proof_path) }}" target="_blank" class="btn btn-sm btn-light border fw-semibold" style="font-size:.72rem;">
                                        <i class="fas fa-image me-1"></i>Lihat Foto
                                    </a>
                                @else
                                    <span class="text-muted fst-italic">Belum diunggah</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-nowrap">
                                @php
                                    $badgeStyle = match($p->status->value) {
                                        'paid' => 'background:#dcfce7;color:#15803d;',
                                        'pending' => 'background:#fef3c7;color:#92400e;',
                                        default => 'background:#fee2e2;color:#991b1b;'
                                    };
                                @endphp
                                <span class="badge rounded-pill" style="{{ $badgeStyle }}font-size:.72rem;font-weight:600;">
                                    {{ $p->status->label() }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-end text-nowrap">
                                @if($p->status->value === 'pending' && $p->proof_path)
                                    <form action="{{ route('admin.payments.verify', $p) }}" method="POST" class="d-inline" onsubmit="return confirm('Verifikasi pembayaran ini sebagai LUNAS?');">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-sm btn-success fw-bold" style="border-radius:6px;font-size:.72rem;">
                                            <i class="fas fa-check me-1"></i>Verifikasi Lunas
                                        </button>
                                    </form>
                                    <form action="{{ route('admin.payments.reject', $p) }}" method="POST" class="d-inline ms-1" onsubmit="return confirm('Tolak bukti pembayaran ini?');">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-sm btn-outline-danger fw-bold" style="border-radius:6px;font-size:.72rem;">
                                            <i class="fas fa-times me-1"></i>Tolak
                                        </button>
                                    </form>
                                @else
                                    <span class="text-muted fst-italic" style="font-size:.75rem;">Selesai</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-4 py-5 text-center text-muted">Tidak ada riwayat pembayaran.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-3 border-top">
            {{ $payments->links() }}
        </div>
    </div>
</div>
@endsection
