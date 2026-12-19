@extends('layouts.customer')

@section('title', 'Lengkapi Pengajuan Booking – TripMate')

@push('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<style>
.leaflet-container { z-index: 10 !important; font-family: inherit; }
.flatpickr-calendar { font-family: var(--font-body); border-radius: 12px; border: 1px solid var(--outline-variant); box-shadow: 0 16px 36px rgba(22, 28, 34, 0.14); }
.flatpickr-day.selected, .flatpickr-day.startRange, .flatpickr-day.endRange, .flatpickr-day.selected:hover { background: var(--primary-container) !important; border-color: var(--primary-container) !important; }
.flatpickr-day.flatpickr-disabled, .flatpickr-day.flatpickr-disabled:hover { background: #fee2e2 !important; color: #991b1b !important; text-decoration: line-through; cursor: not-allowed !important; border-radius: 6px; opacity: 0.72; }
.tm-cal-grid { display: grid; grid-template-columns: repeat(7, 1fr); gap: 4px; text-align: center; }
.tm-cal-cell { font-size: 11px; padding: 5px 2px; border-radius: 6px; font-weight: 600; }
.tm-cal-free { background: #ffffff; color: var(--on-surface); border: 1px solid rgba(190, 201, 194, 0.45); }
.tm-cal-busy { background: #fee2e2; color: #991b1b; border: 1px solid #fecaca; text-decoration: line-through; }
.tm-cal-buffer { background: #fef3c7; color: #92400e; border: 1px solid #fde68a; }
.tm-cal-past { background: var(--surface-container-low); color: #94a3b8; }
.stitch-card {
    background: var(--surface-lowest);
    border: 1px solid var(--outline-variant);
    border-radius: 16px;
    padding: 1.5rem;
}
.stitch-section-icon {
    width: 32px; height: 32px;
    background: var(--surface-container-high);
    border-radius: 8px;
    display: flex; align-items: center; justify-content: center;
    color: var(--primary-container);
    flex-shrink: 0;
}
.stitch-step-bubble {
    width: 32px; height: 32px; border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    font-weight: 700; font-size: 13px; flex-shrink: 0;
}
.stitch-step-done { background: var(--primary-container); color: var(--on-primary); }
.stitch-step-active { background: var(--primary); color: var(--on-primary); }
.stitch-step-pending { background: var(--surface-container-high); color: var(--on-surface-variant); }
.stitch-step-line { height: 6px; flex: 1; border-radius: 4px; background: var(--surface-container-high); }
.stitch-step-line.done { background: var(--primary-container); }
.stitch-input {
    width: 100%; height: 52px;
    background: var(--surface-lowest);
    border: 1px solid var(--outline-variant);
    border-radius: 8px; padding: 0 1rem;
    font-family: var(--font-body); font-size: 15px;
    color: var(--on-surface);
    transition: border-color .2s;
}
.stitch-input:focus { outline: none; border-color: var(--primary); box-shadow: 0 0 0 3px rgba(0,96,69,.12); }
.stitch-textarea {
    width: 100%;
    background: var(--surface-lowest);
    border: 1px solid var(--outline-variant);
    border-radius: 8px; padding: .75rem 1rem;
    font-family: var(--font-body); font-size: 15px;
    color: var(--on-surface); resize: none;
    transition: border-color .2s;
}
.stitch-textarea:focus { outline: none; border-color: var(--primary); box-shadow: 0 0 0 3px rgba(0,96,69,.12); }
.stitch-select {
    width: 100%; height: 44px;
    background: var(--surface-lowest);
    border: 1px solid var(--outline-variant);
    border-radius: 8px; padding: 0 .75rem;
    font-family: var(--font-body); font-size: 14px;
    color: var(--on-surface);
}
.stitch-select:focus { outline: none; border-color: var(--primary); }
.stitch-info-row { background: var(--surface-container-low); border-radius: 12px; padding: 1rem; }
.stitch-label { font-size: 12px; font-weight: 600; color: var(--on-surface); letter-spacing: .02em; margin-bottom: .4rem; display: block; }
.stitch-label span.req { color: var(--error); }
.stitch-badge-verified {
    padding: .25rem .75rem; border-radius: 999px;
    background: var(--primary-fixed); color: var(--on-primary-fixed-variant);
    font-size: 11px; font-weight: 700; display: inline-flex; align-items: center; gap: 4px;
}
.stitch-badge-unit {
    padding: .25rem .75rem; border-radius: 999px;
    background: var(--surface-container); color: var(--on-surface);
    font-size: 11px; font-weight: 600;
}
.stitch-doc-slot {
    background: var(--surface-container-low);
    border: 1px solid var(--outline-variant);
    border-radius: 12px; padding: 1rem;
}
.stitch-doc-slot.dashed { border-style: dashed; }
.stitch-doc-icon {
    width: 44px; height: 44px; border-radius: 10px;
    display: flex; align-items: center; justify-content: center;
    flex-shrink: 0;
}
.stitch-doc-icon.verified { background: var(--primary-fixed); color: var(--on-primary-fixed-variant); }
.stitch-doc-icon.pending-rev { background: var(--surface-container-high); color: var(--on-surface-variant); }
.stitch-dropzone {
    background: var(--surface-lowest); border: 1px solid var(--outline-variant);
    border-radius: 10px; padding: 1.5rem; text-align: center;
    cursor: pointer; transition: background .15s;
}
.stitch-dropzone:hover { background: var(--surface-container-low); }
/* Sidebar */
.stitch-sidebar-card {
    background: var(--surface-lowest); border: 1px solid var(--outline-variant);
    border-radius: 16px; padding: 1.25rem;
}
.stitch-price-row { display: flex; align-items: center; justify-content: space-between; font-size: 13px; }
.stitch-total-row {
    display: flex; align-items: baseline; justify-content: space-between;
    padding-top: .75rem; border-top: 1px solid var(--outline-variant); margin-top: .5rem;
}
/* Alert info banner */
.stitch-alert-info {
    background: var(--surface-container-low); border-left: 4px solid var(--primary);
    border-radius: 10px; padding: 1rem; display: flex; gap: .875rem;
}
/* Submit btn */
.btn-stitch-submit {
    height: 52px; background: var(--primary-container); color: var(--on-primary);
    border: none; border-radius: 10px; font-size: 15px; font-weight: 700;
    padding: 0 2rem; display: inline-flex; align-items: center; gap: 8px;
    transition: background .2s, transform .1s;
    cursor: pointer;
}
.btn-stitch-submit:hover { background: var(--primary); }
.btn-stitch-submit:active { transform: scale(.98); }
.btn-stitch-outline {
    height: 36px; background: var(--surface-lowest); border: 1px solid var(--outline-variant);
    border-radius: 8px; font-size: 12px; font-weight: 600; padding: 0 .75rem;
    color: var(--on-surface); cursor: pointer; display: inline-flex; align-items: center; gap: 4px;
    transition: background .15s;
}
.btn-stitch-outline:hover { background: var(--surface-container-high); }
.btn-stitch-text { background: none; border: none; color: var(--primary); font-size: 12px; font-weight: 600; cursor: pointer; }
.btn-stitch-text:hover { text-decoration: underline; }
/* Regional box */
.regional-box { background: var(--surface-container-low); border: 1px solid var(--outline-variant); border-radius: 10px; padding: 1rem; }
</style>
@endpush

@section('content')
<div style="max-width:1320px;margin:0 auto;">

    {{-- Breadcrumb + Back --}}
    <div class="d-flex flex-column flex-sm-row align-items-start align-items-sm-center justify-content-between gap-2 mb-4">
        <nav style="font-size:12px;color:var(--on-surface-variant);display:flex;align-items:center;gap:4px;">
            <a href="{{ route('customer.dashboard') }}" style="color:inherit;text-decoration:none;display:flex;align-items:center;gap:4px;">
                <span class="material-symbols-outlined" style="font-size:16px;">home</span>Beranda
            </a>
            <span class="material-symbols-outlined" style="font-size:14px;color:var(--outline);">chevron_right</span>
            <a href="{{ route('customer.vehicles.index') }}" style="color:inherit;text-decoration:none;">Jelajahi Mobil</a>
            <span class="material-symbols-outlined" style="font-size:14px;color:var(--outline);">chevron_right</span>
            <a href="{{ route('customer.vehicles.show', $vehicle) }}" style="color:inherit;text-decoration:none;">Detail Kendaraan</a>
            <span class="material-symbols-outlined" style="font-size:14px;color:var(--outline);">chevron_right</span>
            <span style="color:var(--on-surface);font-weight:600;">Pengajuan Booking</span>
        </nav>
        <a href="{{ route('customer.vehicles.show', $vehicle) }}"
           style="color:var(--primary);text-decoration:none;font-size:14px;font-weight:600;display:inline-flex;align-items:center;gap:4px;">
            <span class="material-symbols-outlined" style="font-size:18px;">arrow_back</span>
            Kembali ke Detail Kendaraan
        </a>
    </div>

    {{-- Page Header + Stepper --}}
    <div class="stitch-card mb-4">
        <div class="d-flex flex-column flex-md-row align-items-start align-items-md-center justify-content-between gap-3 mb-4">
            <div>
                <div class="d-flex align-items-center gap-2 mb-1">
                    <span style="padding:.25rem .75rem;border-radius:999px;background:var(--primary-fixed);color:var(--on-primary-fixed-variant);font-size:11px;font-weight:700;">
                        {{ $vehicle->category->label() ?? 'Sewa Kendaraan' }}
                    </span>
                    <span style="color:var(--outline);font-size:11px;">•</span>
                    <span style="font-size:11px;color:var(--on-surface-variant);">Langkah 2 dari 4</span>
                </div>
                <h1 style="font-family:var(--font-heading);font-size:28px;font-weight:700;color:var(--on-surface);margin:0 0 .25rem;">Lengkapi Pengajuan Booking</h1>
                <p style="font-size:12px;color:var(--outline);margin:0 0 .25rem;font-weight:600;text-transform:uppercase;letter-spacing:.06em;">Formulir Pemesanan</p>
                <p style="font-size:14px;color:var(--on-surface-variant);margin:0;max-width:580px;">
                    Periksa detail rental dan lengkapi informasi yang diperlukan sebelum mengirim pengajuan.
                    Tidak ada tagihan atau pembayaran yang diproses saat ini.
                </p>
            </div>
            <div class="d-none d-lg-flex align-items-center gap-2 stitch-info-row" style="flex-shrink:0;">
                <span class="material-symbols-outlined" style="color:var(--primary-container);font-size:22px;">verified_user</span>
                <div>
                    <div style="font-size:12px;font-weight:700;color:var(--on-surface);">Jaminan Transaksi Aman</div>
                    <div style="font-size:11px;color:var(--on-surface-variant);">Verifikasi Admin resmi 15–45 mnt</div>
                </div>
            </div>
        </div>

        {{-- 4-Step Stepper --}}
        <div class="row g-2">
            <div class="col-3">
                <div class="d-flex align-items-center gap-2">
                    <div class="stitch-step-bubble stitch-step-done">
                        <span class="material-symbols-outlined" style="font-size:16px;">check</span>
                    </div>
                    <div class="stitch-step-line done"></div>
                </div>
                <div class="mt-1">
                    <div style="font-size:11px;font-weight:700;color:var(--primary-container);">Langkah 1</div>
                    <div style="font-size:12px;font-weight:600;color:var(--on-surface);">Pilih Kendaraan</div>
                </div>
            </div>
            <div class="col-3">
                <div class="d-flex align-items-center gap-2">
                    <div class="stitch-step-bubble stitch-step-active">2</div>
                    <div class="stitch-step-line" style="background:var(--surface-container-high);">
                        <div style="width:50%;height:100%;background:var(--primary-container);border-radius:4px;"></div>
                    </div>
                </div>
                <div class="mt-1">
                    <div style="font-size:11px;font-weight:700;color:var(--primary);">Langkah 2 (Aktif)</div>
                    <div style="font-size:12px;font-weight:700;color:var(--on-surface);">Data & Dokumen</div>
                </div>
            </div>
            <div class="col-3">
                <div class="d-flex align-items-center gap-2">
                    <div class="stitch-step-bubble stitch-step-pending">3</div>
                    <div class="stitch-step-line"></div>
                </div>
                <div class="mt-1 opacity-50">
                    <div style="font-size:11px;font-weight:600;color:var(--on-surface-variant);">Langkah 3</div>
                    <div style="font-size:12px;font-weight:500;color:var(--on-surface);">Verifikasi Admin</div>
                </div>
            </div>
            <div class="col-3">
                <div class="d-flex align-items-center gap-2">
                    <div class="stitch-step-bubble stitch-step-pending">4</div>
                </div>
                <div class="mt-1 opacity-50">
                    <div style="font-size:11px;font-weight:600;color:var(--on-surface-variant);">Langkah 4</div>
                    <div style="font-size:12px;font-weight:500;color:var(--on-surface);">Konfirmasi & Bayar</div>
                </div>
            </div>
        </div>
    </div>

    {{-- Main Two-Column Layout --}}
    <div class="row g-4 align-items-start">

        {{-- LEFT COLUMN: Form Cards --}}
        <div class="col-12 col-lg-8">
            <form id="booking-form" action="{{ route('customer.bookings.store') }}" method="POST">
                @csrf
                <input type="hidden" name="vehicle_id" value="{{ $vehicle->id }}">
                @if($plan)
                    <input type="hidden" name="vacation_plan_id" value="{{ $plan->id }}">
                @endif

                {{-- CARD 1: Detail Rental Kendaraan --}}
                <div class="stitch-card mb-3">
                    <div class="d-flex align-items-center justify-content-between pb-3 mb-3" style="border-bottom:1px solid var(--surface-container-low);">
                        <div class="d-flex align-items-center gap-2">
                            <div class="stitch-section-icon">
                                <span class="material-symbols-outlined" style="font-size:20px;">directions_car</span>
                            </div>
                            <h2 style="font-family:var(--font-heading);font-size:18px;font-weight:700;color:var(--on-surface);margin:0;">1. Detail Rental Kendaraan</h2>
                        </div>
                        <span class="stitch-badge-unit">Unit Terkonfirmasi</span>
                    </div>

                    {{-- Vehicle Highlight --}}
                    <div class="stitch-info-row mb-3 d-flex flex-column flex-md-row align-items-center gap-3">
                        <div style="width:200px;height:130px;border-radius:10px;overflow:hidden;background:var(--surface-container-high);flex-shrink:0;position:relative;">
                            @if($vehicle->primaryImage)
                                <img src="{{ asset('storage/' . $vehicle->primaryImage->image_path) }}" class="w-100 h-100 object-fit-cover">
                            @else
                                <div class="d-flex align-items-center justify-content-center h-100">
                                    <span class="material-symbols-outlined" style="font-size:36px;color:var(--on-surface-variant);">directions_car</span>
                                </div>
                            @endif
                            <span style="position:absolute;top:8px;left:8px;background:rgba(255,255,255,.9);border-radius:4px;padding:2px 8px;font-size:11px;font-weight:600;color:var(--on-surface);">
                                Tahun {{ $vehicle->year }}
                            </span>
                        </div>
                        <div class="flex-grow-1">
                            <div class="d-flex align-items-center gap-2 flex-wrap mb-1">
                                <span style="padding:2px 8px;border-radius:4px;background:var(--surface-container-high);font-size:11px;font-weight:500;color:var(--on-surface);">{{ $vehicle->category->label() }}</span>
                                <span style="padding:2px 8px;border-radius:4px;background:var(--primary-fixed);color:var(--on-primary-fixed-variant);font-size:11px;font-weight:700;">Lepas Kunci</span>
                            </div>
                            <h3 style="font-family:var(--font-heading);font-size:18px;font-weight:700;color:var(--on-surface);margin:0 0 .25rem;">{{ $vehicle->brand }} {{ $vehicle->model }}</h3>
                            <p style="font-size:13px;color:var(--on-surface-variant);margin:0 0 .75rem;">{{ Str::limit($vehicle->description ?? 'Kendaraan premium pilihan TripMate.', 80) }}</p>
                            <div class="d-flex align-items-center gap-3 flex-wrap">
                                <div class="d-flex align-items-center gap-1" style="font-size:12px;color:var(--on-surface-variant);">
                                    <span class="material-symbols-outlined" style="font-size:16px;color:var(--tertiary);">airline_seat_recline_normal</span>
                                    {{ $vehicle->seats }} Kursi
                                </div>
                                <div class="d-flex align-items-center gap-1" style="font-size:12px;color:var(--on-surface-variant);">
                                    <span class="material-symbols-outlined" style="font-size:16px;color:var(--tertiary);">settings</span>
                                    {{ $vehicle->transmission->label() }}
                                </div>
                                <div class="d-flex align-items-center gap-1" style="font-size:12px;color:var(--on-surface-variant);">
                                    <span class="material-symbols-outlined" style="font-size:16px;color:var(--tertiary);">local_gas_station</span>
                                    {{ $vehicle->fuel_type->label() }}
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Auto-adjusted Schedule Info --}}
                    @if(!empty($autoAdjustedSchedule))
                        <div class="p-3 mb-3 rounded-3 d-flex align-items-start gap-2" style="background:#fef3c7;border:1px solid #fde68a;color:#92400e;font-size:12.5px;">
                            <span class="material-symbols-outlined flex-shrink-0" style="font-size:18px;">event_busy</span>
                            <div>
                                <strong>Jadwal disesuaikan otomatis ke tanggal terdekat yang tersedia.</strong>
                                Tanggal awal yang diminta sedang terpakai atau masih dalam masa inspeksi staf (+{{ $inspectionBufferDays }} hari setelah pengembalian).
                            </div>
                        </div>
                    @endif

                    {{-- Schedule --}}
                    <div class="row g-3 mb-2">
                        <div class="col-12 col-sm-6">
                            <label class="stitch-label">
                                Waktu Penjemputan / Ambil <span class="req">*</span>
                            </label>
                            <input type="text" name="pickup_datetime" id="pickup_datetime"
                                   value="{{ old('pickup_datetime', $pickupDatetime->format('Y-m-d H:i')) }}" required
                                   placeholder="Pilih tanggal & jam ambil"
                                   class="stitch-input" style="height:44px;background:#fff;">
                            @error('pickup_datetime')
                                <div style="font-size:12px;color:var(--error);margin-top:4px;">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-12 col-sm-6">
                            <label class="stitch-label">
                                Waktu Pengembalian <span class="req">*</span>
                            </label>
                            <input type="text" name="return_datetime" id="return_datetime"
                                   value="{{ old('return_datetime', $returnDatetime->format('Y-m-d H:i')) }}" required
                                   placeholder="Pilih tanggal & jam kembali"
                                   class="stitch-input" style="height:44px;background:#fff;">
                            @error('return_datetime')
                                <div style="font-size:12px;color:var(--error);margin-top:4px;">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    {{-- Ketentuan Durasi & Buffer Inspeksi --}}
                    <div class="p-2.5 px-3 mb-3 rounded-3 d-flex flex-wrap align-items-center justify-content-between gap-2"
                         style="background:rgba(24, 122, 91, 0.07);border:1px solid rgba(24, 122, 91, 0.22);font-size:12px;color:var(--on-surface-variant);">
                        <div class="d-flex align-items-center gap-1.5">
                            <span class="material-symbols-outlined" style="font-size:16px;color:var(--primary);">info</span>
                            <span>
                                Durasi sewa: <strong>Min. {{ $minRentalDays }} hari</strong> &bull; <strong>Maks. {{ $maxRentalDays }} hari</strong> per pemesanan.
                            </span>
                        </div>
                        <span style="font-size:11.5px;color:var(--primary);font-weight:600;">
                            +{{ $inspectionBufferDays }} hari masa inspeksi staf pasca-sewa otomatis dikunci
                        </span>
                    </div>

                    {{-- Client-side schedule conflict warning --}}
                    <div id="schedule-conflict-alert" class="p-2.5 px-3 mb-3 rounded-3 d-none align-items-center gap-2"
                         style="background:#fef2f2;border:1px solid #fecaca;color:#991b1b;font-size:12px;">
                        <span class="material-symbols-outlined" style="font-size:17px;">error</span>
                        <span id="schedule-conflict-text">Rentang tanggal melewati jadwal sewa atau masa pengecekan unit.</span>
                    </div>

                    {{-- Pricing preview --}}
                    <div class="stitch-info-row d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
                        <div class="d-flex align-items-center gap-1" style="font-size:12px;color:var(--on-surface-variant);">
                            <span class="material-symbols-outlined" style="font-size:16px;color:var(--primary);">calendar_month</span>
                            Durasi Terhitung:
                        </div>
                        <span id="card-duration-label" style="font-size:12px;font-weight:700;color:var(--primary-container);">{{ $pricing['rental_days'] }} Hari (Maks. {{ $maxRentalDays }} Hari)</span>
                    </div>

                    {{-- Kalender Ketersediaan Unit (28 Hari Ke Depan) --}}
                    <div class="p-3 rounded-3" style="background:var(--surface-container-low);border:1px solid var(--outline-variant);">
                        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-2">
                            <div class="d-flex align-items-center gap-1.5">
                                <span class="material-symbols-outlined" style="font-size:18px;color:var(--primary);">event_available</span>
                                <span style="font-size:13px;font-weight:700;color:var(--on-surface);">Kalender Ketersediaan Unit (28 Hari Ke Depan)</span>
                            </div>
                            <div class="d-flex flex-wrap align-items-center gap-2" style="font-size:11px;">
                                <span class="d-inline-flex align-items-center gap-1">
                                    <span style="width:10px;height:10px;border-radius:3px;background:#fff;border:1px solid #bec9c2;display:inline-block;"></span>Tersedia
                                </span>
                                <span class="d-inline-flex align-items-center gap-1">
                                    <span style="width:10px;height:10px;border-radius:3px;background:#fee2e2;border:1px solid #fecaca;display:inline-block;"></span>Disewa
                                </span>
                                <span class="d-inline-flex align-items-center gap-1">
                                    <span style="width:10px;height:10px;border-radius:3px;background:#fef3c7;border:1px solid #fde68a;display:inline-block;"></span>Inspeksi Staf (+{{ $inspectionBufferDays }} hr)
                                </span>
                            </div>
                        </div>

                        @php
                            $calStart = now()->startOfDay();
                        @endphp
                        <div class="tm-cal-grid mb-2">
                            @for($d = 0; $d < 28; $d++)
                                @php
                                    $day = $calStart->copy()->addDays($d);
                                    $dayStr = $day->format('Y-m-d');
                                    $cellClass = 'tm-cal-free';
                                    $cellTitle = 'Tersedia: ' . $day->translatedFormat('d M Y');
                                    foreach ($blockedRanges as $br) {
                                        if ($dayStr >= $br['start_date'] && $dayStr <= $br['return_date']) {
                                            $cellClass = 'tm-cal-busy';
                                            $cellTitle = 'Sedang disewa / perawatan (' . $br['status'] . ')';
                                            break;
                                        }
                                        if ($dayStr > $br['return_date'] && $dayStr <= $br['blocked_until_date']) {
                                            $cellClass = 'tm-cal-buffer';
                                            $cellTitle = 'Dikunci: Pengecekan & inspeksi staf (+' . $inspectionBufferDays . ' hari)';
                                            break;
                                        }
                                    }
                                @endphp
                                <div class="tm-cal-cell {{ $cellClass }}" title="{{ $cellTitle }}">
                                    <div style="font-size:9.5px;opacity:0.75;font-weight:500;">{{ $day->translatedFormat('D') }}</div>
                                    <div>{{ $day->format('d M') }}</div>
                                </div>
                            @endfor
                        </div>

                        @if(count($blockedRanges) > 0)
                            <div class="pt-2 border-top d-flex flex-column gap-1" style="border-color:var(--outline-variant) !important;font-size:11.5px;color:var(--on-surface-variant);">
                                <strong style="color:var(--on-surface);">Jadwal Terkunci pada Unit Ini:</strong>
                                @foreach($blockedRanges as $br)
                                    <div class="d-flex align-items-center gap-1.5">
                                        <span class="material-symbols-outlined" style="font-size:14px;color:#b45309;">lock_clock</span>
                                        <span>{{ $br['label'] }} &mdash; <strong style="color:var(--primary);">bisa dipesan mulai {{ \Carbon\Carbon::parse($br['available_from_date'])->translatedFormat('d M Y') }}</strong></span>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div style="font-size:11.5px;color:var(--primary);font-weight:600;">
                                Unit ini bebas jadwal aktif &mdash; seluruh tanggal ke depan siap dipilih.
                            </div>
                        @endif
                    </div>
                </div>

                {{-- CARD 2: Lokasi Penjemputan --}}
                <div class="stitch-card mb-3">
                    <div class="d-flex align-items-center justify-content-between pb-3 mb-3" style="border-bottom:1px solid var(--surface-container-low);">
                        <div class="d-flex align-items-center gap-2">
                            <div class="stitch-section-icon">
                                <span class="material-symbols-outlined" style="font-size:20px;">location_on</span>
                            </div>
                            <h2 style="font-family:var(--font-heading);font-size:18px;font-weight:700;color:var(--on-surface);margin:0;">
                                2. Lokasi Penjemputan <span style="color:var(--error);">*</span>
                            </h2>
                        </div>
                        <button type="button" id="btn-pickup-gps" class="btn-stitch-text">
                            <span class="material-symbols-outlined" style="font-size:16px;vertical-align:middle;">my_location</span>
                            Lokasi Saya
                        </button>
                    </div>

                    <div class="mb-3 position-relative">
                        <div id="pickup-map" class="w-100 rounded-3" style="height:240px;border:1px solid var(--outline-variant);"></div>
                        <div class="position-absolute bottom-0 start-0 m-2 px-2 py-1 bg-white rounded-2"
                             style="font-size:11px;z-index:400;border:1px solid var(--outline-variant);box-shadow:0 2px 8px rgba(0,0,0,.08);">
                            <span id="pickup-coords-display">
                                Lat: {{ old('pickup_latitude', '-7.7956') }}, Lng: {{ old('pickup_longitude', '110.3695') }}
                            </span>
                        </div>
                        <input type="hidden" name="pickup_latitude" id="pickup_latitude" value="{{ old('pickup_latitude', '-7.7956000') }}">
                        <input type="hidden" name="pickup_longitude" id="pickup_longitude" value="{{ old('pickup_longitude', '110.3695000') }}">
                    </div>

                    <div class="regional-box">
                        <div class="row g-2 mb-2">
                            <div class="col-12 col-sm-6">
                                <label class="stitch-label">Provinsi</label>
                                <select name="pickup_province_id" id="pickup_province_id" class="stitch-select">
                                    <option value="">-- Pilih Provinsi --</option>
                                    @foreach($provinces as $prov)
                                        <option value="{{ $prov->id }}" {{ old('pickup_province_id', '34') == $prov->id ? 'selected' : '' }}>
                                            {{ $prov->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-12 col-sm-6">
                                <label class="stitch-label">Kota / Kabupaten</label>
                                <select name="pickup_regency_id" id="pickup_regency_id" class="stitch-select">
                                    <option value="">-- Pilih Kota / Kabupaten --</option>
                                </select>
                            </div>
                        </div>
                        <div class="row g-2 mb-2">
                            <div class="col-12 col-sm-6">
                                <label class="stitch-label">Kecamatan</label>
                                <select name="pickup_district_id" id="pickup_district_id" class="stitch-select">
                                    <option value="">-- Pilih Kecamatan --</option>
                                </select>
                            </div>
                            <div class="col-12 col-sm-6">
                                <label class="stitch-label">Kelurahan / Desa</label>
                                <select name="pickup_village_id" id="pickup_village_id" class="stitch-select">
                                    <option value="">-- Pilih Kelurahan / Desa --</option>
                                </select>
                            </div>
                        </div>
                        <div class="row g-2 mb-2">
                            <div class="col-12 col-sm-6">
                                <label class="stitch-label">RT / RW (Opsional)</label>
                                <input type="text" name="pickup_rt_rw" id="pickup_rt_rw"
                                       value="{{ old('pickup_rt_rw') }}" placeholder="Contoh: RT 03 / RW 05"
                                       class="stitch-input" style="height:44px;">
                            </div>
                            <div class="col-12 col-sm-6">
                                <label class="stitch-label">Kode Pos</label>
                                <input type="text" name="pickup_postal_code" id="pickup_postal_code"
                                       value="{{ old('pickup_postal_code') }}" placeholder="Contoh: 55271"
                                       class="stitch-input" style="height:44px;">
                            </div>
                        </div>
                        <div>
                            <label class="stitch-label">Detail Alamat Jalan, Gedung / Patokan <span class="req">*</span></label>
                            <textarea name="pickup_address" id="pickup_address" rows="2" required
                                      placeholder="Contoh: Jl. Malioboro No. 45, depan lobby barat Hotel Grand Inna"
                                      class="stitch-textarea">{{ old('pickup_address', $pickupAddress) }}</textarea>
                            @error('pickup_address')
                                <div style="font-size:12px;color:var(--error);margin-top:4px;">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                {{-- CARD 3: Lokasi Pengembalian --}}
                <div class="stitch-card mb-3">
                    <div class="d-flex align-items-center justify-content-between pb-3 mb-3" style="border-bottom:1px solid var(--surface-container-low);">
                        <div class="d-flex align-items-center gap-2">
                            <div class="stitch-section-icon">
                                <span class="material-symbols-outlined" style="font-size:20px;">directions_car</span>
                            </div>
                            <h2 style="font-family:var(--font-heading);font-size:18px;font-weight:700;color:var(--on-surface);margin:0;">
                                3. Lokasi Pengembalian <span style="color:var(--error);">*</span>
                            </h2>
                        </div>
                    </div>

                    <div class="p-3 mb-3 d-flex align-items-center justify-content-between rounded-3"
                         style="background:rgba(0,96,69,.06);border:1px solid rgba(0,96,69,.2);">
                        <div class="form-check mb-0">
                            <input class="form-check-input" type="checkbox" id="same_as_pickup" name="same_as_pickup"
                                   value="1" checked style="accent-color:var(--primary);width:1.1rem;height:1.1rem;">
                            <label class="form-check-label fw-semibold" for="same_as_pickup" style="font-size:13px;cursor:pointer;color:var(--on-surface);">
                                Lokasi pengembalian sama dengan titik penjemputan
                            </label>
                        </div>
                        <span style="font-size:11px;font-weight:600;padding:2px 8px;border-radius:999px;background:var(--primary-fixed);color:var(--on-primary-fixed-variant);">Sinkron Otomatis</span>
                    </div>

                    <div id="return-address-container" class="d-none">
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <span style="font-size:12px;color:var(--on-surface-variant);">Tentukan titik peta pengembalian:</span>
                            <button type="button" id="btn-return-gps" class="btn-stitch-text">
                                <span class="material-symbols-outlined" style="font-size:16px;vertical-align:middle;">my_location</span>
                                Lokasi Saya
                            </button>
                        </div>
                        <div class="mb-3 position-relative">
                            <div id="return-map" class="w-100 rounded-3" style="height:240px;border:1px solid var(--outline-variant);"></div>
                            <div class="position-absolute bottom-0 start-0 m-2 px-2 py-1 bg-white rounded-2"
                                 style="font-size:11px;z-index:400;border:1px solid var(--outline-variant);">
                                <span id="return-coords-display">
                                    Lat: {{ old('return_latitude', '-7.7956') }}, Lng: {{ old('return_longitude', '110.3695') }}
                                </span>
                            </div>
                            <input type="hidden" name="return_latitude" id="return_latitude" value="{{ old('return_latitude', '-7.7956000') }}">
                            <input type="hidden" name="return_longitude" id="return_longitude" value="{{ old('return_longitude', '110.3695000') }}">
                        </div>
                        <div class="regional-box">
                            <div class="row g-2 mb-2">
                                <div class="col-12 col-sm-6">
                                    <label class="stitch-label">Provinsi</label>
                                    <select name="return_province_id" id="return_province_id" class="stitch-select">
                                        <option value="">-- Pilih Provinsi --</option>
                                        @foreach($provinces as $prov)
                                            <option value="{{ $prov->id }}">{{ $prov->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-12 col-sm-6">
                                    <label class="stitch-label">Kota / Kabupaten</label>
                                    <select name="return_regency_id" id="return_regency_id" class="stitch-select">
                                        <option value="">-- Pilih Kota / Kabupaten --</option>
                                    </select>
                                </div>
                            </div>
                            <div class="row g-2 mb-2">
                                <div class="col-12 col-sm-6">
                                    <label class="stitch-label">Kecamatan</label>
                                    <select name="return_district_id" id="return_district_id" class="stitch-select">
                                        <option value="">-- Pilih Kecamatan --</option>
                                    </select>
                                </div>
                                <div class="col-12 col-sm-6">
                                    <label class="stitch-label">Kelurahan / Desa</label>
                                    <select name="return_village_id" id="return_village_id" class="stitch-select">
                                        <option value="">-- Pilih Kelurahan / Desa --</option>
                                    </select>
                                </div>
                            </div>
                            <div class="row g-2 mb-2">
                                <div class="col-12 col-sm-6">
                                    <label class="stitch-label">RT / RW (Opsional)</label>
                                    <input type="text" name="return_rt_rw" id="return_rt_rw"
                                           value="{{ old('return_rt_rw') }}" placeholder="Contoh: RT 01 / RW 02"
                                           class="stitch-input" style="height:44px;">
                                </div>
                                <div class="col-12 col-sm-6">
                                    <label class="stitch-label">Kode Pos</label>
                                    <input type="text" name="return_postal_code" id="return_postal_code"
                                           value="{{ old('return_postal_code') }}" placeholder="Contoh: 55271"
                                           class="stitch-input" style="height:44px;">
                                </div>
                            </div>
                            <div>
                                <label class="stitch-label">Detail Alamat Pengembalian <span class="req">*</span></label>
                                <textarea name="return_address" id="return_address" rows="2"
                                          placeholder="Alamat lengkap lokasi pengembalian mobil"
                                          class="stitch-textarea">{{ old('return_address', $returnAddress) }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- CARD 4: Layanan Tambahan & Catatan --}}
                <div class="stitch-card mb-3">
                    <div class="d-flex align-items-center gap-2 pb-3 mb-3" style="border-bottom:1px solid var(--surface-container-low);">
                        <div class="stitch-section-icon">
                            <span class="material-symbols-outlined" style="font-size:20px;">badge</span>
                        </div>
                        <h2 style="font-family:var(--font-heading);font-size:18px;font-weight:700;color:var(--on-surface);margin:0;">4. Layanan & Catatan</h2>
                    </div>

                    <div class="p-3 mb-3 rounded-3 d-flex align-items-center gap-3"
                         style="background:var(--surface-container-low);border:1px solid var(--outline-variant);">
                        <input class="form-check-input mt-0" type="checkbox" name="needs_driver" id="needs_driver"
                               value="1" {{ old('needs_driver', $needsDriver) ? 'checked' : '' }}
                               style="width:1.2rem;height:1.2rem;accent-color:var(--primary);flex-shrink:0;">
                        <label class="cursor-pointer" for="needs_driver" style="cursor:pointer;">
                            <span class="d-block fw-bold" style="font-size:14px;color:var(--on-surface);">Gunakan Layanan Sopir</span>
                            <span style="font-size:12px;color:var(--on-surface-variant);">Sopir profesional berpengalaman (+ Rp 150.000 / hari)</span>
                        </label>
                    </div>

                    <label class="stitch-label">Catatan Tambahan untuk Admin (Opsional)</label>
                    <textarea name="notes" id="notes" rows="3"
                              placeholder="Informasi khusus untuk staf serah terima, estimasi kedatangan, dsb."
                              class="stitch-textarea">{{ old('notes') }}</textarea>
                </div>

                {{-- Submit --}}
                <div class="d-flex flex-column flex-sm-row align-items-center justify-content-between gap-3 pt-2">
                    <span style="font-size:12px;color:var(--on-surface-variant);display:flex;align-items:center;gap:6px;">
                        <span class="material-symbols-outlined" style="font-size:16px;color:var(--primary);">verified_user</span>
                        Pemesanan aman dengan sistem anti double-booking.
                    </span>
                    <button type="submit" class="btn-stitch-submit">
                        <span class="material-symbols-outlined" style="font-size:20px;">send</span>
                        Ajukan Booking
                    </button>
                </div>
            </form>
        </div>

        {{-- RIGHT COLUMN: Sticky Summary --}}
        <div class="col-12 col-lg-4">
            <div class="stitch-sidebar-card position-sticky" style="top:88px;">
                <div class="d-flex align-items-center justify-content-between pb-3 mb-3" style="border-bottom:1px solid var(--outline-variant);">
                    <div class="d-flex align-items-center gap-2">
                        <span class="material-symbols-outlined" style="font-size:22px;color:var(--primary-container);">receipt_long</span>
                        <h2 style="font-family:var(--font-heading);font-size:18px;font-weight:700;color:var(--on-surface);margin:0;">Ringkasan Biaya</h2>
                    </div>
                    <span style="font-size:11px;color:var(--on-surface-variant);">Estimasi Resmi</span>
                </div>

                {{-- Vehicle Snapshot --}}
                <div class="d-flex align-items-center gap-3 p-3 rounded-3 mb-3" style="background:var(--surface-container-low);">
                    <div style="width:64px;height:48px;border-radius:8px;overflow:hidden;background:var(--surface-container-high);flex-shrink:0;">
                        @if($vehicle->primaryImage)
                            <img src="{{ asset('storage/' . $vehicle->primaryImage->image_path) }}" class="w-100 h-100 object-fit-cover">
                        @else
                            <div class="d-flex align-items-center justify-content-center h-100">
                                <span class="material-symbols-outlined" style="font-size:20px;color:var(--on-surface-variant);">directions_car</span>
                            </div>
                        @endif
                    </div>
                    <div class="min-w-0 flex-grow-1">
                        <div style="font-size:12px;font-weight:700;color:var(--on-surface);overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">
                            {{ $vehicle->brand }} {{ $vehicle->model }}
                        </div>
                        <div id="summary-snapshot-days" style="font-size:11px;font-weight:500;color:var(--primary);">{{ $pricing['rental_days'] }} Hari Sewa</div>
                    </div>
                </div>

                {{-- Cost Breakdown --}}
                <div class="d-flex flex-column gap-2 mb-2">
                    <div class="stitch-price-row">
                        <span style="color:var(--on-surface-variant);">Tarif Sewa / Hari:</span>
                        <span style="font-weight:600;color:var(--on-surface);">Rp {{ number_format($pricing['daily_rate_snapshot'], 0, ',', '.') }}</span>
                    </div>
                    <div class="stitch-price-row">
                        <span style="color:var(--on-surface-variant);">Durasi (Maks. {{ $maxRentalDays }} hr):</span>
                        <span id="summary-duration" style="font-weight:600;color:var(--on-surface);">{{ $pricing['rental_days'] }} Hari</span>
                    </div>
                    <div class="stitch-price-row">
                        <span style="color:var(--on-surface-variant);">Subtotal Sewa:</span>
                        <span id="summary-subtotal" style="font-weight:600;color:var(--on-surface);">Rp {{ number_format($pricing['subtotal'], 0, ',', '.') }}</span>
                    </div>
                    <div id="summary-driver-row" class="stitch-price-row {{ $pricing['additional_fee'] > 0 ? '' : 'd-none' }}">
                        <span id="summary-driver-label" style="color:var(--on-surface-variant);">Biaya Sopir ({{ $pricing['rental_days'] }} hr):</span>
                        <span id="summary-driver-fee" style="font-weight:600;color:var(--primary);">+ Rp {{ number_format($pricing['additional_fee'], 0, ',', '.') }}</span>
                    </div>
                    <div class="stitch-price-row" style="padding-top:.5rem;border-top:1px solid var(--outline-variant);">
                        <span style="color:var(--on-surface-variant);">Proteksi Standar:</span>
                        <span style="font-weight:600;color:var(--primary);">Termasuk</span>
                    </div>
                    <div class="stitch-price-row">
                        <span style="color:var(--on-surface-variant);">Deposit Jaminan (Kembali):</span>
                        <span style="font-weight:600;color:var(--on-surface);">Rp {{ number_format($pricing['deposit_amount'], 0, ',', '.') }}</span>
                    </div>
                </div>

                <div class="stitch-total-row">
                    <span style="font-weight:700;font-size:14px;color:var(--on-surface);">Total Pembayaran:</span>
                    <span id="summary-total" style="font-family:var(--font-heading);font-size:22px;font-weight:800;color:var(--primary-container);">
                        Rp {{ number_format($pricing['total_amount'], 0, ',', '.') }}
                    </span>
                </div>

                {{-- Trust Info --}}
                <div class="mt-3 p-3 rounded-3" style="background:rgba(0,96,69,.06);border:1px solid rgba(0,96,69,.15);">
                    <div class="d-flex align-items-center gap-2 mb-1">
                        <span class="material-symbols-outlined" style="font-size:16px;color:var(--primary);">info</span>
                        <span style="font-size:12px;font-weight:700;color:var(--on-surface);">Info Serah Terima</span>
                    </div>
                    <p style="font-size:12px;color:var(--on-surface-variant);margin:0;line-height:1.5;">
                        Staf kami akan menghubungi Anda sebelum waktu penjemputan dan menyesuaikan titik temu sesuai pin peta.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    // ── Calendar Availability, Max Rental Days & Live Pricing ──
    const blockedRanges = @json($blockedRanges ?? []);
    const minRentalDays = {{ (int) ($minRentalDays ?? 1) }};
    const maxRentalDays = {{ (int) ($maxRentalDays ?? 30) }};
    const dailyRate = {{ (float) $vehicle->daily_rate }};
    const driverDailyFee = 150000;

    const pickupInput = document.getElementById('pickup_datetime');
    const returnInput = document.getElementById('return_datetime');
    const driverCheckbox = document.getElementById('needs_driver');
    const conflictAlert = document.getElementById('schedule-conflict-alert');
    const conflictText = document.getElementById('schedule-conflict-text');
    const submitBtn = document.querySelector('#booking-form button[type="submit"]');

    const disableConfig = blockedRanges.map(r => ({
        from: r.start_date,
        to: r.blocked_until_date
    }));

    function formatIDR(num) {
        return 'Rp ' + Math.round(num).toLocaleString('id-ID');
    }

    function toYmd(d) {
        const y = d.getFullYear();
        const m = String(d.getMonth() + 1).padStart(2, '0');
        const day = String(d.getDate()).padStart(2, '0');
        return `${y}-${m}-${day}`;
    }

    function findRangeConflict(startDate, endDate) {
        if (!startDate || !endDate) return null;
        const sStr = toYmd(startDate);
        const eStr = toYmd(endDate);
        for (const r of blockedRanges) {
            if (r.start_date <= eStr && r.blocked_until_date >= sStr) {
                return r;
            }
        }
        return null;
    }

    function nextBlockedStartAfter(startDate) {
        if (!startDate) return null;
        const sStr = toYmd(startDate);
        let earliest = null;
        for (const r of blockedRanges) {
            if (r.start_date > sStr) {
                if (!earliest || r.start_date < earliest) earliest = r.start_date;
            }
        }
        return earliest;
    }

    function recalcScheduleAndPrice() {
        const pVal = pickupInput.value ? new Date(pickupInput.value.replace(' ', 'T')) : null;
        const rVal = returnInput.value ? new Date(returnInput.value.replace(' ', 'T')) : null;
        if (!pVal || !rVal || isNaN(pVal) || isNaN(rVal)) return;

        const pDay = new Date(pVal.getFullYear(), pVal.getMonth(), pVal.getDate());
        const rDay = new Date(rVal.getFullYear(), rVal.getMonth(), rVal.getDate());
        const rawDiffDays = Math.round((rDay - pDay) / 86400000);
        const rentalDays = Math.max(1, rawDiffDays);

        let errorMsg = '';
        if (rVal <= pVal) {
            errorMsg = 'Waktu pengembalian harus lebih lambat daripada waktu penjemputan.';
        } else if (rentalDays > maxRentalDays) {
            errorMsg = `Durasi sewa maksimal adalah ${maxRentalDays} hari (pilihan Anda: ${rentalDays} hari).`;
        } else if (rentalDays < minRentalDays) {
            errorMsg = `Durasi sewa minimal adalah ${minRentalDays} hari.`;
        } else {
            const conflict = findRangeConflict(pDay, rDay);
            if (conflict) {
                errorMsg = `Tanggal bertabrakan dengan jadwal unit (${conflict.label}). Pilih tanggal di luar rentang terkunci.`;
            }
        }

        if (errorMsg) {
            conflictText.textContent = errorMsg;
            conflictAlert.classList.remove('d-none');
            conflictAlert.classList.add('d-flex');
            if (submitBtn) submitBtn.disabled = true;
        } else {
            conflictAlert.classList.add('d-none');
            conflictAlert.classList.remove('d-flex');
            if (submitBtn) submitBtn.disabled = false;
        }

        const validDays = Math.max(1, rentalDays);
        const subtotal = dailyRate * validDays;
        const withDriver = driverCheckbox && driverCheckbox.checked;
        const driverFee = withDriver ? (driverDailyFee * validDays) : 0;
        const total = subtotal + driverFee;

        document.getElementById('card-duration-label').textContent = `${validDays} Hari (Maks. ${maxRentalDays} Hari)`;
        document.getElementById('summary-snapshot-days').textContent = `${validDays} Hari Sewa`;
        document.getElementById('summary-duration').textContent = `${validDays} Hari`;
        document.getElementById('summary-subtotal').textContent = formatIDR(subtotal);
        document.getElementById('summary-total').textContent = formatIDR(total);

        const driverRow = document.getElementById('summary-driver-row');
        if (withDriver) {
            driverRow.classList.remove('d-none');
            document.getElementById('summary-driver-label').textContent = `Biaya Sopir (${validDays} hr):`;
            document.getElementById('summary-driver-fee').textContent = '+ ' + formatIDR(driverFee);
        } else {
            driverRow.classList.add('d-none');
        }
    }

    let returnPicker = null;
    const pickupPicker = flatpickr(pickupInput, {
        enableTime: true,
        time_24hr: true,
        dateFormat: 'Y-m-d H:i',
        altInput: true,
        altFormat: 'd M Y, H:i',
        minDate: 'today',
        disable: disableConfig,
        onChange: function (selectedDates) {
            if (selectedDates[0] && returnPicker) {
                const pDate = selectedDates[0];
                const minRet = new Date(pDate.getTime());
                minRet.setDate(minRet.getDate() + minRentalDays);

                const maxRet = new Date(pDate.getTime());
                maxRet.setDate(maxRet.getDate() + maxRentalDays);
                maxRet.setHours(23, 59, 59);

                const nextBlock = nextBlockedStartAfter(pDate);
                if (nextBlock) {
                    const blockStart = new Date(nextBlock + 'T00:00:00');
                    blockStart.setDate(blockStart.getDate() - 1);
                    blockStart.setHours(23, 59, 59);
                    if (blockStart < maxRet) {
                        returnPicker.set('maxDate', blockStart);
                    } else {
                        returnPicker.set('maxDate', maxRet);
                    }
                } else {
                    returnPicker.set('maxDate', maxRet);
                }

                returnPicker.set('minDate', pDate);

                const curRet = returnPicker.selectedDates[0];
                if (!curRet || curRet <= pDate || ((curRet - pDate) / 86400000) > maxRentalDays) {
                    const autoRet = new Date(minRet.getTime());
                    autoRet.setHours(18, 0, 0);
                    returnPicker.setDate(autoRet, true);
                }
            }
            recalcScheduleAndPrice();
        }
    });

    const initPickupDate = pickupPicker.selectedDates[0] || new Date();
    const initMaxRet = new Date(initPickupDate.getTime());
    initMaxRet.setDate(initMaxRet.getDate() + maxRentalDays);
    initMaxRet.setHours(23, 59, 59);

    returnPicker = flatpickr(returnInput, {
        enableTime: true,
        time_24hr: true,
        dateFormat: 'Y-m-d H:i',
        altInput: true,
        altFormat: 'd M Y, H:i',
        minDate: initPickupDate,
        maxDate: initMaxRet,
        disable: disableConfig,
        onChange: function () {
            recalcScheduleAndPrice();
        }
    });

    if (driverCheckbox) {
        driverCheckbox.addEventListener('change', recalcScheduleAndPrice);
    }
    pickupInput.addEventListener('change', recalcScheduleAndPrice);
    returnInput.addEventListener('change', recalcScheduleAndPrice);
    recalcScheduleAndPrice();
    async function loadRegencies(provinceId, regencySelectId, selectedValue = '') {
        const select = document.getElementById(regencySelectId);
        select.innerHTML = '<option value="">-- Memuat... --</option>';
        if (!provinceId) { select.innerHTML = '<option value="">-- Pilih Kota / Kabupaten --</option>'; return; }
        try {
            const res = await fetch(`/regional/regencies?province_id=${provinceId}`);
            const data = await res.json();
            let html = '<option value="">-- Pilih Kota / Kabupaten --</option>';
            data.forEach(item => { html += `<option value="${item.id}" ${item.id === selectedValue ? 'selected' : ''}>${item.name}</option>`; });
            select.innerHTML = html;
        } catch (e) { select.innerHTML = '<option value="">-- Gagal memuat --</option>'; }
    }
    async function loadDistricts(regencyId, districtSelectId, selectedValue = '') {
        const select = document.getElementById(districtSelectId);
        select.innerHTML = '<option value="">-- Memuat... --</option>';
        if (!regencyId) { select.innerHTML = '<option value="">-- Pilih Kecamatan --</option>'; return; }
        try {
            const res = await fetch(`/regional/districts?regency_id=${regencyId}`);
            const data = await res.json();
            let html = '<option value="">-- Pilih Kecamatan --</option>';
            data.forEach(item => { html += `<option value="${item.id}" ${item.id === selectedValue ? 'selected' : ''}>${item.name}</option>`; });
            select.innerHTML = html;
        } catch (e) { select.innerHTML = '<option value="">-- Gagal memuat --</option>'; }
    }
    async function loadVillages(districtId, villageSelectId, selectedValue = '') {
        const select = document.getElementById(villageSelectId);
        select.innerHTML = '<option value="">-- Memuat... --</option>';
        if (!districtId) { select.innerHTML = '<option value="">-- Pilih Kelurahan / Desa --</option>'; return; }
        try {
            const res = await fetch(`/regional/villages?district_id=${districtId}`);
            const data = await res.json();
            let html = '<option value="">-- Pilih Kelurahan / Desa --</option>';
            data.forEach(item => { html += `<option value="${item.id}" data-postal="${item.postal_code || ''}" ${item.id === selectedValue ? 'selected' : ''}>${item.name}</option>`; });
            select.innerHTML = html;
        } catch (e) { select.innerHTML = '<option value="">-- Gagal memuat --</option>'; }
    }
    async function reverseGeocode(lat, lng, targetId) {
        try {
            const res = await fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lng}&zoom=18&addressdetails=1`, { headers: { 'Accept-Language': 'id' } });
            const data = await res.json();
            if (data && data.display_name) document.getElementById(targetId).value = data.display_name;
        } catch (e) { }
    }

    // Pickup Map
    const initLat = parseFloat(document.getElementById('pickup_latitude').value) || -7.7956;
    const initLng = parseFloat(document.getElementById('pickup_longitude').value) || 110.3695;
    const pickupMap = L.map('pickup-map').setView([initLat, initLng], 14);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { maxZoom: 19, attribution: '© OpenStreetMap' }).addTo(pickupMap);
    const pickupMarker = L.marker([initLat, initLng], { draggable: true }).addTo(pickupMap);
    function updatePickup(lat, lng, geocode = false) {
        document.getElementById('pickup_latitude').value = lat.toFixed(7);
        document.getElementById('pickup_longitude').value = lng.toFixed(7);
        document.getElementById('pickup-coords-display').innerText = `Lat: ${lat.toFixed(5)}, Lng: ${lng.toFixed(5)}`;
        if (geocode) reverseGeocode(lat, lng, 'pickup_address');
    }
    pickupMarker.on('dragend', e => { const p = e.target.getLatLng(); updatePickup(p.lat, p.lng, true); });
    pickupMap.on('click', e => { pickupMarker.setLatLng(e.latlng); updatePickup(e.latlng.lat, e.latlng.lng, true); });
    document.getElementById('btn-pickup-gps').addEventListener('click', () => {
        if (navigator.geolocation) navigator.geolocation.getCurrentPosition(p => {
            pickupMap.setView([p.coords.latitude, p.coords.longitude], 16);
            pickupMarker.setLatLng([p.coords.latitude, p.coords.longitude]);
            updatePickup(p.coords.latitude, p.coords.longitude, true);
        });
    });

    const pickupProv = document.getElementById('pickup_province_id');
    const pickupReg = document.getElementById('pickup_regency_id');
    const pickupDist = document.getElementById('pickup_district_id');
    const pickupVill = document.getElementById('pickup_village_id');
    const pickupPostal = document.getElementById('pickup_postal_code');
    if (pickupProv.value) {
        loadRegencies(pickupProv.value, 'pickup_regency_id', '{{ old("pickup_regency_id", "3471") }}').then(() => {
            if (pickupReg.value) loadDistricts(pickupReg.value, 'pickup_district_id', '{{ old("pickup_district_id") }}').then(() => {
                if (pickupDist.value) loadVillages(pickupDist.value, 'pickup_village_id', '{{ old("pickup_village_id") }}');
            });
        });
    }
    pickupProv.addEventListener('change', function () { loadRegencies(this.value, 'pickup_regency_id'); pickupDist.innerHTML = '<option value="">-- Pilih Kecamatan --</option>'; pickupVill.innerHTML = '<option value="">-- Pilih Kelurahan / Desa --</option>'; });
    pickupReg.addEventListener('change', function () { loadDistricts(this.value, 'pickup_district_id'); pickupVill.innerHTML = '<option value="">-- Pilih Kelurahan / Desa --</option>'; });
    pickupDist.addEventListener('change', function () { loadVillages(this.value, 'pickup_village_id'); });
    pickupVill.addEventListener('change', function () { const opt = this.options[this.selectedIndex]; if (opt && opt.dataset.postal && !pickupPostal.value.trim()) pickupPostal.value = opt.dataset.postal; });

    // Return Map
    const sameCheckbox = document.getElementById('same_as_pickup');
    const returnContainer = document.getElementById('return-address-container');
    let returnMap = null, returnMarker = null;
    function initReturnMap() {
        if (returnMap) { setTimeout(() => returnMap.invalidateSize(), 200); return; }
        const rLat = parseFloat(document.getElementById('return_latitude').value) || initLat;
        const rLng = parseFloat(document.getElementById('return_longitude').value) || initLng;
        returnMap = L.map('return-map').setView([rLat, rLng], 14);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { maxZoom: 19, attribution: '© OpenStreetMap' }).addTo(returnMap);
        returnMarker = L.marker([rLat, rLng], { draggable: true }).addTo(returnMap);
        function updateReturn(lat, lng, geocode = false) {
            document.getElementById('return_latitude').value = lat.toFixed(7);
            document.getElementById('return_longitude').value = lng.toFixed(7);
            document.getElementById('return-coords-display').innerText = `Lat: ${lat.toFixed(5)}, Lng: ${lng.toFixed(5)}`;
            if (geocode) reverseGeocode(lat, lng, 'return_address');
        }
        returnMarker.on('dragend', e => { const p = e.target.getLatLng(); updateReturn(p.lat, p.lng, true); });
        returnMap.on('click', e => { returnMarker.setLatLng(e.latlng); updateReturn(e.latlng.lat, e.latlng.lng, true); });
        document.getElementById('btn-return-gps').addEventListener('click', () => {
            if (navigator.geolocation) navigator.geolocation.getCurrentPosition(p => {
                returnMap.setView([p.coords.latitude, p.coords.longitude], 16);
                returnMarker.setLatLng([p.coords.latitude, p.coords.longitude]);
                updateReturn(p.coords.latitude, p.coords.longitude, true);
            });
        });
        const returnProv = document.getElementById('return_province_id');
        const returnReg = document.getElementById('return_regency_id');
        const returnDist = document.getElementById('return_district_id');
        const returnVill = document.getElementById('return_village_id');
        const returnPostal = document.getElementById('return_postal_code');
        returnProv.addEventListener('change', function () { loadRegencies(this.value, 'return_regency_id'); returnDist.innerHTML = '<option value="">-- Pilih Kecamatan --</option>'; returnVill.innerHTML = '<option value="">-- Pilih Kelurahan / Desa --</option>'; });
        returnReg.addEventListener('change', function () { loadDistricts(this.value, 'return_district_id'); returnVill.innerHTML = '<option value="">-- Pilih Kelurahan / Desa --</option>'; });
        returnDist.addEventListener('change', function () { loadVillages(this.value, 'return_village_id'); });
        returnVill.addEventListener('change', function () { const opt = this.options[this.selectedIndex]; if (opt && opt.dataset.postal && !returnPostal.value.trim()) returnPostal.value = opt.dataset.postal; });
    }
    sameCheckbox.addEventListener('change', function () {
        if (this.checked) returnContainer.classList.add('d-none');
        else { returnContainer.classList.remove('d-none'); initReturnMap(); }
    });
    document.getElementById('booking-form').addEventListener('submit', function () {
        if (sameCheckbox.checked) {
            ['address','latitude','longitude','province_id','regency_id','district_id','village_id','rt_rw','postal_code'].forEach(f => {
                const rEl = document.getElementById('return_' + f);
                const pEl = document.getElementById('pickup_' + f);
                if (rEl && pEl) rEl.value = pEl.value;
            });
        }
    });
});
</script>
@endpush
