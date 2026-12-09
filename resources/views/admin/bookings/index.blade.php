@extends('layouts.admin')

@section('title', 'Booking Management — TripMate Automotive Admin')
@section('page_title', 'Booking Management')
@section('page_subtitle', 'Kelola antrean reservasi pelanggan, persetujuan booking, dan status penyewaan')

@section('content')
<!-- KPI Summary -->
<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-3 mb-3">
    <x-admin.kpi-card label="Total Booking" :value="$summary['total']" icon="calendar_month" icon-bg="bg-primary-subtle text-primary" />
    <x-admin.kpi-card label="Menunggu Persetujuan" :value="$summary['pending']" icon="pending_actions" icon-bg="bg-badge-amber-bg text-badge-amber-text" />
    <x-admin.kpi-card label="Terkonfirmasi" :value="$summary['confirmed']" icon="check_circle" icon-bg="bg-badge-blue-bg text-badge-blue-text" />
    <x-admin.kpi-card label="Rental Berlangsung" :value="$summary['ongoing']" icon="directions_car" icon-bg="bg-badge-emerald-bg text-badge-emerald-text" />
</div>

<!-- Filter Bar -->
<form method="GET" action="{{ route('admin.bookings.index') }}" class="tm-card p-4 mb-3 flex flex-col lg:flex-row items-stretch lg:items-center gap-3">
    <div class="relative flex-1">
        <span class="material-symbols-outlined text-[18px] text-text-secondary absolute left-3.5 top-1/2 -translate-y-1/2">search</span>
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari ID Booking atau Nama Customer..." class="tm-input pl-10 h-10">
    </div>
    <select name="status" class="tm-select lg:w-52 h-10">
        <option value="">Semua Status Booking</option>
        @foreach(\App\Enums\BookingStatus::cases() as $st)
            <option value="{{ $st->value }}" @selected(request('status') === $st->value)>{{ $st->label() }}</option>
        @endforeach
    </select>
    <input type="date" name="date" value="{{ request('date') }}" class="tm-input lg:w-44 h-10" title="Tanggal Sewa">
    <div class="flex items-center gap-2">
        <button type="submit" class="tm-btn-primary h-10 px-4 text-xs">Filter</button>
        @if(request()->hasAny(['search', 'status', 'date']))
            <a href="{{ route('admin.bookings.index') }}" class="tm-btn-secondary h-10 px-3.5 text-xs">Reset Filter</a>
        @endif
    </div>
</form>

