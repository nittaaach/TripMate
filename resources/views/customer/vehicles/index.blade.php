@extends('layouts.customer')

@section('title', 'Jelajahi Armada Mobil — TripMate')

@section('content')
<div class="d-flex flex-column gap-4">

    <!-- 1. COMPACT HERO SECTION -->
    <div class="rounded-4 p-4 p-md-5 text-white position-relative overflow-hidden shadow-sm" style="background-color: var(--inverse-surface); min-height: 200px;">
        <div class="position-absolute top-0 start-0 w-100 h-100" style="
            background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuCAy3Re0xc97hFa1KBSvqJfXOI3j7xemJwWh7qOjkN1MwaOSIn_dw7MKPRDzc_gMvU9Lk0C6V4e2HV5QDrXil0eV0Xcq11LgBNARp6c1AYGRL4sdd2ssnyysbW8uqInFXlRxAh02wjSFpB4HW-RML9Ind-NozudON8Sli1f8dE6QxadeofkblNR8Ril7ly5rIm_IeFqYONv30WgRYGhxkMvZuad56MK73UW-uNivo0');
            background-size: cover;
            background-position: center right;
            opacity: 0.65;
        "></div>
        <div class="position-absolute top-0 start-0 w-100 h-100" style="background: linear-gradient(90deg, rgba(22, 28, 34, 0.95) 0%, rgba(22, 28, 34, 0.8) 55%, rgba(22, 28, 34, 0.3) 100%);"></div>

        <div class="position-relative z-2 d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-4">
            <div>
                <div class="d-inline-flex align-items-center gap-1.5 px-3 py-1 rounded-pill mb-2" style="background: rgba(255, 255, 255, 0.12); backdrop-filter: blur(8px); font-size: 12px; color: var(--primary-fixed);">
                    <span class="material-symbols-outlined" style="font-size: 16px;">verified</span>
                    <span class="fw-semibold text-uppercase" style="letter-spacing: 0.05em;">KATALOG ARMADA LEPAS KUNCI</span>
                </div>
                <h1 class="text-white mb-2" style="font-family: var(--font-heading); font-size: clamp(1.75rem, 3vw, 2.35rem); font-weight: 800; letter-spacing: -0.02em;">
                    Temukan Mobil yang Tepat untuk Perjalananmu
                </h1>
                <p class="text-white-50 mb-0" style="font-size: 14.5px; max-width: 580px;">
                    Jelajahi berbagai pilihan kendaraan siap pakai. Seluruh unit kami terawat berkala dengan standar inspeksi mekanis resmi.
                </p>
            </div>
            <div class="d-flex align-items-center gap-3 bg-white bg-opacity-10 backdrop-blur-md p-3 rounded-3 self-start self-md-auto">
                <div class="rounded-2 d-flex align-items-center justify-content-center text-white" style="width: 44px; height: 44px; background: var(--primary-container);">
                    <span class="material-symbols-outlined" style="font-size: 24px;">key</span>
                </div>
                <div>
                    <div class="text-white-50 text-uppercase fw-semibold" style="font-size: 11px;">Standar Layanan</div>
                    <div class="fw-bold text-white" style="font-size: 15px;">100% Lepas Kunci</div>
                </div>
            </div>
        </div>
    </div>

    <!-- 2. FILTER & SEARCH BAR -->
    <div class="card border rounded-3 p-4 bg-white shadow-sm" style="border-color: var(--border-subtle) !important;">
        <form action="{{ route('customer.vehicles.index') }}" method="GET">
            <div class="row g-3 align-items-end">
                <!-- Search Keyword -->
                <div class="col-12 col-md-3">
                    <label class="form-label text-muted small fw-semibold mb-1" style="font-size: 12px;">CARI NAMA / MODEL</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0" style="border-color: var(--border-subtle);">
                            <span class="material-symbols-outlined text-muted" style="font-size: 18px;">search</span>
                        </span>
                        <input type="text" name="search" value="{{ request('search') }}" class="form-control border-start-0" style="border-color: var(--border-subtle); font-size: 13.5px;" placeholder="Avanza, Zenix, SUV..."/>
                    </div>
                </div>

                <!-- Kategori -->
                <div class="col-6 col-md-2">
                    <label class="form-label text-muted small fw-semibold mb-1" style="font-size: 12px;">KATEGORI</label>
                    <select name="category" class="form-select form-select-sm" style="border-color: var(--border-subtle); height: 38px; font-size: 13px;">
                        <option value="">Semua Kategori</option>
                        @foreach(\App\Enums\VehicleCategory::cases() as $cat)
                            <option value="{{ $cat->value }}" {{ request('category') === $cat->value ? 'selected' : '' }}>
                                {{ $cat->label() }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Transmisi -->
                <div class="col-6 col-md-2">
                    <label class="form-label text-muted small fw-semibold mb-1" style="font-size: 12px;">TRANSMISI</label>
                    <select name="transmission" class="form-select form-select-sm" style="border-color: var(--border-subtle); height: 38px; font-size: 13px;">
                        <option value="">Semua Transmisi</option>
                        @foreach(\App\Enums\TransmissionType::cases() as $trans)
                            <option value="{{ $trans->value }}" {{ request('transmission') === $trans->value ? 'selected' : '' }}>
                                {{ $trans->label() }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Min Kursi -->
                <div class="col-6 col-md-2">
                    <label class="form-label text-muted small fw-semibold mb-1" style="font-size: 12px;">MIN. KURSI</label>
                    <select name="min_seats" class="form-select form-select-sm" style="border-color: var(--border-subtle); height: 38px; font-size: 13px;">
                        <option value="">Berapapun</option>
                        <option value="4"  {{ request('min_seats') === '4'  ? 'selected' : '' }}>Min 4 Kursi</option>
                        <option value="6"  {{ request('min_seats') === '6'  ? 'selected' : '' }}>Min 6 Kursi</option>
                        <option value="7"  {{ request('min_seats') === '7'  ? 'selected' : '' }}>Min 7 Kursi</option>
                        <option value="10" {{ request('min_seats') === '10' ? 'selected' : '' }}>Min 10 Kursi</option>
                    </select>
                </div>

                <!-- Bahan Bakar -->
                <div class="col-6 col-md-2">
                    <label class="form-label text-muted small fw-semibold mb-1" style="font-size: 12px;">BAHAN BAKAR</label>
                    <select name="fuel_type" class="form-select form-select-sm" style="border-color: var(--border-subtle); height: 38px; font-size: 13px;">
                        <option value="">Semua</option>
                        @foreach(\App\Enums\FuelType::cases() as $fuel)
                            <option value="{{ $fuel->value }}" {{ request('fuel_type') === $fuel->value ? 'selected' : '' }}>
                                {{ $fuel->label() }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Tombol Aksi -->
                <div class="col-12 col-md-1 d-flex gap-1">
                    <button type="submit" class="btn text-white fw-semibold w-100 rounded-2 d-inline-flex align-items-center justify-content-center" style="background: var(--primary-container); height: 38px; font-size: 13px;" title="Terapkan Filter">
                        <span class="material-symbols-outlined" style="font-size: 18px;">tune</span>
                    </button>
                    @if(request()->anyFilled(['search', 'category', 'transmission', 'min_seats', 'fuel_type']))
                        <a href="{{ route('customer.vehicles.index') }}" class="btn btn-light border rounded-2 d-inline-flex align-items-center justify-content-center" style="height: 38px; font-size: 13px;" title="Reset Filter">
                            <span class="material-symbols-outlined text-muted" style="font-size: 18px;">close</span>
                        </a>
                    @endif
                </div>
            </div>
        </form>
    </div>

    <!-- 3. RESULT META BAR -->
    <div class="d-flex align-items-center justify-content-between px-1">
        <div class="d-flex align-items-center gap-2">
            <span class="fw-bold text-dark" style="font-size: 15px;">Menampilkan {{ $vehicles->total() }} Armada Tersedia</span>
            <span class="rounded-circle" style="width: 6px; height: 6px; background: var(--primary-container);"></span>
            <span class="text-muted small">Lepas Kunci di Kantor TripMate Depok</span>
        </div>
        <a href="{{ route('customer.vacation-plans.create') }}" class="text-decoration-none fw-semibold small d-none d-sm-inline-flex align-items-center gap-1" style="color: var(--primary-container);">
            <span class="material-symbols-outlined" style="font-size: 16px;">auto_awesome</span>
            <span>Bingung pilih? Pakai Rekomendasi Cerdas &rarr;</span>
        </a>
    </div>

    <!-- 4. VEHICLES GRID (3-Column Stitch Cards) -->
    <div class="row g-4">
        @forelse($vehicles as $vehicle)
            <div class="col-12 col-sm-6 col-lg-4">
                <div class="card border rounded-3 p-3 bg-white h-100 shadow-sm d-flex flex-column justify-content-between" style="border-color: var(--border-subtle) !important;">
                    <div>
                        <!-- Top Meta -->
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <div class="d-flex align-items-center gap-1.5">
                                <span class="badge rounded-2 fw-semibold px-2 py-1" style="background: var(--surface-container-high); color: var(--on-surface); font-size: 11px;">
                                    {{ $vehicle->category->label() }}
                                </span>
                                <span class="badge rounded-2 fw-semibold px-2 py-1" style="background: var(--primary-soft); color: var(--primary); font-size: 11px;">
                                    Lepas Kunci
                                </span>
                            </div>
                            <span class="badge rounded-pill fw-semibold" style="background: #e6f5f0; color: #006045; font-size: 11px;">
                                <span class="rounded-circle d-inline-block me-1" style="width: 5px; height: 5px; background: #006045; vertical-align: 1px;"></span>
                                Tersedia
                            </span>
                        </div>

                        <!-- Image Frame -->
                        <div class="rounded-2 overflow-hidden position-relative mb-3 bg-light" style="height: 180px;">
                            @if($vehicle->primaryImage)
                                <img src="{{ asset('storage/' . $vehicle->primaryImage->image_path) }}" alt="{{ $vehicle->brand }} {{ $vehicle->model }}" class="w-100 h-100 object-fit-cover">
                            @else
                                <div class="d-flex align-items-center justify-content-center h-100 text-muted">
                                    <span class="material-symbols-outlined" style="font-size: 48px;">directions_car</span>
                                </div>
                            @endif
                            <span class="position-absolute bottom-0 end-0 m-2 px-2 py-0.5 rounded bg-white bg-opacity-90 backdrop-blur-sm small fw-semibold text-muted" style="font-size: 11px;">
                                Th. {{ $vehicle->year ?? '2024' }}
                            </span>
                        </div>

                        <!-- Vehicle Title & Short Desc -->
                        <h3 class="fw-bold mb-1" style="font-family: var(--font-heading); font-size: 17.5px; color: var(--on-surface);">
                            {{ $vehicle->brand }} {{ $vehicle->model }}
                        </h3>
                        <p class="text-muted small mb-3" style="font-size: 12.5px; line-height: 1.5; overflow: hidden; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical;">
                            {{ $vehicle->description ?? 'Unit terawat resmi, kabin higienis dan nyaman untuk mobilitas dinas maupun liburan keluarga.' }}
                        </p>

                        <!-- Specs Badge Strip -->
                        <div class="row g-1 text-center py-2 px-1 rounded-2 mb-3" style="background: var(--surface-container-low); font-size: 11.5px;">
                            <div class="col-3">
                                <span class="material-symbols-outlined text-muted" style="font-size: 16px;">airline_seat_recline_normal</span>
                                <div class="fw-semibold text-dark">{{ $vehicle->seats }} Kursi</div>
                            </div>
                            <div class="col-3">
                                <span class="material-symbols-outlined text-muted" style="font-size: 16px;">settings</span>
                                <div class="fw-semibold text-dark text-truncate">{{ $vehicle->transmission->label() }}</div>
                            </div>
                            <div class="col-3">
                                <span class="material-symbols-outlined text-muted" style="font-size: 16px;">local_gas_station</span>
                                <div class="fw-semibold text-dark text-truncate">{{ $vehicle->fuel_type->label() }}</div>
                            </div>
                            <div class="col-3">
                                <span class="material-symbols-outlined text-muted" style="font-size: 16px;">luggage</span>
                                <div class="fw-semibold text-dark">{{ $vehicle->luggage_capacity_l ? $vehicle->luggage_capacity_l . 'L' : '2-3 Koper' }}</div>
                            </div>
                        </div>
                    </div>

                    <!-- Card Footer: Pricing & Action -->
                    <div class="pt-3 border-top mt-auto d-flex align-items-center justify-content-between" style="border-color: var(--border-subtle) !important;">
                        <div>
                            <span class="text-muted small d-block" style="font-size: 11px;">Tarif Sewa</span>
                            <div class="fw-bold" style="font-family: var(--font-heading); font-size: 18.5px; color: var(--primary-container);">
                                Rp {{ number_format((float) $vehicle->daily_rate, 0, ',', '.') }}
                                <span class="text-muted fw-normal" style="font-size: 12px;">/hari</span>
                            </div>
                        </div>
                        <div class="d-flex align-items-center gap-1.5">
                            <a href="{{ route('customer.vehicles.show', $vehicle) }}" class="btn text-white fw-semibold rounded-2 px-3 py-1.5 d-inline-flex align-items-center gap-1 shadow-sm" style="background: var(--primary-container); font-size: 13px;">
                                <span>Lihat Detail</span>
                                <span class="material-symbols-outlined" style="font-size: 16px;">arrow_forward</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="card border rounded-3 p-5 text-center bg-white shadow-none" style="border-color: var(--border-subtle) !important;">
                    <span class="material-symbols-outlined text-muted mb-2" style="font-size: 48px;">search_off</span>
                    <h5 class="fw-bold text-dark mb-1">Tidak Ada Kendaraan Ditemukan</h5>
                    <p class="text-muted small mb-3">Coba ubah kata kunci atau longgarkan filter kategori yang Anda pilih.</p>
                    <a href="{{ route('customer.vehicles.index') }}" class="btn btn-sm btn-outline-dark rounded-2 px-3 py-1.5">
                        Reset Semua Filter
                    </a>
                </div>
            </div>
        @endforelse
    </div>

    <!-- 5. PAGINATION -->
    <div class="d-flex justify-content-center mt-3">
        {{ $vehicles->links() }}
    </div>

</div>
@endsection
