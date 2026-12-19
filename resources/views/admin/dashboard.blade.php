@extends('layouts.admin')

@section('title', 'Dashboard — TripMate Automotive Admin')
@section('page_title', 'Dashboard')
@section('page_subtitle', 'Ringkasan operasional rental, performa pendapatan, dan ketersediaan armada')

@push('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin=""/>
<style>
    .leaflet-container { z-index: 10 !important; font-family: inherit; }
</style>
@endpush

@section('content')
@php
    $dashUser = auth()->user();
    $canSeePayments = $dashUser->hasPermission('manage_payments');
    $canSeeBookings = $dashUser->hasPermission('manage_bookings');
    $canSeeDocs = $dashUser->hasPermission('verify_documents');
    $canSeeVehicles = $dashUser->hasPermission('manage_vehicles');

    $totalFleet = max(1, (int) $stats['total_vehicles']);
    $availPct = round(($stats['available_vehicles'] / $totalFleet) * 100);
    $rentedPct = round(($stats['rented_vehicles'] / $totalFleet) * 100);
    $maintPct = max(0, 100 - $availPct - $rentedPct);
@endphp

<!-- 4 KPI Cards (Stitch Executive Grid) -->
<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-3 mb-3">
    @if($canSeeBookings)
        <x-admin.kpi-card
            label="Total Booking"
            :value="number_format($stats['total_bookings'], 0, ',', '.')"
            icon="calendar_month"
            icon-bg="bg-primary-subtle text-primary"
            :badge="$stats['active_bookings'] . ' aktif berjalan'"
            badge-tone="emerald"
            badge-icon="trending_up"
        />
        <x-admin.kpi-card
            label="Menunggu Persetujuan"
            :value="number_format($stats['pending_bookings'], 0, ',', '.')"
            icon="pending_actions"
            icon-bg="bg-badge-amber-bg text-badge-amber-text"
            :badge="$stats['pending_bookings'] > 0 ? 'Butuh review segera' : 'Semua tertangani'"
            badge-tone="amber"
            badge-icon="warning"
        />
        <x-admin.kpi-card
            label="Rental Berlangsung"
            :value="number_format($stats['active_bookings'], 0, ',', '.')"
            icon="vpn_key"
            icon-bg="bg-badge-blue-bg text-badge-blue-text"
            badge="Unit sedang di jalan"
            badge-tone="blue"
            badge-icon="directions_car"
        />
    @else
        <x-admin.kpi-card
            label="Total Armada Mobil"
            :value="number_format($stats['total_vehicles'], 0, ',', '.')"
            icon="directions_car"
            icon-bg="bg-primary-subtle text-primary"
            :badge="$stats['active_vehicles'] . ' Unit Aktif'"
            badge-tone="emerald"
            badge-icon="check_circle"
        />
        <x-admin.kpi-card
            label="Unit Tersedia"
            :value="number_format($stats['available_vehicles'], 0, ',', '.')"
            icon="check_circle"
            icon-bg="bg-badge-green-bg text-badge-green-text"
            badge="Siap digunakan langsung"
            badge-tone="green"
        />
        <x-admin.kpi-card
            label="Dalam Perawatan"
            :value="number_format($stats['maintenance_vehicles'], 0, ',', '.')"
            icon="build"
            icon-bg="bg-badge-amber-bg text-badge-amber-text"
            badge="Servis berkala & QC"
            badge-tone="amber"
        />
    @endif

    @if($canSeePayments)
        <x-admin.kpi-card
            label="Pendapatan Terverifikasi"
            :value="'Rp ' . number_format($stats['total_revenue'], 0, ',', '.')"
            icon="account_balance_wallet"
            icon-bg="bg-primary-subtle text-primary"
            :badge="'Escrow Rp ' . number_format($stats['escrow_deposits'], 0, ',', '.')"
            badge-tone="emerald"
            badge-icon="verified"
        />
    @else
        <x-admin.kpi-card
            label="Destinasi Wisata"
            :value="number_format($stats['total_destinations'], 0, ',', '.')"
            icon="explore"
            icon-bg="bg-badge-blue-bg text-badge-blue-text"
            badge="Katalog aktif TripMate"
            badge-tone="blue"
            badge-icon="map"
        />
    @endif
</div>

<!-- Main Asymmetric Content Grid (8 / 4 Columns) -->
<div class="grid grid-cols-1 lg:grid-cols-12 gap-3 items-start">
    <!-- Left Column (8 Cols): Revenue/Fleet Chart + Booking Terbaru -->
    <div class="lg:col-span-8 space-y-3">
        <!-- Chart Card -->
        <section class="tm-card p-6">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-5">
                <div>
                    <h2 class="font-headline font-bold text-lg text-text-primary">
                        {{ $canSeePayments ? 'Tren Pendapatan Rental' : 'Distribusi Kategori Armada Kendaraan' }}
                    </h2>
                    <p class="text-xs text-text-secondary mt-0.5">
                        {{ $canSeePayments ? 'Performa finansial bersih operasional sewa & perbandingan deposit escrow' : 'Jumlah unit aktif berdasarkan kategori kendaraan TripMate' }}
                    </p>
                </div>

                @if($canSeePayments)
                    <div class="inline-flex items-center p-1 rounded-lg bg-app-bg border border-card-border self-start sm:self-auto">
                        <button type="button" id="btnTrendWeekly" onclick="switchRevenuePeriod('weekly')"
                                class="px-3 py-1.5 rounded-md text-xs font-semibold text-text-secondary hover:text-text-primary transition-colors">
                            Mingguan
                        </button>
                        <button type="button" id="btnTrendMonthly" onclick="switchRevenuePeriod('monthly')"
                                class="px-3 py-1.5 rounded-md text-xs font-semibold bg-white text-primary shadow-xs border border-card-border transition-colors">
                            Bulanan
                        </button>
                    </div>
                @endif
            </div>

            @if($canSeePayments)
                <div class="flex flex-wrap items-baseline gap-3 mb-4">
                    <span class="font-headline font-extrabold text-2xl text-text-primary">
                        Rp {{ number_format($stats['total_revenue'], 0, ',', '.') }}
                    </span>
                    <span class="text-xs text-text-secondary">Akumulasi Terverifikasi</span>
                    <x-admin.status-badge tone="emerald" icon="trending_up">6 Periode Terakhir</x-admin.status-badge>
                </div>
            @endif

            <div class="h-[270px] w-full">
                <canvas id="dashboardPrimaryChart"></canvas>
            </div>

            <div class="mt-4 pt-3.5 border-t border-card-border flex flex-wrap items-center justify-between gap-2 text-[11.5px] text-text-secondary">
                <span>*Data diperbarui secara otomatis dari transaksi sistem operasional TripMate.</span>
                @if($canSeePayments && Route::has('admin.reports.index'))
                    <a href="{{ route('admin.reports.index') }}" class="font-semibold text-primary hover:underline inline-flex items-center gap-1">
                        Lihat Laporan Lengkap
                        <span class="material-symbols-outlined text-[15px]">arrow_forward</span>
                    </a>
                @endif
            </div>
        </section>

        <!-- Booking Terbaru Table -->
        @if($canSeeBookings)
            <section class="tm-card overflow-hidden">
                <div class="px-6 py-4 border-b border-card-border flex items-center justify-between gap-3">
                    <div class="flex items-center gap-2.5">
                        <h2 class="font-headline font-bold text-base text-text-primary">Booking Terbaru</h2>
                        <span class="px-2.5 py-0.5 rounded-full bg-app-bg border border-card-border text-[11px] font-semibold text-text-secondary">
                            Total {{ $recentBookings->total() }} Transaksi
                        </span>
                    </div>
                    <a href="{{ route('admin.bookings.index') }}" class="text-xs font-semibold text-primary hover:underline inline-flex items-center gap-1">
                        Lihat Semua
                        <span class="material-symbols-outlined text-[15px]">arrow_forward</span>
                    </a>
                </div>

                @if($recentBookings->isEmpty())
                    <x-admin.empty-state icon="calendar_month" title="Belum ada booking masuk" description="Reservasi pelanggan terbaru akan tampil di sini secara otomatis." />
                @else
                    <div class="overflow-x-auto overflow-y-auto max-h-[455px]">
                        <table class="tm-table">
                            <thead class="sticky top-0 z-10">
                                <tr>
                                    <th>ID Booking</th>
                                    <th>Customer</th>
                                    <th class="min-w-[175px]">Kendaraan</th>
                                    <th>Tanggal Sewa</th>
                                    <th>Status</th>
                                    <th class="text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recentBookings as $booking)
                                    @php
                                        $tone = match($booking->status->value) {
                                            'pending' => 'amber',
                                            'confirmed' => 'blue',
                                            'ongoing' => 'emerald',
                                            'completed' => 'green',
                                            default => 'red',
                                        };
                                        $actionLabel = match($booking->status->value) {
                                            'pending' => 'Review',
                                            'ongoing' => 'Pantau',
                                            default => 'Detail',
                                        };
                                    @endphp
                                    <tr>
                                        <td class="font-mono font-bold text-xs text-text-primary whitespace-nowrap">
                                            {{ $booking->booking_code }}
                                        </td>
                                        <td>
                                            <div class="font-semibold text-text-primary">{{ $booking->user->name ?? '-' }}</div>
                                            <div class="text-[11px] text-text-secondary">{{ $booking->user->email ?? '' }}</div>
                                        </td>
                                        <td>
                                            <div class="font-medium text-text-primary">{{ $booking->vehicle?->brand }} {{ $booking->vehicle?->model }}</div>
                                            <div class="text-[11px] text-text-secondary">{{ $booking->vehicle?->license_plate ?: $booking->vehicle?->vehicle_code }}</div>
                                        </td>
                                        <td class="text-xs text-text-secondary whitespace-nowrap">
                                            {{ $booking->pickup_datetime?->translatedFormat('d M') }} – {{ $booking->return_datetime?->translatedFormat('d M Y') }}
                                        </td>
                                        <td>
                                            <x-admin.status-badge :tone="$tone">{{ $booking->status->label() }}</x-admin.status-badge>
                                        </td>
                                        <td class="text-right">
                                            @if($actionLabel === 'Detail')
                                                <a href="{{ route('admin.bookings.show', $booking) }}"
                                                   class="tm-action-icon-btn hover:bg-app-bg hover:text-text-primary" title="Lihat Detail">
                                                    <span class="material-symbols-outlined">visibility</span>
                                                </a>
                                            @else
                                                <a href="{{ route('admin.bookings.show', $booking) }}"
                                                   class="{{ $booking->status->value === 'pending' ? 'tm-btn-primary py-1.5 px-3 text-xs' : 'tm-btn-secondary py-1.5 px-3 text-xs' }}">
                                                    {{ $actionLabel }}
                                                </a>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="px-6 py-3 border-t border-card-border bg-[#FAFBFD] flex flex-wrap items-center justify-between gap-3 text-xs text-text-secondary">
                        <span>Menampilkan {{ $recentBookings->firstItem() ?? 0 }}–{{ $recentBookings->lastItem() ?? 0 }} dari {{ $recentBookings->total() }} booking</span>
                        <div>{{ $recentBookings->onEachSide(1)->links() }}</div>
                    </div>
                @endif
            </section>
        @endif
    </div>

    <!-- Right Column (4 Cols): Perlu Tindakan + Ketersediaan Armada + Distribution Chart -->
    <div class="lg:col-span-4 space-y-3">
        <!-- Perlu Tindakan -->
        <section class="tm-card p-5">
            <div class="flex items-center justify-between gap-2 mb-4">
                <div class="flex items-center gap-2">
                    <span class="material-symbols-outlined text-[20px] text-warning">notifications_active</span>
                    <h2 class="font-headline font-bold text-base text-text-primary">Perlu Tindakan</h2>
                </div>
                <x-admin.status-badge tone="amber">{{ $stats['total_action_tasks'] }} Tugas</x-admin.status-badge>
            </div>

            <div class="space-y-3">
                @if($canSeeBookings)
                    <div class="p-3.5 rounded-xl border border-card-border bg-[#FAFBFD] flex items-center justify-between gap-3">
                        <div class="min-w-0">
                            <div class="flex items-center gap-1.5 text-[10.5px] font-bold uppercase tracking-wider text-danger">
                                <span class="w-1.5 h-1.5 rounded-full bg-danger"></span>
                                Urgensi Tinggi
                            </div>
                            <div class="font-semibold text-sm text-text-primary truncate mt-0.5">Booking Menunggu</div>
                            <div class="text-xs text-text-secondary">{{ $stats['pending_bookings'] }} reservasi butuh konfirmasi</div>
                        </div>
                        <a href="{{ route('admin.bookings.index', ['status' => 'pending']) }}"
                           title="Tinjau Booking Menunggu"
                           aria-label="Tinjau Booking Menunggu"
                           class="w-9 h-9 rounded-lg bg-badge-blue-bg text-badge-blue-text border border-[#BAE6FD] hover:bg-[#BAE6FD] inline-flex items-center justify-center shrink-0 transition-colors">
                            <span class="material-symbols-outlined" style="font-size:16px;width:16px;height:16px;line-height:16px;">assignment</span>
                        </a>
                    </div>
                @endif

                @if($canSeeDocs && Route::has('admin.documents.index'))
                    <div class="p-3.5 rounded-xl border border-card-border bg-[#FAFBFD] flex items-center justify-between gap-3">
                        <div class="min-w-0">
                            <div class="flex items-center gap-1.5 text-[10.5px] font-bold uppercase tracking-wider text-warning">
                                <span class="w-1.5 h-1.5 rounded-full bg-warning"></span>
                                Dokumen Tertunda
                            </div>
                            <div class="font-semibold text-sm text-text-primary truncate mt-0.5">Verifikasi KTP / SIM</div>
                            <div class="text-xs text-text-secondary">{{ $stats['pending_documents'] }} berkas pelanggan menunggu</div>
                        </div>
                        <a href="{{ route('admin.documents.index', ['status' => 'pending']) }}"
                           title="Verifikasi KTP / SIM"
                           aria-label="Verifikasi KTP / SIM"
                           class="w-9 h-9 rounded-lg bg-badge-emerald-bg text-badge-emerald-text border border-[#A7F3D0] hover:bg-[#A7F3D0] inline-flex items-center justify-center shrink-0 transition-colors">
                            <span class="material-symbols-outlined" style="font-size:16px;width:16px;height:16px;line-height:16px;">check</span>
                        </a>
                    </div>
                @endif

                @if($canSeePayments)
                    <div class="p-3.5 rounded-xl border border-card-border bg-[#FAFBFD] flex items-center justify-between gap-3">
                        <div class="min-w-0">
                            <div class="flex items-center gap-1.5 text-[10.5px] font-bold uppercase tracking-wider text-badge-blue-text">
                                <span class="w-1.5 h-1.5 rounded-full bg-badge-blue-text"></span>
                                Rekonsiliasi Manual
                            </div>
                            <div class="font-semibold text-sm text-text-primary truncate mt-0.5">Pembayaran Menunggu</div>
                            <div class="text-xs text-text-secondary">{{ $stats['pending_payments'] }} transaksi butuh pencocokan</div>
                        </div>
                        <a href="{{ route('admin.payments.index', ['status' => 'pending']) }}"
                           title="Cek Mutasi Pembayaran"
                           aria-label="Cek Mutasi Pembayaran"
                           class="w-9 h-9 rounded-lg bg-badge-amber-bg text-badge-amber-text border border-[#FDE68A] hover:bg-[#FDE68A] inline-flex items-center justify-center shrink-0 transition-colors">
                            <span class="material-symbols-outlined" style="font-size:16px;width:16px;height:16px;line-height:16px;">payments</span>
                        </a>
                    </div>
                @endif
            </div>
        </section>

        <!-- Ketersediaan Armada -->
        <section class="tm-card p-5">
            <div class="flex items-center justify-between gap-2 mb-4">
                <h2 class="font-headline font-bold text-base text-text-primary">Ketersediaan Armada</h2>
                <span class="px-2.5 py-1 rounded-lg bg-app-bg border border-card-border text-xs font-bold text-text-primary">
                    {{ $stats['total_vehicles'] }} Unit Total
                </span>
            </div>

            <!-- 3-color stacked progress bar -->
            <div class="h-2.5 w-full rounded-full bg-app-bg overflow-hidden flex gap-0.5 mb-4">
                <div class="bg-primary h-full" style="width: {{ $availPct }}%"></div>
                <div class="bg-[#0284C7] h-full" style="width: {{ $rentedPct }}%"></div>
                <div class="bg-[#F59E0B] h-full" style="width: {{ $maintPct }}%"></div>
            </div>

            <div class="space-y-2.5">
                <div class="p-3 rounded-xl bg-app-bg/60 border border-card-border/70 flex items-center justify-between">
                    <div class="flex items-center gap-2.5">
                        <span class="w-2.5 h-2.5 rounded-full bg-primary"></span>
                        <div>
                            <div class="text-xs font-bold text-text-primary">Tersedia</div>
                            <div class="text-[11px] text-text-secondary">Siap digunakan langsung</div>
                        </div>
                    </div>
                    <div class="text-right">
                        <div class="text-xs font-bold text-text-primary">{{ $stats['available_vehicles'] }} Unit</div>
                        <div class="text-[11px] text-text-secondary">{{ $availPct }}%</div>
                    </div>
                </div>

                <div class="p-3 rounded-xl bg-app-bg/60 border border-card-border/70 flex items-center justify-between">
                    <div class="flex items-center gap-2.5">
                        <span class="w-2.5 h-2.5 rounded-full bg-[#0284C7]"></span>
                        <div>
                            <div class="text-xs font-bold text-text-primary">Sedang Disewa</div>
                            <div class="text-[11px] text-text-secondary">Unit aktif di jalan</div>
                        </div>
                    </div>
                    <div class="text-right">
                        <div class="text-xs font-bold text-text-primary">{{ $stats['rented_vehicles'] }} Unit</div>
                        <div class="text-[11px] text-text-secondary">{{ $rentedPct }}%</div>
                    </div>
                </div>

                <div class="p-3 rounded-xl bg-app-bg/60 border border-card-border/70 flex items-center justify-between">
                    <div class="flex items-center gap-2.5">
                        <span class="w-2.5 h-2.5 rounded-full bg-[#F59E0B]"></span>
                        <div>
                            <div class="text-xs font-bold text-text-primary">Dalam Perawatan / Inspeksi</div>
                            <div class="text-[11px] text-text-secondary">Servis berkala &amp; QC</div>
                        </div>
                    </div>
                    <div class="text-right">
                        <div class="text-xs font-bold text-text-primary">{{ $stats['maintenance_vehicles'] }} Unit</div>
                        <div class="text-[11px] text-text-secondary">{{ $maintPct }}%</div>
                    </div>
                </div>
            </div>

            @if($canSeeVehicles)
                <a href="{{ route('admin.vehicles.index') }}" class="tm-btn-secondary w-full mt-4 text-xs">
                    Kelola Armada
                    <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
                </a>
            @endif
        </section>

        <!-- Distribution Doughnut Card (Status Booking / Status Armada) -->
        <section class="tm-card p-5">
            <h2 class="font-headline font-bold text-base text-text-primary mb-1">
                {{ $canSeeBookings ? 'Status Booking' : 'Status Armada' }}
            </h2>
            <p class="text-xs text-text-secondary mb-4">Distribusi status operasional saat ini</p>
            <div class="h-[200px] w-full flex items-center justify-center">
                <canvas id="dashboardDistributionChart"></canvas>
            </div>
        </section>
    </div>
</div>

<!-- Operational Monitoring Map (Leaflet) -->
@if($canSeeBookings)
<section class="tm-card p-5 mt-3">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-4">
        <div>
            <h2 class="font-headline font-bold text-base text-text-primary">Peta Monitoring Titik Serah Terima Booking Aktif</h2>
            <p class="text-xs text-text-secondary">Lokasi penjemputan booking berstatus menunggu, terkonfirmasi, dan sedang berlangsung</p>
        </div>
        <x-admin.status-badge tone="emerald" icon="pin_drop">{{ count($activeMapBookings) }} Titik Aktif</x-admin.status-badge>
    </div>
    <div id="admin-monitoring-map" class="w-full h-[320px] rounded-xl border border-card-border overflow-hidden"></div>
</section>
@endif
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>
<script>
    const canSeePayments = @json($canSeePayments);
    const canSeeBookings = @json($canSeeBookings);
    const monthlyTrend = @json($monthlyTrendChart);
    const weeklyTrend = @json($weeklyTrendChart);
    const vehicleCategoryChart = @json($vehicleCategoryChart);
    const bookingStatusChart = @json($bookingStatusChart);
    const vehicleStatusChart = @json($vehicleStatusChart);

    let primaryChartInstance = null;

    const primaryCtx = document.getElementById('dashboardPrimaryChart');
    if (primaryCtx) {
        if (canSeePayments) {
            primaryChartInstance = new Chart(primaryCtx, {
                type: 'bar',
                data: {
                    labels: monthlyTrend.labels,
                    datasets: [
                        {
                            label: 'Pendapatan Sewa Unit',
                            data: monthlyTrend.revenue,
                            backgroundColor: '#187A5B',
                            borderRadius: 6,
                            barPercentage: 0.65,
                        },
                        {
                            label: 'Escrow Terproteksi (Deposit)',
                            data: monthlyTrend.escrow,
                            backgroundColor: '#CBD5E1',
                            borderRadius: 6,
                            barPercentage: 0.65,
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { position: 'top', align: 'start', labels: { usePointStyle: true, boxWidth: 8, font: { size: 12 } } }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: { color: '#EEF0F2' },
                            ticks: {
                                callback: (v) => 'Rp ' + (v >= 1000000 ? (v / 1000000).toFixed(1) + 'jt' : v.toLocaleString('id-ID'))
                            }
                        },
                        x: { grid: { display: false } }
                    }
                }
            });
        } else {
            primaryChartInstance = new Chart(primaryCtx, {
                type: 'bar',
                data: {
                    labels: vehicleCategoryChart.labels,
                    datasets: [{
                        label: 'Jumlah Unit',
                        data: vehicleCategoryChart.counts,
                        backgroundColor: '#187A5B',
                        borderRadius: 6,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: { y: { beginAtZero: true, ticks: { stepSize: 1 }, grid: { color: '#EEF0F2' } }, x: { grid: { display: false } } }
                }
            });
        }
    }

    window.switchRevenuePeriod = function (period) {
        if (!primaryChartInstance || !canSeePayments) return;
        const src = period === 'weekly' ? weeklyTrend : monthlyTrend;
        primaryChartInstance.data.labels = src.labels;
        primaryChartInstance.data.datasets[0].data = src.revenue;
        primaryChartInstance.data.datasets[1].data = src.escrow;
        primaryChartInstance.update();

        const btnW = document.getElementById('btnTrendWeekly');
        const btnM = document.getElementById('btnTrendMonthly');
        if (period === 'weekly') {
            btnW.className = 'px-3 py-1.5 rounded-md text-xs font-semibold bg-white text-primary shadow-xs border border-card-border transition-colors';
            btnM.className = 'px-3 py-1.5 rounded-md text-xs font-semibold text-text-secondary hover:text-text-primary transition-colors';
        } else {
            btnM.className = 'px-3 py-1.5 rounded-md text-xs font-semibold bg-white text-primary shadow-xs border border-card-border transition-colors';
            btnW.className = 'px-3 py-1.5 rounded-md text-xs font-semibold text-text-secondary hover:text-text-primary transition-colors';
        }
    };

    const distCtx = document.getElementById('dashboardDistributionChart');
    if (distCtx) {
        const src = canSeeBookings ? bookingStatusChart : vehicleStatusChart;
        new Chart(distCtx, {
            type: 'doughnut',
            data: {
                labels: src.labels,
                datasets: [{
                    data: src.counts,
                    backgroundColor: src.colors,
                    borderWidth: 2,
                    borderColor: '#ffffff',
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '66%',
                plugins: {
                    legend: { position: 'bottom', labels: { usePointStyle: true, boxWidth: 8, font: { size: 11 } } }
                }
            }
        });
    }

    const mapEl = document.getElementById('admin-monitoring-map');
    if (mapEl && typeof L !== 'undefined') {
        const points = @json($activeMapBookings);
        const center = points.length ? [points[0].lat, points[0].lng] : [-6.2088, 106.8456];
        const map = L.map('admin-monitoring-map').setView(center, points.length ? 11 : 10);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap'
        }).addTo(map);
        points.forEach(p => {
            L.marker([p.lat, p.lng]).addTo(map)
                .bindPopup(`<strong>${p.code}</strong><br>${p.customer} — ${p.vehicle}<br><span style="color:#187A5B">${p.status}</span><br><a href="${p.url}">Lihat Detail</a>`);
        });
    }
</script>
@endpush
