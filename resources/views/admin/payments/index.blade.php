@extends('layouts.admin')

@section('title', 'Manajemen Pembayaran — TripMate Automotive Admin')
@section('page_title', 'Manajemen Pembayaran')
@section('page_subtitle', 'Verifikasi pembayaran rental dan deposit pelanggan secara akurat')

@section('content')
<!-- KPI Summary -->
<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-3 mb-3">
    <x-admin.kpi-card label="Total Terverifikasi" :value="'Rp ' . number_format($summary['total_paid'], 0, ',', '.')" icon="account_balance_wallet" icon-bg="bg-primary-subtle text-primary" />
    <x-admin.kpi-card label="Menunggu Verifikasi" :value="$summary['pending_count']" icon="pending_actions" icon-bg="bg-badge-amber-bg text-badge-amber-text" />
    <x-admin.kpi-card label="Pembayaran Rental" :value="$summary['rental_count']" icon="receipt_long" icon-bg="bg-badge-blue-bg text-badge-blue-text" />
    <x-admin.kpi-card label="Pembayaran Deposit" :value="$summary['deposit_count']" icon="shield" icon-bg="bg-badge-emerald-bg text-badge-emerald-text" />
</div>

<!-- Tabs -->
<div class="flex flex-wrap items-center gap-2 mb-4">
    <a href="{{ route('admin.payments.index', array_merge(request()->except('type', 'page'), ['type' => 'all'])) }}"
       class="px-4 py-2 rounded-lg text-xs font-semibold transition-colors {{ $tab === 'all' ? 'bg-primary text-white shadow-xs' : 'bg-white border border-card-border text-text-secondary hover:text-text-primary' }}">
        Semua Transaksi
    </a>
    <a href="{{ route('admin.payments.index', array_merge(request()->except('type', 'page'), ['type' => 'rental'])) }}"
       class="px-4 py-2 rounded-lg text-xs font-semibold transition-colors {{ $tab === 'rental' ? 'bg-primary text-white shadow-xs' : 'bg-white border border-card-border text-text-secondary hover:text-text-primary' }}">
        Pembayaran Rental
    </a>
    <a href="{{ route('admin.payments.index', array_merge(request()->except('type', 'page'), ['type' => 'deposit'])) }}"
       class="px-4 py-2 rounded-lg text-xs font-semibold transition-colors {{ $tab === 'deposit' ? 'bg-primary text-white shadow-xs' : 'bg-white border border-card-border text-text-secondary hover:text-text-primary' }}">
        Pembayaran Deposit
    </a>
</div>

<!-- Filter Bar -->
<form method="GET" action="{{ route('admin.payments.index') }}" class="tm-card p-4 mb-3 flex flex-col lg:flex-row items-stretch lg:items-center gap-3">
    <input type="hidden" name="type" value="{{ $tab }}">
    <div class="relative flex-1">
        <span class="material-symbols-outlined text-[18px] text-text-secondary absolute left-3.5 top-1/2 -translate-y-1/2">search</span>
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari ID Transaksi, ID Booking, atau Customer..." class="tm-input pl-10 h-10">
    </div>
    <select name="status" class="tm-select lg:w-48 h-10">
        <option value="">Semua Status</option>
        @foreach(\App\Enums\PaymentStatus::cases() as $st)
            <option value="{{ $st->value }}" @selected(request('status') === $st->value)>{{ $st->label() }}</option>
        @endforeach
    </select>
    <select name="method" class="tm-select lg:w-44 h-10">
        <option value="">Semua Metode</option>
        @foreach(\App\Enums\PaymentMethod::cases() as $pm)
            <option value="{{ $pm->value }}" @selected(request('method') === $pm->value)>{{ $pm->label() }}</option>
        @endforeach
    </select>
    <div class="flex items-center gap-2">
        <button type="submit" class="tm-btn-primary h-10 px-4 text-xs">Filter</button>
        @if(request()->hasAny(['search', 'status', 'method']))
            <a href="{{ route('admin.payments.index', ['type' => $tab]) }}" class="tm-btn-secondary h-10 px-3.5 text-xs">Reset Filter</a>
        @endif
    </div>
</form>

