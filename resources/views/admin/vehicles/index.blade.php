@extends('layouts.admin')

@section('title', 'Manajemen Armada — TripMate Automotive Admin')
@section('page_title', 'Manajemen Armada')
@section('page_subtitle', 'Kelola daftar kendaraan rental, tarif sewa, foto armada, dan ketersediaan unit')

@section('topbar_actions')
    <a href="{{ route('admin.vehicles.create') }}" class="tm-btn-primary text-xs">
        <span class="material-symbols-outlined text-[18px]">add</span>
        Tambah Kendaraan
    </a>
@endsection

@section('content')
<!-- KPI Summary -->
<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-3 mb-3">
    <x-admin.kpi-card label="Total Armada" :value="$summary['total']" icon="directions_car" icon-bg="bg-primary-subtle text-primary" />
    <x-admin.kpi-card label="Unit Aktif / Tersedia" :value="$summary['active']" icon="check_circle" icon-bg="bg-badge-emerald-bg text-badge-emerald-text" />
    <x-admin.kpi-card label="Dalam Perawatan" :value="$summary['maintenance']" icon="build" icon-bg="bg-badge-amber-bg text-badge-amber-text" />
    <x-admin.kpi-card label="Nonaktif" :value="$summary['inactive']" icon="block" icon-bg="bg-badge-gray-bg text-badge-gray-text" />
</div>

<!-- Filter Bar -->
<form method="GET" action="{{ route('admin.vehicles.index') }}" class="tm-card p-4 mb-3 flex flex-col lg:flex-row items-stretch lg:items-center gap-3">
    <div class="relative flex-1">
        <span class="material-symbols-outlined text-[18px] text-text-secondary absolute left-3.5 top-1/2 -translate-y-1/2">search</span>
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari Nama Kendaraan atau Nomor Polisi..." class="tm-input pl-10 h-10">
    </div>
    <select name="category" class="tm-select lg:w-44 h-10">
        <option value="">Semua Kategori</option>
        @foreach(\App\Enums\VehicleCategory::cases() as $cat)
            <option value="{{ $cat->value }}" @selected(request('category') === $cat->value)>{{ $cat->label() }}</option>
        @endforeach
    </select>
    <select name="transmission" class="tm-select lg:w-40 h-10">
        <option value="">Semua Transmisi</option>
        @foreach(\App\Enums\TransmissionType::cases() as $tr)
            <option value="{{ $tr->value }}" @selected(request('transmission') === $tr->value)>{{ $tr->label() }}</option>
        @endforeach
    </select>
    <select name="status" class="tm-select lg:w-40 h-10">
        <option value="">Semua Status</option>
        @foreach(\App\Enums\VehicleStatus::cases() as $st)
            <option value="{{ $st->value }}" @selected(request('status') === $st->value)>{{ $st->label() }}</option>
        @endforeach
    </select>
    <div class="flex items-center gap-2">
        <button type="submit" class="tm-btn-primary h-10 px-4 text-xs">Filter</button>
        @if(request()->hasAny(['search', 'category', 'transmission', 'status']))
            <a href="{{ route('admin.vehicles.index') }}" class="tm-btn-secondary h-10 px-3.5 text-xs">Reset Filter</a>
        @endif
    </div>
</form>

