@extends('layouts.admin')

@section('title', 'Data Pelanggan — TripMate Automotive Admin')
@section('page_title', 'Data Pelanggan')
@section('page_subtitle', 'Kelola profil pelanggan, status verifikasi identitas, dan riwayat transaksi penyewaan')

@section('content')
<!-- 4 KPI Cards -->
<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-3 mb-3">
    <x-admin.kpi-card label="Total Pelanggan" :value="$summary['total']" icon="group" icon-bg="bg-primary-subtle text-primary" />
    <x-admin.kpi-card label="Akun Aktif" :value="$summary['active']" icon="check_circle" icon-bg="bg-badge-emerald-bg text-badge-emerald-text" />
    <x-admin.kpi-card label="Identitas Terverifikasi" :value="$summary['verified']" icon="verified_user" icon-bg="bg-badge-blue-bg text-badge-blue-text" />
    <x-admin.kpi-card label="Akun Nonaktif" :value="$summary['inactive']" icon="person_off" icon-bg="bg-badge-gray-bg text-badge-gray-text" />
</div>

<!-- Filter Bar -->
<form method="GET" action="{{ route('admin.customers.index') }}" class="tm-card p-4 mb-3 flex flex-col lg:flex-row items-stretch lg:items-center gap-3">
    <div class="relative flex-1">
        <span class="material-symbols-outlined text-[18px] text-text-secondary absolute left-3.5 top-1/2 -translate-y-1/2">search</span>
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama, email, atau nomor telepon..." class="tm-input pl-10 h-10">
    </div>
    <select name="status" class="tm-select lg:w-44 h-10">
        <option value="">Semua Status Akun</option>
        <option value="active" @selected(request('status') === 'active')>Aktif</option>
        <option value="inactive" @selected(request('status') === 'inactive')>Nonaktif</option>
    </select>
    <select name="verification" class="tm-select lg:w-48 h-10">
        <option value="">Semua Verifikasi</option>
        <option value="verified" @selected(request('verification') === 'verified')>KTP &amp; SIM Terverifikasi</option>
        <option value="unverified" @selected(request('verification') === 'unverified')>Belum Lengkap</option>
    </select>
    <div class="flex items-center gap-2">
        <button type="submit" class="tm-btn-primary h-10 px-4 text-xs">Filter</button>
        @if(request()->hasAny(['search', 'status', 'verification']))
            <a href="{{ route('admin.customers.index') }}" class="tm-btn-secondary h-10 px-3.5 text-xs">Reset Filter</a>
        @endif
    </div>
</form>