<!-- Bookings Table -->
<section class="tm-card overflow-hidden">
    @if($bookings->isEmpty())
        <x-admin.empty-state icon="calendar_month" title="Booking tidak ditemukan" description="Tidak ada data booking yang cocok dengan filter pencarian Anda." />
    @else
        <div class="overflow-x-auto overflow-y-auto max-h-[480px]">
            <table class="tm-table min-w-[920px]">
                <thead class="sticky top-0 z-10">
                    <tr>
                        <th>ID Booking</th>
                        <th>Nama Customer</th>
                        <th>Kendaraan</th>
                        <th>Tanggal Sewa</th>
                        <th>Total Biaya</th>
                        <th>Status Booking</th>
                        <th>Status Pembayaran</th>
                        <th class="text-right">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($bookings as $booking)
                        @php
                            $bTone = match($booking->status->value) {
                                'pending' => 'amber',
                                'confirmed' => 'blue',
                                'ongoing' => 'emerald',
                                'completed' => 'green',
                                default => 'red',
                            };
                            $pStatus = $booking->latestPayment?->status?->value ?? 'unpaid';
                            $pLabel = $booking->latestPayment?->status?->label() ?? 'Belum Bayar';
                            $pTone = match($pStatus) {
                                'paid' => 'emerald',
                                'pending' => 'amber',
                                'failed' => 'red',
                                'refunded' => 'blue',
                                default => 'gray',
                            };
                            $drawerPayload = [
                                'code' => $booking->booking_code,
                                'customer' => $booking->user->name ?? '-',
                                'email' => $booking->user->email ?? '-',
                                'phone' => $booking->user->phone ?? '-',
                                'vehicle' => trim(($booking->vehicle->brand ?? '') . ' ' . ($booking->vehicle->model ?? '')),
                                'plate' => $booking->vehicle->license_plate ?: ($booking->vehicle->vehicle_code ?? '-'),
                                'pickup' => $booking->pickup_datetime?->translatedFormat('d M Y, H:i'),
                                'return' => $booking->return_datetime?->translatedFormat('d M Y, H:i'),
                                'days' => (int) $booking->rental_days . ' hari',
                                'pickup_address' => $booking->formatted_pickup_address,
                                'total' => 'Rp ' . number_format($booking->total_amount, 0, ',', '.'),
                                'deposit' => 'Rp ' . number_format($booking->deposit_amount, 0, ',', '.'),
                                'status_label' => $booking->status->label(),
                                'status_value' => $booking->status->value,
                                'payment_label' => $pLabel,
                                'show_url' => route('admin.bookings.show', $booking),
                                'update_url' => route('admin.bookings.update-status', $booking),
                            ];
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
                                <div>{{ $booking->pickup_datetime?->translatedFormat('d M Y') }}</div>
                                <div class="text-[11px]">s/d {{ $booking->return_datetime?->translatedFormat('d M Y') }}</div>
                            </td>
                            <td class="font-headline font-bold text-text-primary whitespace-nowrap">
                                Rp {{ number_format($booking->total_amount, 0, ',', '.') }}
                            </td>
                            <td>
                                <x-admin.status-badge :tone="$bTone" dot>{{ $booking->status->label() }}</x-admin.status-badge>
                            </td>
                            <td>
                                <x-admin.status-badge :tone="$pTone">{{ $pLabel }}</x-admin.status-badge>
                            </td>
                            <td class="text-right">
                                <div class="inline-flex items-center justify-end gap-1">
                                    <button type="button" onclick='openBookingDrawer(@json($drawerPayload))'
                                            class="tm-action-icon-btn hover:bg-app-bg hover:text-text-primary" title="Lihat Detail">
                                        <span class="material-symbols-outlined">visibility</span>
                                    </button>
                                    @if($booking->status->value === 'pending')
                                        <button type="button" onclick="openBookingActionModal('{{ route('admin.bookings.update-status', $booking) }}', 'confirmed', 'Setujui Booking {{ $booking->booking_code }}?')"
                                                class="tm-btn-primary py-1.5 px-2.5 text-xs">
                                            Setujui
                                        </button>
                                        <button type="button" onclick="openBookingActionModal('{{ route('admin.bookings.update-status', $booking) }}', 'cancelled', 'Tolak Booking {{ $booking->booking_code }}?')"
                                                class="py-1.5 px-2.5 rounded-lg border border-[#FECACA] bg-danger-bg text-[#991B1B] text-xs font-semibold hover:bg-red-100">
                                            Tolak
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="px-6 py-3.5 border-t border-card-border bg-[#FAFBFD] flex flex-wrap items-center justify-between gap-3 text-xs text-text-secondary">
            <span>Menampilkan {{ $bookings->firstItem() ?? 0 }}–{{ $bookings->lastItem() ?? 0 }} dari {{ $bookings->total() }} booking</span>
            <div>{{ $bookings->onEachSide(1)->links() }}</div>
        </div>
    @endif
</section>

<!-- Slide-Over Detail Booking Drawer -->
<x-admin.drawer id="bookingDetailDrawer" title="Detail Booking" subtitle="Ringkasan informasi penyewa, armada, dan biaya">
    <div id="bookingDrawerBody" class="space-y-5 text-sm"></div>
    <x-slot:footer>
        <button type="button" onclick="TripMateAdmin.closeDrawer('bookingDetailDrawer')" class="tm-btn-secondary text-xs">Tutup</button>
        <a id="bookingDrawerFullLink" href="#" class="tm-btn-primary text-xs">Buka Halaman Lengkap</a>
    </x-slot:footer>
</x-admin.drawer>

<!-- Konfirmasi Persetujuan / Penolakan Modal -->
<x-admin.modal id="bookingActionModal" title="Konfirmasi Persetujuan">
    <form id="bookingActionForm" method="POST" class="space-y-4">
        @csrf
        @method('PATCH')
        <input type="hidden" name="status" id="bookingActionStatus">
        <p id="bookingActionPrompt" class="text-sm text-text-secondary"></p>
        <div id="bookingRejectReasonWrap" class="hidden">
            <label for="rejection_reason" class="tm-label">Alasan Penolakan (Opsional)</label>
            <textarea name="rejection_reason" id="rejection_reason" rows="3" placeholder="Tuliskan alasan pembatalan/penolakan booking..." class="tm-textarea"></textarea>
        </div>
        <div class="flex items-center justify-end gap-2.5 pt-2">
            <button type="button" onclick="TripMateAdmin.closeModal('bookingActionModal')" class="tm-btn-secondary text-xs">Batal</button>
            <button type="submit" class="tm-btn-primary text-xs">Ya, Lanjutkan</button>
        </div>
    </form>
