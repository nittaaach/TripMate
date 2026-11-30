<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun Baru — TripMate</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Manrope:wght@600;700;800&display=swap" rel="stylesheet"/>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" />
    <link href="{{ asset('landing/css/bootstrap.min.css') }}" rel="stylesheet"/>
    <link rel="stylesheet" href="{{ asset('landing/css/style.css') }}"/>
    <style>
        body {
            font-family: var(--font-body);
            background-color: var(--surface);
            color: var(--on-surface);
            min-height: 100vh;
        }
        .auth-split-wrapper {
            min-height: 100vh;
        }
        /* Visual Left Column */
        .auth-visual-pane {
            position: relative;
            background-color: var(--inverse-surface);
            background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuA7_AsaViFqmj7Hg5kanybhsxeDp4NLKpN7Ncp5z-HAt8v_zwV9lhtHrdh7coXio8M9WnEkCD_O5uUoQXFBp9bd5fwqfhW9kpx8v9Z66JX7Wh4ZF6jvjgfX0PhmDHVbmVfs_VpIbNJmqmpKgfl-h2gO3lB02o5uMwNd2OLOS0I8K4dezrYqcE59iQRMvjOqCCx4UCX4eGMquUQkVUbLgEix7rx3DcrQhq5qlvQWVnQ');
            background-size: cover;
            background-position: center;
            color: #fff;
            padding: 3.5rem 3rem;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            overflow: hidden;
        }
        .auth-visual-pane::before {
            content: "";
            position: absolute;
            inset: 0;
            background: linear-gradient(180deg, rgba(22, 28, 34, 0.85) 0%, rgba(22, 28, 34, 0.7) 45%, rgba(22, 28, 34, 0.95) 100%);
            z-index: 1;
        }
        .auth-visual-content {
            position: relative;
            z-index: 2;
        }
        .visual-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 12px;
            border-radius: 9999px;
            background: rgba(255, 255, 255, 0.12);
            backdrop-filter: blur(8px);
            font-size: 12px;
            font-weight: 500;
            color: #fff;
        }
        .trust-grid {
            background: rgba(255, 255, 255, 0.06);
            backdrop-filter: blur(8px);
            border-radius: 12px;
            padding: 1rem;
            border: 1px solid rgba(255, 255, 255, 0.08);
        }
        /* Form Right Column */
        .auth-form-pane {
            background: var(--surface-container-lowest);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 2.5rem 3rem;
        }
        .input-group-stitch {
            position: relative;
            display: flex;
            align-items: center;
        }
        .input-group-stitch .input-icon {
            position: absolute;
            left: 16px;
            color: var(--outline);
            pointer-events: none;
            font-size: 20px;
        }
        .input-group-stitch .form-control {
            height: 48px;
            padding-left: 48px;
            padding-right: 16px;
            border-radius: 8px;
            border: 1px solid var(--outline-variant);
            font-size: 14px;
            color: var(--on-surface);
            background: var(--surface-container-lowest);
            transition: all 0.2s ease;
        }
        .input-group-stitch .form-control:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(0, 96, 69, 0.12);
            background: var(--surface);
        }
        .btn-stitch-primary {
            height: 48px;
            background: var(--primary-container);
            color: var(--on-primary);
            border: none;
            border-radius: 8px;
            font-weight: 600;
            font-size: 15px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: all 0.2s ease;
            width: 100%;
        }
        .btn-stitch-primary:hover {
            background: var(--primary);
            color: var(--on-primary);
            box-shadow: 0 4px 12px rgba(0, 96, 69, 0.2);
        }
        @media (max-width: 991.98px) {
            .auth-visual-pane {
                min-height: 280px;
                padding: 2rem 1.5rem;
            }
            .auth-form-pane {
                padding: 2.5rem 1.5rem;
            }
        }
    </style>
</head>
<body>

