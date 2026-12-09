@extends('layouts.admin')

@section('title', 'Settlement & Refund — TripMate Automotive Admin')
@section('page_title', 'Settlement & Refund')
@section('page_subtitle', 'Penyelesaian deposit jaminan, potongan denda/kerusakan, dan pengembalian dana pelanggan')

@section('topbar_actions')
    <button type="button" onclick="TripMateAdmin.openModal('createSettlementModal')" class="tm-btn-primary text-xs">
        <span class="material-symbols-outlined text-[18px]">currency_exchange</span>
        Buat Settlement
    </button>
@endsection

@section('content')
<!-- KPI Summary -->
<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-3 mb-3">
    <x-admin.kpi-card label="Menunggu Proses" :value="$summary['pending']" icon="pending_actions" icon-bg="bg-badge-amber-bg text-badge-amber-text" />
    <x-admin.kpi-card label="Total Refund Diproses" :value="'Rp ' . number_format($summary['total_refund'], 0, ',', '.')" icon="savings" icon-bg="bg-primary-subtle text-primary" />
    <x-admin.kpi-card label="Total Tagihan Tambahan" :value="'Rp ' . number_format($summary['total_additional'], 0, ',', '.')" icon="receipt" icon-bg="bg-badge-red-bg text-badge-red-text" />
    <x-admin.kpi-card label="Settlement Selesai" :value="$summary['completed']" icon="check_circle" icon-bg="bg-badge-emerald-bg text-badge-emerald-text" />
</div>

<!-- Tabs -->
<div class="flex flex-wrap items-center gap-2 mb-4">
    <a href="{{ route('admin.settlements.index', ['tab' => 'all']) }}"
       class="px-4 py-2 rounded-lg text-xs font-semibold {{ $tab === 'all' ? 'bg-primary text-white shadow-xs' : 'bg-white border border-card-border text-text-secondary hover:text-text-primary' }}">
        Semua Settlement
    </a>
    <a href="{{ route('admin.settlements.index', ['tab' => 'refund']) }}"
       class="px-4 py-2 rounded-lg text-xs font-semibold {{ $tab === 'refund' ? 'bg-primary text-white shadow-xs' : 'bg-white border border-card-border text-text-secondary hover:text-text-primary' }}">
        Refund
    </a>
    <a href="{{ route('admin.settlements.index', ['tab' => 'additional_charge']) }}"
       class="px-4 py-2 rounded-lg text-xs font-semibold {{ $tab === 'additional_charge' ? 'bg-primary text-white shadow-xs' : 'bg-white border border-card-border text-text-secondary hover:text-text-primary' }}">
        Tagihan Tambahan
    </a>
</div>

<!-- Filter Bar -->
<form method="GET" action="{{ route('admin.settlements.index') }}" class="tm-card p-4 mb-3 flex flex-col lg:flex-row items-stretch lg:items-center gap-3">
    <input type="hidden" name="tab" value="{{ $tab }}">
    <div class="relative flex-1">
        <span class="material-symbols-outlined text-[18px] text-text-secondary absolute left-3.5 top-1/2 -translate-y-1/2">search</span>
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari ID Settlement, ID Rental, Booking, atau Customer..." class="tm-input pl-10 h-10">
    </div>
    <select name="status" class="tm-select lg:w-48 h-10">
        <option value="">Semua Status</option>
        <option value="pending" @selected(request('status') === 'pending')>Menunggu Proses</option>
        <option value="approved" @selected(request('status') === 'approved')>Disetujui</option>
        <option value="refunded" @selected(request('status') === 'refunded')>Refund Selesai</option>
        <option value="billed" @selected(request('status') === 'billed')>Tagihan Dikirim</option>
    </select>
    <div class="flex items-center gap-2">
        <button type="submit" class="tm-btn-primary h-10 px-4 text-xs">Filter</button>
        @if(request()->hasAny(['search', 'status']))
            <a href="{{ route('admin.settlements.index', ['tab' => $tab]) }}" class="tm-btn-secondary h-10 px-3.5 text-xs">Reset Filter</a>
        @endif
    </div>
