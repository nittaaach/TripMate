@extends('layouts.customer')

@section('title', 'Rencana Liburan Saya – TripMate Executive Mobility')

@push('styles')
<style>
    .stitch-card {
        background: var(--surface-lowest);
        border: 1px solid var(--outline-variant);
        border-radius: 16px;
        transition: all 0.2s ease;
    }
    .stitch-card:hover {
        border-color: var(--primary);
        box-shadow: 0 4px 16px rgba(0, 96, 69, 0.06);
    }
    .stitch-badge-rec {
        background: var(--primary-fixed);
        color: var(--on-primary-fixed-variant);
        font-weight: 700;
        font-size: 11px;
        padding: 4px 10px;
        border-radius: 9999px;
    }
    .stitch-badge-booked {
        background: #e6f5f0;
        color: var(--primary);
        font-weight: 700;
        font-size: 11px;
        padding: 4px 10px;
        border-radius: 9999px;
    }
    .stitch-badge-default {
        background: var(--surface-container-high);
        color: var(--on-surface-variant);
        font-weight: 600;
        font-size: 11px;
        padding: 4px 10px;
        border-radius: 9999px;
    }
    .meta-chip {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        font-size: 12px;
        color: var(--on-surface-variant);
    }
    .meta-chip .material-symbols-outlined {
        font-size: 16px;
        color: var(--primary);
    }
</style>
@endpush

