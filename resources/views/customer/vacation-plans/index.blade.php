@extends('layouts.customer')

@section('title', 'Rencana Liburan Saya – TripMate')

@section('content')
<div class="d-flex flex-column flex-sm-row align-items-start align-items-sm-center justify-content-between gap-3 mb-4">
    <div>
        <h1 class="fw-bold mb-1" style="font-size:1.85rem;">Rencana Liburan Saya</h1>
        <p class="text-muted mb-0" style="font-size:.875rem;">Kelola rencana perjalanan dan hasil rekomendasi armada Anda</p>
    </div>
    <a href="{{ route('customer.vacation-plans.create') }}" class="btn btn-sm fw-bold text-white shadow-sm"
       style="background:var(--primary);border-radius:10px;padding:.5rem 1.25rem;">
        <i class="fas fa-plus me-1"></i>Buat Rencana Baru
    </a>
</div>

<div class="d-flex flex-column gap-3">
    @forelse($plans as $plan)
        <div class="card border-0 shadow-sm p-4" style="border-radius:16px;">
            <div class="d-flex flex-column flex-md-row align-items-start align-items-md-center justify-content-between gap-3">
                <div>
                    <div class="d-flex align-items-center gap-2 mb-2">
                        <h4 class="fw-bold text-dark mb-0" style="font-size:1.2rem;">{{ $plan->destination->name ?? 'Destinasi Wisata' }}</h4>
                        <span class="badge rounded-pill"
                              style="{{ $plan->status->value === 'recommended' ? 'background:#dbeafe;color:#1e40af;' : ($plan->status->value === 'booked' ? 'background:#dcfce7;color:#15803d;' : 'background:#f1f5f9;color:#475569;') }}font-size:.72rem;font-weight:600;">
                            {{ $plan->status->label() }}
                        </span>
                    </div>

                    <p class="text-muted mb-2" style="font-size:.8rem;">
                        <i class="fas fa-map-marker-alt me-1 text-danger"></i>Dari: {{ Str::limit($plan->origin_address, 60) }}
                    </p>

                    <div class="d-flex flex-wrap gap-3 text-secondary" style="font-size:.78rem;">
                        <span><i class="fas fa-calendar-alt me-1 text-primary"></i>{{ $plan->start_date->format('d M Y') }} - {{ $plan->end_date->format('d M Y') }} ({{ $plan->rental_days }} hari)</span>
                        <span><i class="fas fa-users me-1 text-primary"></i>{{ $plan->passenger_count }} Penumpang</span>
                        <span><i class="fas fa-suitcase me-1 text-primary"></i>Bagasi: {{ $plan->luggage_level->label() }}</span>
                        @if($plan->estimated_distance_km)
                            <span><i class="fas fa-route me-1 text-primary"></i>Rute: ~{{ number_format((float) $plan->estimated_distance_km, 1) }} km</span>
                        @endif
                    </div>
                </div>

                <div class="d-flex align-items-center gap-2 pt-3 pt-md-0 border-top border-md-0 w-100 w-md-auto justify-content-end">
                    <a href="{{ route('customer.vacation-plans.recommendations', $plan) }}" class="btn btn-sm btn-outline-primary fw-semibold"
                       style="border-radius:8px;font-size:.8rem;">
                        <i class="fas fa-magic me-1"></i>Lihat Rekomendasi ({{ $plan->recommendations->count() }})
                    </a>
                    <form action="{{ route('customer.vacation-plans.destroy', $plan) }}" method="POST" onsubmit="return confirm('Hapus rencana liburan ini?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-outline-danger fw-semibold" style="border-radius:8px;font-size:.8rem;">
                            <i class="fas fa-trash-alt me-1"></i>Hapus
                        </button>
                    </form>
                </div>
            </div>
        </div>
    @empty
        <div class="card border-0 text-center py-5 shadow-sm" style="border-radius:16px;">
            <div class="card-body">
                <i class="fas fa-umbrella-beach mb-3 text-muted" style="font-size:3rem;"></i>
                <h5 class="fw-bold text-dark mb-1">Belum ada rencana liburan yang dibuat.</h5>
                <p class="text-muted mb-4" style="font-size:.85rem;">Mulai dengan memasukkan tujuan wisata dan preferensi Anda.</p>
                <a href="{{ route('customer.vacation-plans.create') }}" class="btn btn-sm fw-bold text-white"
                   style="background:var(--primary);border-radius:10px;padding:.5rem 1.25rem;">
                    <i class="fas fa-magic me-1"></i>Buat Rencana Liburan Sekarang
                </a>
            </div>
        </div>
    @endforelse
</div>

<div class="mt-4">
    {{ $plans->links() }}
</div>
@endsection
