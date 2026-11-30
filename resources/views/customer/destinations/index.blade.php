@extends('layouts.customer')

@section('title', 'Katalog Destinasi Wisata — TripMate')

@section('content')
<div class="mb-4">
    <h1 class="fs-3 fw-bold text-dark">Destinasi Wisata</h1>
    <p class="small text-muted mt-1">Jelajahi berbagai lokasi wisata dan medan jalan sebelum memilih armada</p>
</div>

{{-- Search & Filter Bar --}}
<form action="{{ route('customer.destinations.index') }}" method="GET" class="card border rounded-3 p-3 mb-4">
    <div class="row g-3 align-items-center">
        <div class="col-12 col-sm">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama tempat, kota, atau provinsi..."
                class="form-control">
        </div>
        <div class="col-12 col-sm-auto" style="min-width:200px;">
            <select name="terrain_type" class="form-select">
                <option value="">Semua Medan</option>
                @foreach(\App\Enums\TerrainType::cases() as $terrain)
                    <option value="{{ $terrain->value }}" {{ request('terrain_type') === $terrain->value ? 'selected' : '' }}>
                        {{ $terrain->label() }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-12 col-sm-auto">
            <button type="submit" class="btn fw-semibold w-100" style="background:var(--primary);color:#fff;">
                Filter
            </button>
        </div>
    </div>
</form>

{{-- Destination Cards Grid --}}
<div class="row g-4">
    @forelse($destinations as $dest)
        <div class="col-12 col-sm-6 col-lg-4">
            <div class="card border h-100 shadow-sm">
                <div class="card-body d-flex flex-column">
                    <div class="d-flex justify-content-between align-items-center small text-muted mb-2">
                        <span>📍 {{ $dest->city }}, {{ $dest->province }}</span>
                        <span class="badge rounded-pill" style="background:#eff6ff;color:#1d4ed8;">{{ $dest->terrain_type->label() }}</span>
                    </div>
                    <h5 class="fw-bold text-dark mb-2">
                        <a href="{{ route('customer.destinations.show', $dest->slug) }}" class="text-decoration-none text-dark">
                            {{ $dest->name }}
                        </a>
                    </h5>
                    <p class="small text-muted mb-3" style="overflow:hidden;display:-webkit-box;-webkit-line-clamp:3;-webkit-box-orient:vertical;">{{ $dest->description ?? 'Destinasi wisata favorit.' }}</p>

                    <div class="border-top pt-2 small text-muted mt-auto mb-3">
                        <div>Kondisi Jalan: <strong class="text-dark">{{ $dest->road_condition->label() }}</strong></div>
                        @if($dest->accessibility_notes)
                            <div>Catatan Akses: <span class="fst-italic">{{ $dest->accessibility_notes }}</span></div>
                        @endif
                    </div>

                    <div class="d-flex gap-2">
                        <a href="{{ route('customer.destinations.show', $dest->slug) }}" class="btn btn-outline-secondary btn-sm flex-fill text-center">
                            Lihat Info
                        </a>
                        <a href="{{ route('customer.vacation-plans.create', ['destination_id' => $dest->id]) }}" class="btn btn-sm flex-fill text-center fw-semibold" style="background:var(--primary);color:#fff;">
                            Pilih Destinasi
                        </a>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="card border text-center py-5">
                <p class="text-muted small mb-0">Tidak ada destinasi yang cocok dengan pencarian Anda.</p>
            </div>
        </div>
    @endforelse
</div>

<div class="mt-4">
    {{ $destinations->links() }}
</div>
@endsection
