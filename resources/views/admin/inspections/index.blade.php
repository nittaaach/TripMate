@extends('layouts.admin')

@section('title', 'Inspeksi & Kerusakan — TripMate Automotive Admin')
@section('page_title', 'Inspeksi & Kerusakan')
@section('page_subtitle', 'Pemeriksaan kondisi armada sebelum serah terima, saat pengembalian, dan estimasi kerusakan')

@section('topbar_actions')
    <button type="button" onclick="TripMateAdmin.openModal('createInspectionModal')" class="tm-btn-primary text-xs">
        <span class="material-symbols-outlined text-[18px]">fact_check</span>
        Catat Inspeksi Baru
    </button>
@endsection

@section('content')
<!-- KPI Summary -->
<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-3 mb-3">
    <x-admin.kpi-card label="Total Inspeksi" :value="$summary['total']" icon="fact_check" icon-bg="bg-primary-subtle text-primary" />
    <x-admin.kpi-card label="Kondisi Baik" :value="$summary['good']" icon="verified" icon-bg="bg-badge-emerald-bg text-badge-emerald-text" />
    <x-admin.kpi-card label="Perlu Perhatian" :value="$summary['attention']" icon="warning" icon-bg="bg-badge-amber-bg text-badge-amber-text" />
    <x-admin.kpi-card label="Temuan Kerusakan" :value="$summary['damaged']" icon="car_crash" icon-bg="bg-badge-red-bg text-badge-red-text" />
</div>

<!-- Tabs -->
<div class="flex flex-wrap items-center gap-2 mb-4">
    <a href="{{ route('admin.inspections.index', ['tab' => 'pre_rental']) }}"
       class="px-4 py-2 rounded-lg text-xs font-semibold {{ $tab === 'pre_rental' ? 'bg-primary text-white shadow-xs' : 'bg-white border border-card-border text-text-secondary hover:text-text-primary' }}">
        Pemeriksaan Awal
    </a>
    <a href="{{ route('admin.inspections.index', ['tab' => 'post_rental']) }}"
       class="px-4 py-2 rounded-lg text-xs font-semibold {{ $tab === 'post_rental' ? 'bg-primary text-white shadow-xs' : 'bg-white border border-card-border text-text-secondary hover:text-text-primary' }}">
        Pemeriksaan Pengembalian
    </a>
    <a href="{{ route('admin.inspections.index', ['tab' => 'all']) }}"
       class="px-4 py-2 rounded-lg text-xs font-semibold {{ $tab === 'all' ? 'bg-primary text-white shadow-xs' : 'bg-white border border-card-border text-text-secondary hover:text-text-primary' }}">
        Riwayat Pemeriksaan
    </a>
</div>

<!-- Filter Bar -->
<form method="GET" action="{{ route('admin.inspections.index') }}" class="tm-card p-4 mb-3 flex flex-col lg:flex-row items-stretch lg:items-center gap-3">
    <input type="hidden" name="tab" value="{{ $tab }}">
    <div class="relative flex-1">
        <span class="material-symbols-outlined text-[18px] text-text-secondary absolute left-3.5 top-1/2 -translate-y-1/2">search</span>
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari ID Inspeksi, ID Rental, Kendaraan, atau Customer..." class="tm-input pl-10 h-10">
    </div>
    <select name="condition" class="tm-select lg:w-48 h-10">
        <option value="">Semua Hasil Pemeriksaan</option>
        <option value="good" @selected(request('condition') === 'good')>Baik</option>
        <option value="attention" @selected(request('condition') === 'attention')>Perlu Perhatian</option>
        <option value="damaged" @selected(request('condition') === 'damaged')>Rusak</option>
    </select>
    <div class="flex items-center gap-2">
        <button type="submit" class="tm-btn-primary h-10 px-4 text-xs">Filter</button>
        @if(request()->hasAny(['search', 'condition']))
            <a href="{{ route('admin.inspections.index', ['tab' => $tab]) }}" class="tm-btn-secondary h-10 px-3.5 text-xs">Reset Filter</a>
        @endif
    </div>
</form>