<!-- Customers Table -->
<section class="tm-card overflow-hidden">
    @if($customers->isEmpty())
        <x-admin.empty-state icon="group" title="Pelanggan tidak ditemukan" description="Belum ada akun pelanggan terdaftar atau tidak cocok dengan filter." />
    @else
        <div class="overflow-x-auto overflow-y-auto max-h-[480px]">
            <table class="tm-table min-w-[920px]">
                <thead class="sticky top-0 z-10">
                    <tr>
                        <th>Customer</th>
                        <th>Email</th>
                        <th>Nomor Telepon</th>
                        <th>Total Booking</th>
                        <th>Total Transaksi</th>
                        <th>Tanggal Bergabung</th>
                        <th>Status Akun</th>
                        <th class="text-right">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($customers as $customer)
                        @php
                            $custPayload = [
                                'name' => $customer->name,
                                'code' => $customer->customer_code,
                                'email' => $customer->email,
                                'phone' => $customer->phone ?: '-',
                                'city' => trim(($customer->city ?? '') . ' ' . ($customer->province ?? '')) ?: '-',
                                'ktp_status' => ucfirst($customer->ktp_status ?? 'unverified'),
                                'sim_status' => ucfirst($customer->sim_status ?? 'unverified'),
                                'is_active' => (bool) $customer->is_active,
                                'bookings_count' => $customer->bookings_count,
                                'total_spent' => 'Rp ' . number_format((float) ($customer->total_spent ?? 0), 0, ',', '.'),
                                'joined' => $customer->created_at?->translatedFormat('d M Y'),
                                'toggle_url' => route('admin.customers.toggle-active', $customer),
                                'recent_bookings' => $customer->bookings->map(fn ($b) => [
                                    'code' => $b->booking_code,
                                    'vehicle' => trim(($b->vehicle?->brand ?? '') . ' ' . ($b->vehicle?->model ?? '')),
                                    'status' => $b->status->label(),
                                    'total' => 'Rp ' . number_format((float) $b->total_amount, 0, ',', '.'),
                                    'url' => route('admin.bookings.show', $b),
                                ])->values(),
                            ];
                        @endphp
                        <tr>
                            <td>
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 rounded-full bg-primary-subtle text-primary font-headline font-bold text-xs flex items-center justify-center shrink-0">
                                        {{ $customer->initials }}
                                    </div>
                                    <div>
                                        <div class="font-semibold text-text-primary">{{ $customer->name }}</div>
                                        <div class="text-[11px] font-mono text-text-secondary">{{ $customer->customer_code }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="text-xs text-text-secondary">{{ $customer->email }}</td>
                            <td class="text-xs text-text-secondary whitespace-nowrap">{{ $customer->phone ?: '—' }}</td>
                            <td class="font-semibold text-text-primary">{{ $customer->bookings_count }}</td>
                            <td class="font-headline font-bold text-text-primary whitespace-nowrap">
                                Rp {{ number_format((float) ($customer->total_spent ?? 0), 0, ',', '.') }}
                            </td>
                            <td class="text-xs text-text-secondary whitespace-nowrap">{{ $customer->created_at?->translatedFormat('d M Y') }}</td>
                            <td>
                                <x-admin.status-badge :tone="$customer->is_active ? 'emerald' : 'gray'" dot>
                                    {{ $customer->is_active ? 'Aktif' : 'Nonaktif' }}
                                </x-admin.status-badge>
                            </td>
                            <td class="text-right">
                                <div class="inline-flex items-center justify-end gap-1">
                                    <button type="button" onclick='openCustomerDrawer(@json($custPayload))'
                                            class="tm-action-icon-btn hover:bg-app-bg hover:text-text-primary" title="Lihat Detail">
                                        <span class="material-symbols-outlined">visibility</span>
                                    </button>
                                    <form action="{{ route('admin.customers.toggle-active', $customer) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="tm-action-icon-btn hover:bg-app-bg {{ $customer->is_active ? 'hover:text-danger' : 'hover:text-primary' }}"
                                                title="{{ $customer->is_active ? 'Nonaktifkan Akun' : 'Aktifkan Akun' }}">
                                            <span class="material-symbols-outlined">{{ $customer->is_active ? 'person_off' : 'check_circle' }}</span>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="px-6 py-3.5 border-t border-card-border bg-[#FAFBFD] flex flex-wrap items-center justify-between gap-3 text-xs text-text-secondary">
            <span>Menampilkan {{ $customers->firstItem() ?? 0 }}–{{ $customers->lastItem() ?? 0 }} dari {{ $customers->total() }} pelanggan</span>
            <div>{{ $customers->onEachSide(1)->links() }}</div>
        </div>
    @endif
</section>

<!-- Detail Pelanggan Drawer -->
<x-admin.drawer id="customerDetailDrawer" title="Detail Pelanggan" subtitle="Informasi identitas, status verifikasi, dan riwayat penyewaan">
    <div id="customerDrawerBody" class="space-y-5"></div>
</x-admin.drawer>
@endsection

@push('scripts')
<script>
    const csrfCust = document.querySelector('meta[name="csrf-token"]').content;

    function openCustomerDrawer(c) {
        const bookingsHtml = c.recent_bookings.length
            ? c.recent_bookings.map(b => `
                <a href="${b.url}" class="block p-3 rounded-xl border border-card-border hover:bg-app-bg transition-colors">
                    <div class="flex items-center justify-between text-xs">
                        <span class="font-mono font-bold text-primary">${b.code}</span>
                        <span class="font-semibold text-text-primary">${b.total}</span>
                    </div>
                    <div class="flex items-center justify-between text-[11px] text-text-secondary mt-1">
                        <span>${b.vehicle}</span>
                        <span>${b.status}</span>
                    </div>
                </a>
            `).join('')
            : `<p class="text-xs text-text-secondary">Pelanggan ini belum memiliki riwayat booking.</p>`;

        document.getElementById('customerDrawerBody').innerHTML = `
            <div class="p-4 rounded-xl bg-app-bg border border-card-border flex items-center justify-between">
                <div>
                    <div class="font-headline font-bold text-base text-text-primary">${c.name}</div>
                    <div class="text-xs font-mono text-text-secondary">${c.code} • Bergabung ${c.joined}</div>
                </div>
                <span class="px-2.5 py-1 rounded-full text-xs font-bold ${c.is_active ? 'bg-badge-emerald-bg text-badge-emerald-text' : 'bg-badge-gray-bg text-badge-gray-text'}">
                    ${c.is_active ? 'Aktif' : 'Nonaktif'}
                </span>
            </div>
            <div class="grid grid-cols-2 gap-3 p-4 rounded-xl border border-card-border text-xs">
                <div><div class="text-text-secondary">Email</div><div class="font-semibold mt-0.5 break-all">${c.email}</div></div>
                <div><div class="text-text-secondary">Telepon</div><div class="font-semibold mt-0.5">${c.phone}</div></div>
                <div><div class="text-text-secondary">Status KTP</div><div class="font-semibold mt-0.5">${c.ktp_status}</div></div>
                <div><div class="text-text-secondary">Status SIM A</div><div class="font-semibold mt-0.5">${c.sim_status}</div></div>
                <div><div class="text-text-secondary">Total Booking</div><div class="font-bold text-text-primary mt-0.5">${c.bookings_count} Reservasi</div></div>
                <div><div class="text-text-secondary">Total Transaksi</div><div class="font-headline font-bold text-primary mt-0.5">${c.total_spent}</div></div>
            </div>
            <div class="space-y-2">
                <div class="text-xs font-bold uppercase tracking-wider text-text-secondary">Riwayat Booking Terbaru</div>
                <div class="space-y-2">${bookingsHtml}</div>
            </div>
            <form action="${c.toggle_url}" method="POST" class="pt-3 border-t border-card-border">
                <input type="hidden" name="_token" value="${csrfCust}">
                <input type="hidden" name="_method" value="PATCH">
                <button type="submit" class="${c.is_active ? 'tm-btn-danger' : 'tm-btn-primary'} w-full text-xs">
                    ${c.is_active ? 'Nonaktifkan Akun Pelanggan' : 'Aktifkan Akun Pelanggan'}
                </button>
            </form>
        `;
        TripMateAdmin.openDrawer('customerDetailDrawer');
    }
</script>
@endpush
