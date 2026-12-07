@extends('layouts.admin')

@section('title', 'Kelola Destinasi Wisata — Admin TripMate')
@section('page_title', 'Master Data: Destinasi Wisata')
@section('page_subtitle', 'Kelola lokasi wisata, galeri gambar destinasi, koordinat peta, medan jalan, dan parameter mesin rekomendasi')

@push('styles')
<style>
    .dest-thumb-btn {
        width: 72px;
        height: 48px;
        border-radius: 8px;
        overflow: hidden;
        border: 1px solid var(--adm-border);
        background: var(--surface-container-low);
        padding: 0;
        position: relative;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: transform 0.16s ease, box-shadow 0.16s ease, border-color 0.16s ease;
    }
    .dest-thumb-btn:hover {
        transform: scale(1.04);
        border-color: var(--primary-container);
        box-shadow: 0 4px 12px rgba(24, 122, 91, 0.18);
    }
    .dest-thumb-btn img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    .dest-thumb-overlay {
        position: absolute;
        inset: 0;
        background: rgba(22, 28, 34, 0.42);
        color: #fff;
        display: flex;
        align-items: center;
        justify-content: center;
        opacity: 0;
        transition: opacity 0.16s ease;
    }
    .dest-thumb-btn:hover .dest-thumb-overlay {
        opacity: 1;
    }
    .dest-count-badge {
        position: absolute;
        bottom: 3px;
        right: 3px;
        background: rgba(22, 28, 34, 0.82);
        color: #fff;
        font-size: 10px;
        font-weight: 700;
        padding: 1px 5px;
        border-radius: 4px;
        line-height: 1.2;
        z-index: 2;
    }
    .dest-modal-thumb {
        width: 64px;
        height: 44px;
        border-radius: 6px;
        overflow: hidden;
        border: 2px solid transparent;
        padding: 0;
        cursor: pointer;
        opacity: 0.65;
        transition: all 0.15s ease;
        flex-shrink: 0;
    }
    .dest-modal-thumb.active,
    .dest-modal-thumb:hover {
        opacity: 1;
        border-color: var(--primary-container);
    }
    .dest-modal-thumb img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    .carousel-control-prev-icon,
    .carousel-control-next-icon {
        background-color: rgba(22, 28, 34, 0.65);
        border-radius: 50%;
        padding: 14px;
        background-size: 55%;
    }
</style>
@endpush

@section('content')
<div class="d-flex flex-column flex-sm-row align-items-start align-items-sm-center justify-content-between gap-3 mb-4">
    <p class="mb-0" style="font-size: 13.5px; color: var(--text-muted);">
        Total <strong>{{ $destinations->total() }}</strong> destinasi wisata terdaftar
    </p>
    <a href="{{ route('admin.destinations.create') }}" class="adm-btn-primary">
        <span class="material-symbols-outlined" style="font-size: 18px;">add_location_alt</span>
        <span>Tambah Destinasi</span>
    </a>
</div>

