@extends('layouts.admin')

@section('title', 'Dashboard Operasional — TripMate Executive Mobility')
@section('page_title', 'Ringkasan Operasional')
@section('page_subtitle', 'Pantauan statistik armada, antrean pembayaran, dan jadwal rental aktif')

@push('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>
<style>
    .leaflet-container {
        z-index: 10 !important;
        font-family: inherit;
    }
    .kpi-card {
        background: var(--surface-container-lowest);
        border: 1px solid var(--adm-border);
        border-radius: 14px;
        padding: 1.35rem;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.04);
        transition: box-shadow 0.2s ease, transform 0.2s ease;
        height: 100%;
    }
    .kpi-card:hover {
        box-shadow: 0 6px 18px rgba(23, 25, 28, 0.06);
        transform: translateY(-1px);
    }
    .kpi-icon-circle {
        width: 44px;
        height: 44px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
</style>
@endpush

@section('content')
@php
    $dashUser = auth()->user();
    $canSeePayments = $dashUser->hasPermission('manage_payments');
    $canSeeBookings = $dashUser->hasPermission('manage_bookings');
@endphp
<!-- 4 KPI Cards (Stitch Executive Grid) -->
<div class="row g-4 mb-4">
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="kpi-card d-flex flex-column justify-content-between">
            <div class="d-flex align-items-center justify-content-between gap-2">
                <span class="text-uppercase fw-bold" style="font-size: 11px; letter-spacing: 0.06em; color: var(--text-muted);">Total Armada Mobil</span>
                <div class="kpi-icon-circle" style="background: #e8f5f1; color: var(--primary-container);">
                    <span class="material-symbols-outlined" style="font-size: 21px;">directions_car</span>
                </div>
            </div>
            <div class="mt-3">
                <div class="fw-extrabold" style="font-family: var(--font-heading); font-size: 30px; font-weight: 800; color: var(--on-surface); line-height: 1.15;">
                    {{ $stats['total_vehicles'] }}
                </div>
                <div class="mt-2 d-inline-flex align-items-center gap-1 px-2 py-1 rounded-pill fw-semibold" style="background: #dcfce7; color: #166534; font-size: 11.5px;">
                    <span class="material-symbols-outlined" style="font-size: 14px;">check_circle</span>
                    <span>{{ $stats['active_vehicles'] }} Unit Aktif Disewakan</span>
                </div>
            </div>
        </div>
    </div>

    @if($dashUser->hasPermission('manage_bookings') || $dashUser->hasPermission('manage_payments'))
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="kpi-card d-flex flex-column justify-content-between">
            <div class="d-flex align-items-center justify-content-between gap-2">
                <span class="text-uppercase fw-bold" style="font-size: 11px; letter-spacing: 0.06em; color: var(--text-muted);">Menunggu Pembayaran</span>
                <div class="kpi-icon-circle" style="background: #fef3c7; color: #d97706;">
                    <span class="material-symbols-outlined" style="font-size: 21px;">pending_actions</span>
                </div>
            </div>
            <div class="mt-3">
                <div class="fw-extrabold" style="font-family: var(--font-heading); font-size: 30px; font-weight: 800; color: var(--on-surface); line-height: 1.15;">
                    {{ $stats['pending_bookings'] }}
                </div>
                <div class="mt-2 d-inline-flex align-items-center gap-1 px-2 py-1 rounded-pill fw-semibold" style="background: #fef3c7; color: #92400e; font-size: 11.5px;">
                    <span class="material-symbols-outlined" style="font-size: 14px;">schedule</span>
                    <span>Hold maksimal 24 jam</span>
                </div>
            </div>
        </div>
    </div>
    @endif

    @if($dashUser->hasPermission('manage_payments'))
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="kpi-card d-flex flex-column justify-content-between">
            <div class="d-flex align-items-center justify-content-between gap-2">
                <span class="text-uppercase fw-bold" style="font-size: 11px; letter-spacing: 0.06em; color: var(--text-muted);">Verifikasi Pembayaran</span>
                <div class="kpi-icon-circle" style="background: #e0f2fe; color: #0284c7;">
                    <span class="material-symbols-outlined" style="font-size: 21px;">receipt_long</span>
                </div>
            </div>
            <div class="mt-3">
                <div class="fw-extrabold" style="font-family: var(--font-heading); font-size: 30px; font-weight: 800; color: var(--on-surface); line-height: 1.15;">
                    {{ $stats['pending_payments'] }}
                </div>
                <div class="mt-2 d-inline-flex align-items-center gap-1 px-2 py-1 rounded-pill fw-semibold" style="background: #e0f2fe; color: #0369a1; font-size: 11.5px;">
                    <span class="material-symbols-outlined" style="font-size: 14px;">verified_user</span>
                    <span>Menunggu tinjauan bukti</span>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
        <div class="kpi-card d-flex flex-column justify-content-between">
            <div class="d-flex align-items-center justify-content-between gap-2">
                <span class="text-uppercase fw-bold" style="font-size: 11px; letter-spacing: 0.06em; color: var(--text-muted);">Pendapatan Terverifikasi</span>
                <div class="kpi-icon-circle" style="background: #e8f5f1; color: var(--primary-container);">
                    <span class="material-symbols-outlined" style="font-size: 21px;">account_balance_wallet</span>
                </div>
            </div>
            <div class="mt-3">
                <div class="fw-extrabold text-truncate" style="font-family: var(--font-heading); font-size: 24px; font-weight: 800; color: var(--primary); line-height: 1.2;">
                    Rp {{ number_format($stats['total_revenue'], 0, ',', '.') }}
                </div>
                <div class="mt-2 d-inline-flex align-items-center gap-1 px-2 py-1 rounded-pill fw-semibold" style="background: #dcfce7; color: #166534; font-size: 11px;">
                    <span class="material-symbols-outlined" style="font-size: 14px;">trending_up</span>
                    <span>Transaksi berstatus Lunas</span>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>

<!-- Analytics Charts Row (Stitch Executive Visuals) -->
<div class="row g-4 mb-4">
    <div class="col-lg-8">
        <div class="adm-card p-4 h-100">
            <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2 mb-3">
                <div class="d-flex align-items-center gap-2">
                    <div class="rounded-2 d-flex align-items-center justify-content-center" style="width: 36px; height: 36px; background: var(--primary-soft); color: var(--primary-container);">
                        <span class="material-symbols-outlined" style="font-size: 20px;">monitoring</span>
                    </div>
                    <div>
                        <h6 class="fw-bold mb-0" style="font-family: var(--font-heading); font-size: 16px; color: var(--on-surface);">
                            @if($canSeeBookings && $canSeePayments)
                                Tren Booking &amp; Pendapatan (6 Bulan Terakhir)
                            @elseif($canSeePayments)
                                Tren Pendapatan Terverifikasi (6 Bulan Terakhir)
                            @elseif($canSeeBookings)
                                Tren Jumlah Booking (6 Bulan Terakhir)
                            @else
                                Distribusi Kategori Armada Kendaraan
                            @endif
                        </h6>
                        <p class="mb-0" style="font-size: 12.5px; color: var(--text-muted);">
                            @if($canSeeBookings && $canSeePayments)
                                Perbandingan volume reservasi dan pemasukan lunas bulanan
                            @elseif($canSeePayments)
                                Total pembayaran terverifikasi (Lunas) per bulan
                            @elseif($canSeeBookings)
                                Jumlah pesanan masuk dalam 6 bulan terakhir
                            @else
                                Sebaran jumlah unit kendaraan per kategori armada
                            @endif
                        </p>
                    </div>
                </div>
                <span class="adm-pill" style="background: var(--primary-soft); color: var(--primary); font-size: 11.5px;">
                    @if($canSeeBookings || $canSeePayments)
                        6 Bulan Terakhir
                    @else
                        {{ $stats['total_vehicles'] }} Total Unit
                    @endif
                </span>
            </div>
            <div style="position: relative; height: 270px; width: 100%;">
                <canvas id="dashboardPrimaryChart"></canvas>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="adm-card p-4 h-100 d-flex flex-column justify-content-between">
            <div class="d-flex align-items-center justify-content-between gap-2 mb-3">
                <div class="d-flex align-items-center gap-2">
                    <div class="rounded-2 d-flex align-items-center justify-content-center" style="width: 36px; height: 36px; background: var(--primary-soft); color: var(--primary-container);">
                        <span class="material-symbols-outlined" style="font-size: 20px;">donut_large</span>
                    </div>
                    <div>
                        <h6 class="fw-bold mb-0" style="font-family: var(--font-heading); font-size: 16px; color: var(--on-surface);">
                            {{ $canSeeBookings ? 'Status Booking' : 'Status Armada' }}
                        </h6>
                        <p class="mb-0" style="font-size: 12px; color: var(--text-muted);">
                            {{ $canSeeBookings ? 'Komposisi seluruh transaksi sewa' : 'Ketersediaan seluruh unit mobil' }}
                        </p>
                    </div>
                </div>
            </div>
            <div style="position: relative; height: 220px; width: 100%;">
                <canvas id="dashboardDistributionChart"></canvas>
            </div>
            <div class="mt-3 pt-2 border-top d-flex align-items-center justify-content-between" style="border-color: var(--adm-border) !important; font-size: 12px; color: var(--text-muted);">
                <span>{{ $canSeeBookings ? 'Total Semua Booking' : 'Total Unit Terdaftar' }}</span>
                <strong style="color: var(--on-surface); font-family: var(--font-heading); font-size: 14px;">
                    {{ $canSeeBookings ? array_sum($bookingStatusChart['counts']) : array_sum($vehicleStatusChart['counts']) }}
                </strong>
            </div>
        </div>
    </div>
</div>

<!-- Operational Monitoring Map -->
<div class="adm-card p-4 mb-4">
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2 mb-3">
        <div class="d-flex align-items-center gap-2">
            <div class="rounded-2 d-flex align-items-center justify-content-center" style="width: 36px; height: 36px; background: var(--primary-soft); color: var(--primary-container);">
                <span class="material-symbols-outlined" style="font-size: 20px;">map</span>
            </div>
            <div>
                <h6 class="fw-bold mb-0" style="font-family: var(--font-heading); font-size: 16px; color: var(--on-surface);">Peta Monitoring Titik Serah Terima Booking Aktif</h6>
                <p class="mb-0" style="font-size: 12.5px; color: var(--text-muted);">Pemantauan lokasi penjemputan armada yang sedang pending, confirmed, atau ongoing</p>
            </div>
        </div>
        <div class="d-flex align-items-center gap-3" style="font-size: 12px; color: var(--text-muted); font-weight: 600;">
            <span class="d-inline-flex align-items-center gap-1">
                <span style="width: 9px; height: 9px; border-radius: 50%; background: #f59e0b; display: inline-block;"></span> Pending
            </span>
            <span class="d-inline-flex align-items-center gap-1">
                <span style="width: 9px; height: 9px; border-radius: 50%; background: #0284c7; display: inline-block;"></span> Confirmed
            </span>
            <span class="d-inline-flex align-items-center gap-1">
                <span style="width: 9px; height: 9px; border-radius: 50%; background: var(--primary-container); display: inline-block;"></span> Ongoing
            </span>
        </div>
    </div>
    <div id="admin-monitoring-map" style="height: 320px; width: 100%; border-radius: 12px; border: 1px solid var(--adm-border);"></div>
</div>

<!-- Pending Payments & Recent Bookings -->
@if($dashUser->hasPermission('manage_payments') || $dashUser->hasPermission('manage_bookings'))
<div class="row g-4">
    <!-- Pending Payments Queue -->
    @if($dashUser->hasPermission('manage_payments'))
    <div class="{{ $dashUser->hasPermission('manage_bookings') ? 'col-lg-6' : 'col-12' }}">
        <div class="adm-card h-100 p-4">
            <div class="d-flex align-items-center justify-content-between mb-3 pb-3 border-bottom" style="border-color: var(--adm-border) !important;">
                <div class="d-flex align-items-center gap-2">
                    <span class="material-symbols-outlined" style="color: var(--primary-container); font-size: 20px;">payments</span>
                    <h6 class="fw-bold mb-0" style="font-family: var(--font-heading); font-size: 16px;">Perlu Verifikasi Pembayaran</h6>
                </div>
                <a href="{{ route('admin.payments.index') }}" class="text-decoration-none d-inline-flex align-items-center gap-1 fw-semibold" style="font-size: 12.5px; color: var(--primary-container);">
                    <span>Semua</span>
                    <span class="material-symbols-outlined" style="font-size: 16px;">arrow_forward</span>
                </a>
            </div>

            @forelse($pendingPayments as $p)
                <div class="d-flex align-items-center justify-content-between gap-3 py-3 border-bottom" style="border-color: rgba(226, 229, 232, 0.65) !important; font-size: 13px;">
                    <div class="min-w-0 flex-grow-1">
                        <strong class="d-block font-monospace" style="color: var(--primary); font-size: 13px;">{{ $p->booking->booking_code }}</strong>
                        <span class="d-block text-truncate" style="color: var(--on-surface-variant);">{{ $p->booking->user->name }} &bull; {{ $p->booking->vehicle->brand }} {{ $p->booking->vehicle->model }}</span>
                        <span class="d-block fw-bold mt-1" style="font-family: var(--font-heading); color: var(--on-surface); white-space: nowrap;">
                            Rp {{ number_format((float) $p->amount, 0, ',', '.') }}
                        </span>
                    </div>
                    <div class="d-flex align-items-center gap-2 flex-shrink-0">
                        @if($p->proof_path)
                            <a href="{{ asset('storage/' . $p->proof_path) }}" target="_blank" class="adm-btn-ghost" style="padding: 6px 12px; font-size: 12px;">
                                Bukti
                            </a>
                        @endif
                        <form action="{{ route('admin.payments.verify', $p) }}" method="POST" class="m-0">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="adm-btn-primary" style="padding: 6px 12px; font-size: 12px;">
                                Verifikasi
                            </button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="text-center py-5" style="color: var(--text-muted); font-size: 13px;">
                    <span class="material-symbols-outlined d-block mb-1" style="font-size: 32px; color: var(--outline);">verified</span>
                    Tidak ada pembayaran yang menunggu verifikasi.
                </div>
            @endforelse
        </div>
    </div>
    @endif

    <!-- Recent Bookings -->
    @if($dashUser->hasPermission('manage_bookings'))
    <div class="{{ $dashUser->hasPermission('manage_payments') ? 'col-lg-6' : 'col-12' }}">
        <div class="adm-card h-100 p-4">
            <div class="d-flex align-items-center justify-content-between mb-3 pb-3 border-bottom" style="border-color: var(--adm-border) !important;">
                <div class="d-flex align-items-center gap-2">
                    <span class="material-symbols-outlined" style="color: var(--primary-container); font-size: 20px;">calendar_month</span>
                    <h6 class="fw-bold mb-0" style="font-family: var(--font-heading); font-size: 16px;">Booking Terbaru</h6>
                </div>
                <a href="{{ route('admin.bookings.index') }}" class="text-decoration-none d-inline-flex align-items-center gap-1 fw-semibold" style="font-size: 12.5px; color: var(--primary-container);">
                    <span>Lihat Semua</span>
                    <span class="material-symbols-outlined" style="font-size: 16px;">arrow_forward</span>
                </a>
            </div>

            @forelse($recentBookings as $b)
                <div class="d-flex align-items-center justify-content-between gap-3 py-3 border-bottom" style="border-color: rgba(226, 229, 232, 0.65) !important; font-size: 13px;">
                    <div class="min-w-0 flex-grow-1">
                        <div class="d-flex align-items-center gap-2 mb-1">
                            <strong class="font-monospace" style="color: var(--on-surface);">{{ $b->booking_code }}</strong>
                            @php
                                $badgeStyle = match($b->status->value) {
                                    'confirmed' => 'background: #dcfce7; color: #166534;',
                                    'pending'   => 'background: #fef3c7; color: #92400e;',
                                    'ongoing'   => 'background: #e0f2fe; color: #0369a1;',
                                    'completed' => 'background: #d1fae5; color: #065f46;',
                                    'cancelled' => 'background: #fee2e2; color: #991b1b;',
                                    default     => 'background: #f1f5f9; color: #475569;',
                                };
                            @endphp
                            <span class="adm-pill" style="{{ $badgeStyle }} font-size: 11px;">
                                {{ $b->status->label() }}
                            </span>
                        </div>
                        <span class="d-block text-truncate" style="color: var(--on-surface-variant);">{{ $b->user->name }} &bull; {{ $b->vehicle->brand }} {{ $b->vehicle->model }}</span>
                        <span class="d-block" style="color: var(--text-muted); font-size: 11.5px; white-space: nowrap;">
                            {{ $b->pickup_datetime->format('d M, H:i') }} – {{ $b->return_datetime->format('d M Y, H:i') }}
                        </span>
                    </div>
                    <a href="{{ route('admin.bookings.show', $b) }}" class="adm-btn-ghost flex-shrink-0" style="padding: 6px 12px; font-size: 12px;">
                        Detail
                    </a>
                </div>
            @empty
                <div class="text-center py-5" style="color: var(--text-muted); font-size: 13px;">
                    <span class="material-symbols-outlined d-block mb-1" style="font-size: 32px; color: var(--outline);">event_busy</span>
                    Belum ada transaksi booking.
                </div>
            @endforelse
        </div>
    </div>
    @endif
</div>
@endif
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    // ── Dashboard Analytics Charts ─────────────────────────────
    if (typeof Chart !== 'undefined') {
        Chart.defaults.font.family = "'Inter', system-ui, -apple-system, sans-serif";
        Chart.defaults.color = '#64748b';

        const canSeeBookings = @json($canSeeBookings);
        const canSeePayments = @json($canSeePayments);

        const primaryCtx = document.getElementById('dashboardPrimaryChart');
        if (primaryCtx) {
            const labels = @json($canSeeBookings || $canSeePayments ? $monthlyTrendChart['labels'] : $vehicleCategoryChart['labels']);
            const bookingSeries = @json($canSeeBookings ? $monthlyTrendChart['bookings'] : []);
            const revenueSeries = @json($canSeePayments ? $monthlyTrendChart['revenue'] : []);
            const categorySeries = @json(!($canSeeBookings || $canSeePayments) ? $vehicleCategoryChart['counts'] : []);

            const datasets = [];
            const scales = {
                x: {
                    grid: { display: false },
                    ticks: { font: { size: 12, weight: '500' } }
                }
            };

            if (canSeeBookings && canSeePayments) {
                datasets.push({
                    type: 'line',
                    label: 'Jumlah Booking',
                    data: bookingSeries,
                    borderColor: '#187a5b',
                    backgroundColor: 'rgba(24, 122, 91, 0.12)',
                    borderWidth: 2.5,
                    tension: 0.35,
                    fill: true,
                    pointBackgroundColor: '#006045',
                    pointRadius: 4,
                    yAxisID: 'yBookings'
                });
                datasets.push({
                    type: 'line',
                    label: 'Pendapatan Lunas (Rp)',
                    data: revenueSeries,
                    borderColor: '#f59e0b',
                    backgroundColor: 'rgba(245, 158, 11, 0.12)',
                    borderWidth: 2.5,
                    tension: 0.35,
                    fill: true,
                    pointBackgroundColor: '#f59e0b',
                    pointRadius: 4,
                    yAxisID: 'yRevenue'
                });
                scales.yBookings = {
                    type: 'linear',
                    position: 'left',
                    beginAtZero: true,
                    ticks: { precision: 0 },
                    grid: { color: 'rgba(226, 229, 232, 0.65)' },
                    title: { display: true, text: 'Booking', font: { size: 11 } }
                };
                scales.yRevenue = {
                    type: 'linear',
                    position: 'right',
                    beginAtZero: true,
                    grid: { drawOnChartArea: false },
                    ticks: {
                        callback: function (val) {
                            return 'Rp ' + new Intl.NumberFormat('id-ID').format(val);
                        }
                    }
                };
            } else if (canSeePayments) {
                datasets.push({
                    type: 'line',
                    label: 'Pendapatan Lunas (Rp)',
                    data: revenueSeries,
                    borderColor: '#187a5b',
                    backgroundColor: 'rgba(24, 122, 91, 0.14)',
                    borderWidth: 2.5,
                    tension: 0.35,
                    fill: true,
                    pointBackgroundColor: '#006045',
                    pointRadius: 4
                });
                scales.y = {
                    beginAtZero: true,
                    grid: { color: 'rgba(226, 229, 232, 0.65)' },
                    ticks: {
                        callback: function (val) {
                            return 'Rp ' + new Intl.NumberFormat('id-ID').format(val);
                        }
                    }
                };
            } else if (canSeeBookings) {
                datasets.push({
                    type: 'line',
                    label: 'Jumlah Booking',
                    data: bookingSeries,
                    borderColor: '#187a5b',
                    backgroundColor: 'rgba(24, 122, 91, 0.14)',
                    borderWidth: 2.5,
                    tension: 0.35,
                    fill: true,
                    pointBackgroundColor: '#006045',
                    pointRadius: 4
                });
                scales.y = {
                    beginAtZero: true,
                    ticks: { precision: 0 },
                    grid: { color: 'rgba(226, 229, 232, 0.65)' }
                };
            } else {
                datasets.push({
                    type: 'line',
                    label: 'Jumlah Unit',
                    data: categorySeries,
                    borderColor: '#187a5b',
                    backgroundColor: 'rgba(24, 122, 91, 0.14)',
                    borderWidth: 2.5,
                    tension: 0.35,
                    fill: true,
                    pointBackgroundColor: '#006045',
                    pointRadius: 4
                });
                scales.y = {
                    beginAtZero: true,
                    ticks: { precision: 0 },
                    grid: { color: 'rgba(226, 229, 232, 0.65)' }
                };
            }

            new Chart(primaryCtx, {
                type: 'line',
                data: { labels: labels, datasets: datasets },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    interaction: { mode: 'index', intersect: false },
                    plugins: {
                        legend: {
                            position: 'top',
                            align: 'end',
                            labels: { usePointStyle: true, boxWidth: 8, font: { size: 12, weight: '600' } }
                        },
                        tooltip: {
                            callbacks: {
                                label: function (ctx) {
                                    if (ctx.dataset.label && ctx.dataset.label.includes('Pendapatan')) {
                                        return ctx.dataset.label + ': Rp ' + new Intl.NumberFormat('id-ID').format(ctx.parsed.y);
                                    }
                                    return ctx.dataset.label + ': ' + ctx.parsed.y;
                                }
                            }
                        }
                    },
                    scales: scales
                }
            });
        }

        const distCtx = document.getElementById('dashboardDistributionChart');
        if (distCtx) {
            const distData = @json($canSeeBookings ? $bookingStatusChart : $vehicleStatusChart);
            new Chart(distCtx, {
                type: 'doughnut',
                data: {
                    labels: distData.labels,
                    datasets: [{
                        data: distData.counts,
                        backgroundColor: distData.colors,
                        borderWidth: 2,
                        borderColor: '#ffffff',
                        hoverOffset: 4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '66%',
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: { usePointStyle: true, padding: 12, boxWidth: 8, font: { size: 11.5, weight: '500' } }
                        }
                    }
                }
            });
        }
    }

    // ── Operational Monitoring Map ─────────────────────────────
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
                        <strong style="font-family: monospace; color: #006045;">${b.code}</strong>
                        <div style="font-weight: 700; color: #161c22; margin-top: 2px;">${b.vehicle}</div>
                        <div style="color: #5d5e62; font-size: 11px;">Customer: ${b.customer}</div>
                        <div style="color: #3e4943; font-size: 11px; margin-top: 4px;">📍 ${b.address}</div>
                        <div style="margin-top: 6px;">
                            <a href="${b.url}" style="color: #187a5b; font-weight: 600; text-decoration: underline;">Buka Detail Booking →</a>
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