<!-- Payments Table -->
<section class="tm-card overflow-hidden">
    @if($payments->isEmpty())
        <x-admin.empty-state icon="payments" title="Belum ada data transaksi" description="Transaksi pembayaran pelanggan akan muncul di tabel ini." />
    @else
        <div class="overflow-x-auto overflow-y-auto max-h-[480px]">
            <table class="tm-table min-w-[960px]">
                <thead class="sticky top-0 z-10">
                    <tr>
                        <th>ID Transaksi</th>
                        <th>ID Booking</th>
                        <th>Customer</th>
                        <th>Jenis Pembayaran</th>
                        <th>Nominal</th>
                        <th>Metode Pembayaran</th>
                        <th>Tanggal Transaksi</th>
                        <th>Status Pembayaran</th>
                        <th class="text-right">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($payments as $payment)
                        @php
                            $pTone = match($payment->status->value) {
                                'paid' => 'emerald',
                                'pending' => 'amber',
                                'refunded' => 'blue',
                                default => 'red',
                            };
                            $drawerData = [
                                'trx' => $payment->formatted_transaction_code,
                                'booking_code' => $payment->booking?->booking_code ?? '-',
                                'booking_url' => $payment->booking ? route('admin.bookings.show', $payment->booking) : '#',
                                'customer' => $payment->booking?->user?->name ?? '-',
                                'vehicle' => trim(($payment->booking?->vehicle?->brand ?? '') . ' ' . ($payment->booking?->vehicle?->model ?? '')),
                                'type' => ($payment->payment_type ?? 'rental') === 'deposit' ? 'Pembayaran Deposit' : 'Pembayaran Rental',
                                'amount' => 'Rp ' . number_format($payment->amount, 0, ',', '.'),
                                'method' => $payment->payment_method?->label() ?? '-',
                                'date' => ($payment->paid_at ?? $payment->created_at)?->translatedFormat('d M Y, H:i') . ' WIB',
                                'status_value' => $payment->status->value,
                                'status_label' => $payment->status->label(),
                                'proof_url' => $payment->proof_url,
                                'verify_url' => route('admin.payments.verify', $payment),
                                'reject_url' => route('admin.payments.reject', $payment),
                                'rejection_reason' => $payment->rejection_reason,
                            ];
                        @endphp
                        <tr>
                            <td class="font-mono font-bold text-xs text-text-primary whitespace-nowrap">
                                {{ $payment->formatted_transaction_code }}
                            </td>
                            <td class="font-mono text-xs text-primary font-semibold whitespace-nowrap">
                                @if($payment->booking)
                                    <a href="{{ route('admin.bookings.show', $payment->booking) }}" class="hover:underline">{{ $payment->booking->booking_code }}</a>
                                @else
                                    -
                                @endif
                            </td>
                            <td>
                                <div class="font-semibold text-text-primary">{{ $payment->booking?->user?->name ?? '-' }}</div>
                                <div class="text-[11px] text-text-secondary">{{ $payment->booking?->vehicle?->brand }} {{ $payment->booking?->vehicle?->model }}</div>
                            </td>
                            <td>
                                <span class="px-2.5 py-1 rounded-full bg-app-bg border border-card-border text-[11px] font-semibold">
                                    {{ ($payment->payment_type ?? 'rental') === 'deposit' ? 'Deposit' : 'Rental' }}
                                </span>
                            </td>
                            <td class="font-headline font-bold text-text-primary whitespace-nowrap">
                                Rp {{ number_format($payment->amount, 0, ',', '.') }}
                            </td>
                            <td class="text-xs text-text-secondary">{{ $payment->payment_method?->label() ?? '-' }}</td>
                            <td class="text-xs text-text-secondary whitespace-nowrap">
                                {{ ($payment->paid_at ?? $payment->created_at)?->translatedFormat('d M Y, H:i') }}
                            </td>
                            <td>
                                <x-admin.status-badge :tone="$pTone" dot>{{ $payment->status->label() }}</x-admin.status-badge>
                            </td>
                            <td class="text-right">
                                @if($payment->status->value === 'pending')
                                    <button type="button" onclick='openPaymentDrawer(@json($drawerData))'
                                            class="tm-action-icon-btn tm-action-verify-btn cursor-pointer"
                                            title="Verifikasi Pembayaran"
                                            aria-label="Verifikasi Pembayaran">
                                        <span class="material-symbols-outlined" style="font-size:15px;width:15px;height:15px;line-height:15px;">check</span>
                                    </button>
                                @else
                                    <button type="button" onclick='openPaymentDrawer(@json($drawerData))'
                                            class="tm-action-icon-btn hover:bg-app-bg hover:text-text-primary cursor-pointer" title="Lihat Detail">
                                        <span class="material-symbols-outlined" style="font-size:15px;width:15px;height:15px;line-height:15px;">visibility</span>
                                    </button>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="px-6 py-3.5 border-t border-card-border bg-[#FAFBFD] flex flex-wrap items-center justify-between gap-3 text-xs text-text-secondary">
            <span>Menampilkan {{ $payments->firstItem() ?? 0 }}–{{ $payments->lastItem() ?? 0 }} dari {{ $payments->total() }} transaksi</span>
            <div>{{ $payments->onEachSide(1)->links() }}</div>
        </div>
    @endif
</section>

<!-- Slide-Over Payment Drawer -->
<x-admin.drawer id="paymentDetailDrawer" title="Detail Transaksi" subtitle="Tinjauan bukti pembayaran dan verifikasi mutasi">
    <div id="paymentDrawerBody" class="space-y-5"></div>
