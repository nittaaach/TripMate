@extends('layouts.admin')

@section('title', 'Laporan & Analitik — TripMate Automotive Admin')
@section('page_title', 'Laporan & Analitik')
@section('page_subtitle', 'Analisis pendapatan rental, statistik booking, performa armada, dan ringkasan pembayaran')

@section('topbar_actions')
    <div class="flex items-center gap-2">
        <a href="{{ route('admin.reports.export', ['from' => $from->format('Y-m-d'), 'to' => $to->format('Y-m-d')]) }}" class="tm-btn-secondary text-xs">
            <span class="material-symbols-outlined text-[16px]">download</span>
            Export CSV / Excel
        </a>
        <button type="button" onclick="window.print()" class="tm-btn-primary text-xs">
            <span class="material-symbols-outlined text-[16px]">picture_as_pdf</span>
            Cetak / PDF
        </button>
    </div>
@endsection

@section('content')
<!-- Filter Date Range & Period -->
<form method="GET" action="{{ route('admin.reports.index') }}" class="tm-card p-4 mb-3 flex flex-col lg:flex-row items-stretch lg:items-center justify-between gap-3">
    <div class="flex flex-wrap items-center gap-2">
        @foreach(['daily' => 'Harian', 'weekly' => 'Mingguan', 'monthly' => 'Bulanan', 'yearly' => 'Tahunan'] as $pk => $pl)
            <button type="submit" name="period" value="{{ $pk }}"
                    class="px-3.5 py-2 rounded-lg text-xs font-semibold {{ $period === $pk ? 'bg-primary text-white' : 'bg-app-bg text-text-secondary hover:text-text-primary' }}">
                {{ $pl }}
            </button>
        @endforeach
    </div>
    <div class="flex flex-wrap items-center gap-2">
        <input type="date" name="from" value="{{ $from->format('Y-m-d') }}" class="tm-input w-40 h-9 text-xs">
        <span class="text-xs text-text-secondary">s/d</span>
        <input type="date" name="to" value="{{ $to->format('Y-m-d') }}" class="tm-input w-40 h-9 text-xs">
        <button type="submit" class="tm-btn-primary h-9 px-4 text-xs">Terapkan</button>
        <a href="{{ route('admin.reports.index') }}" class="tm-btn-secondary h-9 px-3 text-xs">Reset Filter</a>
    </div>
</form>

<!-- 4 KPI Cards -->
<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-3 mb-3">
    <x-admin.kpi-card label="Pendapatan Rental" :value="'Rp ' . number_format($totalRevenue, 0, ',', '.')" icon="payments" icon-bg="bg-primary-subtle text-primary" />
    <x-admin.kpi-card label="Statistik Booking" :value="number_format($totalBookings, 0, ',', '.')" icon="calendar_month" icon-bg="bg-badge-blue-bg text-badge-blue-text" />
    <x-admin.kpi-card label="Rata-rata Nilai Sewa" :value="'Rp ' . number_format($avgBookingValue, 0, ',', '.')" icon="trending_up" icon-bg="bg-badge-emerald-bg text-badge-emerald-text" />
    <x-admin.kpi-card label="Tingkat Penyelesaian" :value="$completionRate . '%'" icon="task_alt" icon-bg="bg-badge-amber-bg text-badge-amber-text" />
</div>

<!-- Charts Row -->
<div class="grid grid-cols-1 lg:grid-cols-12 gap-3 mb-3">
    <section class="tm-card p-6 lg:col-span-7">
        <h2 class="font-headline font-bold text-base text-text-primary mb-1">Pendapatan Rental</h2>
        <p class="text-xs text-text-secondary mb-4">Periode {{ $from->translatedFormat('d M Y') }} – {{ $to->translatedFormat('d M Y') }}</p>
        <div class="h-[260px]">
            <canvas id="reportRevenueChart"></canvas>
        </div>
    </section>

    <section class="tm-card p-6 lg:col-span-5">
        <h2 class="font-headline font-bold text-base text-text-primary mb-1">Statistik Booking</h2>
        <p class="text-xs text-text-secondary mb-4">Volume reservasi masuk per periode</p>
        <div class="h-[260px]">
            <canvas id="reportBookingChart"></canvas>
        </div>
    </section>
</div>