<!-- Vehicles Table -->
<section class="tm-card overflow-hidden">
    @if($vehicles->isEmpty())
        <x-admin.empty-state icon="directions_car" title="Armada belum tersedia" description="Tambahkan unit mobil pertama Anda atau ubah filter pencarian.">
            <a href="{{ route('admin.vehicles.create') }}" class="tm-btn-primary text-xs">Tambah Kendaraan</a>
        </x-admin.empty-state>
    @else
        <div class="overflow-x-auto overflow-y-auto max-h-[480px]">
            <table class="tm-table min-w-[900px]">
                <thead class="sticky top-0 z-10">
                    <tr>
                        <th>Foto</th>
                        <th>Nama Kendaraan</th>
                        <th>Nomor Polisi</th>
                        <th>Kategori</th>
                        <th>Transmisi</th>
                        <th>Harga Sewa / Hari</th>
                        <th>Status Kendaraan</th>
                        <th class="text-right">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($vehicles as $vehicle)
                        @php
                            $stTone = match($vehicle->status->value) {
                                'active' => 'emerald',
                                'maintenance' => 'amber',
                                default => 'gray',
                            };
                            $detailPayload = [
                                'name' => $vehicle->brand . ' ' . $vehicle->model,
                                'year' => $vehicle->year ?: '-',
                                'code' => $vehicle->vehicle_code,
                                'plate' => $vehicle->license_plate ?: '-',
                                'category' => $vehicle->category->label(),
                                'transmission' => $vehicle->transmission->label(),
                                'fuel' => $vehicle->fuel_type->label(),
                                'seats' => $vehicle->seats . ' Kursi',
                                'rate' => 'Rp ' . number_format($vehicle->daily_rate, 0, ',', '.'),
                                'deposit' => 'Rp ' . number_format($vehicle->deposit_amount, 0, ',', '.'),
                                'status' => $vehicle->status->label(),
                                'bookings_count' => $vehicle->bookings_count,
                                'description' => $vehicle->description ?: 'Tidak ada catatan tambahan.',
                                'image' => $vehicle->primary_image_url,
                                'edit_url' => route('admin.vehicles.edit', $vehicle),
                            ];
                        @endphp
                        <tr>
                            <td>
                                <img src="{{ $vehicle->primary_image_url }}" alt="{{ $vehicle->brand }} {{ $vehicle->model }}"
                                     class="w-16 h-11 rounded-lg object-cover border border-card-border bg-app-bg">
                            </td>
                            <td>
                                <div class="font-semibold text-text-primary">{{ $vehicle->brand }} {{ $vehicle->model }}</div>
                                <div class="text-[11px] text-text-secondary">
                                    {{ $vehicle->year ?: '-' }} &bull; {{ $vehicle->seats }} Kursi &bull; {{ $vehicle->fuel_type->label() }}
                                </div>
                            </td>
                            <td>
                                <div class="font-mono font-bold text-xs text-text-primary">{{ $vehicle->license_plate ?: '—' }}</div>
                                <div class="text-[11px] font-mono text-text-secondary">{{ $vehicle->vehicle_code }}</div>
                            </td>
                            <td>
                                <span class="px-2.5 py-1 rounded-full bg-app-bg border border-card-border text-xs font-semibold text-text-primary">
                                    {{ $vehicle->category->label() }}
                                </span>
                            </td>
                            <td class="text-xs font-medium text-text-secondary">{{ $vehicle->transmission->label() }}</td>
                            <td class="font-headline font-bold text-text-primary whitespace-nowrap">
                                Rp {{ number_format($vehicle->daily_rate, 0, ',', '.') }}
                            </td>
                            <td>
                                <x-admin.status-badge :tone="$stTone" dot>{{ $vehicle->status->label() }}</x-admin.status-badge>
                            </td>
                            <td class="text-right">
                                <div class="inline-flex items-center justify-end gap-1">
                                    <button type="button" onclick='openVehicleDetail(@json($detailPayload))'
                                            class="tm-action-icon-btn hover:bg-app-bg hover:text-text-primary" title="Lihat Detail">
                                        <span class="material-symbols-outlined">visibility</span>
                                    </button>
                                    <a href="{{ route('admin.vehicles.edit', $vehicle) }}"
                                       class="tm-action-icon-btn hover:bg-app-bg hover:text-primary" title="Edit Kendaraan">
                                        <span class="material-symbols-outlined">edit</span>
                                    </a>
                                    <button type="button" onclick="openStatusModal('{{ route('admin.vehicles.status', $vehicle) }}', '{{ $vehicle->status->value }}', '{{ addslashes($vehicle->brand . ' ' . $vehicle->model) }}')"
                                            class="tm-action-icon-btn hover:bg-app-bg hover:text-warning" title="Ubah Status">
                                        <span class="material-symbols-outlined">sync</span>
                                    </button>
                                    <form action="{{ route('admin.vehicles.destroy', $vehicle) }}" method="POST"
                                          onsubmit="return confirm('{{ $vehicle->bookings_count > 0 ? 'Kendaraan ini memiliki riwayat sewa dan akan diarsipkan. Lanjutkan?' : 'Hapus kendaraan ini secara permanen?' }}')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="tm-action-icon-btn hover:bg-danger-bg hover:text-danger"
                                                title="{{ $vehicle->bookings_count > 0 ? 'Arsipkan Kendaraan' : 'Hapus Kendaraan' }}">
                                            <span class="material-symbols-outlined">{{ $vehicle->bookings_count > 0 ? 'archive' : 'delete' }}</span>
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
            <span>Menampilkan {{ $vehicles->firstItem() ?? 0 }}–{{ $vehicles->lastItem() ?? 0 }} dari {{ $vehicles->total() }} kendaraan</span>
            <div>{{ $vehicles->onEachSide(1)->links() }}</div>
        </div>
    @endif