</form>

<!-- Settlements Table -->
<section class="tm-card overflow-hidden">
    @if($settlements->isEmpty())
        <x-admin.empty-state icon="currency_exchange" title="Belum ada data settlement" description="Data penyelesaian deposit akan dibuat otomatis saat pengembalian unit atau bisa ditambahkan manual.">
            <button type="button" onclick="TripMateAdmin.openModal('createSettlementModal')" class="tm-btn-primary text-xs">Buat Settlement Pertama</button>
        </x-admin.empty-state>
    @else
        <div class="overflow-x-auto overflow-y-auto max-h-[480px]">
            <table class="tm-table min-w-[980px]">
                <thead class="sticky top-0 z-10">
                    <tr>
                        <th>Settlement ID</th>
                        <th>Rental ID</th>
                        <th>Customer</th>
                        <th>Deposit Dibayarkan</th>
                        <th>Total Potongan</th>
                        <th>Refund / Kekurangan</th>
                        <th>Tanggal Settlement</th>
                        <th>Status</th>
                        <th class="text-right">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($settlements as $stl)
                        @php
                            $stTone = match($stl->status) {
                                'refunded' => 'emerald',
                                'approved' => 'blue',
                                'billed' => 'red',
                                default => 'amber',
                            };
                            $stlPayload = [
                                'code' => $stl->settlement_code,
                                'rental' => $stl->booking?->rental_code ?? '-',
                                'booking_code' => $stl->booking?->booking_code ?? '-',
                                'booking_url' => $stl->booking ? route('admin.bookings.show', $stl->booking) : '#',
                                'customer' => $stl->booking?->user?->name ?? '-',
                                'vehicle' => trim(($stl->booking?->vehicle?->brand ?? '') . ' ' . ($stl->booking?->vehicle?->model ?? '')),
                                'deposit' => 'Rp ' . number_format((float) $stl->deposit_paid, 0, ',', '.'),
                                'late_fee' => 'Rp ' . number_format((float) $stl->late_fee, 0, ',', '.'),
                                'damage_fee' => 'Rp ' . number_format((float) $stl->damage_fee, 0, ',', '.'),
                                'other_fee' => 'Rp ' . number_format((float) $stl->other_fee, 0, ',', '.'),
                                'deduction' => 'Rp ' . number_format((float) $stl->total_deduction, 0, ',', '.'),
                                'refund' => 'Rp ' . number_format((float) $stl->refund_amount, 0, ',', '.'),
                                'refund_raw' => (float) $stl->refund_amount,
                                'additional' => 'Rp ' . number_format((float) $stl->additional_charge, 0, ',', '.'),
                                'status' => $stl->status,
                                'status_label' => $stl->status_label,
                                'notes' => $stl->notes ?: '-',
                                'approve_url' => route('admin.settlements.approve', $stl),
                                'refund_url' => route('admin.settlements.refund', $stl),
                            ];
                        @endphp
                        <tr>
                            <td class="font-mono font-bold text-xs text-text-primary whitespace-nowrap">{{ $stl->settlement_code }}</td>
                            <td class="font-mono text-xs text-primary font-semibold whitespace-nowrap">{{ $stl->booking?->rental_code ?? '-' }}</td>
                            <td>
                                <div class="font-semibold text-text-primary">{{ $stl->booking?->user?->name ?? '-' }}</div>
                                <div class="text-[11px] text-text-secondary">{{ $stl->booking?->vehicle?->brand }} {{ $stl->booking?->vehicle?->model }}</div>
                            </td>
                            <td class="font-semibold text-text-primary whitespace-nowrap">Rp {{ number_format((float) $stl->deposit_paid, 0, ',', '.') }}</td>
                            <td class="text-danger font-semibold whitespace-nowrap">Rp {{ number_format((float) $stl->total_deduction, 0, ',', '.') }}</td>
                            <td class="whitespace-nowrap">
                                @if($stl->additional_charge > 0)
                                    <span class="font-headline font-bold text-danger">Tagihan Rp {{ number_format((float) $stl->additional_charge, 0, ',', '.') }}</span>
                                @else
                                    <span class="font-headline font-bold text-primary">Refund Rp {{ number_format((float) $stl->refund_amount, 0, ',', '.') }}</span>
                                @endif
                            </td>
                            <td class="text-xs text-text-secondary whitespace-nowrap">{{ ($stl->processed_at ?? $stl->created_at)?->translatedFormat('d M Y') }}</td>
                            <td><x-admin.status-badge :tone="$stTone" dot>{{ $stl->status_label }}</x-admin.status-badge></td>
                            <td class="text-right">
                                <button type="button" onclick='openSettlementDrawer(@json($stlPayload))'
                                        class="tm-action-icon-btn hover:bg-app-bg hover:text-text-primary" title="Lihat Detail">
                                    <span class="material-symbols-outlined">visibility</span>
                                </button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="px-6 py-3.5 border-t border-card-border bg-[#FAFBFD] flex flex-wrap items-center justify-between gap-3 text-xs text-text-secondary">
            <span>Menampilkan {{ $settlements->firstItem() ?? 0 }}–{{ $settlements->lastItem() ?? 0 }} dari {{ $settlements->total() }} settlement</span>
            <div>{{ $settlements->onEachSide(1)->links() }}</div>
        </div>
    @endif
