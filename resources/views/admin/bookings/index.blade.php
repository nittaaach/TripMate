@extends('layouts.admin')

@section('title', 'Kelola Reservasi Booking — Admin TripMate')
@section('page_title', 'Kelola Reservasi Booking Pelanggan')

@section('content')
<!-- Filter bar -->
<div class="card border-0 mb-4" style="border-radius:12px;box-shadow:0 1px 4px rgba(0,0,0,.06);">
    <div class="card-body p-3">
        <form action="{{ route('admin.bookings.index') }}" method="GET" class="d-flex flex-wrap align-items-center gap-2">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari Kode Booking / Nama Customer..."
                class="form-control form-control-sm" style="max-width:280px;border-radius:8px;">

            <select name="status" class="form-select form-select-sm" style="max-width:160px;border-radius:8px;">
                <option value="">Semua Status</option>
                @foreach(\App\Enums\BookingStatus::cases() as $st)
                    <option value="{{ $st->value }}" {{ request('status') === $st->value ? 'selected' : '' }}>{{ $st->label() }}</option>
                @endforeach
            </select>

            <button type="submit" class="btn btn-sm text-white" style="background:var(--primary);border-radius:8px;">
                Filter
            </button>
        </form>
    </div>
</div>

<!-- Bookings Table -->
<div class="card border-0" style="border-radius:12px;box-shadow:0 1px 4px rgba(0,0,0,.06);">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover table-sm mb-0" style="font-size:.75rem;min-width:700px;">
                <thead style="background:#f8fafc;">
                    <tr style="color:#64748b;font-weight:700;text-transform:uppercase;font-size:.68rem;white-space:nowrap;">
                        <th class="px-4 py-3">Kode & Customer</th>
                        <th class="px-4 py-3">Armada Mobil</th>
                        <th class="px-4 py-3">Rentang Waktu Sewa</th>
                        <th class="px-4 py-3">Total Biaya</th>
                        <th class="px-4 py-3">Status Booking</th>
                        <th class="px-4 py-3 text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($bookings as $b)
                        <tr>
                            <td class="px-4 py-3" style="white-space:nowrap;">
                                <strong class="d-block font-monospace" style="color:#2563eb;">{{ $b->booking_code }}</strong>
                                <span class="fw-semibold" style="color:#0f172a;">{{ $b->user->name }}</span>
                                <span class="d-block" style="color:#94a3b8;font-size:.68rem;">{{ $b->user->phone ?? $b->user->email }}</span>
                            </td>
                            <td class="px-4 py-3" style="white-space:nowrap;">
                                <strong class="d-block" style="color:#0f172a;">{{ $b->vehicle->brand }} {{ $b->vehicle->model }}</strong>
                                <span class="font-monospace" style="color:#94a3b8;font-size:.68rem;">{{ $b->vehicle->vehicle_code }}</span>
                            </td>
                            <td class="px-4 py-3" style="color:#475569;white-space:nowrap;">
                                <div>📅 {{ $b->pickup_datetime->format('d M Y, H:i') }}</div>
                                <div>🏁 {{ $b->return_datetime->format('d M Y, H:i') }}</div>
                                <span style="color:#94a3b8;font-size:.68rem;">Durasi: {{ $b->rental_days }} Hari</span>
                            </td>
                            <td class="px-4 py-3" style="white-space:nowrap;">
                                <strong class="d-block" style="color:#0f172a;">Rp {{ number_format((float) $b->total_amount, 0, ',', '.') }}</strong>
                                <span style="font-size:.68rem;color:#94a3b8;">Termasuk Deposit</span>
                            </td>
                            <td class="px-4 py-3" style="white-space:nowrap;">
                                @php
                                    $badgeBg = match($b->status->value) {
                                        'pending'   => '#fef3c7',
                                        'confirmed' => '#dbeafe',
                                        'ongoing'   => '#f3e8ff',
                                        'completed' => '#dcfce7',
                                        'cancelled' => '#fee2e2',
                                        default     => '#f1f5f9',
                                    };
                                    $badgeColor = match($b->status->value) {
                                        'pending'   => '#92400e',
                                        'confirmed' => '#1d4ed8',
                                        'ongoing'   => '#6b21a8',
                                        'completed' => '#15803d',
                                        'cancelled' => '#b91c1c',
                                        default     => '#475569',
                                    };
                                @endphp
                                <span class="badge rounded-pill" style="background:{{ $badgeBg }};color:{{ $badgeColor }};font-size:.7rem;">
                                    {{ $b->status->label() }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-end" style="white-space:nowrap;">
                                <a href="{{ route('admin.bookings.show', $b) }}" class="btn btn-sm btn-outline-secondary" style="border-radius:8px;font-size:.7rem;">
                                    Rincian & Status →
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-5 text-center" style="color:#94a3b8;">Belum ada data reservasi booking.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-3 border-top">
            {{ $bookings->links() }}
        </div>
    </div>
</div>
@endsection