</x-admin.modal>
@endsection

@push('scripts')
<script>
    function openBookingDrawer(data) {
        document.getElementById('bookingDrawerFullLink').href = data.show_url;
        document.getElementById('bookingDrawerBody').innerHTML = `
            <div class="p-4 rounded-xl bg-app-bg border border-card-border flex items-center justify-between">
                <div>
                    <div class="text-xs text-text-secondary">Kode Booking</div>
                    <div class="font-mono font-bold text-base text-text-primary">${data.code}</div>
                </div>
                <span class="px-3 py-1 rounded-full bg-primary-subtle text-primary text-xs font-bold">${data.status_label}</span>
            </div>
            <div class="space-y-3">
                <h4 class="font-headline font-bold text-xs uppercase tracking-wider text-text-secondary">Informasi Pelanggan</h4>
                <div class="grid grid-cols-2 gap-3 p-4 rounded-xl border border-card-border">
                    <div><div class="text-[11px] text-text-secondary">Nama</div><div class="font-semibold">${data.customer}</div></div>
                    <div><div class="text-[11px] text-text-secondary">Telepon</div><div class="font-semibold">${data.phone}</div></div>
                    <div class="col-span-2"><div class="text-[11px] text-text-secondary">Email</div><div class="font-medium">${data.email}</div></div>
                </div>
            </div>
            <div class="space-y-3">
                <h4 class="font-headline font-bold text-xs uppercase tracking-wider text-text-secondary">Armada & Jadwal</h4>
                <div class="grid grid-cols-2 gap-3 p-4 rounded-xl border border-card-border">
                    <div><div class="text-[11px] text-text-secondary">Kendaraan</div><div class="font-semibold">${data.vehicle}</div></div>
                    <div><div class="text-[11px] text-text-secondary">Kode / Nopol</div><div class="font-mono font-semibold">${data.plate}</div></div>
                    <div><div class="text-[11px] text-text-secondary">Mulai Sewa</div><div class="font-medium">${data.pickup}</div></div>
                    <div><div class="text-[11px] text-text-secondary">Kembali</div><div class="font-medium">${data.return}</div></div>
                    <div class="col-span-2"><div class="text-[11px] text-text-secondary">Alamat Penjemputan</div><div class="text-xs text-text-primary mt-0.5">${data.pickup_address}</div></div>
                </div>
            </div>
            <div class="space-y-3">
                <h4 class="font-headline font-bold text-xs uppercase tracking-wider text-text-secondary">Ringkasan Biaya</h4>
                <div class="p-4 rounded-xl border border-card-border space-y-2">
                    <div class="flex justify-between text-xs"><span class="text-text-secondary">Durasi Sewa</span><span class="font-semibold">${data.days}</span></div>
                    <div class="flex justify-between text-xs"><span class="text-text-secondary">Deposit Jaminan</span><span class="font-semibold">${data.deposit}</span></div>
                    <div class="flex justify-between text-xs"><span class="text-text-secondary">Status Pembayaran</span><span class="font-semibold">${data.payment_label}</span></div>
                    <div class="flex justify-between text-sm pt-2 border-t border-card-border font-headline font-bold"><span>Total Biaya</span><span class="text-primary">${data.total}</span></div>
                </div>
            </div>
        `;
        TripMateAdmin.openDrawer('bookingDetailDrawer');
    }

    function openBookingActionModal(url, status, prompt) {
        document.getElementById('bookingActionForm').action = url;
        document.getElementById('bookingActionStatus').value = status;
        document.getElementById('bookingActionPrompt').textContent = prompt;
        const rejectWrap = document.getElementById('bookingRejectReasonWrap');
        if (status === 'cancelled') {
            rejectWrap.classList.remove('hidden');
        } else {
            rejectWrap.classList.add('hidden');
        }
        TripMateAdmin.openModal('bookingActionModal');
    }
</script>
@endpush