</section>

<!-- Detail Kendaraan Drawer -->
<x-admin.drawer id="vehicleDetailDrawer" title="Detail Kendaraan" subtitle="Spesifikasi teknis dan tarif sewa armada">
    <div id="vehicleDrawerBody" class="space-y-4"></div>
    <x-slot:footer>
        <button type="button" onclick="TripMateAdmin.closeDrawer('vehicleDetailDrawer')" class="tm-btn-secondary text-xs">Tutup</button>
        <a id="vehicleDrawerEditBtn" href="#" class="tm-btn-primary text-xs">Edit Kendaraan</a>
    </x-slot:footer>
</x-admin.drawer>

<!-- Ubah Status Modal -->
<x-admin.modal id="vehicleStatusModal" title="Ubah Status Kendaraan">
    <form id="vehicleStatusForm" method="POST" class="space-y-4">
        @csrf
        @method('PATCH')
        <p id="vehicleStatusLabel" class="text-sm text-text-secondary"></p>
        <div>
            <label for="quickVehicleStatus" class="tm-label">Status Baru</label>
            <select name="status" id="quickVehicleStatus" class="tm-select">
                @foreach(\App\Enums\VehicleStatus::cases() as $st)
                    <option value="{{ $st->value }}">{{ $st->label() }}</option>
                @endforeach
            </select>
        </div>
        <div class="flex justify-end gap-2.5 pt-2">
            <button type="button" onclick="TripMateAdmin.closeModal('vehicleStatusModal')" class="tm-btn-secondary text-xs">Batal</button>
            <button type="submit" class="tm-btn-primary text-xs">Simpan Status</button>
        </div>
    </form>
</x-admin.modal>
@endsection

@push('scripts')
<script>
    function openVehicleDetail(v) {
        document.getElementById('vehicleDrawerEditBtn').href = v.edit_url;
        document.getElementById('vehicleDrawerBody').innerHTML = `
            <img src="${v.image}" alt="${v.name}" class="w-full h-48 object-cover rounded-xl border border-card-border bg-app-bg">
            <div class="flex items-center justify-between">
                <div>
                    <h4 class="font-headline font-bold text-lg text-text-primary">${v.name}</h4>
                    <div class="text-xs text-text-secondary font-mono">${v.plate} • ${v.code}</div>
                </div>
                <span class="px-3 py-1 rounded-full bg-primary-subtle text-primary text-xs font-bold">${v.status}</span>
            </div>
            <div class="grid grid-cols-2 gap-3 p-4 rounded-xl bg-app-bg border border-card-border text-xs">
                <div><div class="text-text-secondary">Kategori</div><div class="font-semibold text-text-primary mt-0.5">${v.category}</div></div>
                <div><div class="text-text-secondary">Transmisi</div><div class="font-semibold text-text-primary mt-0.5">${v.transmission}</div></div>
                <div><div class="text-text-secondary">Bahan Bakar</div><div class="font-semibold text-text-primary mt-0.5">${v.fuel}</div></div>
                <div><div class="text-text-secondary">Kapasitas</div><div class="font-semibold text-text-primary mt-0.5">${v.seats}</div></div>
                <div><div class="text-text-secondary">Tarif Harian</div><div class="font-headline font-bold text-primary mt-0.5">${v.rate}</div></div>
                <div><div class="text-text-secondary">Deposit</div><div class="font-semibold text-text-primary mt-0.5">${v.deposit}</div></div>
            </div>
            <div>
                <div class="text-xs font-bold text-text-primary mb-1">Deskripsi & Catatan</div>
                <p class="text-xs text-text-secondary leading-relaxed">${v.description}</p>
            </div>
        `;
        TripMateAdmin.openDrawer('vehicleDetailDrawer');
    }

    function openStatusModal(url, currentStatus, name) {
        document.getElementById('vehicleStatusForm').action = url;
        document.getElementById('quickVehicleStatus').value = currentStatus;
        document.getElementById('vehicleStatusLabel').textContent = 'Pilih status operasional terbaru untuk ' + name + ':';
        TripMateAdmin.openModal('vehicleStatusModal');
    }
</script>
@endpush