</section>

<!-- Modal Buat Settlement -->
<x-admin.modal id="createSettlementModal" title="Hitung Settlement & Refund">
    <form action="{{ route('admin.settlements.store') }}" method="POST" class="space-y-4">
        @csrf
        <div>
            <label class="tm-label">Pilih Booking *</label>
            <select name="booking_id" id="stlBookingSelect" required class="tm-select" onchange="syncDepositAmount()">
                <option value="">-- Pilih Booking --</option>
                @foreach($eligibleBookings as $eb)
                    <option value="{{ $eb->id }}" data-deposit="{{ (int) $eb->deposit_amount }}">
                        {{ $eb->rental_code }} ({{ $eb->booking_code }}) — {{ $eb->user?->name }} — Deposit Rp {{ number_format((float) $eb->deposit_amount, 0, ',', '.') }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="grid grid-cols-2 gap-3">
            <div>
                <label class="tm-label">Deposit Dibayarkan (Rp) *</label>
                <input type="number" name="deposit_paid" id="stlDepositInput" value="0" min="0" required class="tm-input">
            </div>
            <div>
                <label class="tm-label">Denda Keterlambatan (Rp)</label>
                <input type="number" name="late_fee" value="0" min="0" class="tm-input">
            </div>
            <div>
                <label class="tm-label">Biaya Kerusakan (Rp)</label>
                <input type="number" name="damage_fee" value="0" min="0" class="tm-input">
            </div>
            <div>
                <label class="tm-label">Biaya Lainnya / BBM (Rp)</label>
                <input type="number" name="other_fee" value="0" min="0" class="tm-input">
            </div>
        </div>
        <div>
            <label class="tm-label">Catatan Settlement</label>
            <textarea name="notes" rows="2" class="tm-textarea" placeholder="Rincian potongan atau nomor rekening refund..."></textarea>
        </div>
        <div class="flex justify-end gap-2.5 pt-2">
            <button type="button" onclick="TripMateAdmin.closeModal('createSettlementModal')" class="tm-btn-secondary text-xs">Batal</button>
            <button type="submit" class="tm-btn-primary text-xs">Simpan Settlement</button>
        </div>
    </form>
</x-admin.modal>

<!-- Detail Settlement Drawer -->
<x-admin.drawer id="settlementDetailDrawer" title="Detail Settlement & Refund" subtitle="Rincian deposit, potongan, dan eksekusi pengembalian dana">
    <div id="settlementDrawerBody" class="space-y-4"></div>
</x-admin.drawer>
@endsection

@push('scripts')
<script>
    const csrfStl = document.querySelector('meta[name="csrf-token"]').content;

    function syncDepositAmount() {
        const sel = document.getElementById('stlBookingSelect');
        const opt = sel.options[sel.selectedIndex];
        if (opt && opt.dataset.deposit) {
            document.getElementById('stlDepositInput').value = opt.dataset.deposit;
        }
    }

    function openSettlementDrawer(s) {
        let actions = '';
        if (s.status === 'pending') {
            actions += `
                <form action="${s.approve_url}" method="POST">
                    <input type="hidden" name="_token" value="${csrfStl}">
                    <input type="hidden" name="_method" value="PATCH">
                    <button type="submit" class="tm-btn-secondary w-full text-xs">Approve Settlement</button>
                </form>
            `;
        }
        if ((s.status === 'pending' || s.status === 'approved') && s.refund_raw > 0) {
            actions += `
                <form action="${s.refund_url}" method="POST">
                    <input type="hidden" name="_token" value="${csrfStl}">
                    <input type="hidden" name="_method" value="PATCH">
                    <button type="submit" class="tm-btn-primary w-full text-xs">Process Refund (${s.refund})</button>
                </form>
            `;
        }

        document.getElementById('settlementDrawerBody').innerHTML = `
            <div class="p-4 rounded-xl bg-app-bg border border-card-border flex items-center justify-between">
                <div>
                    <div class="font-mono font-bold text-base text-text-primary">${s.code}</div>
                    <div class="text-xs font-mono text-text-secondary">${s.rental} • ${s.booking_code}</div>
                </div>
                <span class="px-3 py-1 rounded-full bg-primary-subtle text-primary text-xs font-bold">${s.status_label}</span>
            </div>
            <div class="p-4 rounded-xl border border-card-border space-y-2 text-xs">
                <div class="flex justify-between"><span class="text-text-secondary">Customer</span><span class="font-semibold">${s.customer}</span></div>
                <div class="flex justify-between"><span class="text-text-secondary">Kendaraan</span><span class="font-semibold">${s.vehicle}</span></div>
                <div class="border-t border-card-border pt-2 flex justify-between"><span class="text-text-secondary">Deposit Dibayarkan</span><span class="font-bold">${s.deposit}</span></div>
                <div class="flex justify-between"><span class="text-text-secondary">Denda Keterlambatan</span><span class="text-danger">${s.late_fee}</span></div>
                <div class="flex justify-between"><span class="text-text-secondary">Biaya Kerusakan</span><span class="text-danger">${s.damage_fee}</span></div>
                <div class="flex justify-between"><span class="text-text-secondary">Biaya Lainnya</span><span class="text-danger">${s.other_fee}</span></div>
                <div class="border-t border-card-border pt-2 flex justify-between text-sm font-headline font-bold">
                    <span>Refund Pelanggan</span><span class="text-primary">${s.refund}</span>
                </div>
                <div class="flex justify-between text-xs font-bold">
                    <span>Tagihan Tambahan</span><span class="text-danger">${s.additional}</span>
                </div>
            </div>
            <div class="text-xs text-text-secondary p-3 rounded-lg bg-app-bg border border-card-border">
                <strong>Catatan:</strong> ${s.notes}
            </div>
            <div class="space-y-2 pt-2">${actions}</div>
            <a href="${s.booking_url}" class="tm-btn-secondary w-full text-xs">View Transaction History / Detail Booking</a>
        `;
        TripMateAdmin.openDrawer('settlementDetailDrawer');
    }
</script>
@endpush
