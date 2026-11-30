@extends('layouts.admin')

@section('title', 'Dashboard Operasional — TripMate')
@section('page_title', 'Ringkasan Operasional')

@push('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>
<style>
    .leaflet-container {
        z-index: 10 !important;
        font-family: inherit;
    }
</style>
@endpush

@section('content')
<!-- Stats Cards -->
<div class="row g-4 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 h-100" style="border-radius:12px;box-shadow:0 1px 4px rgba(0,0,0,.06);">
            <div class="card-body p-4 d-flex align-items-center gap-3">
                <div style="width:48px;height:48px;border-radius:12px;background:#fff1f2;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                    <i class="fas fa-car" style="color:var(--primary);font-size:1.2rem;"></i>
                </div>
                <div>
                    <div style="font-size:.78rem;color:#64748b;font-weight:600;">Total Armada Mobil</div>
                    <div style="font-size:1.5rem;font-weight:700;color:#0f172a;">{{ $stats['total_vehicles'] }}</div>
                    <div style="font-size:.72rem;color:#16a34a;font-weight:600;">{{ $stats['active_vehicles'] }} Unit Aktif Disewakan</div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 h-100" style="border-radius:12px;box-shadow:0 1px 4px rgba(0,0,0,.06);">
            <div class="card-body p-4 d-flex align-items-center gap-3">
                <div style="width:48px;height:48px;border-radius:12px;background:#fffbeb;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                    <i class="fas fa-clock" style="color:#d97706;font-size:1.2rem;"></i>
                </div>
                <div>
                    <div style="font-size:.78rem;color:#64748b;font-weight:600;">Booking Menunggu Bayar</div>
                    <div style="font-size:1.5rem;font-weight:700;color:#d97706;">{{ $stats['pending_bookings'] }}</div>
                    <div style="font-size:.72rem;color:#94a3b8;">Hold maksimal 24 jam</div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 h-100" style="border-radius:12px;box-shadow:0 1px 4px rgba(0,0,0,.06);">
            <div class="card-body p-4 d-flex align-items-center gap-3">
                <div style="width:48px;height:48px;border-radius:12px;background:#eff6ff;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                    <i class="fas fa-file-invoice-dollar" style="color:#2563eb;font-size:1.2rem;"></i>
                </div>
                <div>
                    <div style="font-size:.78rem;color:#64748b;font-weight:600;">Verifikasi Pembayaran</div>
                    <div style="font-size:1.5rem;font-weight:700;color:#2563eb;">{{ $stats['pending_payments'] }}</div>
                    <div style="font-size:.72rem;color:#94a3b8;">Menunggu verifikasi bukti transfer</div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 h-100" style="border-radius:12px;box-shadow:0 1px 4px rgba(0,0,0,.06);">
            <div class="card-body p-4 d-flex align-items-center gap-3">
                <div style="width:48px;height:48px;border-radius:12px;background:#f0fdf4;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                    <i class="fas fa-wallet" style="color:#16a34a;font-size:1.2rem;"></i>
                </div>
                <div>
                    <div style="font-size:.78rem;color:#64748b;font-weight:600;">Pendapatan Terverifikasi</div>
                    <div style="font-size:1.1rem;font-weight:700;color:#16a34a;white-space:nowrap;">
                        Rp {{ number_format($stats['total_revenue'], 0, ',', '.') }}
                    </div>
                    <div style="font-size:.72rem;color:#94a3b8;">Dari transaksi berstatus Lunas</div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Operational Monitoring Map -->
<div class="card border-0 mb-4" style="border-radius:12px;box-shadow:0 1px 4px rgba(0,0,0,.06);">
    <div class="card-body p-4">
        <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2 mb-3">
            <div>
                <h6 class="fw-bold mb-1" style="color:#0f172a;">🗺️ Peta Monitoring Titik Serah Terima Booking Aktif</h6>
                <p class="mb-0" style="font-size:.75rem;color:#64748b;">Pemantauan lokasi penjemputan armada yang sedang pending, confirmed, atau ongoing</p>
            </div>
            <div class="d-flex align-items-center gap-3" style="font-size:.72rem;color:#64748b;">
                <span class="d-flex align-items-center gap-1">
                    <span style="width:10px;height:10px;border-radius:50%;background:#f59e0b;display:inline-block;"></span> Pending
                </span>
                <span class="d-flex align-items-center gap-1">
                    <span style="width:10px;height:10px;border-radius:50%;background:#3b82f6;display:inline-block;"></span> Confirmed
                </span>
                <span class="d-flex align-items-center gap-1">
                    <span style="width:10px;height:10px;border-radius:50%;background:#a855f7;display:inline-block;"></span> Ongoing
                </span>
            </div>
        </div>
        <div id="admin-monitoring-map" style="height:320px;width:100%;border-radius:10px;border:1px solid #e2e8f0;"></div>
    </div>
</div>

<!-- Pending Payments & Recent Bookings -->
<div class="row g-4">
    <!-- Pending Payments Queue -->
    <div class="col-lg-6">
        <div class="card border-0 h-100" style="border-radius:12px;box-shadow:0 1px 4px rgba(0,0,0,.06);">
            <div class="card-body p-4">
                <div class="d-flex align-items-center justify-content-between mb-3 pb-2 border-bottom">
                    <h6 class="fw-bold mb-0" style="color:#0f172a;">Perlu Verifikasi Pembayaran</h6>
                    <a href="{{ route('admin.payments.index', ['status' => 'pending']) }}" style="font-size:.75rem;font-weight:600;color:#2563eb;">Semua →</a>
                </div>

                @forelse($pendingPayments as $p)
                    <div class="d-flex align-items-center justify-content-between gap-3 py-2 border-bottom" style="font-size:.75rem;">
                        <div class="min-w-0 flex-grow-1">
                            <strong class="d-block font-monospace" style="color:#0f172a;">{{ $p->booking->booking_code }}</strong>
                            <span class="d-block text-truncate" style="color:#475569;">{{ $p->booking->user->name }} • {{ $p->booking->vehicle->brand }} {{ $p->booking->vehicle->model }}</span>
                            <span class="d-block fw-bold mt-1" style="color:#2563eb;white-space:nowrap;">Rp {{ number_format((float) $p->amount, 0, ',', '.') }}</span>
                        </div>
                        <div class="d-flex align-items-center gap-2 flex-shrink-0">
                            @if($p->proof_path)
                                <a href="{{ asset('storage/' . $p->proof_path) }}" target="_blank" class="btn btn-sm btn-outline-secondary" style="border-radius:8px;font-size:.7rem;">
                                    Bukti
                                </a>
                            @endif
                            <form action="{{ route('admin.payments.verify', $p) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn btn-sm text-white" style="background:#16a34a;border-radius:8px;font-size:.7rem;">
                                    Verifikasi
                                </button>
                            </form>
                        </div>
                    </div>
                @empty
                    <p class="text-center py-4 mb-0" style="font-size:.75rem;color:#94a3b8;">Tidak ada pembayaran yang menunggu verifikasi.</p>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Recent Bookings -->
    <div class="col-lg-6">
        <div class="card border-0 h-100" style="border-radius:12px;box-shadow:0 1px 4px rgba(0,0,0,.06);">
            <div class="card-body p-4">
                <div class="d-flex align-items-center justify-content-between mb-3 pb-2 border-bottom">
                    <h6 class="fw-bold mb-0" style="color:#0f172a;">Booking Terbaru</h6>
                    <a href="{{ route('admin.bookings.index') }}" style="font-size:.75rem;font-weight:600;color:#2563eb;">Semua →</a>
                </div>

                @forelse($recentBookings as $b)
                    <div class="d-flex align-items-center justify-content-between gap-3 py-2 border-bottom" style="font-size:.75rem;">
                        <div class="min-w-0 flex-grow-1">
                            <div class="d-flex align-items-center gap-2 mb-1">
                                <strong class="font-monospace" style="color:#0f172a;">{{ $b->booking_code }}</strong>
                                @php
                                    $badgeBg = match($b->status->value) {
                                        'confirmed' => '#dbeafe',
                                        'pending'   => '#fef3c7',
                                        'ongoing'   => '#f3e8ff',
                                        default     => '#f1f5f9',
                                    };
                                    $badgeColor = match($b->status->value) {
                                        'confirmed' => '#1d4ed8',
                                        'pending'   => '#92400e',
                                        'ongoing'   => '#6b21a8',
                                        default     => '#475569',
                                    };
                                @endphp
                                <span class="badge rounded-pill" style="background:{{ $badgeBg }};color:{{ $badgeColor }};font-size:.65rem;">
                                    {{ $b->status->label() }}
                                </span>
                            </div>
                            <span class="d-block text-truncate" style="color:#475569;">{{ $b->user->name }} • {{ $b->vehicle->brand }} {{ $b->vehicle->model }}</span>
                            <span class="d-block" style="color:#94a3b8;font-size:.68rem;white-space:nowrap;">{{ $b->pickup_datetime->format('d M, H:i') }} - {{ $b->return_datetime->format('d M Y, H:i') }}</span>
                        </div>
                        <a href="{{ route('admin.bookings.show', $b) }}" class="btn btn-sm btn-outline-secondary flex-shrink-0" style="border-radius:8px;font-size:.7rem;white-space:nowrap;">
                            Detail
                        </a>
                    </div>
                @empty
                    <p class="text-center py-4 mb-0" style="font-size:.75rem;color:#94a3b8;">Belum ada transaksi booking.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const monitoringMap = L.map('admin-monitoring-map').setView([-7.7956, 110.3695], 9);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '© OpenStreetMap'
    }).addTo(monitoringMap);

    const bounds = [];
    const bookings = @json($activeMapBookings);

    if (bookings && bookings.length > 0) {
        bookings.forEach(function (b) {
            if (b.lat && b.lng) {
                const marker = L.marker([b.lat, b.lng]).addTo(monitoringMap);
                marker.bindPopup(`
                    <div style="font-family: inherit; font-size: 12px; min-width: 180px;">
                        <strong style="font-family: monospace; color: #2563eb;">${b.code}</strong>
                        <div style="font-weight: 700; color: #0f172a; margin-top: 2px;">${b.vehicle}</div>
                        <div style="color: #64748b; font-size: 11px;">Customer: ${b.customer}</div>
                        <div style="color: #475569; font-size: 11px; margin-top: 4px;">📍 ${b.address}</div>
                        <div style="margin-top: 6px;">
                            <a href="${b.url}" style="color: #2563eb; font-weight: 600; text-decoration: underline;">Buka Detail Booking →</a>
                        </div>
                    </div>
                `);
                bounds.push([b.lat, b.lng]);
            }
        });

        if (bounds.length > 0) {
            monitoringMap.fitBounds(bounds, { padding: [40, 40], maxZoom: 14 });
        }
    }
});
</script>
@endpush
