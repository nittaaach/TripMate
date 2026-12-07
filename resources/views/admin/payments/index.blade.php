@extends('layouts.admin')

@section('title', 'Verifikasi Pembayaran — Admin TripMate')
@section('page_title', 'Verifikasi Pembayaran Manual')
@section('page_subtitle', 'Validasi bukti transfer masuk dan kelola status pelunasan reservasi pelanggan')

@section('content')
<div class="adm-card overflow-hidden">
    <div class="table-responsive">
        <table class="table adm-table mb-0" style="min-width: 820px;">
            <thead>
                <tr>
                    <th>Kode Booking</th>
                    <th>Customer &amp; Armada</th>
                    <th>Nominal</th>
                    <th>Metode</th>
                    <th>Waktu Bayar</th>
                    <th>Bukti Transfer</th>
                    <th>Status</th>
                    <th class="text-end">Aksi Verifikasi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($payments as $p)
                    <tr>
                        <td class="font-monospace fw-bold" style="white-space: nowrap;">
                            <a href="{{ route('admin.bookings.show', $p->booking) }}" class="text-decoration-none" style="color: var(--primary);">
                                {{ $p->booking->booking_code }}
                            </a>
                        </td>
                        <td style="white-space: nowrap;">
                            <strong class="d-block" style="color: var(--on-surface);">{{ $p->booking->user->name }}</strong>
                            <span style="font-size: 12px; color: var(--text-muted);">{{ $p->booking->vehicle->brand }} {{ $p->booking->vehicle->model }}</span>
                        </td>
                        <td class="fw-bold text-nowrap" style="font-family: var(--font-heading); font-size: 14px; color: var(--on-surface);">
                            Rp {{ number_format((float) $p->amount, 0, ',', '.') }}
                        </td>
                        <td class="text-nowrap" style="color: var(--on-surface-variant);">{{ $p->payment_method->label() }}</td>
                        <td class="text-nowrap" style="color: var(--text-muted); font-size: 12.5px;">
                            {{ $p->paid_at ? $p->paid_at->format('d M Y, H:i') : '—' }}
                        </td>
                        <td class="text-nowrap">
                            @if($p->proof_path)
                                <a href="{{ asset('storage/' . $p->proof_path) }}" target="_blank" class="adm-btn-ghost" style="padding: 5px 10px; font-size: 12px;">
                                    <span class="material-symbols-outlined" style="font-size: 16px;">image</span>
                                    <span>Lihat Foto</span>
                                </a>
                            @else
                                <span class="fst-italic" style="color: var(--text-muted); font-size: 12px;">Belum diunggah</span>
                            @endif
                        </td>
                        <td class="text-nowrap">
                            @php
                                $badgeStyle = match($p->status->value) {
                                    'paid' => 'background: #dcfce7; color: #166534;',
                                    'pending' => 'background: #fef3c7; color: #92400e;',
                                    default => 'background: #fee2e2; color: #991b1b;'
                                };
                            @endphp
                            <span class="adm-pill" style="{{ $badgeStyle }}">
                                {{ $p->status->label() }}
                            </span>
                        </td>
                        <td class="text-end text-nowrap">
                            @if($p->status->value === 'pending' && $p->proof_path)
                                <form action="{{ route('admin.payments.verify', $p) }}" method="POST" class="d-inline" onsubmit="return confirm('Verifikasi pembayaran ini sebagai LUNAS?');">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="adm-btn-primary" style="padding: 6px 12px; font-size: 12px;">
                                        <span class="material-symbols-outlined" style="font-size: 15px;">check</span>
                                        <span>Verifikasi Lunas</span>
                                    </button>
                                </form>
                                <form action="{{ route('admin.payments.reject', $p) }}" method="POST" class="d-inline ms-1" onsubmit="return confirm('Tolak bukti pembayaran ini?');">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-sm btn-outline-danger fw-semibold" style="border-radius: 8px; font-size: 12px; padding: 5px 10px;">
                                        Tolak
                                    </button>
                                </form>
                            @else
                                <span class="fst-italic" style="font-size: 12px; color: var(--text-muted);">Selesai</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="py-5 text-center" style="color: var(--text-muted);">
                            <span class="material-symbols-outlined d-block mb-1" style="font-size: 36px; color: var(--outline);">payments</span>
                            Tidak ada riwayat pembayaran.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($payments->hasPages())
        <div class="p-3 border-top" style="border-color: var(--adm-border) !important;">
            {{ $payments->links() }}
        </div>
    @endif
</div>
@endsection
