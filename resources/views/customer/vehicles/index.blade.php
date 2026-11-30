@extends('layouts.customer')

@section('title', 'Katalog Armada Mobil – TripMate')

@section('content')
<div class="d-flex flex-column flex-sm-row align-items-start align-items-sm-center justify-content-between gap-3 mb-4">
    <div>
        <h1 class="fw-bold mb-1" style="font-size:1.9rem;">Katalog Armada Mobil</h1>
        <p class="text-muted mb-0" style="font-size:.875rem;">Pilih langsung unit mobil yang Anda inginkan</p>
    </div>
    <a href="{{ route('customer.vacation-plans.create') }}"
       class="btn btn-sm"
       style="background:#EFF6FF;color:#1d4ed8;font-weight:600;border-radius:10px;padding:.5rem 1.1rem;">
        <i class="fas fa-magic me-1"></i>Belum tahu? Pakai Rekomendasi
    </a>
</div>

<!-- Filter -->
<form action="{{ route('customer.vehicles.index') }}" method="GET"
      class="bg-white p-4 rounded-3 border mb-5"
      style="border-color:#e2e8f0!important;box-shadow:0 1px 4px rgba(0,0,0,.04);">
    <div class="row g-3 align-items-end">
        <div class="col-6 col-md">
            <label class="form-label fw-semibold" style="font-size:.78rem;color:#475569;">Kategori</label>
            <select name="category" class="form-select form-select-sm">
                <option value="">Semua Kategori</option>
                @foreach(\App\Enums\VehicleCategory::cases() as $cat)
                    <option value="{{ $cat->value }}" {{ request('category') === $cat->value ? 'selected' : '' }}>
                        {{ $cat->label() }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-6 col-md">
            <label class="form-label fw-semibold" style="font-size:.78rem;color:#475569;">Transmisi</label>
            <select name="transmission" class="form-select form-select-sm">
                <option value="">Semua Transmisi</option>
                @foreach(\App\Enums\TransmissionType::cases() as $trans)
                    <option value="{{ $trans->value }}" {{ request('transmission') === $trans->value ? 'selected' : '' }}>
                        {{ $trans->label() }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-6 col-md">
            <label class="form-label fw-semibold" style="font-size:.78rem;color:#475569;">Min. Kursi</label>
            <select name="min_seats" class="form-select form-select-sm">
                <option value="">Berapapun</option>
                <option value="4"  {{ request('min_seats') === '4'  ? 'selected' : '' }}>Min 4 Kursi</option>
                <option value="6"  {{ request('min_seats') === '6'  ? 'selected' : '' }}>Min 6 Kursi</option>
                <option value="7"  {{ request('min_seats') === '7'  ? 'selected' : '' }}>Min 7 Kursi</option>
                <option value="10" {{ request('min_seats') === '10' ? 'selected' : '' }}>Min 10 Kursi</option>
            </select>
        </div>
        <div class="col-6 col-md">
            <label class="form-label fw-semibold" style="font-size:.78rem;color:#475569;">Bahan Bakar</label>
            <select name="fuel_type" class="form-select form-select-sm">
                <option value="">Semua</option>
                @foreach(\App\Enums\FuelType::cases() as $fuel)
                    <option value="{{ $fuel->value }}" {{ request('fuel_type') === $fuel->value ? 'selected' : '' }}>
                        {{ $fuel->label() }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-12 col-md-auto">
            <button type="submit" class="btn btn-sm w-100"
                    style="background:var(--primary);color:#fff;font-weight:600;border-radius:8px;padding:.45rem 1.4rem;">
                <i class="fas fa-filter me-1"></i>Filter
            </button>
        </div>
    </div>
</form>

<!-- Vehicles Grid -->
<div class="row g-4">
    @forelse($vehicles as $vehicle)
        <div class="col-12 col-sm-6 col-lg-4">
            <div class="card h-100 border" style="border-color:#e2e8f0!important;border-radius:16px;overflow:hidden;transition:box-shadow .2s;">
                <!-- Gambar -->
                <div class="position-relative overflow-hidden" style="height:200px;background:#f1f5f9;">
                    @if($vehicle->primaryImage)
                        <img src="{{ asset('storage/' . $vehicle->primaryImage->image_path) }}"
                             alt="{{ $vehicle->brand }} {{ $vehicle->model }}"
                             class="w-100 h-100 object-fit-cover">
                    @else
                        <div class="d-flex align-items-center justify-content-center h-100">
                            <i class="fas fa-car" style="font-size:3.5rem;color:#cbd5e1;"></i>
                        </div>
                    @endif
                    <span class="position-absolute top-0 end-0 m-2 badge"
                          style="background:rgba(255,255,255,.92);color:#0f172a;font-size:.7rem;font-weight:700;border-radius:999px;">
                        {{ $vehicle->category->label() }}
                    </span>
                </div>

                <div class="card-body d-flex flex-column p-4">
                    <div style="font-size:.7rem;color:#94a3b8;font-weight:600;text-transform:uppercase;letter-spacing:.06em;">
                        {{ $vehicle->brand }}
                    </div>
                    <h3 class="fw-bold mb-2 mt-1" style="font-size:1.05rem;">
                        <a href="{{ route('customer.vehicles.show', $vehicle) }}"
                           class="text-decoration-none text-dark stretched-link">
                            {{ $vehicle->brand }} {{ $vehicle->model }}
                        </a>
                    </h3>

                    <div class="row g-2 mb-3" style="font-size:.78rem;color:#475569;">
                        <div class="col-6"><i class="fas fa-users me-1 text-primary"></i>{{ $vehicle->seats }} Kursi</div>
                        <div class="col-6"><i class="fas fa-cog me-1 text-primary"></i>{{ $vehicle->transmission->label() }}</div>
                        <div class="col-6"><i class="fas fa-gas-pump me-1 text-primary"></i>{{ $vehicle->fuel_type->label() }}</div>
                        <div class="col-6"><i class="fas fa-suitcase me-1 text-primary"></i>{{ $vehicle->luggage_capacity_l ?? '–' }} L</div>
                    </div>

                    @if($vehicle->description)
                        <p class="text-muted mb-3" style="font-size:.8rem;line-height:1.5;overflow:hidden;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;">
                            {{ $vehicle->description }}
                        </p>
                    @endif

                    <div class="mt-auto d-flex align-items-center justify-content-between pt-3 border-top">
                        <div>
                            <span class="d-block" style="font-size:.7rem;color:#94a3b8;">Tarif Sewa</span>
                            <span class="fw-bold" style="font-size:1.05rem;color:var(--primary);">
                                Rp {{ number_format((float) $vehicle->daily_rate, 0, ',', '.') }}
                                <span style="font-size:.72rem;color:#94a3b8;font-weight:400;">/hari</span>
                            </span>
                        </div>
                        <div class="d-flex gap-2 position-relative z-1">
                            <a href="{{ route('customer.bookings.create', ['vehicle_id' => $vehicle->id]) }}"
                               class="btn btn-sm"
                               style="background:var(--primary);color:#fff;border-radius:8px;font-size:.8rem;font-weight:600;">
                               Pesan
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="text-center py-5 bg-white rounded-3 border" style="border-color:#e2e8f0!important;">
                <i class="fas fa-car" style="font-size:3rem;color:#cbd5e1;"></i>
                <p class="text-muted mt-3 mb-0">Tidak ada kendaraan yang sesuai filter.</p>
            </div>
        </div>
    @endforelse
</div>

<div class="mt-4">
    {{ $vehicles->links() }}
</div>
@endsection
