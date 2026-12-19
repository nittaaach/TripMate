@extends('layouts.admin')

@section('title', 'Operasional Rental — TripMate Automotive Admin')
@section('page_title', 'Operasional Rental')
@section('page_subtitle', 'Kelola serah terima unit, pemantauan rental berlangsung, dan proses pengembalian armada')

@section('content')
<!-- KPI Summary -->
<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-3 mb-3">
    <x-admin.kpi-card label="Siap Serah Terima" :value="$counts['handover']" icon="key" icon-bg="bg-badge-blue-bg text-badge-blue-text" />
    <x-admin.kpi-card label="Rental Berlangsung" :value="$counts['ongoing']" icon="car_rental" icon-bg="bg-primary-subtle text-primary" />
    <x-admin.kpi-card label="Selesai Dikembalikan" :value="$counts['completed']" icon="task_alt" icon-bg="bg-badge-emerald-bg text-badge-emerald-text" />
    <x-admin.kpi-card label="Melewati Jadwal Kembali" :value="$counts['overdue']" icon="schedule" icon-bg="bg-badge-red-bg text-badge-red-text" />
</div>

<!-- Tabs -->
<div class="flex flex-wrap items-center gap-2 mb-4">
    <a href="{{ route('admin.operations.index', ['tab' => 'handover']) }}"
       class="px-4 py-2 rounded-lg text-xs font-semibold {{ $tab === 'handover' ? 'bg-primary text-white shadow-xs' : 'bg-white border border-card-border text-text-secondary hover:text-text-primary' }}">
        Serah Terima ({{ $counts['handover'] }})
    </a>
    <a href="{{ route('admin.operations.index', ['tab' => 'ongoing']) }}"
       class="px-4 py-2 rounded-lg text-xs font-semibold {{ $tab === 'ongoing' ? 'bg-primary text-white shadow-xs' : 'bg-white border border-card-border text-text-secondary hover:text-text-primary' }}">
        Rental Berlangsung ({{ $counts['ongoing'] }})
    </a>
    <a href="{{ route('admin.operations.index', ['tab' => 'return']) }}"
       class="px-4 py-2 rounded-lg text-xs font-semibold {{ $tab === 'return' ? 'bg-primary text-white shadow-xs' : 'bg-white border border-card-border text-text-secondary hover:text-text-primary' }}">
        Pengembalian
    </a>
</div>

<!-- Search Bar -->
<form method="GET" action="{{ route('admin.operations.index') }}" class="tm-card p-4 mb-3 flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
    <input type="hidden" name="tab" value="{{ $tab }}">
    <div class="relative flex-1">
        <span class="material-symbols-outlined text-[18px] text-text-secondary absolute left-3.5 top-1/2 -translate-y-1/2">search</span>
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari ID Rental, ID Booking, Customer, atau Kendaraan..." class="tm-input pl-10 h-10">
    </div>
    <div class="flex items-center gap-2">
        <button type="submit" class="tm-btn-primary h-10 px-4 text-xs">Cari</button>
        @if(request()->filled('search'))
            <a href="{{ route('admin.operations.index', ['tab' => $tab]) }}" class="tm-btn-secondary h-10 px-3.5 text-xs">Reset Filter</a>
        @endif
    </div>
</form>

