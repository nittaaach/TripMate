@extends('layouts.admin')

@section('title', 'Destinasi Wisata — TripMate Automotive Admin')
@section('page_title', 'Destinasi Wisata')
@section('page_subtitle', 'Kelola katalog destinasi wisata, tipe medan, dan rekomendasi kendaraan')

@section('topbar_actions')
    <a href="{{ route('admin.destinations.create') }}" class="tm-btn-primary text-xs">
        <span class="material-symbols-outlined text-[18px]">add_location_alt</span>
        Tambah Destinasi
    </a>
@endsection

@section('content')
<form method="GET" action="{{ route('admin.destinations.index') }}" class="tm-card p-4 mb-5 flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
    <div class="relative flex-1">
        <span class="material-symbols-outlined text-[18px] text-text-secondary absolute left-3.5 top-1/2 -translate-y-1/2">search</span>
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama destinasi atau kota..." class="tm-input pl-10 h-10">
    </div>
    <div class="flex items-center gap-2">
        <button type="submit" class="tm-btn-primary h-10 px-4 text-xs">Cari</button>
        @if(request()->filled('search'))
            <a href="{{ route('admin.destinations.index') }}" class="tm-btn-secondary h-10 px-3.5 text-xs">Reset</a>
        @endif
    </div>
</form>

<section class="tm-card overflow-hidden">
    @if($destinations->isEmpty())
        <x-admin.empty-state icon="explore" title="Belum ada destinasi wisata" description="Tambahkan destinasi wisata untuk mendukung rekomendasi armada TripMate.">
            <a href="{{ route('admin.destinations.create') }}" class="tm-btn-primary text-xs">Tambah Destinasi</a>
        </x-admin.empty-state>
    @else
        <div class="overflow-x-auto overflow-y-auto max-h-[480px]">
            <table class="tm-table min-w-[740px]">
                <thead class="sticky top-0 z-10">
                    <tr>
                        <th>Destinasi</th>
                        <th>Kota &amp; Provinsi</th>
                        <th>Medan &amp; Jalan</th>
                        <th>Status</th>
                        <th class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($destinations as $dest)
                        <tr>
                            <td>
                                <div class="flex items-center gap-3">
                                    @php
                                        $imgUrls = $dest->images->map(fn ($im) => asset('storage/' . $im->image_path))->values();
                                        $thumbUrl = $dest->image_path ? asset('storage/' . $dest->image_path) : $imgUrls->first();
                                        if ($imgUrls->isEmpty() && $thumbUrl) {
                                            $imgUrls = collect([$thumbUrl]);
                                        }
                                    @endphp
                                    @if($thumbUrl)
                                        <button type="button" onclick='openDestCarousel(@json($dest->name), @json($imgUrls))' class="relative shrink-0 group">
                                            <img src="{{ $thumbUrl }}" alt="{{ $dest->name }}" class="w-16 h-11 rounded-lg object-cover border border-card-border">
                                            @if($dest->images->count() > 0)
                                                <span class="absolute bottom-0.5 right-0.5 px-1.5 py-0.5 rounded bg-black/70 text-white text-[9.5px] font-bold">
                                                    {{ $dest->images->count() }} foto
                                                </span>
                                            @endif
                                        </button>
                                    @else
                                        <div class="w-16 h-11 rounded-lg bg-app-bg border border-card-border flex items-center justify-center text-text-secondary shrink-0">
                                            <span class="material-symbols-outlined text-[18px]">landscape</span>
                                        </div>
                                    @endif
                                    <div>
                                        <div class="font-semibold text-text-primary">{{ $dest->name }}</div>
                                        <div class="text-[11px] font-mono text-text-secondary">{{ $dest->slug }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="text-xs">
                                <div class="font-semibold text-text-primary">{{ $dest->city }}</div>
                                <div class="text-text-secondary">{{ $dest->province ?: '-' }}</div>
                            </td>
                            <td class="text-xs">
                                <span class="px-2.5 py-1 rounded-full bg-app-bg border border-card-border font-semibold text-text-primary">
                                    {{ $dest->terrain_type?->label() }}
                                </span>
                                <span class="ml-1 text-text-secondary">{{ $dest->road_condition?->label() }}</span>
                            </td>
                            <td>
                                <x-admin.status-badge :tone="$dest->is_active ? 'emerald' : 'gray'" dot>
                                    {{ $dest->is_active ? 'Aktif' : 'Nonaktif' }}
                                </x-admin.status-badge>
                            </td>
                            <td class="text-right">
                                <div class="inline-flex items-center justify-end gap-1">
                                    <a href="{{ route('admin.destinations.edit', $dest) }}" class="tm-action-icon-btn hover:bg-app-bg hover:text-primary" title="Edit">
                                        <span class="material-symbols-outlined">edit</span>
                                    </a>
                                    <form action="{{ route('admin.destinations.destroy', $dest) }}" method="POST" onsubmit="return confirm('Hapus destinasi ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="tm-action-icon-btn hover:bg-danger-bg hover:text-danger" title="Hapus">
                                            <span class="material-symbols-outlined">delete</span>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="px-6 py-3.5 border-t border-card-border bg-[#FAFBFD] flex flex-wrap items-center justify-between gap-3 text-xs text-text-secondary">
            <span>Menampilkan {{ $destinations->firstItem() ?? 0 }}–{{ $destinations->lastItem() ?? 0 }} dari {{ $destinations->total() }} destinasi</span>
            <div>{{ $destinations->onEachSide(1)->links() }}</div>
        </div>
    @endif
</section>

<!-- Galeri Preview Carousel Modal -->
<x-admin.modal id="destPreviewModal" title="Galeri Foto Destinasi" width="max-w-2xl">
    <div id="destPreviewCarousel" class="space-y-3">
        <img id="destCarouselImg" src="" alt="Preview" class="w-full h-72 object-cover rounded-xl border border-card-border bg-app-bg">
        <div class="flex items-center justify-between">
            <button type="button" onclick="stepDestCarousel(-1)" class="tm-btn-secondary py-1.5 px-3 text-xs">Sebelumnya</button>
            <span id="destCarouselCounter" class="text-xs font-semibold text-text-secondary">1 / 1</span>
            <button type="button" onclick="stepDestCarousel(1)" class="tm-btn-secondary py-1.5 px-3 text-xs">Berikutnya</button>
        </div>
    </div>
</x-admin.modal>
@endsection

@push('scripts')
<script>
    let destCarouselPhotos = [];
    let destCarouselIdx = 0;

    function openDestCarousel(title, urls) {
        if (!urls || !urls.length) return;
        destCarouselPhotos = urls;
        destCarouselIdx = 0;
        renderDestCarousel();
        TripMateAdmin.openModal('destPreviewModal');
    }

    function stepDestCarousel(delta) {
        if (!destCarouselPhotos.length) return;
        destCarouselIdx = (destCarouselIdx + delta + destCarouselPhotos.length) % destCarouselPhotos.length;
        renderDestCarousel();
    }

    function renderDestCarousel() {
        document.getElementById('destCarouselImg').src = destCarouselPhotos[destCarouselIdx];
        document.getElementById('destCarouselCounter').textContent = `${destCarouselIdx + 1} / ${destCarouselPhotos.length}`;
    }
</script>
@endpush