</x-admin.drawer>

<!-- Lightbox Zoom Modal -->
<x-admin.modal id="proofLightboxModal" title="Preview Bukti Pembayaran" width="max-w-3xl">
    <img id="proofLightboxImg" src="" alt="Bukti Transfer" class="w-full max-h-[70vh] object-contain rounded-xl bg-app-bg">
</x-admin.modal>
@endsection

@push('scripts')
<script>
    const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

    function openPaymentDrawer(p) {
        const proofHtml = p.proof_url
            ? `<div class="space-y-2">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold text-text-primary">Bukti Pembayaran</span>
                        <button type="button" onclick="openProofZoom('${p.proof_url}')" class="text-xs font-semibold text-primary hover:underline inline-flex items-center gap-1">
                            <span class="material-symbols-outlined text-[15px]">zoom_in</span> Perbesar
                        </button>
                    </div>
                    <img src="${p.proof_url}" alt="Bukti bayar" onclick="openProofZoom('${p.proof_url}')"
                         class="w-full h-56 object-contain rounded-xl border border-card-border bg-app-bg cursor-zoom-in">
               </div>`
            : `<div class="p-4 rounded-xl bg-app-bg border border-dashed border-card-border text-xs text-text-secondary text-center">Pelanggan belum mengunggah bukti pembayaran.</div>`;

        const actionHtml = p.status_value === 'pending'
            ? `<div class="pt-4 border-t border-card-border space-y-3">
                    <form action="${p.verify_url}" method="POST">
                        <input type="hidden" name="_token" value="${csrfToken}">
                        <input type="hidden" name="_method" value="PATCH">
                        <button type="submit" class="tm-btn-primary w-full text-xs">
                            <span class="material-symbols-outlined text-[18px]">check_circle</span>
                            Verifikasi Pembayaran
                        </button>
                    </form>
                    <form action="${p.reject_url}" method="POST" class="space-y-2">
                        <input type="hidden" name="_token" value="${csrfToken}">
                        <input type="hidden" name="_method" value="PATCH">
                        <textarea name="reason" rows="2" placeholder="Alasan penolakan (contoh: nominal transfer tidak sesuai)..." class="tm-textarea text-xs"></textarea>
                        <button type="submit" class="tm-btn-danger w-full text-xs">
                            <span class="material-symbols-outlined text-[18px]">cancel</span>
                            Tolak Pembayaran
                        </button>
                    </form>
               </div>`
            : (p.rejection_reason ? `<div class="p-3 rounded-lg bg-danger-bg text-[#991B1B] text-xs"><strong>Alasan Penolakan:</strong> ${p.rejection_reason}</div>` : '');

        document.getElementById('paymentDrawerBody').innerHTML = `
            <div class="p-4 rounded-xl bg-app-bg border border-card-border flex items-center justify-between">
                <div>
                    <div class="text-xs text-text-secondary">ID Transaksi</div>
                    <div class="font-mono font-bold text-base text-text-primary">${p.trx}</div>
                </div>
                <span class="px-3 py-1 rounded-full bg-primary-subtle text-primary text-xs font-bold">${p.status_label}</span>
            </div>
            <div class="grid grid-cols-2 gap-3 p-4 rounded-xl border border-card-border text-xs">
                <div><div class="text-text-secondary">ID Booking</div><div class="font-mono font-bold text-primary mt-0.5">${p.booking_code}</div></div>
                <div><div class="text-text-secondary">Jenis</div><div class="font-semibold mt-0.5">${p.type}</div></div>
                <div><div class="text-text-secondary">Customer</div><div class="font-semibold mt-0.5">${p.customer}</div></div>
                <div><div class="text-text-secondary">Kendaraan</div><div class="font-semibold mt-0.5">${p.vehicle}</div></div>
                <div><div class="text-text-secondary">Metode</div><div class="font-semibold mt-0.5">${p.method}</div></div>
                <div><div class="text-text-secondary">Tanggal</div><div class="font-semibold mt-0.5">${p.date}</div></div>
                <div class="col-span-2 pt-2 border-t border-card-border flex justify-between items-center">
                    <span class="text-text-secondary font-semibold">Nominal</span>
                    <span class="font-headline font-bold text-lg text-primary">${p.amount}</span>
                </div>
            </div>
            ${proofHtml}
            ${actionHtml}
            <div class="pt-2">
                <a href="${p.booking_url}" class="tm-btn-secondary w-full text-xs">Lihat Detail Booking</a>
            </div>
        `;
        TripMateAdmin.openDrawer('paymentDetailDrawer');
    }

    function openProofZoom(url) {
        document.getElementById('proofLightboxImg').src = url;
        TripMateAdmin.openModal('proofLightboxModal');
    }
</script>
@endpush