<!-- Inspections Table -->
<section class="tm-card overflow-hidden">
    @if($inspections->isEmpty())
        <x-admin.empty-state icon="fact_check" title="Belum ada catatan inspeksi" description="Catat hasil pemeriksaan awal atau pengembalian armada untuk dokumentasi kondisi unit.">
            <button type="button" onclick="TripMateAdmin.openModal('createInspectionModal')" class="tm-btn-primary text-xs">Catat Inspeksi Pertama</button>
        </x-admin.empty-state>
    @else
        <div class="overflow-x-auto overflow-y-auto max-h-[480px]">
            <table class="tm-table min-w-[980px]">
                <thead class="sticky top-0 z-10">
                    <tr>
                        <th>ID Inspeksi</th>
                        <th>ID Rental</th>
                        <th>Customer</th>
                        <th>Kendaraan</th>
                        <th>Jenis Pemeriksaan</th>
                        <th>Tanggal Pemeriksaan</th>
                        <th>Hasil Pemeriksaan</th>
                        <th>Status</th>
                        <th class="text-right">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($inspections as $ins)
                        @php
                            $condTone = match($ins->overall_condition) {
                                'good' => 'emerald',
                                'attention' => 'amber',
                                default => 'red',
                            };
                            $stTone = match($ins->status) {
                                'completed' => 'green',
                                'needs_action' => 'red',
                                default => 'amber',
                            };
                            $insPayload = [
                                'code' => $ins->inspection_code,
                                'rental' => $ins->booking?->rental_code ?? '-',
                                'booking' => $ins->booking?->booking_code ?? '-',
                                'customer' => $ins->booking?->user?->name ?? '-',
                                'vehicle' => trim(($ins->vehicle?->brand ?? '') . ' ' . ($ins->vehicle?->model ?? '')),
                                'type' => $ins->type_label,
                                'date' => $ins->inspected_at?->translatedFormat('d M Y, H:i') . ' WIB',
                                'condition' => $ins->condition_label,
                                'status' => $ins->status,
                                'status_label' => $ins->status_label,
                                'odometer' => $ins->odometer_km ? number_format($ins->odometer_km, 0, ',', '.') . ' km' : '-',
                                'fuel' => $ins->fuel_level ?: '-',
                                'cost' => (int) $ins->estimated_damage_cost,
                                'cost_formatted' => 'Rp ' . number_format((float) $ins->estimated_damage_cost, 0, ',', '.'),
                                'notes' => $ins->notes ?: 'Tidak ada catatan tambahan.',
                                'checklist' => $ins->checklist ?? [],
                                'photos' => $ins->photos->map(fn ($p) => $p->photo_url)->values(),
                                'update_url' => route('admin.inspections.status', $ins),
                            ];
                        @endphp
                        <tr>
                            <td class="font-mono font-bold text-xs text-text-primary whitespace-nowrap">{{ $ins->inspection_code }}</td>
                            <td class="font-mono text-xs text-primary font-semibold whitespace-nowrap">{{ $ins->booking?->rental_code ?? '-' }}</td>
                            <td class="font-semibold text-text-primary">{{ $ins->booking?->user?->name ?? '-' }}</td>
                            <td>
                                <div class="font-medium text-text-primary">{{ $ins->vehicle?->brand }} {{ $ins->vehicle?->model }}</div>
                                <div class="text-[11px] font-mono text-text-secondary">{{ $ins->vehicle?->license_plate ?: $ins->vehicle?->vehicle_code }}</div>
                            </td>
                            <td class="text-xs text-text-secondary">{{ $ins->type_label }}</td>
                            <td class="text-xs text-text-secondary whitespace-nowrap">{{ $ins->inspected_at?->translatedFormat('d M Y, H:i') }}</td>
                            <td><x-admin.status-badge :tone="$condTone" dot>{{ $ins->condition_label }}</x-admin.status-badge></td>
                            <td><x-admin.status-badge :tone="$stTone">{{ $ins->status_label }}</x-admin.status-badge></td>
                            <td class="text-right">
                                <button type="button" onclick='openInspectionDrawer(@json($insPayload))'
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
            <span>Menampilkan {{ $inspections->firstItem() ?? 0 }}–{{ $inspections->lastItem() ?? 0 }} dari {{ $inspections->total() }} inspeksi</span>
            <div>{{ $inspections->onEachSide(1)->links() }}</div>
        </div>
    @endif