@section('content')
<div class="container py-4">
    <!-- Header Section -->
    <div class="d-flex flex-column flex-sm-row align-items-start align-items-sm-center justify-content-between gap-3 mb-4">
        <div>
            <div class="d-flex align-items-center gap-2 mb-1">
                <span class="stitch-badge-rec">Perjalanan Cerdas</span>
                <span style="color: var(--outline); font-size: 11px;">•</span>
                <span style="font-size: 12px; color: var(--tertiary);">Rekomendasi Berbasis AI</span>
            </div>
            <h1 class="fw-bold mb-1" style="font-family: var(--font-heading); font-size: 1.85rem; color: var(--on-surface); letter-spacing: -0.02em;">
                Rencana Liburan Saya
            </h1>
            <p class="mb-0" style="color: var(--on-surface-variant); font-size: 14px;">
                Kelola rencana rute perjalanan dan hasil analisis armada rekomendasi Anda
            </p>
        </div>
        <a href="{{ route('customer.vacation-plans.create') }}" class="btn fw-bold text-white d-inline-flex align-items-center gap-2 shadow-sm"
           style="background: var(--primary); border-radius: 10px; padding: 10px 20px; font-size: 14px;">
            <span class="material-symbols-outlined" style="font-size: 18px;">add_circle</span>
            Buat Rencana Baru
        </a>
    </div>

    <!-- Plans List -->
    <div class="d-flex flex-column gap-3">
        @forelse($plans as $plan)
            <div class="stitch-card p-4">
                <div class="d-flex flex-column flex-lg-row align-items-start align-items-lg-center justify-content-between gap-3">
                    <div class="flex-grow-1">
                        <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                            <h4 class="fw-bold mb-0" style="font-family: var(--font-heading); font-size: 1.25rem; color: var(--on-surface);">
                                {{ $plan->destination->name ?? 'Destinasi Wisata' }}
                            </h4>
                            @if($plan->status->value === 'recommended')
                                <span class="stitch-badge-rec">
                                    <span class="material-symbols-outlined" style="font-size: 13px;">auto_awesome</span>
                                    {{ $plan->status->label() }}
                                </span>
                            @elseif($plan->status->value === 'booked')
                                <span class="stitch-badge-booked">
                                    <span class="material-symbols-outlined" style="font-size: 13px;">check_circle</span>
                                    {{ $plan->status->label() }}
                                </span>
                            @else
                                <span class="stitch-badge-default">
                                    {{ $plan->status->label() }}
                                </span>
                            @endif
                        </div>

                        <p class="mb-2.5 d-flex align-items-center gap-1.5" style="font-size: 13px; color: var(--on-surface-variant);">
                            <span class="material-symbols-outlined text-danger" style="font-size: 16px;">location_on</span>
                            <span>Titik Penjemputan: <strong>{{ Str::limit($plan->origin_address, 70) }}</strong></span>
                        </p>

                        <div class="d-flex flex-wrap gap-3">
                            <span class="meta-chip">
                                <span class="material-symbols-outlined">calendar_month</span>
                                {{ $plan->start_date->format('d M Y') }} – {{ $plan->end_date->format('d M Y') }} ({{ $plan->rental_days }} Hari)
                            </span>
                            <span class="meta-chip">
                                <span class="material-symbols-outlined">group</span>
                                {{ $plan->passenger_count }} Penumpang
                            </span>
                            <span class="meta-chip">
                                <span class="material-symbols-outlined">luggage</span>
                                Bagasi: {{ $plan->luggage_level->label() }}
                            </span>
                            @if($plan->estimated_distance_km)
                                <span class="meta-chip">
                                    <span class="material-symbols-outlined">route</span>
                                    Rute: ~{{ number_format((float) $plan->estimated_distance_km, 1) }} km
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="d-flex align-items-center gap-2 pt-3 pt-lg-0 border-top border-lg-0 w-100 w-lg-auto justify-content-end" style="border-color: var(--outline-variant) !important;">
                        <a href="{{ route('customer.vacation-plans.show', $plan) }}" class="btn btn-sm d-inline-flex align-items-center gap-1"
                           style="background: var(--surface-container-low); color: var(--on-surface-variant); border-radius: 8px; font-weight: 600; font-size: 13px; padding: 7px 12px;">
                            <span class="material-symbols-outlined" style="font-size: 16px;">visibility</span>
                            Detail
                        </a>
                        <a href="{{ route('customer.vacation-plans.recommendations', $plan) }}" class="btn btn-sm d-inline-flex align-items-center gap-1.5 fw-bold"
                           style="background: var(--primary-fixed); color: var(--on-primary-fixed-variant); border-radius: 8px; font-size: 13px; padding: 7px 14px;">
                            <span class="material-symbols-outlined" style="font-size: 16px;">auto_awesome</span>
                            Lihat Rekomendasi ({{ $plan->recommendations->count() }})
                        </a>
                        <form action="{{ route('customer.vacation-plans.destroy', $plan) }}" method="POST" onsubmit="return confirm('Hapus rencana liburan ini?');" class="m-0">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm d-inline-flex align-items-center gap-1 text-danger"
                                    style="background: transparent; border: 1px solid #fee2e2; border-radius: 8px; font-size: 13px; font-weight: 600; padding: 6px 12px;">
                                <span class="material-symbols-outlined" style="font-size: 16px;">delete</span>
                                Hapus
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="stitch-card text-center py-5">
                <div class="p-4">
                    <div class="d-inline-flex align-items-center justify-content-center rounded-circle mb-3" style="width: 64px; height: 64px; background: var(--surface-container-high); color: var(--primary);">
                        <span class="material-symbols-outlined" style="font-size: 32px;">explore</span>
                    </div>
                    <h5 class="fw-bold mb-1" style="font-family: var(--font-heading); color: var(--on-surface);">Belum ada rencana liburan yang dibuat</h5>
                    <p class="mx-auto mb-4" style="color: var(--on-surface-variant); font-size: 14px; max-width: 480px;">
                        Tentukan destinasi impian dan titik keberangkatan Anda. Sistem AI kami akan menganalisis jalan dan merekomendasikan armada yang paling tepat.
                    </p>
                    <a href="{{ route('customer.vacation-plans.create') }}" class="btn fw-bold text-white d-inline-flex align-items-center gap-2 shadow-sm"
                       style="background: var(--primary); border-radius: 10px; padding: 10px 22px; font-size: 14px;">
                        <span class="material-symbols-outlined" style="font-size: 18px;">auto_awesome</span>
                        Buat Rencana Liburan Sekarang
                    </a>
                </div>
            </div>
        @endforelse
    </div>

    @if($plans->hasPages())
        <div class="mt-4">
            {{ $plans->links() }}
        </div>
    @endif
</div>
@endsection
