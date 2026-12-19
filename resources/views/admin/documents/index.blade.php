@extends('layouts.admin')

@section('title', 'Verifikasi Dokumen — TripMate Automotive Admin')
@section('page_title', 'Verifikasi Dokumen')
@section('page_subtitle', 'Tinjau dan verifikasi identitas e-KTP serta SIM A pelanggan sebelum serah terima unit')

@section('content')
<!-- 4 KPI Cards -->
<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-3 mb-3">
    <x-admin.kpi-card label="Menunggu Verifikasi" :value="$summary['pending']" icon="pending_actions" icon-bg="bg-badge-amber-bg text-badge-amber-text" />
    <x-admin.kpi-card label="Dokumen Terverifikasi" :value="$summary['verified']" icon="verified_user" icon-bg="bg-badge-emerald-bg text-badge-emerald-text" />
    <x-admin.kpi-card label="Dokumen Ditolak" :value="$summary['rejected']" icon="gpp_bad" icon-bg="bg-badge-red-bg text-badge-red-text" />
    <x-admin.kpi-card label="Pelanggan Terverifikasi Penuh" :value="$summary['total_customers_verified']" icon="how_to_reg" icon-bg="bg-primary-subtle text-primary" />
</div>

<!-- Filter Bar -->
<form method="GET" action="{{ route('admin.documents.index') }}" class="tm-card p-4 mb-3 flex flex-col lg:flex-row items-stretch lg:items-center gap-3">
    <div class="relative flex-1">
        <span class="material-symbols-outlined text-[18px] text-text-secondary absolute left-3.5 top-1/2 -translate-y-1/2">search</span>
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari Nama Customer, NIK, atau ID Booking..." class="tm-input pl-10 h-10">
    </div>
    <select name="doc_type" class="tm-select lg:w-44 h-10">
        <option value="">Semua Jenis Dokumen</option>
        <option value="ktp" @selected(request('doc_type') === 'ktp')>e-KTP</option>
        <option value="sim" @selected(request('doc_type') === 'sim')>SIM A</option>
    </select>
    <select name="status" class="tm-select lg:w-48 h-10">
        <option value="">Semua Status</option>
        <option value="pending" @selected(request('status') === 'pending')>Menunggu Verifikasi</option>
        <option value="verified" @selected(request('status') === 'verified')>Terverifikasi</option>
        <option value="rejected" @selected(request('status') === 'rejected')>Ditolak</option>
    </select>
    <div class="flex items-center gap-2">
        <button type="submit" class="tm-btn-primary h-10 px-4 text-xs">Filter</button>
        @if(request()->hasAny(['search', 'doc_type', 'status']))
            <a href="{{ route('admin.documents.index') }}" class="tm-btn-secondary h-10 px-3.5 text-xs">Reset Filter</a>
        @endif
    </div>
</form>

<!-- Document Verification Table -->
<section class="tm-card overflow-hidden">
    @if($documents->isEmpty())
        <x-admin.empty-state icon="verified_user" title="Dokumen tidak ditemukan" description="Belum ada berkas KTP/SIM pelanggan yang perlu ditinjau sesuai filter saat ini." />
    @else
        <div class="overflow-x-auto overflow-y-auto max-h-[480px]">
            <table class="tm-table min-w-[880px]">
                <thead class="sticky top-0 z-10">
                    <tr>
                        <th>Customer</th>
                        <th>ID Booking Terakhir</th>
                        <th>Jenis Dokumen</th>
                        <th>Tanggal Upload</th>
                        <th>Preview Dokumen</th>
                        <th>Status Verifikasi</th>
                        <th class="text-right">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($documents as $doc)
                        @php
                            $tone = match($doc->status) {
                                'verified' => 'emerald',
                                'pending' => 'amber',
                                'rejected' => 'red',
                                default => 'gray',
                            };
                            $label = match($doc->status) {
                                'verified' => 'Terverifikasi',
                                'pending' => 'Menunggu Review',
                                'rejected' => 'Ditolak',
                                default => 'Belum Unggah',
                            };
                            $payload = [
                                'customer' => $doc->user->name,
                                'email' => $doc->user->email,
                                'nik' => $doc->user->nik ?: '-',
                                'sim_number' => $doc->user->sim_number ?: '-',
                                'type' => $doc->type_label,
                                'status' => $doc->status,
                                'status_label' => $label,
                                'preview_url' => $doc->preview_url,
                                'verify_url' => route('admin.documents.verify', [$doc->user, $doc->type]),
                                'reject_url' => route('admin.documents.reject', [$doc->user, $doc->type]),
                                'reason' => $doc->rejection_reason,
                            ];
                        @endphp
                        <tr>
                            <td>
                                <div class="font-semibold text-text-primary">{{ $doc->user->name }}</div>
                                <div class="text-[11px] text-text-secondary">{{ $doc->user->email }}</div>
                            </td>
                            <td class="font-mono text-xs font-semibold text-text-primary">{{ $doc->booking_code }}</td>
                            <td>
                                <span class="px-2.5 py-1 rounded-full bg-app-bg border border-card-border text-xs font-semibold text-text-primary">
                                    {{ $doc->type_label }}
                                </span>
                            </td>
                            <td class="text-xs text-text-secondary whitespace-nowrap">
                                {{ $doc->uploaded_at?->translatedFormat('d M Y, H:i') }} WIB
                            </td>
                            <td>
                                @if($doc->preview_url)
                                    <button type="button" onclick='openDocPreview(@json($payload))'
                                            class="inline-flex items-center gap-1.5 text-xs font-semibold text-primary hover:underline">
                                        <span class="material-symbols-outlined text-[16px]">image</span>
                                        Lihat Dokumen
                                    </button>
                                @else
                                    <span class="text-xs text-text-secondary">Tidak ada file</span>
                                @endif
                            </td>
                            <td>
                                <x-admin.status-badge :tone="$tone" dot>{{ $label }}</x-admin.status-badge>
                            </td>
                            <td class="text-right">
                                <div class="inline-flex items-center justify-end gap-1">
                                    <button type="button" onclick='openDocPreview(@json($payload))'
                                            class="tm-action-icon-btn hover:bg-app-bg hover:text-text-primary cursor-pointer"
                                            title="Lihat Detail Dokumen"
                                            aria-label="Lihat Detail Dokumen">
                                        <span class="material-symbols-outlined" style="font-size:15px;width:15px;height:15px;line-height:15px;">visibility</span>
                                    </button>
                                    @if($doc->status !== 'verified')
                                        <form action="{{ route('admin.documents.verify', [$doc->user, $doc->type]) }}" method="POST">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit"
                                                    class="tm-action-icon-btn tm-action-verify-btn cursor-pointer"
                                                    title="Verifikasi Dokumen"
                                                    aria-label="Verifikasi Dokumen">
                                                <span class="material-symbols-outlined" style="font-size:15px;width:15px;height:15px;line-height:15px;">check</span>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="px-6 py-3.5 border-t border-card-border bg-[#FAFBFD] flex flex-wrap items-center justify-between gap-3 text-xs text-text-secondary">
            <span>Menampilkan {{ $documents->firstItem() ?? 0 }}–{{ $documents->lastItem() ?? 0 }} dari {{ $documents->total() }} dokumen</span>
            <div>{{ $documents->onEachSide(1)->links() }}</div>
        </div>
    @endif
