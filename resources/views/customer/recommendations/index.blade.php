@extends('layouts.customer')

@section('title', 'Hasil Rekomendasi Mobil — TripMate')

@section('content')
<div class="row justify-content-center">
    <div class="col-12 col-lg-10">
        <!-- Header Summary -->
        <div class="card border-0 text-white p-4 p-md-5 mb-5 shadow-sm"
             style="border-radius:20px;background:linear-gradient(135deg, #0f172a 0%, #1e1b4b 60%, var(--primary) 100%);">
            <div class="d-flex flex-column flex-md-row align-items-start align-items-md-center justify-content-between gap-3">
                <div>
                    <span class="badge rounded-pill mb-2 px-3 py-1" style="background:rgba(255,255,255,.15);color:#fff;font-size:.75rem;letter-spacing:.05em;">
                        RENCANA LIBURAN ANDA
                    </span>
                    <h1 class="fw-bold mb-1 text-white" style="font-size:2rem;">{{ $vacationPlan->destination->name }}</h1>
                    <p class="text-white-50 mb-0" style="font-size:.85rem;">
                        <i class="fas fa-map-pin me-1 text-danger"></i>Dari: {{ $vacationPlan->origin_address }} &bull;
                        <i class="fas fa-calendar-alt ms-2 me-1 text-info"></i>{{ $vacationPlan->start_date->format('d M Y') }} s/d {{ $vacationPlan->end_date->format('d M Y') }} ({{ $vacationPlan->rental_days }} hari)
                    </p>
                </div>
                <form action="{{ route('customer.vacation-plans.recommendations.regenerate', $vacationPlan) }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-sm text-white px-3 py-2"
                            style="background:rgba(255,255,255,.15);border:1px solid rgba(255,255,255,.25);border-radius:10px;font-size:.8rem;font-weight:600;">
                        <i class="fas fa-sync-alt me-1"></i>Hitung Ulang
                    </button>
                </form>
            </div>

            <div class="row g-3 mt-4 pt-3 border-top border-white-50 text-white" style="font-size:.8rem;">
                <div class="col-6 col-md-3">
                    <span class="text-white-50 d-block">Karakter Medan:</span>
                    <strong>{{ $vacationPlan->destination->terrain_type->label() }}</strong>
                </div>
                <div class="col-6 col-md-3">
                    <span class="text-white-50 d-block">Kondisi Jalan:</span>
                    <strong>{{ $vacationPlan->destination->road_condition->label() }}</strong>
                </div>
                <div class="col-6 col-md-3">
                    <span class="text-white-50 d-block">Estimasi Jarak:</span>
                    <strong>{{ $vacationPlan->estimated_distance_km ? number_format((float) $vacationPlan->estimated_distance_km, 1) . ' km' : 'Belum dihitung' }}</strong>
                </div>
                <div class="col-6 col-md-3">
                    <span class="text-white-50 d-block">Penumpang & Sopir:</span>
                    <strong>{{ $vacationPlan->passenger_count }} org {{ $vacationPlan->needs_driver ? '(+ Sopir)' : '(Lepas kunci)' }}</strong>
                </div>
            </div>
        </div>

        <!-- Recommendations List -->
        <div class="d-flex flex-column gap-4">
            @forelse($recommendations as $rec)
                @php $v = $rec->vehicle; @endphp
                <div class="card border-0 shadow-sm p-4 position-relative"
                     style="border-radius:20px;{{ $rec->rank_position === 1 ? 'border:2px solid var(--primary)!important;' : '' }}">

                    @if($rec->rank_position === 1)
                        <div class="position-absolute px-3 py-1 text-white fw-bold shadow-sm"
                             style="top:-14px;left:24px;border-radius:999px;background:var(--primary);font-size:.75rem;">
                            <i class="fas fa-trophy me-1"></i>Peringkat #1 Paling Direkomendasikan
                        </div>
                    @else
                        <div class="position-absolute px-3 py-1 text-white fw-semibold"
                             style="top:-12px;left:24px;border-radius:999px;background:#334155;font-size:.7rem;">
                            Peringkat #{{ $rec->rank_position }}
                        </div>
                    @endif

                    <div class="row g-4 align-items-center mt-1">
                        <!-- Image -->
                        <div class="col-12 col-md-4">
                            <div class="position-relative overflow-hidden rounded-3" style="height:190px;background:#f1f5f9;">
                                @if($v->primaryImage)
                                    <img src="{{ asset('storage/' . $v->primaryImage->image_path) }}" alt="{{ $v->brand }} {{ $v->model }}" class="w-100 h-100 object-fit-cover">
                                @else
                                    <div class="d-flex align-items-center justify-content-center h-100">
                                        <i class="fas fa-car" style="font-size:3.5rem;color:#cbd5e1;"></i>
                                    </div>
                                @endif
                                <span class="badge position-absolute top-0 start-0 m-2"
                                      style="background:rgba(255,255,255,.9);color:#0f172a;font-size:.7rem;font-weight:700;">
                                    {{ $v->category->label() }}
                                </span>
                            </div>
                        </div>

                        <!-- Details & Breakdown -->
                        <div class="col-12 col-md-8">
                            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
                                <div>
                                    <h3 class="fw-bold mb-1" style="font-size:1.35rem;color:#0f172a;">{{ $v->brand }} {{ $v->model }}</h3>
                                    <span class="text-muted" style="font-size:.8rem;">
                                        {{ $v->transmission->label() }} &bull; {{ $v->fuel_type->label() }} &bull; {{ $v->seats }} Kursi
                                    </span>
                                </div>
                                <div class="text-end">
                                    <div class="fw-bold" style="font-size:1.8rem;color:var(--primary);line-height:1;">
                                        {{ number_format((float) $rec->match_score, 0) }}%
                                    </div>
                                    <span class="text-muted text-uppercase fw-semibold" style="font-size:.65rem;letter-spacing:.05em;">Tingkat Kesesuaian</span>
                                </div>
                            </div>

                            <!-- Alasan Rekomendasi -->
                            <div class="p-3 rounded-3 mb-3" style="background:#fff1f2;border-left:3px solid var(--primary);font-size:.82rem;color:#475569;">
                                <strong class="d-block mb-1 text-dark"><i class="fas fa-lightbulb text-warning me-1"></i>Alasan Rekomendasi:</strong>
                                {{ $rec->recommendation_reason }}
                            </div>

                            <!-- Score Components -->
                            <div class="row g-2 p-2 rounded-3 mb-3 text-secondary" style="background:#f8fafc;font-size:.75rem;">
                                <div class="col-6 col-sm-3">
                                    <span class="text-muted d-block">Medan:</span>
                                    <strong class="text-dark">{{ number_format((float) $rec->terrain_fit_score, 0) }} / 100</strong>
                                </div>
                                <div class="col-6 col-sm-3">
                                    <span class="text-muted d-block">Kapasitas:</span>
                                    <strong class="text-dark">{{ number_format((float) $rec->capacity_fit_score, 0) }} / 100</strong>
                                </div>
                                <div class="col-6 col-sm-3">
                                    <span class="text-muted d-block">Jarak Rute:</span>
                                    <strong class="text-dark">{{ number_format((float) $rec->distance_fit_score, 0) }} / 100</strong>
                                </div>
                                <div class="col-6 col-sm-3">
                                    <span class="text-muted d-block">Budget:</span>
                                    <strong class="text-dark">{{ number_format((float) $rec->budget_fit_score, 0) }} / 100</strong>
                                </div>
                            </div>

                            <!-- Action & Price -->
                            <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 pt-2">
                                <div>
                                    <span class="text-muted d-block" style="font-size:.7rem;">Tarif per hari</span>
                                    <span class="fw-bold" style="font-size:1.2rem;color:var(--primary);white-space:nowrap;">
                                        Rp {{ number_format((float) $v->daily_rate, 0, ',', '.') }}
                                        <small class="text-muted fw-normal" style="font-size:.75rem;">/hari</small>
                                    </span>
                                </div>

                                <div class="d-flex align-items-center gap-2">
                                    <a href="{{ route('customer.vehicles.show', $v) }}"
                                       class="btn btn-sm btn-outline-secondary fw-semibold"
                                       style="border-radius:10px;font-size:.8rem;padding:.5rem 1rem;">
                                        Detail Mobil
                                    </a>
                                    <form action="{{ route('customer.vacation-plans.recommendations.select', [$vacationPlan, $rec]) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="btn btn-sm fw-bold text-white shadow-sm"
                                                style="background:var(--primary);border-radius:10px;font-size:.8rem;padding:.5rem 1.2rem;">
                                            Pilih & Lanjutkan <i class="fas fa-arrow-right ms-1"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="card border-0 text-center py-5 shadow-sm" style="border-radius:20px;">
                    <div class="card-body p-4">
                        <i class="fas fa-search mb-3 text-muted" style="font-size:3rem;"></i>
                        <h4 class="fw-bold text-dark mb-2">Tidak Ada Mobil yang Memenuhi Syarat</h4>
                        <p class="text-muted max-w-lg mx-auto mb-4" style="font-size:.85rem;">
                            Tidak ditemukan armada aktif yang sesuai dengan kriteria Anda (misalnya kapasitas kurang, jadwal bentrok, atau medan jalan sangat ekstrem).
                        </p>
                        <div class="d-flex justify-content-center gap-2">
                            <a href="{{ route('customer.vacation-plans.create') }}" class="btn btn-sm text-white fw-semibold" style="background:var(--primary);border-radius:8px;">
                                Ubah Kriteria
                            </a>
                            <a href="{{ route('customer.vehicles.index') }}" class="btn btn-sm btn-outline-secondary fw-semibold" style="border-radius:8px;">
                                Lihat Semua Armada
                            </a>
                        </div>
                    </div>
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection
