@extends('layouts.customer')

@section('title', 'Riwayat Pesanan Saya – TripMate')

@section('content')
<div style="max-width:1280px;margin:0 auto;">

    {{-- Page Header --}}
    <div class="mb-4 d-flex flex-column flex-md-row align-items-start align-items-md-end justify-content-between gap-3">
        <div>
            <div class="d-flex align-items-center gap-2 mb-1">
                <span style="display:inline-flex;width:10px;height:10px;border-radius:50%;background:var(--primary-container);"></span>
                <span style="font-size:11px;font-weight:700;color:var(--primary);text-transform:uppercase;letter-spacing:.08em;">Aktivitas Booking Saya</span>
            </div>
            <h1 style="font-family:var(--font-heading);font-size:28px;font-weight:700;color:var(--on-surface);margin:0 0 .25rem;">Booking Saya</h1>
            <p style="font-size:14px;color:var(--on-surface-variant);margin:0;">
                Daftar seluruh reservasi kendaraan Anda di TripMate
            </p>
        </div>
        <a href="{{ route('customer.vehicles.index') }}"
           style="height:44px;padding:0 1.25rem;background:var(--primary-container);color:var(--on-primary);border:none;border-radius:10px;font-size:14px;font-weight:700;display:inline-flex;align-items:center;gap:8px;text-decoration:none;transition:background .2s;"
           onmouseover="this.style.background='var(--primary)'" onmouseout="this.style.background='var(--primary-container)'">
            <span class="material-symbols-outlined" style="font-size:18px;">add</span>
            Pesan Mobil Baru
        </a>
    </div>

    {{-- Search & Filter Bar --}}
    <div class="d-flex flex-column flex-md-row align-items-stretch align-items-md-center justify-content-between gap-3 mb-4 p-3 rounded-3"
         style="background:var(--surface-container-low);border:1px solid var(--outline-variant);">
        {{-- Status Filter Tabs --}}
        <div class="d-flex align-items-center gap-1 p-1 rounded-3" style="background:var(--surface-container);">
            @php
                $currentStatus = request('status', '');
                $statusTabs = [
                    '' => ['Semua', $bookings->total()],
                    'pending' => ['Menunggu', null],
                    'confirmed' => ['Dikonfirmasi', null],
                    'ongoing' => ['Berlangsung', null],
                    'completed' => ['Selesai', null],
                    'cancelled' => ['Dibatalkan', null],
                ];
            @endphp
            @foreach($statusTabs as $val => $info)
                <a href="{{ route('customer.bookings.index', array_merge(request()->all(), ['status' => $val])) }}"
                   style="padding:.4rem .75rem;border-radius:8px;font-size:12px;font-weight:600;text-decoration:none;transition:all .15s;white-space:nowrap;
                          {{ $currentStatus === $val ? 'background:var(--surface-lowest);color:var(--on-surface);box-shadow:0 1px 4px rgba(0,0,0,.08);' : 'color:var(--on-surface-variant);' }}">
                    {{ $info[0] }}
                    @if($val === '' && $info[1])
                        <span style="margin-left:4px;padding:1px 6px;background:var(--surface-container-high);border-radius:999px;font-size:11px;">{{ $info[1] }}</span>
                    @endif
                </a>
            @endforeach
        </div>
        {{-- Sort --}}
        <div class="d-flex align-items-center gap-2">
            <span style="font-size:12px;color:var(--on-surface-variant);">Urutkan:</span>
            <select onchange="window.location.href=this.value"
                    style="height:36px;padding:0 .75rem;background:var(--surface-lowest);border:1px solid var(--outline-variant);border-radius:8px;font-size:12px;color:var(--on-surface);">
                <option value="{{ route('customer.bookings.index', array_merge(request()->all(), ['sort' => 'terbaru'])) }}" {{ request('sort','terbaru') === 'terbaru' ? 'selected' : '' }}>Terbaru</option>
                <option value="{{ route('customer.bookings.index', array_merge(request()->all(), ['sort' => 'terlama'])) }}" {{ request('sort') === 'terlama' ? 'selected' : '' }}>Terlama</option>
            </select>
        </div>
    </div>

    {{-- Bookings List --}}
    <div class="d-flex flex-column gap-3">
        @forelse($bookings as $b)
            @php
                $statusColors = match($b->status->value) {
                    'pending'   => ['bg' => 'rgba(245,158,11,.12)', 'color' => '#92400e', 'border' => 'rgba(245,158,11,.3)'],
                    'confirmed' => ['bg' => 'rgba(0,96,69,.1)',    'color' => '#005035', 'border' => 'rgba(0,96,69,.25)'],
                    'ongoing'   => ['bg' => 'rgba(99,102,241,.1)', 'color' => '#3730a3', 'border' => 'rgba(99,102,241,.25)'],
                    'completed' => ['bg' => 'rgba(0,96,69,.08)',   'color' => '#006045', 'border' => 'rgba(0,96,69,.2)'],
                    'cancelled' => ['bg' => 'rgba(186,26,26,.08)', 'color' => '#ba1a1a', 'border' => 'rgba(186,26,26,.2)'],
                    default     => ['bg' => 'var(--surface-container)', 'color' => 'var(--on-surface-variant)', 'border' => 'var(--outline-variant)'],
                };
            @endphp
            <div style="background:var(--surface-lowest);border:1px solid var(--outline-variant);border-radius:14px;overflow:hidden;transition:box-shadow .2s;"
                 onmouseover="this.style.boxShadow='0 4px 20px rgba(0,0,0,.08)'"
                 onmouseout="this.style.boxShadow='none'">
                {{-- Card Top Bar --}}
                <div class="d-flex align-items-center justify-content-between px-4 py-2"
                     style="background:var(--surface-container-low);border-bottom:1px solid var(--outline-variant);">
                    <div class="d-flex align-items-center gap-3">
                        <span style="font-family:monospace;font-weight:700;font-size:13px;color:var(--primary);">{{ $b->booking_code }}</span>
                        <span style="padding:2px 10px;border-radius:999px;font-size:11px;font-weight:700;background:{{ $statusColors['bg'] }};color:{{ $statusColors['color'] }};border:1px solid {{ $statusColors['border'] }};">
                            {{ $b->status->label() }}
                        </span>
                    </div>
                    <span style="font-size:11px;color:var(--on-surface-variant);">{{ $b->created_at->format('d M Y') }}</span>
                </div>

                {{-- Card Body --}}
                <div class="p-4 d-flex flex-column flex-md-row align-items-start align-items-md-center justify-content-between gap-3">
                    <div class="d-flex align-items-center gap-3">
                        {{-- Vehicle Image --}}
                        <div style="width:80px;height:60px;border-radius:10px;overflow:hidden;background:var(--surface-container-low);flex-shrink:0;">
                            @if($b->vehicle->primaryImage)
                                <img src="{{ asset('storage/' . $b->vehicle->primaryImage->image_path) }}" class="w-100 h-100 object-fit-cover">
                            @else
                                <div class="d-flex align-items-center justify-content-center h-100">
                                    <span class="material-symbols-outlined" style="font-size:28px;color:var(--on-surface-variant);">directions_car</span>
                                </div>
                            @endif
                        </div>
                        <div>
                            <div style="font-size:12px;color:var(--on-surface-variant);margin-bottom:2px;">{{ $b->vehicle->category->label() }}</div>
                            <h4 style="font-family:var(--font-heading);font-size:17px;font-weight:700;color:var(--on-surface);margin:0 0 .25rem;">
                                {{ $b->vehicle->brand }} {{ $b->vehicle->model }}
                            </h4>
                            <div class="d-flex flex-wrap gap-3" style="font-size:12px;color:var(--on-surface-variant);">
                                <span style="display:flex;align-items:center;gap:4px;">
                                    <span class="material-symbols-outlined" style="font-size:14px;color:var(--primary);">calendar_month</span>
                                    {{ $b->pickup_datetime->format('d M Y H:i') }} – {{ $b->return_datetime->format('d M Y H:i') }}
                                </span>
                                <span style="display:flex;align-items:center;gap:4px;">
                                    <span class="material-symbols-outlined" style="font-size:14px;color:var(--primary);">schedule</span>
                                    {{ $b->rental_days }} Hari
                                </span>
                                <span style="display:flex;align-items:center;gap:4px;font-weight:600;color:var(--on-surface);">
                                    <span class="material-symbols-outlined" style="font-size:14px;color:var(--primary);">receipt_long</span>
                                    Total: Rp {{ number_format((float) $b->total_amount, 0, ',', '.') }}
                                </span>
                            </div>
                        </div>
                    </div>

                    {{-- Action Buttons --}}
                    <div class="d-flex align-items-center gap-2 flex-shrink-0">
                        <a href="{{ route('customer.bookings.show', $b) }}"
                           style="height:38px;padding:0 1rem;background:var(--surface-container-low);border:1px solid var(--outline-variant);border-radius:8px;font-size:13px;font-weight:600;color:var(--on-surface);text-decoration:none;display:inline-flex;align-items:center;gap:6px;transition:background .15s;"
                           onmouseover="this.style.background='var(--surface-container)'" onmouseout="this.style.background='var(--surface-container-low)'">
                            <span class="material-symbols-outlined" style="font-size:16px;">visibility</span>
                            Lihat Rincian
                        </a>
                        @if($b->status->value === 'pending')
                            <a href="{{ route('customer.bookings.payment', $b) }}"
                               style="height:38px;padding:0 1rem;background:var(--primary-container);color:var(--on-primary);border:none;border-radius:8px;font-size:13px;font-weight:700;text-decoration:none;display:inline-flex;align-items:center;gap:6px;transition:background .2s;"
                               onmouseover="this.style.background='var(--primary)'" onmouseout="this.style.background='var(--primary-container)'">
                                <span class="material-symbols-outlined" style="font-size:16px;">credit_card</span>
                                Bayar Sekarang
                            </a>
                        @endif
                        @if(in_array($b->status->value, ['completed']) && !$b->review)
                            <a href="{{ route('customer.bookings.review.create', $b) }}"
                               style="height:38px;padding:0 1rem;background:var(--primary-fixed);color:var(--on-primary-fixed-variant);border:none;border-radius:8px;font-size:13px;font-weight:700;text-decoration:none;display:inline-flex;align-items:center;gap:6px;">
                                <span class="material-symbols-outlined" style="font-size:16px;">star</span>
                                Beri Ulasan
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <div style="background:var(--surface-lowest);border:1px solid var(--outline-variant);border-radius:16px;padding:4rem 2rem;text-align:center;">
                <div style="width:72px;height:72px;border-radius:50%;background:var(--surface-container-low);margin:0 auto 1.25rem;display:flex;align-items:center;justify-content:center;">
                    <span class="material-symbols-outlined" style="font-size:36px;color:var(--on-surface-variant);">calendar_today</span>
                </div>
                <h5 style="font-family:var(--font-heading);font-size:20px;font-weight:700;color:var(--on-surface);margin:0 0 .5rem;">Belum ada riwayat pesanan</h5>
                <p style="font-size:14px;color:var(--on-surface-variant);margin:0 0 1.5rem;">Pilih kendaraan dari katalog atau gunakan rekomendasi perjalanan cerdas.</p>
                <a href="{{ route('customer.vehicles.index') }}"
                   style="height:44px;padding:0 1.5rem;background:var(--primary-container);color:var(--on-primary);border-radius:10px;font-size:14px;font-weight:700;text-decoration:none;display:inline-flex;align-items:center;gap:8px;">
                    <span class="material-symbols-outlined" style="font-size:18px;">search</span>
                    Jelajahi Mobil Sekarang
                </a>
            </div>
        @endforelse
    </div>

    {{-- Pagination --}}
    <div class="mt-4">
        {{ $bookings->links() }}
    </div>
</div>
@endsection