<div class="adm-card overflow-hidden">
    <div class="table-responsive">
        <table class="table adm-table mb-0" style="min-width: 840px;">
            <thead>
                <tr>
                    <th>Gambar</th>
                    <th>Nama Destinasi</th>
                    <th>Kota / Provinsi</th>
                    <th>Tipe Medan</th>
                    <th>Kondisi Jalan</th>
                    <th>Koordinat</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($destinations as $dest)
                    @php
                        $imageUrls = $dest->images->map(fn ($img) => asset('storage/' . $img->image_path))->values()->all();
                        if (empty($imageUrls) && $dest->image_path) {
                            $imageUrls = [asset('storage/' . $dest->image_path)];
                        }
                        $primaryUrl = $imageUrls[0] ?? '';
                        $imageCount = count($imageUrls);
                        $locationText = $dest->city . ($dest->province ? ', ' . $dest->province : '');
                    @endphp
                    <tr>
                        <td style="white-space: nowrap;">
                            <button type="button"
                                    class="dest-thumb-btn"
                                    title="{{ $imageCount > 0 ? 'Klik untuk pratinjau carousel (' . $imageCount . ' foto)' : 'Belum ada gambar — klik untuk lihat info' }}"
                                    data-images='@json($imageUrls)'
                                    onclick='openDestImagePreview(@json($dest->name), @json($locationText), @json($dest->terrain_type->label()), JSON.parse(this.dataset.images), @json(route("admin.destinations.edit", $dest)))'>
                                @if($primaryUrl)
                                    <img src="{{ $primaryUrl }}" alt="{{ $dest->name }}">
                                    <span class="dest-thumb-overlay">
                                        <span class="material-symbols-outlined" style="font-size: 18px;">zoom_in</span>
                                    </span>
                                    @if($imageCount > 1)
                                        <span class="dest-count-badge">{{ $imageCount }} foto</span>
                                    @endif
                                @else
                                    <span class="material-symbols-outlined" style="font-size: 20px; color: var(--outline);">image</span>
                                @endif
                            </button>
                        </td>
                        <td style="white-space: nowrap;">
                            <strong class="d-block" style="font-family: var(--font-heading); font-size: 14px; color: var(--on-surface);">{{ $dest->name }}</strong>
                            <span class="font-monospace" style="font-size: 11.5px; color: var(--text-muted);">{{ $dest->slug }}</span>
                        </td>
                        <td class="text-nowrap" style="color: var(--on-surface-variant);">{{ $dest->city }}, {{ $dest->province ?? '—' }}</td>
                        <td class="text-nowrap">
                            <span class="adm-pill" style="background: #e0f2fe; color: #0369a1;">{{ $dest->terrain_type->label() }}</span>
                        </td>
                        <td class="text-nowrap">
                            <span class="adm-pill" style="background: #fef3c7; color: #92400e;">{{ $dest->road_condition->label() }}</span>
                        </td>
                        <td class="font-monospace text-nowrap" style="font-size: 12px; color: var(--text-muted);">
                            @if($dest->latitude && $dest->longitude)
                                {{ number_format($dest->latitude, 4) }}, {{ number_format($dest->longitude, 4) }}
                            @else
                                —
                            @endif
                        </td>
                        <td class="text-nowrap">
                            <span class="adm-pill" style="{{ $dest->is_active ? 'background: #dcfce7; color: #166534;' : 'background: #f1f5f9; color: #475569;' }}">
                                {{ $dest->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('admin.destinations.edit', $dest) }}" class="adm-btn-ghost" style="padding: 5px 11px; font-size: 12px;">
                                Edit
                            </a>
                            <form action="{{ route('admin.destinations.destroy', $dest) }}" method="POST" class="d-inline ms-1" onsubmit="return confirm('Hapus destinasi ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger fw-semibold" style="font-size: 12px; border-radius: 8px; padding: 5px 11px;">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="py-5 text-center" style="color: var(--text-muted);">
                            <span class="material-symbols-outlined d-block mb-1" style="font-size: 36px; color: var(--outline);">explore_off</span>
                            Belum ada data destinasi wisata.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($destinations->hasPages())
        <div class="p-3 border-top" style="border-color: var(--adm-border) !important;">
            {{ $destinations->links() }}
        </div>
    @endif
</div>

<!-- Destination Image Carousel Preview Modal (Bootstrap 5) -->
<div class="modal fade" id="destImagePreviewModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 rounded-4 p-2" style="background: var(--surface-container-lowest); box-shadow: 0 24px 48px rgba(23,25,28,0.18);">
            <div class="modal-header border-0 pb-2">
                <div>
                    <div class="d-flex align-items-center gap-2">
                        <h5 class="modal-title fw-bold mb-0" id="destModalTitle" style="font-family: var(--font-heading); color: var(--on-surface);">Pratinjau Gambar Destinasi</h5>
                        <span id="destModalCounter" class="badge rounded-pill" style="background: var(--primary-soft); color: var(--primary); font-size: 11px;"></span>
                    </div>
                    <div id="destModalSubtitle" style="font-size: 12.5px; color: var(--text-muted);"></div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body pt-1">
                <!-- Bootstrap Carousel -->
                <div id="destPreviewCarousel" class="carousel slide rounded-3 overflow-hidden border d-none" data-bs-ride="false" style="background: #161c22; border-color: var(--adm-border) !important;">
                    <div class="carousel-indicators" id="destCarouselIndicators"></div>
                    <div class="carousel-inner" id="destCarouselInner"></div>
                    <button class="carousel-control-prev" type="button" data-bs-target="#destPreviewCarousel" data-bs-slide="prev" id="destCarouselPrev">
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Sebelumnya</span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#destPreviewCarousel" data-bs-slide="next" id="destCarouselNext">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Berikutnya</span>
                    </button>
                </div>

                <!-- Thumbnail Strip -->
                <div id="destCarouselThumbStrip" class="d-flex align-items-center gap-2 overflow-auto mt-2 pb-1 d-none"></div>

                <!-- Empty State -->
                <div id="destModalEmpty" class="rounded-3 p-5 d-flex flex-column align-items-center justify-content-center text-center d-none"
                     style="background: var(--surface-container-low); min-height: 260px; border: 1px solid var(--adm-border);">
                    <span class="material-symbols-outlined mb-2" style="font-size: 56px; color: var(--outline);">hide_image</span>
                    <p class="mb-0 fw-semibold" style="color: var(--on-surface);">Belum ada gambar untuk destinasi ini</p>
                    <p class="mb-0 mt-1" style="font-size: 12.5px; color: var(--text-muted);">Silakan unggah foto melalui tombol Edit Destinasi di bawah.</p>
                </div>
            </div>
            <div class="modal-footer border-0 d-flex align-items-center justify-content-between pt-2">
                <span id="destModalTerrain" class="adm-pill" style="background: var(--primary-soft); color: var(--primary);"></span>
                <div class="d-flex gap-2">
                    <a id="destModalEditLink" href="#" class="adm-btn-ghost">
                        <span class="material-symbols-outlined" style="font-size: 16px;">edit</span>
                        <span>Edit Destinasi</span>
                    </a>
                    <button type="button" class="adm-btn-primary" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