</section>

<!-- Modal Preview & Verifikasi Dokumen -->
<x-admin.modal id="docPreviewModal" title="Preview Dokumen Pelanggan" width="max-w-2xl">
    <div id="docModalBody" class="space-y-4"></div>
</x-admin.modal>
@endsection

@push('scripts')
<script>
    const csrfDoc = document.querySelector('meta[name="csrf-token"]').content;

    function openDocPreview(d) {
        const imgHtml = d.preview_url
            ? `<img src="${d.preview_url}" alt="${d.type}" class="w-full max-h-80 object-contain rounded-xl border border-card-border bg-app-bg">`
            : `<div class="p-8 rounded-xl bg-app-bg border border-dashed border-card-border text-center text-xs text-text-secondary">File gambar dokumen belum tersedia.</div>`;

        const reasonNote = d.reason
            ? `<div class="p-3 rounded-lg bg-danger-bg text-[#991B1B] text-xs"><strong>Catatan Penolakan Terakhir:</strong> ${d.reason}</div>`
            : '';

        document.getElementById('docModalBody').innerHTML = `
            <div class="grid grid-cols-2 gap-3 p-4 rounded-xl bg-app-bg border border-card-border text-xs">
                <div><div class="text-text-secondary">Pelanggan</div><div class="font-semibold text-text-primary mt-0.5">${d.customer}</div></div>
                <div><div class="text-text-secondary">Jenis Dokumen</div><div class="font-semibold text-text-primary mt-0.5">${d.type} (${d.status_label})</div></div>
                <div><div class="text-text-secondary">NIK</div><div class="font-mono font-semibold mt-0.5">${d.nik}</div></div>
                <div><div class="text-text-secondary">Nomor SIM</div><div class="font-mono font-semibold mt-0.5">${d.sim_number}</div></div>
            </div>
            ${imgHtml}
            ${reasonNote}
            <div class="pt-3 border-t border-card-border grid grid-cols-1 sm:grid-cols-2 gap-3 items-end">
                <form action="${d.reject_url}" method="POST" class="space-y-2">
                    <input type="hidden" name="_token" value="${csrfDoc}">
                    <input type="hidden" name="_method" value="PATCH">
                    <label class="tm-label">Alasan Penolakan</label>
                    <input type="text" name="reason" required placeholder="Contoh: Foto KTP buram atau masa berlaku SIM A sudah habis..." class="tm-input text-xs">
                    <button type="submit" class="tm-btn-danger w-full text-xs">Tolak Dokumen</button>
                </form>
                <form action="${d.verify_url}" method="POST">
                    <input type="hidden" name="_token" value="${csrfDoc}">
                    <input type="hidden" name="_method" value="PATCH">
                    <button type="submit" class="tm-btn-primary w-full text-xs h-10">
                        <span class="material-symbols-outlined text-[18px]">verified_user</span>
                        Verifikasi Dokumen
                    </button>
                </form>
            </div>
        `;
        TripMateAdmin.openModal('docPreviewModal');
    }
</script>
@endpush