<!-- Vehicle Performance & Payment Summary (Stacked Vertically with Internal Scroll & Pagination) -->
<div class="space-y-3">
    <section class="tm-card overflow-hidden">
        <div class="px-6 py-4 border-b border-card-border flex flex-wrap items-center justify-between gap-2">
            <div>
                <h2 class="font-headline font-bold text-base text-text-primary">Performa Kendaraan</h2>
                <p class="text-xs text-text-secondary">Armada dengan frekuensi penyewaan tertinggi</p>
            </div>
            <span class="px-2.5 py-1 rounded-full bg-app-bg border border-card-border text-[11px] font-semibold text-text-secondary">
                Total {{ $vehiclePerformance->total() }} Unit
            </span>
        </div>
        <div class="overflow-x-auto overflow-y-auto max-h-[360px]">
            <table class="tm-table min-w-[680px]">
                <thead class="sticky top-0 z-10">
                    <tr>
                        <th>Kendaraan</th>
                        <th>Nomor Polisi / Kode</th>
                        <th>Kategori</th>
                        <th>Transmisi</th>
                        <th>Total Sewa</th>
                        <th class="text-right">Total Nilai</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($vehiclePerformance as $vp)
                        <tr>
                            <td>
                                <div class="font-semibold text-text-primary">{{ $vp->brand }} {{ $vp->model }}</div>
                                <div class="text-[11px] text-text-secondary">Tahun {{ $vp->year ?: '-' }} &bull; {{ $vp->seats }} Kursi</div>
                            </td>
                            <td class="font-mono text-xs text-text-secondary whitespace-nowrap">
                                {{ $vp->license_plate ?: $vp->vehicle_code }}
                            </td>
                            <td class="text-xs text-text-secondary whitespace-nowrap">{{ $vp->category->label() }}</td>
                            <td class="text-xs text-text-secondary whitespace-nowrap">{{ $vp->transmission->label() }}</td>
                            <td class="font-bold text-text-primary whitespace-nowrap">{{ $vp->bookings_count }}x</td>
                            <td class="text-right font-headline font-bold text-primary whitespace-nowrap">
                                Rp {{ number_format((float) ($vp->gross_revenue ?? 0), 0, ',', '.') }}
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-xs text-text-secondary py-8">Belum ada data armada.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-6 py-3.5 border-t border-card-border bg-[#FAFBFD] flex flex-wrap items-center justify-between gap-3 text-xs text-text-secondary">
            <span>
                Menampilkan {{ $vehiclePerformance->firstItem() ?? 0 }}–{{ $vehiclePerformance->lastItem() ?? 0 }} dari {{ $vehiclePerformance->total() }} kendaraan
            </span>
            <div>
                {{ $vehiclePerformance->onEachSide(1)->links() }}
            </div>
        </div>
    </section>

    <section class="tm-card overflow-hidden">
        <div class="px-6 py-4 border-b border-card-border flex flex-wrap items-center justify-between gap-2">
            <div>
                <h2 class="font-headline font-bold text-base text-text-primary">Ringkasan Pembayaran</h2>
                <p class="text-xs text-text-secondary">Rekap transaksi berdasarkan jenis dan status</p>
            </div>
            <span class="px-2.5 py-1 rounded-full bg-app-bg border border-card-border text-[11px] font-semibold text-text-secondary">
                {{ $paymentSummary->total() }} Kategori Transaksi
            </span>
        </div>
        <div class="overflow-x-auto overflow-y-auto max-h-[360px]">
            <table class="tm-table min-w-[640px]">
                <thead class="sticky top-0 z-10">
                    <tr>
                        <th>Jenis Transaksi</th>
                        <th>Total Transaksi</th>
                        <th>Total Nominal</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($paymentSummary as $row)
                        <tr>
                            <td class="font-semibold text-text-primary text-xs whitespace-nowrap">{{ $row['type'] }}</td>
                            <td class="font-bold text-text-primary whitespace-nowrap">{{ $row['count'] }}</td>
                            <td class="font-headline font-bold text-text-primary whitespace-nowrap">Rp {{ number_format($row['amount'], 0, ',', '.') }}</td>
                            <td class="whitespace-nowrap"><x-admin.status-badge :tone="$row['tone']">{{ $row['status'] }}</x-admin.status-badge></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="px-6 py-3.5 border-t border-card-border bg-[#FAFBFD] flex flex-wrap items-center justify-between gap-3 text-xs text-text-secondary">
            <span>
                Menampilkan {{ $paymentSummary->firstItem() ?? 0 }}–{{ $paymentSummary->lastItem() ?? 0 }} dari {{ $paymentSummary->total() }} kategori
            </span>
            <div>
                {{ $paymentSummary->onEachSide(1)->links() }}
            </div>
        </div>
    </section>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
<script>
    const reportData = @json($chartData);

    new Chart(document.getElementById('reportRevenueChart'), {
        type: 'bar',
        data: {
            labels: reportData.labels.length ? reportData.labels : ['Belum ada data'],
            datasets: [{
                label: 'Pendapatan (Rp)',
                data: reportData.revenue.length ? reportData.revenue : [0],
                backgroundColor: '#187A5B',
                borderRadius: 6,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                y: { beginAtZero: true, grid: { color: '#EEF0F2' } },
                x: { grid: { display: false } }
            }
        }
    });

    new Chart(document.getElementById('reportBookingChart'), {
        type: 'line',
        data: {
            labels: reportData.labels.length ? reportData.labels : ['Belum ada data'],
            datasets: [{
                label: 'Jumlah Booking',
                data: reportData.bookings.length ? reportData.bookings : [0],
                borderColor: '#187A5B',
                backgroundColor: 'rgba(24, 122, 91, 0.12)',
                fill: true,
                tension: 0.35,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                y: { beginAtZero: true, ticks: { stepSize: 1 }, grid: { color: '#EEF0F2' } },
                x: { grid: { display: false } }
            }
        }
    });
</script>
@endpush