</section>

<!-- Modal Catat Inspeksi Baru -->
<x-admin.modal id="createInspectionModal" title="Catat Inspeksi & Kondisi Unit" width="max-w-2xl">
    <form action="{{ route('admin.inspections.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
        @csrf
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div class="sm:col-span-2">
                <label class="tm-label">Pilih Rental / Booking *</label>
                <select name="booking_id" required class="tm-select">
                    <option value="">-- Pilih Booking --</option>
                    @foreach($eligibleBookings as $eb)
                        <option value="{{ $eb->id }}">
                            {{ $eb->rental_code }} ({{ $eb->booking_code }}) — {{ $eb->user?->name }} — {{ $eb->vehicle?->brand }} {{ $eb->vehicle?->model }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="tm-label">Jenis Pemeriksaan *</label>
                <select name="type" required class="tm-select">
                    <option value="pre_rental">Pemeriksaan Awal (Pre-Rental)</option>
                    <option value="post_rental">Pemeriksaan Pengembalian (Post-Rental)</option>
                </select>
            </div>
            <div>
                <label class="tm-label">Hasil Keseluruhan *</label>
                <select name="overall_condition" required class="tm-select">
                    <option value="good">Baik</option>
                    <option value="attention">Perlu Perhatian</option>
                    <option value="damaged">Rusak</option>
                </select>
            </div>
            <div>
                <label class="tm-label">Odometer (km)</label>
                <input type="number" name="odometer_km" min="0" placeholder="Contoh: 25100" class="tm-input">
            </div>
            <div>
                <label class="tm-label">Level BBM</label>
                <select name="fuel_level" class="tm-select">
                    <option value="Full (100%)">Full (100%)</option>
                    <option value="3/4 (75%)">3/4 (75%)</option>
                    <option value="1/2 (50%)">1/2 (50%)</option>
                    <option value="1/4 (25%)">1/4 (25%)</option>
                </select>
            </div>
        </div>

        <div>
            <div class="tm-label">Checklist Komponen Kendaraan</div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5 p-3.5 rounded-xl bg-app-bg border border-card-border">
                @foreach($checklistItems as $cKey => $cLabel)
                    <div class="flex items-center justify-between gap-2 text-xs">
                        <span class="font-medium text-text-primary">{{ $cLabel }}</span>
                        <select name="checklist[{{ $cKey }}]" class="tm-select w-32 py-1 text-xs">
                            <option value="Baik">Baik</option>
                            <option value="Perlu Perhatian">Perhatian</option>
                            <option value="Rusak">Rusak</option>
                        </select>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="tm-label">Estimasi Biaya Kerusakan (Rp)</label>
                <input type="number" name="estimated_damage_cost" value="0" min="0" class="tm-input">
            </div>
            <div>
                <label class="tm-label">Upload Foto Bukti (Multiple)</label>
                <input type="file" name="photos[]" accept="image/*" multiple class="tm-input py-2 text-xs">
            </div>
        </div>

        <div>
            <label class="tm-label">Catatan Inspeksi</label>
            <textarea name="notes" rows="3" placeholder="Tambahkan catatan inspeksi..." class="tm-textarea"></textarea>
        </div>

        <div class="flex justify-end gap-2.5 pt-2">
            <button type="button" onclick="TripMateAdmin.closeModal('createInspectionModal')" class="tm-btn-secondary text-xs">Batal</button>
            <button type="submit" class="tm-btn-primary text-xs">Simpan Inspeksi</button>
        </div>
    </form>
</x-admin.modal>

<!-- Detail Inspeksi Drawer -->
<x-admin.drawer id="inspectionDetailDrawer" title="Detail Inspeksi Armada" subtitle="Hasil checklist komponen, foto bukti, dan estimasi biaya perbaikan">
    <div id="inspectionDrawerBody" class="space-y-4"></div>
</x-admin.drawer>
@endsection

@push('scripts')
<script>
    const csrfIns = document.querySelector('meta[name="csrf-token"]').content;
    const checklistLabels = @json($checklistItems);

    function openInspectionDrawer(i) {
        const checklistRows = Object.entries(i.checklist || {}).map(([k, v]) => `
            <div class="flex items-center justify-between py-1.5 border-b border-card-border/60 last:border-0 text-xs">
                <span class="text-text-secondary">${checklistLabels[k] || k}</span>
                <span class="font-bold ${v === 'Baik' ? 'text-primary' : (v === 'Rusak' ? 'text-danger' : 'text-warning')}">${v}</span>
            </div>
        `).join('') || '<div class="text-xs text-text-secondary">Tidak ada data checklist.</div>';

        const photosHtml = (i.photos || []).length
            ? `<div class="grid grid-cols-2 gap-2">${i.photos.map(u => `<a href="${u}" target="_blank"><img src="${u}" class="w-full h-28 object-cover rounded-lg border border-card-border"></a>`).join('')}</div>`
            : `<p class="text-xs text-text-secondary">Belum ada foto bukti diunggah.</p>`;

        document.getElementById('inspectionDrawerBody').innerHTML = `
            <div class="p-4 rounded-xl bg-app-bg border border-card-border flex items-center justify-between">
                <div>
                    <div class="font-mono font-bold text-base text-text-primary">${i.code}</div>
                    <div class="text-xs text-text-secondary">${i.type} • ${i.date}</div>
                </div>
                <span class="px-3 py-1 rounded-full bg-primary-subtle text-primary text-xs font-bold">${i.condition}</span>
            </div>
            <div class="grid grid-cols-2 gap-3 p-4 rounded-xl border border-card-border text-xs">
                <div><div class="text-text-secondary">Rental / Booking</div><div class="font-mono font-bold text-primary mt-0.5">${i.rental}</div></div>
                <div><div class="text-text-secondary">Customer</div><div class="font-semibold mt-0.5">${i.customer}</div></div>
                <div><div class="text-text-secondary">Kendaraan</div><div class="font-semibold mt-0.5">${i.vehicle}</div></div>
                <div><div class="text-text-secondary">Odometer / BBM</div><div class="font-semibold mt-0.5">${i.odometer} • ${i.fuel}</div></div>
                <div class="col-span-2 pt-2 border-t border-card-border flex justify-between">
                    <span class="text-text-secondary font-semibold">Estimasi Biaya Kerusakan</span>
                    <span class="font-headline font-bold text-danger">${i.cost_formatted}</span>
                </div>
            </div>
            <div class="p-4 rounded-xl border border-card-border">
                <div class="text-xs font-bold uppercase tracking-wider text-text-secondary mb-2">Hasil Checklist</div>
                ${checklistRows}
            </div>
            <div>
                <div class="text-xs font-bold uppercase tracking-wider text-text-secondary mb-2">Foto Dokumentasi</div>
                ${photosHtml}
            </div>
            <form action="${i.update_url}" method="POST" class="pt-4 border-t border-card-border space-y-3">
                <input type="hidden" name="_token" value="${csrfIns}">
                <input type="hidden" name="_method" value="PATCH">
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="tm-label">Status Inspeksi</label>
                        <select name="status" class="tm-select text-xs">
                            <option value="pending" ${i.status === 'pending' ? 'selected' : ''}>Menunggu</option>
                            <option value="completed" ${i.status === 'completed' ? 'selected' : ''}>Selesai</option>
                            <option value="needs_action" ${i.status === 'needs_action' ? 'selected' : ''}>Butuh Tindak Lanjut</option>
                        </select>
                    </div>
                    <div>
                        <label class="tm-label">Estimasi Biaya (Rp)</label>
                        <input type="number" name="estimated_damage_cost" value="${i.cost}" min="0" class="tm-input text-xs">
                    </div>
                </div>
                <button type="submit" class="tm-btn-primary w-full text-xs">Perbarui Inspeksi</button>
            </form>
        `;
        TripMateAdmin.openDrawer('inspectionDetailDrawer');
    }
</script>
@endpush