<div class="container-fluid p-0">
    <div class="row g-0 auth-split-wrapper">
        <!-- Visual Left Panel (~42% desktop) -->
        <div class="col-lg-5 auth-visual-pane">
            <div class="auth-visual-content">
                <!-- Top Brand Mark -->
                <div class="d-flex align-items-center justify-content-between mb-5">
                    <a href="{{ route('home') }}" class="d-flex align-items-center gap-2 text-decoration-none">
                        <div class="rounded-2 d-flex align-items-center justify-content-center shadow-sm" style="width:40px; height:40px; background:var(--primary-container); color:#fff;">
                            <span class="material-symbols-outlined" style="font-size:22px;">directions_car</span>
                        </div>
                        <div class="d-flex flex-col">
                            <span style="font-family:var(--font-heading); font-size:1.25rem; font-weight:800; color:#fff; letter-spacing:-0.02em; line-height:1;">TRIPMATE</span>
                            <span style="font-size:10px; text-transform:uppercase; letter-spacing:0.12em; color:var(--primary-fixed); font-weight:600; margin-top:2px;">Indonesia</span>
                        </div>
                    </a>
                    <div class="visual-badge">
                        <span class="rounded-circle" style="width:6px; height:6px; background:var(--primary-fixed);"></span>
                        <span>Rental Lepas Kunci</span>
                    </div>
                </div>

                <!-- Headline & Intro -->
                <div class="my-auto py-4">
                    <div class="d-flex align-items-center gap-2 text-uppercase mb-2" style="font-size:12px; font-weight:600; letter-spacing:0.1em; color:var(--primary-fixed);">
                        <span class="material-symbols-outlined" style="font-size:16px;">verified</span>
                        <span>Pendaftaran Cepat &amp; Aman</span>
                    </div>
                    <h1 class="mb-3" style="font-family:var(--font-heading); font-size:clamp(1.75rem, 2.5vw, 2.35rem); font-weight:700; line-height:1.2; color:#fff;">
                        Mulai Liburan &amp; Mobilitas Mandiri Bersama Kami
                    </h1>
                    <p class="text-white-50 mb-4" style="font-size:15px; line-height:1.6; max-width:420px;">
                        Buat akun TripMate sekarang untuk akses reservasi mobil lepas kunci dengan konfirmasi mudah dan armada terawat resmi.
                    </p>

                    <!-- Micro-trust Badges Grid -->
                    <div class="row g-2 trust-grid mb-3">
                        <div class="col-4">
                            <div class="d-flex align-items-center gap-1 mb-1" style="color:var(--primary-fixed); font-size:12px; font-weight:600;">
                                <span class="material-symbols-outlined" style="font-size:16px;">app_registration</span>
                                <span>100% Gratis</span>
                            </div>
                            <div style="font-size:11px; color:#cbd5e1; line-height:1.2;">Tanpa iuran bulanan</div>
                        </div>
                        <div class="col-4">
                            <div class="d-flex align-items-center gap-1 mb-1" style="color:var(--primary-fixed); font-size:12px; font-weight:600;">
                                <span class="material-symbols-outlined" style="font-size:16px;">badge</span>
                                <span>Verifikasi Cepat</span>
                            </div>
                            <div style="font-size:11px; color:#cbd5e1; line-height:1.2;">Cukup KTP &amp; SIM A</div>
                        </div>
                        <div class="col-4">
                            <div class="d-flex align-items-center gap-1 mb-1" style="color:var(--primary-fixed); font-size:12px; font-weight:600;">
                                <span class="material-symbols-outlined" style="font-size:16px;">garage</span>
                                <span>Banyak Pilihan</span>
                            </div>
                            <div style="font-size:11px; color:#cbd5e1; line-height:1.2;">Armada MPV hingga SUV</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Footnote -->
            <div class="auth-visual-content d-flex align-items-center justify-content-between pt-3" style="font-size:11.5px; color:#94a3b8; border-top:1px solid rgba(255,255,255,0.08);">
                <span>&copy; {{ date('Y') }} TripMate Indonesia.</span>
                <span class="d-flex align-items-center gap-1">
                    <span class="rounded-circle" style="width:5px; height:5px; background:var(--primary-fixed);"></span>
                    Depok &bull; Jabodetabek
                </span>
            </div>
        </div>

        <!-- Form Right Panel (~58% desktop) -->
        <div class="col-lg-7 auth-form-pane">
            <!-- Top Action Nav -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <a href="{{ route('home') }}" class="d-lg-none d-flex align-items-center gap-2 text-decoration-none text-dark fw-bold">
                    <span class="material-symbols-outlined" style="color:var(--primary-container);">directions_car</span>
                    <span>TRIPMATE</span>
                </a>
                <div class="ms-auto">
                    <a href="https://wa.me/6281234567890" target="_blank" class="d-inline-flex align-items-center gap-1 text-decoration-none px-3 py-1 rounded-2" style="font-size:13px; font-weight:500; color:var(--secondary); background:var(--surface-container-low);">
                        <span class="material-symbols-outlined" style="font-size:16px;">support_agent</span>
                        <span>Butuh Bantuan?</span>
                    </a>
                </div>
            </div>

            <!-- Center Form Content -->
            <div class="mx-auto w-100" style="max-width:460px;">
                <div class="mb-4">
                    <span class="badge mb-2 px-3 py-1 rounded-pill" style="background:var(--primary-soft); color:var(--primary); font-size:11px; font-weight:600; letter-spacing:0.06em; text-transform:uppercase;">
                        Pendaftaran Baru
                    </span>
                    <h2 class="mb-1" style="font-family:var(--font-heading); font-weight:700; font-size:1.75rem; letter-spacing:-0.02em; color:var(--on-surface);">
                        Buat Akun TripMate
                    </h2>
                    <p class="text-muted" style="font-size:14px;">
                        Lengkapi data diri untuk memesan mobil dan menikmati perjalanan nyaman.
                    </p>
                </div>

                @if($errors->any())
                    <div class="alert alert-danger border-0 rounded-3 p-3 mb-4" style="background:#fef2f2; border-left:4px solid var(--error) !important; color:#991b1b; font-size:13.5px;">
                        <div class="fw-semibold mb-1 d-flex align-items-center gap-1">
                            <span class="material-symbols-outlined" style="font-size:18px;">error</span>
                            <span>Terdapat kendala pendaftaran:</span>
                        </div>
                        <ul class="mb-0 ps-3">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('register.post') }}" method="POST" class="d-flex flex-column gap-3">
                    @csrf
                    <!-- Nama Lengkap -->
                    <div>
                        <label class="form-label mb-1.5 fw-semibold" for="name" style="font-size:13px; color:var(--on-surface);">Nama Lengkap (Sesuai KTP)</label>
                        <div class="input-group-stitch">
                            <span class="material-symbols-outlined input-icon">person</span>
                            <input type="text" id="name" name="name" class="form-control"
                                   value="{{ old('name') }}" required autofocus
                                   placeholder="Contoh: Budi Santoso">
                        </div>
                    </div>

                    <!-- Email Field -->
                    <div>
                        <label class="form-label mb-1.5 fw-semibold" for="email" style="font-size:13px; color:var(--on-surface);">Alamat Email</label>
                        <div class="input-group-stitch">
                            <span class="material-symbols-outlined input-icon">mail</span>
                            <input type="email" id="email" name="email" class="form-control"
                                   value="{{ old('email') }}" required
                                   placeholder="nama@email.com" autocomplete="email">
                        </div>
                    </div>

                    <!-- Nomor Telepon / WA -->
                    <div>
                        <label class="form-label mb-1.5 fw-semibold" for="phone" style="font-size:13px; color:var(--on-surface);">Nomor WhatsApp / HP</label>
                        <div class="input-group-stitch">
                            <span class="material-symbols-outlined input-icon">call</span>
                            <input type="text" id="phone" name="phone" class="form-control"
                                   value="{{ old('phone') }}"
                                   placeholder="Contoh: 08123456789">
                        </div>
                    </div>

                    <!-- Password & Konfirmasi -->
                    <div class="row g-2">
                        <div class="col-sm-6">
                            <label class="form-label mb-1.5 fw-semibold" for="password" style="font-size:13px; color:var(--on-surface);">Kata Sandi</label>
                            <div class="input-group-stitch">
                                <span class="material-symbols-outlined input-icon">lock</span>
                                <input type="password" id="password" name="password" class="form-control"
                                       required placeholder="Min. 8 karakter">
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <label class="form-label mb-1.5 fw-semibold" for="password_confirmation" style="font-size:13px; color:var(--on-surface);">Konfirmasi Sandi</label>
                            <div class="input-group-stitch">
                                <span class="material-symbols-outlined input-icon">lock_reset</span>
                                <input type="password" id="password_confirmation" name="password_confirmation"
                                       class="form-control" required placeholder="Ulangi sandi">
                            </div>
                        </div>
                    </div>

                    <!-- Persetujuan Syarat -->
                    <div class="pt-1">
                        <label class="d-flex align-items-start gap-2 cursor-pointer" style="font-size:12.5px; color:var(--text-muted);">
                            <input type="checkbox" name="agree_terms" required class="form-check-input mt-1" style="accent-color:var(--primary-container); flex-shrink:0;">
                            <span>Saya menyetujui <a href="{{ url('/#about') }}" class="fw-semibold text-decoration-none" style="color:var(--primary-container);">Syarat &amp; Ketentuan</a> serta <a href="{{ url('/#about') }}" class="fw-semibold text-decoration-none" style="color:var(--primary-container);">Kebijakan Privasi</a> TripMate.</span>
                        </label>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" class="btn-stitch-primary mt-2">
                        <span>Daftar Akun Sekarang</span>
                        <span class="material-symbols-outlined" style="font-size:18px;">arrow_forward</span>
                    </button>
                </form>

                <!-- Login Prompt Box -->
                <div class="mt-4 p-3 rounded-3 text-center d-flex align-items-center justify-content-center gap-2 flex-wrap" style="background:var(--surface-container-low); font-size:14px;">
                    <span class="text-muted">Sudah memiliki akun?</span>
                    <a href="{{ route('login') }}" class="text-decoration-none fw-bold d-inline-flex align-items-center gap-0.5" style="color:var(--primary-container);">
                        <span>Masuk di sini</span>
                        <span class="material-symbols-outlined" style="font-size:16px;">chevron_right</span>
                    </a>
                </div>

                <!-- Security Guarantee -->
                <div class="mt-4 d-flex align-items-start gap-2.5 text-muted px-1" style="font-size:12px; line-height:1.5;">
                    <span class="material-symbols-outlined shrink-0" style="font-size:18px; color:var(--primary-container);">shield</span>
                    <span>Data identitas Anda disimpan aman dengan enkripsi ketat untuk keperluan verifikasi sewa lepas kunci.</span>
                </div>
            </div>

            <!-- Bottom Legal Links -->
            <div class="mx-auto w-100 pt-4 d-flex align-items-center justify-content-between text-muted" style="max-width:460px; font-size:12px;">
                <a href="{{ url('/#about') }}" class="text-muted text-decoration-none">Tentang Kami</a>
                <span>&bull;</span>
                <a href="{{ route('customer.vehicles.index') }}" class="text-muted text-decoration-none">Katalog Armada</a>
                <span>&bull;</span>
                <a href="{{ route('home') }}" class="text-muted text-decoration-none">Beranda Utama</a>
            </div>
        </div>
    </div>
</div>

<script src="{{ asset('landing/js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>
