@extends('layouts.landing')

@section('title', 'TripMate — Rental Mobil Berbasis Preferensi Liburan')

@section('content')
    <!-- HERO -->
    <section id="hero">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-6">
                    @auth
                        <div class="p-3 mb-4 rounded-3 text-white d-flex align-items-center justify-content-between gap-3 flex-wrap shadow-none border"
                             style="background:#181212;border-color:#261E1E!important;">
                            <div>
                                <small class="text-white-50 d-block" style="font-size:11px;letter-spacing:0.06em;text-transform:uppercase;">SELAMAT DATANG KEMBALI</small>
                                <strong style="font-size:14px;"><i class="fas fa-user-circle me-1" style="color:#DC2626;"></i>{{ auth()->user()->name }}</strong>
                            </div>
                            <div class="d-flex gap-2">
                                <a href="{{ route('customer.dashboard') }}" class="btn btn-sm text-white fw-semibold px-3 py-1 rounded-2" style="background:#DC2626;font-size:13px;">
                                    <i class="fas fa-th-large me-1"></i>Dashboard Saya
                                </a>
                                <a href="{{ route('customer.bookings.index') }}" class="btn btn-sm btn-outline-light px-3 py-1 rounded-2" style="font-size:13px;">
                                    Pesanan Saya
                                </a>
                            </div>
                        </div>
                    @else
                        <div class="hbadge">
                            <div class="hbi"><i class="fas fa-star"></i></div>
                            <span>Platform Rental Mobil Cerdas di Indonesia</span>
                        </div>
                    @endauth
                    <h1 class="htitle">Temukan <span class="hl">Mobil Ideal</span><br/>untuk Setiap Perjalanan</h1>
                    <p class="hdesc">Bingung memilih mobil yang pas untuk medan pegunungan, pantai, atau perjalanan keluarga? Sistem rekomendasi TripMate menyaring armada terbaik sesuai rute, kapasitas, dan anggaranmu.</p>
                    <div class="d-flex flex-wrap gap-3 mb-2">
                        <a href="{{ route('customer.vacation-plans.create') }}" class="btn-red rounded-2"><i class="fas fa-magic"></i>Bantu Pilihkan Mobil</a>
                        <a href="{{ route('customer.vehicles.index') }}" class="btn-play rounded-2 text-decoration-none">
                            <div class="pico"><i class="fas fa-car"></i></div>
                            <span>Lihat Semua Armada</span>
                        </a>
                    </div>
                    <div class="hstats d-flex flex-wrap mt-4 pt-3 border-top" style="border-color:var(--border-subtle)!important;">
                        <div class="hstat pe-4 border-end" style="border-color:var(--border-subtle)!important;">
                            <span class="snum">850<em>+</em></span>
                            <small>Pelanggan Puas</small>
                        </div>
                        <div class="hstat px-4 border-end" style="border-color:var(--border-subtle)!important;">
                            <span class="snum">{{ $featuredVehicles->count() }}<em>+</em></span>
                            <small>Armada Pilihan</small>
                        </div>
                        <div class="hstat px-4 border-end" style="border-color:var(--border-subtle)!important;">
                            <span class="snum">{{ $destinations->count() }}<em>+</em></span>
                            <small>Destinasi Wisata</small>
                        </div>
                        <div class="hstat ps-4">
                            <span class="snum">24<em>/7</em></span>
                            <small>Dukungan Jalan</small>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6" data-aos="fade-left">
                    <div class="hero-showcase">
                        <img src="{{ asset('landing/img/hero-car.jpg') }}" class="rounded-4 w-100 shadow-none border" style="height:390px;object-fit:cover;border-color:var(--border-subtle)!important;" alt="Armada TripMate"/>
                    </div>
                </div>
            </div>

            <!-- QUICK SEARCH / FILTER BAR BRIDGING HERO & CATEGORY -->
            <div class="row mt-4 pt-2">
                <div class="col-12" data-aos="fade-up">
                    <div class="card border rounded-3 p-3 shadow-none bg-white" style="border-color:var(--border-subtle)!important;box-shadow:0 10px 30px rgba(0,0,0,0.04)!important;">
                        <form action="{{ route('customer.vehicles.index') }}" method="GET" class="row g-3 align-items-center">
                            <div class="col-12 col-md-4">
                                <label class="form-label text-muted small fw-semibold mb-1" style="font-size:12px;letter-spacing:0.04em;">CARI ARMADA / MODEL</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-white border-end-0" style="border-color:var(--border-subtle);"><i class="fas fa-search text-muted" style="font-size:13px;"></i></span>
                                    <input type="text" name="search" class="form-control border-start-0" style="border-color:var(--border-subtle);font-size:14px;" placeholder="Contoh: Avanza, Innova, SUV..."/>
                                </div>
                            </div>
                            <div class="col-12 col-md-3">
                                <label class="form-label text-muted small fw-semibold mb-1" style="font-size:12px;letter-spacing:0.04em;">TIPE KENDARAAN</label>
                                <select name="category" class="form-select" style="border-color:var(--border-subtle);font-size:14px;">
                                    <option value="">Semua Kategori</option>
                                    <option value="mpv">MPV Keluarga</option>
                                    <option value="suv">SUV Tangguh</option>
                                    <option value="city_car">City Car</option>
                                    <option value="sedan">Sedan</option>
                                </select>
                            </div>
                            <div class="col-12 col-md-3">
                                <label class="form-label text-muted small fw-semibold mb-1" style="font-size:12px;letter-spacing:0.04em;">TRANSMISI</label>
                                <select name="transmission" class="form-select" style="border-color:var(--border-subtle);font-size:14px;">
                                    <option value="">Semua Transmisi</option>
                                    <option value="automatic">Automatic</option>
                                    <option value="manual">Manual</option>
                                </select>
                            </div>
                            <div class="col-12 col-md-2 d-flex align-items-end">
                                <button type="submit" class="btn btn-red rounded-2 w-100 justify-content-center" style="height:38px;margin-top:23px;">
                                    <i class="fas fa-search me-1"></i> Cari
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- MARQUEE -->
    <div class="mqsec" style="background:#DC2626;">
        <div class="mqtrack">
            <div class="mqitem"><i class="fas fa-circle"></i>SUV Tangguh Pegunungan</div>
            <div class="mqitem"><i class="fas fa-circle"></i>MPV Nyaman Keluarga</div>
            <div class="mqitem"><i class="fas fa-circle"></i>City Car Hemat BBM</div>
            <div class="mqitem"><i class="fas fa-circle"></i>Rekomendasi Rute Otomatis</div>
            <div class="mqitem"><i class="fas fa-circle"></i>Lepas Kunci &amp; Driver</div>
            <div class="mqitem"><i class="fas fa-circle"></i>Tarif Transparan Tanpa Biaya Tersembunyi</div>
            <div class="mqitem"><i class="fas fa-circle"></i>SUV Tangguh Pegunungan</div>
            <div class="mqitem"><i class="fas fa-circle"></i>MPV Nyaman Keluarga</div>
            <div class="mqitem"><i class="fas fa-circle"></i>City Car Hemat BBM</div>
            <div class="mqitem"><i class="fas fa-circle"></i>Rekomendasi Rute Otomatis</div>
        </div>
    </div>

    <!-- CATEGORY -->
    <section id="category">
        <div class="container">
            <div class="text-center mb-5" data-aos="fade-up">
                <span class="slbl">Pilihan Tipe Kendaraan</span>
                <h2 class="stitle">Jelajahi Berdasarkan <span>Kategori</span></h2>
                <p class="sdesc mx-auto" style="max-width:500px;">Dari mobil kota yang irit hingga SUV tangguh untuk jalan menanjak—pilih tipe kendaraan sesuai kebutuhan liburanmu.</p>
            </div>
            <div class="row g-3 justify-content-center">
                @php
                    $cats = [
                        ['slug' => 'all', 'label' => 'Semua Tipe', 'sub' => 'Semua unit', 'icon' => 'fa-th-large'],
                        ['slug' => 'mpv', 'label' => 'MPV Keluarga', 'sub' => '6–7 Kursi', 'icon' => 'fa-shuttle-van'],
                        ['slug' => 'suv', 'label' => 'SUV Tangguh', 'sub' => 'Medan berat', 'icon' => 'fa-truck-pickup'],
                        ['slug' => 'city_car', 'label' => 'City Car', 'sub' => 'Hemat BBM', 'icon' => 'fa-car-side'],
                        ['slug' => 'sedan', 'label' => 'Sedan', 'sub' => 'Nyaman & elegan', 'icon' => 'fa-car'],
                        ['slug' => 'ev', 'label' => 'Listrik / Hybrid', 'sub' => 'Ramah lingkungan', 'icon' => 'fa-charging-station'],
                    ];
                @endphp
                @foreach($cats as $i => $cat)
                    <div class="col-6 col-sm-4 col-md-3 col-lg-2" data-aos="zoom-in" data-aos-delay="{{ $i * 50 }}">
                        <div class="catcard rounded-3 p-3 text-center {{ $i === 0 ? 'active' : '' }}" data-filter="{{ $cat['slug'] }}">
                            <div class="caticon rounded-2">
                                <i class="fas {{ $cat['icon'] }}"></i>
                            </div>
                            <div class="catnm">{{ $cat['label'] }}</div>
                            <div class="catct">{{ $cat['sub'] }}</div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- ABOUT -->
    <section id="about">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-5" data-aos="fade-right">
                    <div class="astack">
                        <div class="aexp"><span class="anum">100%</span><small>Armada<br/>Terawat</small></div>
                        <div class="amain"><img src="{{ asset('landing/img/about-car.jpg') }}" alt="Perjalanan Bersama TripMate"/></div>
                        <div class="asm"><img src="{{ asset('landing/img/hero-car.jpg') }}" alt="SUV TripMate"/></div>
                    </div>
                </div>
                <div class="col-lg-7" data-aos="fade-left">
                    <span class="slbl">Kenapa TripMate</span>
                    <h2 class="stitle text-start">Sewa Mobil Lebih Tepat<br/>dengan <span>Rekomendasi Cerdas</span></h2>
                    <p class="sdesc mb-4">TripMate tidak sekadar menyewakan kendaraan. Kami mencocokkan kondisi jalan destinasi, jarak tempuh, jumlah penumpang, hingga anggaran harianmu dengan armada terbaik yang tersedia.</p>
                    <div class="mb-4">
                        <div class="fti">
                            <div class="ftico r"><i class="fas fa-sliders-h"></i></div>
                            <div>
                                <h6>Skor Kecocokan Otomatis</h6>
                                <p>Sistem menghitung kecocokan jarak, kapasitas bagasi, ground clearance, dan bujet per hari.</p>
                            </div>
                        </div>
                        <div class="fti">
                            <div class="ftico y"><i class="fas fa-tools"></i></div>
                            <div>
                                <h6>Unit Selalu Servis Berkala</h6>
                                <p>Setiap kendaraan memiliki jadwal perawatan rutin untuk menjamin keamanan di perjalanan.</p>
                            </div>
                        </div>
                        <div class="fti">
                            <div class="ftico g"><i class="fas fa-bolt"></i></div>
                            <div>
                                <h6>Pemesanan Cepat &amp; Transparan</h6>
                                <p>Tarif harian, deposit, serta opsi dengan atau tanpa pengemudi langsung terlihat jelas sebelum bayar.</p>
                            </div>
                        </div>
                    </div>
                    <a href="{{ route('customer.vacation-plans.create') }}" class="btn-red rounded-2"><i class="fas fa-magic"></i>Coba Rekomendasi Sekarang</a>
                </div>
            </div>
        </div>
    </section>

    <!-- ARMADA PILIHAN (MENU) -->
    <section id="menu">
        <div class="container">
            <div class="text-center mb-5" data-aos="fade-up">
                <span class="slbl">Armada Tersedia</span>
                <h2 class="stitle">Armada Pilihan <span>TripMate</span></h2>
            </div>

            <div class="text-center mb-4" data-aos="fade-up">
                <button class="filtbtn active rounded-2" data-f="all">Semua</button>
                @foreach($featuredVehicles->pluck('category')->unique() as $catEnum)
                    <button class="filtbtn rounded-2" data-f="{{ strtolower($catEnum->value) }}">{{ $catEnum->label() }}</button>
                @endforeach
            </div>

            <div class="row g-4" id="mgrid">
                @forelse($featuredVehicles as $vehicle)
                    <div class="col-12 col-md-6 col-lg-4 mwrap" data-c="{{ strtolower($vehicle->category->value) }}" data-aos="fade-up">
                        <div class="mcard bg-white rounded-3 p-3 border shadow-none" style="border-color:var(--border-subtle)!important;">
                            <div class="mimg rounded-2 mb-3 position-relative overflow-hidden" style="height:190px;">
                                @if($vehicle->primaryImage)
                                    <img src="{{ asset('storage/' . $vehicle->primaryImage->image_path) }}" class="w-100 h-100" style="object-fit:cover;" alt="{{ $vehicle->brand }} {{ $vehicle->model }}"/>
                                @else
                                    <img src="{{ asset('landing/img/hero-car.jpg') }}" class="w-100 h-100" style="object-fit:cover;" alt="{{ $vehicle->brand }} {{ $vehicle->model }}"/>
                                @endif
                                <div class="mbdg" style="position:absolute;bottom:10px;left:10px;background:#F59E0B;color:#181212;border-radius:6px;padding:4px 10px;font-size:12px;font-weight:600;">
                                    <i class="bi bi-tag-fill me-1"></i>{{ $vehicle->category->label() }}
                                </div>
                            </div>
                            <div class="mbody d-flex flex-column flex-grow-1">
                                <div class="mcat text-muted mb-1" style="font-size:12px;font-weight:600;letter-spacing:0.04em;">{{ $vehicle->brand }} • {{ $vehicle->year ?? 'Terbaru' }}</div>
                                <h3 class="mtit fw-semibold mb-2" style="font-size:18px;line-height:1.4;color:#18181B;">{{ $vehicle->brand }} {{ $vehicle->model }}</h3>
                                <div class="mdesc text-muted mb-3 d-flex align-items-center flex-wrap gap-2" style="font-size:14px;">
                                    <span><i class="bi bi-people me-1" style="font-size:14px;"></i>{{ $vehicle->seats }} Kursi</span>
                                    <span>•</span>
                                    <span><i class="bi bi-gear me-1" style="font-size:14px;"></i>{{ $vehicle->transmission->label() }}</span>
                                    <span>•</span>
                                    <span><i class="bi bi-fuel-pump me-1" style="font-size:14px;"></i>{{ $vehicle->fuel_type->label() }}</span>
                                    @if($vehicle->has_ac)
                                        <span>•</span>
                                        <span><i class="bi bi-snow me-1" style="font-size:14px;"></i>AC</span>
                                    @endif
                                </div>
                                <div class="mfoot d-flex align-items-center justify-content-between pt-3 border-top mt-auto" style="border-color:var(--border-subtle)!important;">
                                    <div>
                                        <div class="mprice fw-bold" style="font-size:18px;color:#DC2626;">
                                            Rp {{ number_format((float) $vehicle->daily_rate, 0, ',', '.') }}
                                            <span class="text-muted fw-normal" style="font-size:12px;">/hari</span>
                                        </div>
                                    </div>
                                    <a href="{{ route('customer.vehicles.show', $vehicle) }}" class="madd rounded-2 text-decoration-none" title="Detail & Sewa">
                                        <i class="bi bi-arrow-right" style="font-size:15px;"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center py-5">
                        <p class="text-muted">Belum ada armada aktif yang tersedia saat ini.</p>
                    </div>
                @endforelse
            </div>

            <div class="text-center mt-5">
                <a href="{{ route('customer.vehicles.index') }}" class="btn-red rounded-2"><i class="fas fa-car-side"></i>Lihat Katalog Lengkap</a>
            </div>
        </div>
    </section>

    <!-- SPECIAL CTA: REKOMENDASI PERJALANAN (DARK PROMO) -->
    <section id="special" style="background:#181212;">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-6" data-aos="fade-right">
                    <div class="sptag"><i class="fas fa-magic me-1"></i>Fitur Unggulan TripMate</div>
                    <h2 class="sptitle" style="font-size: clamp(2rem, 3.8vw, 2.5rem); font-weight: 700; color: #fff; line-height: 1.25; margin-bottom: 16px;">
                        Bingung Pilih Mobil untuk Rencana <span style="color:#F59E0B;">Liburan</span> Kamu?
                    </h2>
                    <p class="spdesc" style="color:#94A3B8; font-size: 15px; line-height: 1.6; margin-bottom: 24px;">
                        Masukkan tujuan wisata, tanggal berangkat, jumlah penumpang, dan anggaran harianmu. Sistem cerdas TripMate akan langsung merekomendasikan armada yang paling pas dengan kondisi jalan.
                    </p>
                    <div class="cdwrap d-flex gap-2 my-4">
                        <div class="cditem"><span class="cdnum" id="cdH">08</span><span class="cdlbl">Jam</span></div>
                        <div class="cditem"><span class="cdnum" id="cdM">45</span><span class="cdlbl">Menit</span></div>
                        <div class="cditem"><span class="cdnum" id="cdS">30</span><span class="cdlbl">Detik</span></div>
                    </div>
                    <a href="{{ route('customer.vacation-plans.create') }}" class="btn-red rounded-2" style="background:#DC2626;border-color:#DC2626;">
                        <i class="fas fa-route"></i>Buat Rencana Liburan
                    </a>
                </div>
                <div class="col-lg-6" data-aos="fade-left">
                    <div class="spimgw">
                        <img src="{{ asset('landing/img/about-car.jpg') }}" class="rounded-3 w-100" style="height:340px;object-fit:cover;border:1px solid #382E2E;" alt="Rekomendasi TripMate"/>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- DESTINASI WISATA PILIHAN -->
    <section id="destinasi" style="padding:76px 0;background:var(--surface-white);">
        <div class="container">
            <div class="text-center mb-5" data-aos="fade-up">
                <span class="slbl">Inspirasi Perjalanan</span>
                <h2 class="stitle">Destinasi Wisata <span>Pilihan</span></h2>
                <p class="sdesc mx-auto" style="max-width:520px;">Pilih destinasi tujuanmu dan lihat rekomendasi armada yang paling aman untuk kondisi jalannya.</p>
            </div>
            <div class="row g-4">
                @forelse($destinations as $dest)
                    <div class="col-12 col-md-6 col-lg-4" data-aos="fade-up">
                        <div class="mcard bg-white rounded-3 p-3 border shadow-none h-100" style="border-color:var(--border-subtle)!important;">
                            <div class="mbody d-flex flex-column justify-content-between h-100">
                                <div>
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <span class="mcat mb-0 text-muted" style="font-size:12px;font-weight:600;"><i class="fas fa-map-marker-alt me-1" style="color:#DC2626;"></i>{{ $dest->city }}, {{ $dest->province }}</span>
                                        <span class="badge rounded-2" style="background:#F59E0B;color:#181212;font-size:11px;font-weight:600;">{{ $dest->terrain_type->label() }}</span>
                                    </div>
                                    <h3 class="mtit fw-semibold mb-2" style="font-size:17px;color:#18181B;">{{ $dest->name }}</h3>
                                    <p class="mdesc text-muted mb-3" style="font-size:13px;line-height:1.6;">{{ \Illuminate\Support\Str::limit($dest->description ?? 'Destinasi wisata menarik siap dieksplorasi bersama TripMate.', 110) }}</p>
                                </div>
                                <div class="mfoot mt-auto pt-3 border-top d-flex align-items-center justify-content-between" style="border-color:var(--border-subtle)!important;">
                                    <small class="text-muted" style="font-size:12px;">Jalan: <strong class="text-dark">{{ $dest->road_condition->label() }}</strong></small>
                                    <a href="{{ route('customer.vacation-plans.create', ['destination_id' => $dest->id]) }}" class="btn btn-sm btn-outline-danger rounded-2 px-3 fw-semibold" style="font-size:12px;">
                                        Rencanakan <i class="fas fa-arrow-right ms-1"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center py-4">
                        <p class="text-muted">Belum ada destinasi aktif.</p>
                    </div>
                @endforelse
            </div>
            <div class="text-center mt-5">
                <a href="{{ route('customer.destinations.index') }}" class="btn-red rounded-2"><i class="fas fa-map-marked-alt"></i>Lihat Semua Destinasi</a>
            </div>
        </div>
    </section>

    <!-- TESTIMONIALS -->
    <section id="testimonials">
        <div class="container">
            <div class="text-center mb-5" data-aos="fade-up">
                <span class="slbl">Kata Mereka</span>
                <h2 class="stitle">Testimoni <span>Pelanggan</span></h2>
            </div>
            <div class="swiper tesSwiper" data-aos="fade-up">
                <div class="swiper-wrapper">
                    <div class="swiper-slide">
                        <div class="tescard rounded-3 p-4">
                            <div class="tess mb-2"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>
                            <p class="testxt">Fitur rekomendasinya membantu banget waktu liburan bersama teman ke Puncak. Langsung dipilihkan SUV yang kuat menanjak dan muat koper banyak.</p>
                            <div class="tesauth">
                                <img src="{{ asset('landing/img/testimonial/5.jpg') }}" class="rounded-2" alt=""/>
                                <div>
                                    <div class="tesnm">Marvie</div>
                                    <div class="tesrl">Pelanggan TripMate</div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="tescard rounded-3 p-4">
                            <div class="tess mb-2"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>
                            <p class="testxt">Unit bersih, AC dingin, dan proses booking sampai upload bukti bayar sangat cepat. Tidak perlu bingung tanya sana-sini.</p>
                            <div class="tesauth">
                                <img src="{{ asset('landing/img/testimonial/2.jpg') }}" class="rounded-2" alt=""/>
                                <div>
                                    <div class="tesnm">Budi Santoso</div>
                                    <div class="tesrl">Traveler</div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="tescard rounded-3 p-4">
                            <div class="tess mb-2"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>
                            <p class="testxt">Transparan dari awal, tarif harian dan deposit jelas. Sangat memudahkan untuk trip bareng teman-teman kampus.</p>
                            <div class="tesauth">
                                <img src="{{ asset('landing/img/testimonial/3.jpg') }}" class="rounded-2" alt=""/>
                                <div>
                                    <div class="tesnm">Nadia Putri</div>
                                    <div class="tesrl">Mahasiswi</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="swiper-pagination mt-4" style="position:static;"></div>
            </div>
        </div>
    </section>
@endsection