<!-- Operations Table -->
<section class="tm-card overflow-hidden">
    @if($rentals->isEmpty())
        <x-admin.empty-state icon="car_rental" title="Tidak ada jadwal operasional" description="Belum ada unit pada tahap operasional ini." />
    @else
        <div class="overflow-x-auto overflow-y-auto max-h-[480px]">
            <table class="tm-table min-w-[920px]">
                <thead class="sticky top-0 z-10">
                    <tr>
                        <th>ID Rental</th>
                        <th>Customer</th>
                        <th>Kendaraan</th>
                        <th>Tanggal Mulai</th>
                        <th>Tanggal Kembali</th>
                        <th>Status Rental</th>
                        <th>Status Kesiapan</th>
                        <th class="text-right">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($rentals as $rental)
                        @php
                            $docReady = $rental->user?->isIdentityVerified() ?? false;
                            $payReady = $rental->latestPayment?->status === \App\Enums\PaymentStatus::Paid;
                            $preInspReady = $rental->inspections->contains('type', 'pre_rental');
                            $isReady = $docReady && $payReady;

                            $rTone = match($rental->status->value) {
                                'confirmed' => 'blue',
                                'ongoing' => 'emerald',
                                'completed' => 'green',
                                default => 'gray',
                            };
                            $opPayload = [
                                'rental_code' => $rental->rental_code,
                                'booking_code' => $rental->booking_code,
                                'booking_url' => route('admin.bookings.show', $rental),
                                'customer' => $rental->user?->name ?? '-',
                                'phone' => $rental->user?->phone ?? '-',
                                'vehicle' => trim(($rental->vehicle?->brand ?? '') . ' ' . ($rental->vehicle?->model ?? '')),
                                'plate' => $rental->vehicle?->license_plate ?: ($rental->vehicle?->vehicle_code ?? '-'),
                                'pickup' => $rental->pickup_datetime?->translatedFormat('d M Y, H:i') . ' WIB',
                                'return' => $rental->return_datetime?->translatedFormat('d M Y, H:i') . ' WIB',
                                'status' => $rental->status->value,
                                'status_label' => $rental->status->label(),
                                'doc_ready' => $docReady,
                                'pay_ready' => $payReady,
                                'pre_insp_ready' => $preInspReady,
                                'odometer_start' => $rental->odometer_start,
                                'odometer_end' => $rental->odometer_end,
                                'handover_url' => route('admin.operations.handover', $rental),
                                'return_url' => route('admin.operations.return', $rental),
                            ];
                        @endphp
                        <tr>
                            <td>
                                <div class="font-mono font-bold text-xs text-text-primary">{{ $rental->rental_code }}</div>
                                <div class="text-[11px] font-mono text-text-secondary">{{ $rental->booking_code }}</div>
                            </td>
                            <td>
                                <div class="font-semibold text-text-primary">{{ $rental->user?->name ?? '-' }}</div>
                                <div class="text-[11px] text-text-secondary">{{ $rental->user?->phone ?? '' }}</div>
                            </td>
                            <td>
                                <div class="font-medium text-text-primary">{{ $rental->vehicle?->brand }} {{ $rental->vehicle?->model }}</div>
                                <div class="text-[11px] font-mono text-text-secondary">{{ $rental->vehicle?->license_plate ?: $rental->vehicle?->vehicle_code }}</div>
                            </td>
                            <td class="text-xs text-text-secondary whitespace-nowrap">{{ $rental->pickup_datetime?->translatedFormat('d M Y, H:i') }}</td>
                            <td class="text-xs text-text-secondary whitespace-nowrap">{{ $rental->return_datetime?->translatedFormat('d M Y, H:i') }}</td>
                            <td>
                                <x-admin.status-badge :tone="$rTone" dot>{{ $rental->status->label() }}</x-admin.status-badge>
                            </td>
                            <td>
                                @if($isReady)
                                    <x-admin.status-badge tone="emerald" icon="check_circle">Siap Jalan</x-admin.status-badge>
                                @else
                                    <x-admin.status-badge tone="amber" icon="pending">Cek Syarat</x-admin.status-badge>
                                @endif
                            </td>
                            <td class="text-right">
                                @if($rental->status->value === 'confirmed')
                                    <button type="button" onclick='openOpsDrawer(@json($opPayload))'
                                            title="Serah Terima Kendaraan"
                                            aria-label="Serah Terima Kendaraan"
                                            class="tm-btn-primary !p-0 w-9 h-9 rounded-lg inline-flex items-center justify-center">
                                        <span class="material-symbols-outlined" style="font-size:20px;width:20px;height:20px;line-height:20px;">key</span>
                                    </button>
                                @elseif($rental->status->value === 'ongoing')
                                    <button type="button" onclick='openOpsDrawer(@json($opPayload))'
                                            class="tm-btn-secondary py-1.5 px-3 text-xs">
                                        Proses Kembali
                                    </button>
                                @else
                                    <button type="button" onclick='openOpsDrawer(@json($opPayload))'
                                            class="tm-action-icon-btn hover:bg-app-bg hover:text-text-primary" title="Lihat Detail">
                                        <span class="material-symbols-outlined">visibility</span>
                                    </button>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="px-6 py-3.5 border-t border-card-border bg-[#FAFBFD] flex flex-wrap items-center justify-between gap-3 text-xs text-text-secondary">
            <span>Menampilkan {{ $rentals->firstItem() ?? 0 }}–{{ $rentals->lastItem() ?? 0 }} dari {{ $rentals->total() }} rental</span>
            <div>{{ $rentals->onEachSide(1)->links() }}</div>
        </div>
    @endif
</section>

<!-- Drawer Operasional Rental -->
<x-admin.drawer id="rentalOpsDrawer" title="Detail Operasional Rental" subtitle="Checklist kesiapan, serah terima, dan pengembalian kendaraan">
    <div id="rentalOpsBody" class="space-y-5"></div>
</x-admin.drawer>
@endsection

