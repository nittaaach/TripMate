@extends('layouts.customer')

@section('title', 'Destinasi Wisata – TripMate')

@section('content')
<div style="max-width:1280px;margin:0 auto;">

    {{-- Page Header --}}
    <div class="mb-4">
        <div class="d-flex align-items-center gap-2 mb-1">
            <span style="display:inline-flex;width:10px;height:10px;border-radius:50%;background:var(--primary-container);"></span>
            <span style="font-size:11px;font-weight:700;color:var(--primary);text-transform:uppercase;letter-spacing:.08em;">Jelajahi Indonesia</span>
        </div>
        <h1 style="font-family:var(--font-heading);font-size:28px;font-weight:700;color:var(--on-surface);margin:0 0 .25rem;">Destinasi Wisata</h1>
        <p style="font-size:14px;color:var(--on-surface-variant);margin:0;">Jelajahi berbagai lokasi wisata dan medan jalan sebelum memilih armada</p>
    </div>

    {{-- Search & Filter Bar --}}
    <form action="{{ route('customer.destinations.index') }}" method="GET"
          style="background:var(--surface-container-low);border:1px solid var(--outline-variant);border-radius:12px;padding:1rem;margin-bottom:1.5rem;">
        <div class="row g-3 align-items-center">
            <div class="col-12 col-sm">
                <div style="position:relative;">
                    <span class="material-symbols-outlined" style="position:absolute;left:12px;top:50%;transform:translateY(-50%);font-size:20px;color:var(--outline);pointer-events:none;">search</span>
                    <input type="text" name="search" value="{{ request('search') }}"
                           placeholder="Cari nama tempat, kota, atau provinsi..."
                           style="width:100%;height:44px;padding:0 1rem 0 2.75rem;background:var(--surface-lowest);border:1px solid var(--outline-variant);border-radius:8px;font-size:14px;color:var(--on-surface);"
                           onfocus="this.style.borderColor='var(--primary)'" onblur="this.style.borderColor='var(--outline-variant)'">
                </div>
            </div>
            <div class="col-12 col-sm-auto" style="min-width:200px;">
                <select name="terrain_type"
                        style="width:100%;height:44px;padding:0 .75rem;background:var(--surface-lowest);border:1px solid var(--outline-variant);border-radius:8px;font-size:14px;color:var(--on-surface);">
                    <option value="">Semua Medan</option>
                    @foreach(\App\Enums\TerrainType::cases() as $terrain)
                        <option value="{{ $terrain->value }}" {{ request('terrain_type') === $terrain->value ? 'selected' : '' }}>
                            {{ $terrain->label() }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-12 col-sm-auto">
                <button type="submit"
                        style="height:44px;padding:0 1.25rem;background:var(--primary-container);color:var(--on-primary);border:none;border-radius:8px;font-size:14px;font-weight:700;cursor:pointer;width:100%;display:inline-flex;align-items:center;justify-content:center;gap:6px;transition:background .2s;"
                        onmouseover="this.style.background='var(--primary)'" onmouseout="this.style.background='var(--primary-container)'">
                    <span class="material-symbols-outlined" style="font-size:18px;">filter_list</span>
                    Filter
                </button>
            </div>
            @if(request('search') || request('terrain_type'))
                <div class="col-12 col-sm-auto">
                    <a href="{{ route('customer.destinations.index') }}"
                       style="height:44px;padding:0 1rem;background:var(--surface-lowest);border:1px solid var(--outline-variant);border-radius:8px;font-size:13px;font-weight:600;color:var(--on-surface-variant);text-decoration:none;display:inline-flex;align-items:center;gap:5px;">
                        <span class="material-symbols-outlined" style="font-size:16px;">close</span>
                        Reset
                    </a>
                </div>
            @endif
        </div>
    </form>

    {{-- Results Meta --}}
    <div class="d-flex align-items-center justify-content-between mb-3">
        <span style="font-size:13px;color:var(--on-surface-variant);">
            Menampilkan <strong style="color:var(--on-surface);">{{ $destinations->total() }}</strong> destinasi
        </span>
    </div>

    {{-- Destination Cards Grid --}}
    <div class="row g-4">
        @forelse($destinations as $dest)
            <div class="col-12 col-sm-6 col-lg-4">
                <div style="background:var(--surface-lowest);border:1px solid var(--outline-variant);border-radius:14px;overflow:hidden;height:100%;display:flex;flex-direction:column;transition:box-shadow .2s;"
                     onmouseover="this.style.boxShadow='0 4px 20px rgba(0,0,0,.08)'"
                     onmouseout="this.style.boxShadow='none'">

                    {{-- Card Header Image Placeholder --}}
                    <div style="height:140px;background:linear-gradient(135deg, var(--surface-container-low) 0%, var(--surface-container-high) 100%);display:flex;align-items:center;justify-content:center;position:relative;">
                        <span class="material-symbols-outlined" style="font-size:48px;color:var(--outline-variant);">landscape</span>
                        {{-- Terrain Badge --}}
                        <span style="position:absolute;top:10px;right:10px;padding:3px 10px;border-radius:999px;background:rgba(0,96,69,.1);color:var(--primary);font-size:11px;font-weight:700;backdrop-filter:blur(4px);">
                            {{ $dest->terrain_type->label() }}
                        </span>
                    </div>

                    {{-- Card Body --}}
                    <div class="p-4 d-flex flex-column" style="flex:1;">
                        <div style="font-size:12px;color:var(--on-surface-variant);display:flex;align-items:center;gap:4px;margin-bottom:.35rem;">
                            <span class="material-symbols-outlined" style="font-size:14px;color:var(--primary);">location_on</span>
                            {{ $dest->city }}, {{ $dest->province }}
                        </div>
                        <h5 style="font-family:var(--font-heading);font-size:17px;font-weight:700;color:var(--on-surface);margin:0 0 .5rem;">
                            <a href="{{ route('customer.destinations.show', $dest->slug) }}"
                               style="text-decoration:none;color:inherit;">{{ $dest->name }}</a>
                        </h5>
                        <p style="font-size:13px;color:var(--on-surface-variant);margin:0 0 1rem;display:-webkit-box;-webkit-line-clamp:3;-webkit-box-orient:vertical;overflow:hidden;line-height:1.6;flex:1;">
                            {{ $dest->description ?? 'Destinasi wisata favorit di Indonesia.' }}
                        </p>

                        {{-- Meta Info --}}
                        <div class="d-flex flex-wrap gap-2 mb-3" style="border-top:1px solid var(--outline-variant);padding-top:.75rem;">
                            <div style="font-size:12px;color:var(--on-surface-variant);display:flex;align-items:center;gap:4px;">
                                <span class="material-symbols-outlined" style="font-size:14px;color:var(--primary);">road</span>
                                {{ $dest->road_condition->label() }}
                            </div>
                            @if($dest->accessibility_notes)
                                <div style="font-size:12px;color:var(--on-surface-variant);display:flex;align-items:center;gap:4px;">
                                    <span class="material-symbols-outlined" style="font-size:14px;color:#f59e0b;">info</span>
                                    {{ Str::limit($dest->accessibility_notes, 40) }}
                                </div>
                            @endif
                        </div>

                        {{-- Action Buttons --}}
                        <div class="d-flex gap-2">
                            <a href="{{ route('customer.destinations.show', $dest->slug) }}"
                               style="flex:1;height:38px;background:var(--surface-container-low);border:1px solid var(--outline-variant);border-radius:8px;font-size:13px;font-weight:600;color:var(--on-surface);text-decoration:none;display:inline-flex;align-items:center;justify-content:center;gap:4px;transition:background .15s;"
                               onmouseover="this.style.background='var(--surface-container)'" onmouseout="this.style.background='var(--surface-container-low)'">
                                <span class="material-symbols-outlined" style="font-size:16px;">info</span>
                                Lihat Info
                            </a>
                            <a href="{{ route('customer.vacation-plans.create', ['destination_id' => $dest->id]) }}"
                               style="flex:1;height:38px;background:var(--primary-container);color:var(--on-primary);border:none;border-radius:8px;font-size:13px;font-weight:700;text-decoration:none;display:inline-flex;align-items:center;justify-content:center;gap:4px;transition:background .2s;"
                               onmouseover="this.style.background='var(--primary)'" onmouseout="this.style.background='var(--primary-container)'">
                                <span class="material-symbols-outlined" style="font-size:16px;">auto_fix_high</span>
                                Pilih Destinasi
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div style="background:var(--surface-lowest);border:1px solid var(--outline-variant);border-radius:14px;padding:4rem 2rem;text-align:center;">
                    <div style="width:72px;height:72px;border-radius:50%;background:var(--surface-container-low);margin:0 auto 1.25rem;display:flex;align-items:center;justify-content:center;">
                        <span class="material-symbols-outlined" style="font-size:36px;color:var(--on-surface-variant);">landscape</span>
                    </div>
                    <h5 style="font-family:var(--font-heading);font-size:18px;font-weight:700;color:var(--on-surface);margin:0 0 .5rem;">Tidak ada destinasi ditemukan</h5>
                    <p style="font-size:13px;color:var(--on-surface-variant);margin:0;">Coba ubah kata kunci atau filter pencarian Anda.</p>
                </div>
            </div>
        @endforelse
    </div>

    {{-- Pagination --}}
    <div class="mt-4">
        {{ $destinations->links() }}
    </div>
</div>
@endsection
