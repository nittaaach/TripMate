@extends('layouts.customer')

@section('title', 'Hasil Rekomendasi Mobil — TripMate Executive Mobility')

@push('styles')
<style>
    .stitch-card {
        background: var(--surface-lowest);
        border: 1px solid var(--outline-variant);
        border-radius: 16px;
    }
    .stitch-rec-card {
        background: var(--surface-lowest);
        border: 1px solid var(--outline-variant);
        border-radius: 16px;
        overflow: hidden;
        transition: transform .25s ease, box-shadow .25s ease, border-color .25s ease;
    }
    .stitch-rec-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 32px rgba(0, 96, 69, 0.08);
        border-color: var(--primary-container);
    }
    .stitch-rec-card.featured {
        border: 2px solid var(--primary);
        box-shadow: 0 8px 24px rgba(0, 96, 69, 0.08);
    }
    .stitch-badge-rank1 {
        background: var(--primary);
        color: var(--on-primary);
        font-weight: 700;
        font-size: 11px;
        padding: 5px 12px;
        border-radius: 9999px;
        display: inline-flex;
        align-items: center;
        gap: 4px;
        box-shadow: 0 2px 6px rgba(0, 96, 69, 0.2);
    }
    .stitch-badge-rank-other {
        background: var(--surface-container-highest);
        color: var(--on-surface);
        font-weight: 700;
        font-size: 11px;
        padding: 5px 12px;
        border-radius: 9999px;
        display: inline-flex;
        align-items: center;
        gap: 4px;
    }
    .spec-badge {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 4px 10px;
        border-radius: 6px;
        background: var(--surface-container-low);
        color: var(--on-surface);
        font-size: 12px;
        font-weight: 500;
    }
    .spec-badge .material-symbols-outlined {
        font-size: 15px;
        color: var(--tertiary);
    }
</style>
@endpush

@section('content')
<div class="container py-4">
    <!-- Breadcrumb & Navigation -->
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
        <nav class="d-flex align-items-center gap-2" style="font-size: 13px; color: var(--tertiary);">
            <a href="{{ route('home') }}" class="text-decoration-none d-flex align-items-center gap-1" style="color: var(--tertiary);">
                <span class="material-symbols-outlined" style="font-size: 16px;">home</span>
                Beranda
            </a>
            <span style="color: var(--outline-variant);">/</span>
            <a href="{{ route('customer.vacation-plans.index') }}" class="text-decoration-none" style="color: var(--tertiary);">
                Rencana Liburan
            </a>
            <span style="color: var(--outline-variant);">/</span>
            <span class="fw-semibold" style="color: var(--primary);">Hasil Rekomendasi</span>
        </nav>

        <a href="{{ route('customer.vacation-plans.show', $vacationPlan) }}" class="btn btn-sm d-inline-flex align-items-center gap-1" style="background: var(--surface-container-low); color: var(--on-surface-variant); border-radius: 8px; font-size: 13px; font-weight: 600; padding: 6px 14px;">
            <span class="material-symbols-outlined" style="font-size: 16px;">arrow_back</span>
            Detail Rencana
        </a>
    </div>

    <!-- Header Summary Card -->
    <div class="stitch-card p-4 p-md-5 mb-4 shadow-sm" style="background: linear-gradient(135deg, #ffffff 0%, rgba(24, 122, 91, 0.08) 55%, rgba(24, 122, 91, 0.20) 100%); border: 1px solid rgba(24, 122, 91, 0.25); color: var(--on-surface);">
        <div class="d-flex flex-column flex-lg-row align-items-start align-items-lg-center justify-content-between gap-3">
            <div>
                <div class="d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill mb-2" style="background: rgba(24, 122, 91, 0.14); color: var(--primary); font-size: 12px; font-weight: 700; letter-spacing: 0.03em;">
                    <span class="material-symbols-outlined" style="font-size: 15px; color: var(--primary);">auto_awesome</span>
                    HASIL ANALISIS REKOMENDASI PINTAR
                </div>
                <h1 class="fw-bold mb-1.5" style="font-family: var(--font-heading); font-size: 2.1rem; letter-spacing: -0.02em; color: var(--on-surface);">
                    {{ $vacationPlan->destination->name }}
                </h1>
                <p class="mb-0 d-flex flex-wrap align-items-center gap-3" style="font-size: 13px; color: var(--on-surface-variant);">
                    <span class="d-inline-flex align-items-center gap-1">
                        <span class="material-symbols-outlined text-danger" style="font-size: 16px;">near_me</span>
                        Dari: <strong style="color: var(--on-surface);">{{ Str::limit($vacationPlan->origin_address, 45) }}</strong>
                    </span>
                    <span>•</span>
                    <span class="d-inline-flex align-items-center gap-1">
                        <span class="material-symbols-outlined" style="font-size: 16px; color: var(--primary);">calendar_month</span>
                        {{ $vacationPlan->start_date->format('d M Y') }} s/d {{ $vacationPlan->end_date->format('d M Y') }} ({{ $vacationPlan->rental_days }} hari)
                    </span>
                </p>
            </div>

            <form action="{{ route('customer.vacation-plans.recommendations.regenerate', $vacationPlan) }}" method="POST" class="m-0">
                @csrf
                <button type="submit" class="btn fw-bold d-inline-flex align-items-center gap-2 shadow-sm"
                        style="background: #ffffff; color: var(--primary); border: 1px solid var(--primary-container); border-radius: 10px; font-size: 13px; padding: 10px 18px;">
                    <span class="material-symbols-outlined" style="font-size: 16px;">refresh</span>
                    Hitung Ulang Analisis
                </button>
            </form>
        </div>

        <div class="row g-3 mt-4 pt-3 border-top" style="border-color: rgba(24, 122, 91, 0.22) !important; font-size: 13px; color: var(--on-surface);">
            <div class="col-6 col-md-3">
                <span class="d-block mb-1" style="color: var(--on-surface-variant);">Karakter Medan:</span>
                <strong class="d-flex align-items-center gap-1" style="color: var(--on-surface);">
                    <span class="material-symbols-outlined" style="font-size: 16px; color: var(--primary);">terrain</span>
                    {{ $vacationPlan->destination->terrain_type->label() }}
                </strong>
            </div>
            <div class="col-6 col-md-3">
                <span class="d-block mb-1" style="color: var(--on-surface-variant);">Kondisi Jalan:</span>
                <strong class="d-flex align-items-center gap-1" style="color: var(--on-surface);">
                    <span class="material-symbols-outlined" style="font-size: 16px; color: var(--primary);">alt_route</span>
                    {{ $vacationPlan->destination->road_condition->label() }}
                </strong>
            </div>
            <div class="col-6 col-md-3">
                <span class="d-block mb-1" style="color: var(--on-surface-variant);">Estimasi Jarak Rute:</span>
                <strong class="d-flex align-items-center gap-1" style="color: var(--on-surface);">
                    <span class="material-symbols-outlined" style="font-size: 16px; color: var(--primary);">route</span>
                    {{ $vacationPlan->estimated_distance_km ? number_format((float) $vacationPlan->estimated_distance_km, 1) . ' km' : 'Belum dihitung' }}
                </strong>
            </div>
            <div class="col-6 col-md-3">
                <span class="d-block mb-1" style="color: var(--on-surface-variant);">Penumpang & Sopir:</span>
                <strong class="d-flex align-items-center gap-1" style="color: var(--on-surface);">
                    <span class="material-symbols-outlined" style="font-size: 16px; color: var(--primary);">group</span>
                    {{ $vacationPlan->passenger_count }} Org {{ $vacationPlan->needs_driver ? '(+ Sopir)' : '(Lepas kunci)' }}
                </strong>
            </div>
        </div>
    </div>

    <!-- Recommendations Section Header -->
    <div class="d-flex flex-column flex-md-row md-align-items-end justify-content-between gap-2 mb-3">
        <div>
            <div class="d-inline-flex align-items-center gap-1.5 fw-bold text-uppercase mb-1" style="color: var(--primary); font-size: 12px; letter-spacing: 0.05em;">
                <span class="material-symbols-outlined" style="font-size: 18px;">verified</span>
                Peringkat Berdasarkan Algoritma TripMate
            </div>
            <h2 class="fw-bold mb-0" style="font-family: var(--font-heading); font-size: 1.6rem; color: var(--on-surface); letter-spacing: -0.01em;">
                Rekomendasi Armada untuk Anda
            </h2>
        </div>
        <div class="d-inline-flex align-items-center gap-2 p-2 px-3 rounded-3" style="background: var(--surface-container-low); font-size: 12px; color: var(--on-surface-variant);">
            <span class="material-symbols-outlined" style="font-size: 16px; color: var(--primary);">info</span>
            <span>Total <strong>{{ $recommendations->count() }}</strong> armada dianalisis dan memenuhi kriteria</span>
        </div>
    </div>

    <!-- Recommendations List -->
    <div class="d-flex flex-column gap-4">
        @forelse($recommendations as $rec)
            @php $v = $rec->vehicle; @endphp
            <div class="stitch-rec-card p-4 {{ $rec->rank_position === 1 ? 'featured' : '' }}">
                <div class="row g-4 align-items-center">
                    <!-- Image Column -->
                    <div class="col-12 col-md-4">
                        <div class="position-relative overflow-hidden rounded-3" style="height: 220px; background: var(--surface-container-high);">
                            @if($v->primaryImage)
                                <img src="{{ asset('storage/' . $v->primaryImage->image_path) }}" alt="{{ $v->brand }} {{ $v->model }}" class="w-100 h-100 object-fit-cover">
                            @else
                                <div class="d-flex align-items-center justify-content-center h-100" style="color: var(--outline);">
                                    <span class="material-symbols-outlined" style="font-size: 64px;">directions_car</span>
                                </div>
                            @endif

                            <!-- Rank Badge -->
                            <div class="position-absolute top-0 start-0 m-3 z-1">
                                @if($rec->rank_position === 1)
                                    <span class="stitch-badge-rank1">
                                        <span class="material-symbols-outlined" style="font-size: 14px;">stars</span>
                                        Paling Sesuai (#1)
                                    </span>
                                @else
                                    <span class="stitch-badge-rank-other">
                                        <span class="material-symbols-outlined" style="font-size: 14px;">swap_horiz</span>
                                        Peringkat #{{ $rec->rank_position }}
                                    </span>
                                @endif
                            </div>

                            <!-- Category Badge -->
                            <div class="position-absolute bottom-0 start-0 m-2.5">
                                <span class="px-2.5 py-1 rounded bg-dark bg-opacity-75 text-white font-monospace" style="font-size: 11px; font-weight: 600;">
                                    {{ $v->category->label() }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Details & Reasoning Column -->
                    <div class="col-12 col-md-8">
                        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-2">
                            <div>
                                <h3 class="fw-bold mb-1" style="font-family: var(--font-heading); font-size: 1.4rem; color: var(--on-surface);">
                                    {{ $v->brand }} {{ $v->model }}
                                </h3>
                                <div class="d-flex flex-wrap gap-2">
                                    <span class="spec-badge">
                                        <span class="material-symbols-outlined">airline_seat_recline_normal</span>
                                        {{ $v->seats }} Kursi
                                    </span>
                                    <span class="spec-badge">
                                        <span class="material-symbols-outlined">settings</span>
                                        {{ $v->transmission->label() }}
                                    </span>
                                    <span class="spec-badge">
                                        <span class="material-symbols-outlined">local_gas_station</span>
                                        {{ $v->fuel_type->label() }}
                                    </span>
                                </div>
                            </div>

                            <!-- Match Score -->
                            <div class="text-end">
                                <div class="fw-bold" style="font-family: var(--font-heading); font-size: 2rem; color: var(--primary); line-height: 1;">
                                    {{ number_format((float) $rec->match_score, 0) }}%
                                </div>
                                <span class="fw-semibold text-uppercase" style="font-size: 11px; color: var(--tertiary); letter-spacing: 0.05em;">Kesesuaian AI</span>
                            </div>
                        </div>

                        <!-- Recommendation Reason Box -->
                        <div class="p-3 rounded-3 mb-3 d-flex align-items-start gap-2.5" style="background: var(--surface-container-low); border-left: 3px solid var(--primary);">
                            <span class="material-symbols-outlined mt-0.5" style="font-size: 20px; color: var(--primary);">recommend</span>
                            <div style="font-size: 13px; color: var(--on-surface-variant); line-height: 1.6;">
                                <strong class="d-block mb-0.5" style="color: var(--on-surface);">Alasan Rekomendasi:</strong>
                                {{ $rec->recommendation_reason }}
                            </div>
                        </div>

                        <!-- Score Components Breakdown -->
                        <div class="row g-2 p-2.5 rounded-3 mb-3" style="background: var(--surface); border: 1px solid var(--outline-variant); font-size: 12px;">
                            <div class="col-6 col-sm-3">
                                <span class="d-block" style="color: var(--tertiary);">Kecocokan Medan:</span>
                                <strong style="color: var(--on-surface); font-size: 13px;">{{ number_format((float) $rec->terrain_fit_score, 0) }} / 100</strong>
                            </div>
                            <div class="col-6 col-sm-3">
                                <span class="d-block" style="color: var(--tertiary);">Kapasitas Kabin:</span>
                                <strong style="color: var(--on-surface); font-size: 13px;">{{ number_format((float) $rec->capacity_fit_score, 0) }} / 100</strong>
                            </div>
                            <div class="col-6 col-sm-3">
                                <span class="d-block" style="color: var(--tertiary);">Jarak & Efisiensi:</span>
                                <strong style="color: var(--on-surface); font-size: 13px;">{{ number_format((float) $rec->distance_fit_score, 0) }} / 100</strong>
                            </div>
                            <div class="col-6 col-sm-3">
                                <span class="d-block" style="color: var(--tertiary);">Kesesuaian Anggaran:</span>
                                <strong style="color: var(--on-surface); font-size: 13px;">{{ number_format((float) $rec->budget_fit_score, 0) }} / 100</strong>
                            </div>
                        </div>

                        <!-- Price & CTA Action -->
                        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 pt-1">
                            <div>
                                <span class="d-block" style="color: var(--tertiary); font-size: 11px; text-transform: uppercase; font-weight: 600;">Tarif Harian</span>
                                <span class="fw-bold" style="font-family: var(--font-heading); font-size: 1.35rem; color: var(--on-surface);">
                                    Rp {{ number_format((float) $v->daily_rate, 0, ',', '.') }}
                                    <small class="fw-normal" style="font-size: 13px; color: var(--tertiary);">/hari</small>
                                </span>
                            </div>

                            <div class="d-flex align-items-center gap-2">
                                <a href="{{ route('customer.vehicles.show', $v) }}"
                                   class="btn btn-sm d-inline-flex align-items-center gap-1"
                                   style="background: var(--surface-container-low); color: var(--on-surface-variant); border-radius: 8px; font-weight: 600; font-size: 13px; padding: 8px 16px;">
                                    <span class="material-symbols-outlined" style="font-size: 16px;">info</span>
                                    Detail Mobil
                                </a>
                                <form action="{{ route('customer.vacation-plans.recommendations.select', [$vacationPlan, $rec]) }}" method="POST" class="m-0">
                                    @csrf
                                    <button type="submit" class="btn btn-sm fw-bold text-white shadow-sm d-inline-flex align-items-center gap-1.5"
                                            style="background: var(--primary); border-radius: 8px; font-size: 13px; padding: 8px 18px;">
                                        Pilih & Lanjutkan
                                        <span class="material-symbols-outlined" style="font-size: 16px;">arrow_forward</span>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="stitch-card text-center py-5">
                <div class="p-4">
                    <div class="d-inline-flex align-items-center justify-content-center rounded-circle mb-3" style="width: 64px; height: 64px; background: var(--surface-container-high); color: var(--outline);">
                        <span class="material-symbols-outlined" style="font-size: 32px;">search_off</span>
                    </div>
                    <h4 class="fw-bold mb-2" style="font-family: var(--font-heading); color: var(--on-surface);">Tidak Ada Mobil yang Memenuhi Syarat</h4>
                    <p class="mx-auto mb-4" style="color: var(--on-surface-variant); font-size: 14px; max-width: 520px; line-height: 1.6;">
                        Tidak ditemukan armada aktif yang sesuai dengan kriteria Anda (misalnya kapasitas kurang, jadwal bentrok dengan booking aktif lain, atau jalur medan terlalu ekstrem).
                    </p>
                    <div class="d-flex justify-content-center gap-2">
                        <a href="{{ route('customer.vacation-plans.create') }}" class="btn fw-semibold text-white d-inline-flex align-items-center gap-1" style="background: var(--primary); border-radius: 8px; font-size: 13px; padding: 8px 18px;">
                            <span class="material-symbols-outlined" style="font-size: 16px;">tune</span>
                            Ubah Kriteria
                        </a>
                        <a href="{{ route('customer.vehicles.index') }}" class="btn btn-outline-secondary fw-semibold d-inline-flex align-items-center gap-1" style="border-radius: 8px; font-size: 13px; padding: 8px 18px;">
                            <span class="material-symbols-outlined" style="font-size: 16px;">directions_car</span>
                            Lihat Semua Armada
                        </a>
                    </div>
                </div>
            </div>
        @endforelse
    </div>
</div>
@endsection