@push('scripts')
<script>
    const csrfOps = document.querySelector('meta[name="csrf-token"]').content;

    function openOpsDrawer(r) {
        const badgeCheck = (ok, text) => `
            <div class="flex items-center justify-between p-3 rounded-lg border border-card-border ${ok ? 'bg-primary-subtle/40' : 'bg-app-bg'} text-xs">
                <span class="font-medium text-text-primary">${text}</span>
                <span class="font-bold ${ok ? 'text-primary' : 'text-warning'}">${ok ? '✓ Terpenuhi' : '• Belum'}</span>
            </div>
        `;

        let actionForm = '';
        if (r.status === 'confirmed') {
            actionForm = `
                <form action="${r.handover_url}" method="POST" class="space-y-3 pt-4 border-t border-card-border">
                    <input type="hidden" name="_token" value="${csrfOps}">
                    <input type="hidden" name="_method" value="PATCH">
                    <div class="font-headline font-bold text-sm text-text-primary">Form Serah Terima Kendaraan</div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="tm-label">Odometer Awal (km)</label>
                            <input type="number" name="odometer_start" placeholder="Contoh: 24500" class="tm-input text-xs">
                        </div>
                        <div>
                            <label class="tm-label">BBM Awal</label>
                            <select name="fuel_level_start" class="tm-select text-xs">
                                <option value="Full (100%)">Full (100%)</option>
                                <option value="3/4 (75%)">3/4 (75%)</option>
                                <option value="1/2 (50%)">1/2 (50%)</option>
                            </select>
                        </div>
                    </div>
                    <div>
                        <label class="tm-label">Catatan Serah Terima</label>
                        <textarea name="handover_notes" rows="2" placeholder="Kondisi kunci, STNK, dan kelengkapan unit..." class="tm-textarea text-xs"></textarea>
                    </div>
                    <button type="submit" class="tm-btn-primary w-full text-xs">
                        <span class="material-symbols-outlined text-[18px]">key</span>
                        Serahkan Kendaraan
                    </button>
                </form>
            `;
        } else if (r.status === 'ongoing') {
            actionForm = `
                <form action="${r.return_url}" method="POST" class="space-y-3 pt-4 border-t border-card-border">
                    <input type="hidden" name="_token" value="${csrfOps}">
                    <input type="hidden" name="_method" value="PATCH">
                    <div class="font-headline font-bold text-sm text-text-primary">Form Pengembalian Kendaraan</div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="tm-label">Odometer Akhir (km)</label>
                            <input type="number" name="odometer_end" placeholder="Contoh: 24850" class="tm-input text-xs">
                        </div>
                        <div>
                            <label class="tm-label">BBM Akhir</label>
                            <select name="fuel_level_end" class="tm-select text-xs">
                                <option value="Full (100%)">Full (100%)</option>
                                <option value="3/4 (75%)">3/4 (75%)</option>
                                <option value="1/2 (50%)">1/2 (50%)</option>
                                <option value="1/4 (25%)">1/4 (25%)</option>
                            </select>
                        </div>
                    </div>
                    <div>
                        <label class="tm-label">Catatan Pengembalian</label>
                        <textarea name="handover_notes" rows="2" placeholder="Catatan kondisi saat unit kembali..." class="tm-textarea text-xs"></textarea>
                    </div>
                    <button type="submit" class="tm-btn-primary w-full text-xs">
                        <span class="material-symbols-outlined text-[18px]">assignment_turned_in</span>
                        Selesaikan Pengembalian & Buat Settlement
                    </button>
                </form>
            `;
        }

        document.getElementById('rentalOpsBody').innerHTML = `
            <div class="p-4 rounded-xl bg-app-bg border border-card-border flex items-center justify-between">
                <div>
                    <div class="font-mono font-bold text-base text-text-primary">${r.rental_code}</div>
                    <div class="text-xs font-mono text-text-secondary">${r.booking_code}</div>
                </div>
                <span class="px-3 py-1 rounded-full bg-primary-subtle text-primary text-xs font-bold">${r.status_label}</span>
            </div>
            <div class="grid grid-cols-2 gap-3 p-4 rounded-xl border border-card-border text-xs">
                <div><div class="text-text-secondary">Customer</div><div class="font-semibold mt-0.5">${r.customer}</div></div>
                <div><div class="text-text-secondary">Telepon</div><div class="font-semibold mt-0.5">${r.phone}</div></div>
                <div><div class="text-text-secondary">Kendaraan</div><div class="font-semibold mt-0.5">${r.vehicle}</div></div>
                <div><div class="text-text-secondary">Nopol / Kode</div><div class="font-mono font-semibold mt-0.5">${r.plate}</div></div>
                <div><div class="text-text-secondary">Mulai</div><div class="font-medium mt-0.5">${r.pickup}</div></div>
                <div><div class="text-text-secondary">Kembali</div><div class="font-medium mt-0.5">${r.return}</div></div>
            </div>
            <div class="space-y-2">
                <div class="text-xs font-bold uppercase tracking-wider text-text-secondary">Syarat Serah Terima</div>
                ${badgeCheck(r.doc_ready, 'Verifikasi Dokumen e-KTP & SIM A')}
                ${badgeCheck(r.pay_ready, 'Pembayaran Terverifikasi Lunas')}
                ${badgeCheck(r.pre_insp_ready, 'Pemeriksaan Awal (Pre-Rental Inspection)')}
            </div>
            ${actionForm}
            <div class="pt-2">
                <a href="${r.booking_url}" class="tm-btn-secondary w-full text-xs">Lihat Detail Booking</a>
            </div>
        `;
        TripMateAdmin.openDrawer('rentalOpsDrawer');
    }
</script>
@endpush