let destModalCarouselInstance = null;

function openDestImagePreview(name, locationText, terrain, images, editUrl) {
    document.getElementById('destModalTitle').textContent = name;
    document.getElementById('destModalSubtitle').textContent = locationText;
    document.getElementById('destModalTerrain').textContent = 'Medan: ' + terrain;
    document.getElementById('destModalEditLink').href = editUrl;

    const carouselEl = document.getElementById('destPreviewCarousel');
    const indicatorsEl = document.getElementById('destCarouselIndicators');
    const innerEl = document.getElementById('destCarouselInner');
    const thumbStripEl = document.getElementById('destCarouselThumbStrip');
    const counterEl = document.getElementById('destModalCounter');
    const emptyEl = document.getElementById('destModalEmpty');
    const prevBtn = document.getElementById('destCarouselPrev');
    const nextBtn = document.getElementById('destCarouselNext');

    indicatorsEl.innerHTML = '';
    innerEl.innerHTML = '';
    thumbStripEl.innerHTML = '';

    if (destModalCarouselInstance) {
        destModalCarouselInstance.dispose();
        destModalCarouselInstance = null;
    }

    if (Array.isArray(images) && images.length > 0) {
        carouselEl.classList.remove('d-none');
        emptyEl.classList.add('d-none');
        counterEl.classList.remove('d-none');
        counterEl.textContent = '1 / ' + images.length + ' Foto';

        const showControls = images.length > 1;
        prevBtn.classList.toggle('d-none', !showControls);
        nextBtn.classList.toggle('d-none', !showControls);
        indicatorsEl.classList.toggle('d-none', !showControls);
        thumbStripEl.classList.toggle('d-none', !showControls);

        images.forEach(function (url, idx) {
            // Indicator button
            const ind = document.createElement('button');
            ind.type = 'button';
            ind.setAttribute('data-bs-target', '#destPreviewCarousel');
            ind.setAttribute('data-bs-slide-to', String(idx));
            ind.setAttribute('aria-label', 'Slide ' + (idx + 1));
            if (idx === 0) {
                ind.className = 'active';
                ind.setAttribute('aria-current', 'true');
            }
            indicatorsEl.appendChild(ind);

            // Carousel Slide
            const item = document.createElement('div');
            item.className = 'carousel-item' + (idx === 0 ? ' active' : '');
            const img = document.createElement('img');
            img.src = url;
            img.alt = name + ' - Foto ' + (idx + 1);
            img.className = 'd-block w-100';
            img.style.height = '420px';
            img.style.objectFit = 'contain';
            item.appendChild(img);
            innerEl.appendChild(item);

            // Thumbnail strip item
            const thumbBtn = document.createElement('button');
            thumbBtn.type = 'button';
            thumbBtn.className = 'dest-modal-thumb' + (idx === 0 ? ' active' : '');
            thumbBtn.onclick = function () {
                if (destModalCarouselInstance) {
                    destModalCarouselInstance.to(idx);
                }
            };
            const thumbImg = document.createElement('img');
            thumbImg.src = url;
            thumbImg.alt = 'Thumb ' + (idx + 1);
            thumbBtn.appendChild(thumbImg);
            thumbStripEl.appendChild(thumbBtn);
        });

        destModalCarouselInstance = new bootstrap.Carousel(carouselEl, { interval: false, ride: false });

        carouselEl.addEventListener('slid.bs.carousel', function (event) {
            const activeIdx = event.to;
            counterEl.textContent = (activeIdx + 1) + ' / ' + images.length + ' Foto';
            thumbStripEl.querySelectorAll('.dest-modal-thumb').forEach(function (btn, i) {
                btn.classList.toggle('active', i === activeIdx);
            });
        });
    } else {
        carouselEl.classList.add('d-none');
        thumbStripEl.classList.add('d-none');
        counterEl.classList.add('d-none');
        emptyEl.classList.remove('d-none');
    }

    const modal = new bootstrap.Modal(document.getElementById('destImagePreviewModal'));
    modal.show();
}
</script>
@endpush
