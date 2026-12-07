@extends('layouts.admin')

@section('title', 'Kelola Reservasi Booking — Admin TripMate')
@section('page_title', 'Booking Management')
@section('page_subtitle', 'Kelola seluruh pengajuan reservasi, jadwal rental, dan pembaruan status pelanggan')

@section('content')
<!-- Filter Toolbar (Stitch Executive Style) -->
<div class="adm-card p-3 mb-4">
    <form action="{{ route('admin.bookings.index') }}" method="GET" class="d-flex flex-wrap align-items-center justify-content-between gap-3">
        <div class="d-flex flex-wrap align-items-center gap-2 flex-grow-1">
            <div class="position-relative flex-grow-1" style="max-width: 340px; min-width: 220px;">
                <span class="material-symbols-outlined position-absolute top-50 translate-middle-y" style="left: 12px; color: var(--text-muted); font-size: 19px; pointer-events: none;">search</span>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari Kode Booking / Nama Customer..."
                    class="form-control adm-input" style="height: 42px; padding-left: 38px;">
            </div>

            <select name="status" class="form-select adm-select" style="max-width: 190px; height: 42px;">
                <option value="">Semua Status Booking</option>
                @foreach(\App\Enums\BookingStatus::cases() as $st)
                    <option value="{{ $st->value }}" {{ request('status') === $st->value ? 'selected' : '' }}>{{ $st->label() }}</option>
                @endforeach
            </select>

            <button type="submit" class="adm-btn-primary" style="height: 42px;">
                <span class="material-symbols-outlined" style="font-size: 18px;">filter_list</span>
                <span>Filter</span>
            </button>

            @if(request()->filled('search') || request()->filled('status'))
                <a href="{{ route('admin.bookings.index') }}" class="adm-btn-ghost" style="height: 42px;">
                    <span class="material-symbols-outlined" style="font-size: 18px;">replay</span>
                    <span>Reset</span>
                </a>
            @endif
        </div>
    </form>
</div>

<!-- Bookings Table -->
<div class="adm-card overflow-hidden">
    <div class="table-responsive">
        <table class="table adm-table mb-0" style="min-width: 780px;">
            <thead>
                <tr>
                    <th>ID Booking &amp; Customer</th>
                    <th>Armada Mobil</th>
                    <th>Jadwal Sewa</th>
                    <th>Total Biaya</th>
                    <th>Status Booking</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($bookings as $b)
                    <tr>
                        <td style="white-space: nowrap;">
                            <strong class="d-block font-monospace" style="color: var(--primary); font-size: 13px;">{{ $b->booking_code }}</strong>
                            <span class="fw-semibold d-block" style="color: var(--on-surface);">{{ $b->user->name }}</span>
                            <span style="color: var(--text-muted); font-size: 11.5px;">{{ $b->user->phone ?? $b->user->email }}</span>
                        </td>
                        <td style="white-space: nowrap;">
                            <strong class="d-block" style="color: var(--on-surface);">{{ $b->vehicle->brand }} {{ $b->vehicle->model }}</strong>
                            <span class="font-monospace" style="color: var(--text-muted); font-size: 11.5px;">{{ $b->vehicle->vehicle_code }}</span>
                        </td>
                        <td style="color: var(--on-surface-variant); white-space: nowrap; font-size: 12.5px;">
                            <div class="d-flex align-items-center gap-1">
                                <span class="material-symbols-outlined" style="font-size: 15px; color: var(--primary-container);">event</span>
                                <span>{{ $b->pickup_datetime->format('d M Y, H:i') }}</span>
                            </div>
                            <div class="d-flex align-items-center gap-1 mt-0.5">
                                <span class="material-symbols-outlined" style="font-size: 15px; color: var(--outline);">event_available</span>
                                <span>{{ $b->return_datetime->format('d M Y, H:i') }}</span>
                            </div>
                            <span style="color: var(--text-muted); font-size: 11px;">Durasi: {{ $b->rental_days }} Hari</span>
                        </td>
                        <td style="white-space: nowrap;">
                            <strong class="d-block" style="font-family: var(--font-heading); font-size: 14.5px; color: var(--on-surface);">
                                Rp {{ number_format((float) $b->total_amount, 0, ',', '.') }}
                            </strong>
                            <span style="font-size: 11.5px; color: var(--text-muted);">Termasuk Deposit</span>
                        </td>
                        <td style="white-space: nowrap;">
                            @php
                                $badgeStyle = match($b->status->value) {
                                    'pending'   => 'background: #fef3c7; color: #92400e;',
                                    'confirmed' => 'background: #dcfce7; color: #166534;',
                                    'ongoing'   => 'background: #e0f2fe; color: #0369a1;',
                                    'completed' => 'background: #d1fae5; color: #065f46;',
                                    'cancelled' => 'background: #fee2e2; color: #991b1b;',
                                    default     => 'background: #f1f5f9; color: #475569;',
                                };
                            @endphp
                            <span class="adm-pill" style="{{ $badgeStyle }}">
                                {{ $b->status->label() }}
                            </span>
                        </td>
                        <td class="text-end" style="white-space: nowrap;">
                            <a href="{{ route('admin.bookings.show', $b) }}" class="adm-btn-ghost" style="padding: 6px 12px; font-size: 12px;">
                                <span>Rincian &amp; Status</span>
                                <span class="material-symbols-outlined" style="font-size: 15px;">arrow_forward</span>
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="py-5 text-center" style="color: var(--text-muted);">
                            <span class="material-symbols-outlined d-block mb-1" style="font-size: 36px; color: var(--outline);">event_busy</span>
                            Belum ada data reservasi booking.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($bookings->hasPages())
        <div class="p-3 border-top" style="border-color: var(--adm-border) !important;">
            {{ $bookings->links() }}
        </div>
    @endif
</div>
@endsection
