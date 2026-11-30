<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk ke Akun — TripMate</title>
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
            height: 50px;
            padding-left: 48px;
            padding-right: 16px;
            border-radius: 8px;
            border: 1px solid var(--outline-variant);
            font-size: 14.5px;
            color: var(--on-surface);
            background: var(--surface-container-lowest);
            transition: all 0.2s ease;
        }
        .input-group-stitch .form-control:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(0, 96, 69, 0.12);
            background: var(--surface);
        }
        .input-group-stitch .btn-toggle-pwd {
            position: absolute;
            right: 12px;
            background: none;
            border: none;
            color: var(--outline);
            padding: 4px;
            cursor: pointer;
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
                        <span>Mobilitas Modern &amp; Mandiri</span>
                    </div>
                    <h1 class="mb-3" style="font-family:var(--font-heading); font-size:clamp(1.75rem, 2.5vw, 2.35rem); font-weight:700; line-height:1.2; color:#fff;">
                        Perjalanan Lebih Mudah Dimulai dari Sini
                    </h1>
                    <p class="text-white-50 mb-4" style="font-size:15px; line-height:1.6; max-width:420px;">
                        Masuk ke akun TripMate dan kelola pemesanan rental mobilmu dengan lebih praktis, aman, dan tanpa kendala.
                    </p>

                    <!-- Micro-trust Badges Grid -->
                    <div class="row g-2 trust-grid mb-3">
                        <div class="col-4">
                            <div class="d-flex align-items-center gap-1 mb-1" style="color:var(--primary-fixed); font-size:12px; font-weight:600;">
                                <span class="material-symbols-outlined" style="font-size:16px;">key</span>
                                <span>Lepas Kunci</span>
                            </div>
                            <div style="font-size:11px; color:#cbd5e1; line-height:1.2;">Privasi penuh mandiri</div>
                        </div>
                        <div class="col-4">
                            <div class="d-flex align-items-center gap-1 mb-1" style="color:var(--primary-fixed); font-size:12px; font-weight:600;">
                                <span class="material-symbols-outlined" style="font-size:16px;">receipt_long</span>
                                <span>Biaya Transparan</span>
                            </div>
                            <div style="font-size:11px; color:#cbd5e1; line-height:1.2;">Nol biaya tersembunyi</div>
                        </div>
                        <div class="col-4">
                            <div class="d-flex align-items-center gap-1 mb-1" style="color:var(--primary-fixed); font-size:12px; font-weight:600;">
                                <span class="material-symbols-outlined" style="font-size:16px;">car_repair</span>
                                <span>Terverifikasi</span>
                            </div>
                            <div style="font-size:11px; color:#cbd5e1; line-height:1.2;">Servis rutin resmi</div>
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
            <div class="mx-auto w-100" style="max-width:440px;">
                <div class="mb-4">
                    <span class="badge mb-2 px-3 py-1 rounded-pill" style="background:var(--primary-soft); color:var(--primary); font-size:11px; font-weight:600; letter-spacing:0.06em; text-transform:uppercase;">
                        Akses Pelanggan
                    </span>
                    <h2 class="mb-1" style="font-family:var(--font-heading); font-weight:700; font-size:1.75rem; letter-spacing:-0.02em; color:var(--on-surface);">
                        Selamat Datang Kembali
                    </h2>
                    <p class="text-muted" style="font-size:14.5px;">
                        Masuk untuk melanjutkan perjalananmu bersama armada terbaik TripMate.
                    </p>
                </div>

                @if($errors->any())
                    <div class="alert alert-danger border-0 rounded-3 p-3 mb-4" style="background:#fef2f2; border-left:4px solid var(--error) !important; color:#991b1b; font-size:13.5px;">
                        <div class="fw-semibold mb-1 d-flex align-items-center gap-1">
                            <span class="material-symbols-outlined" style="font-size:18px;">error</span>
                            <span>Terjadi kesalahan saat masuk:</span>
                        </div>
                        <ul class="mb-0 ps-3">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger border-0 rounded-3 p-3 mb-4" style="background:#fef2f2; border-left:4px solid var(--error) !important; color:#991b1b; font-size:13.5px;">
                        <div class="d-flex align-items-center gap-1">
                            <span class="material-symbols-outlined" style="font-size:18px;">error</span>
                            <span>{{ session('error') }}</span>
                        </div>
                    </div>
                @endif

                <form action="{{ route('login.post') }}" method="POST" class="d-flex flex-column gap-3">
                    @csrf
                    <!-- Email Field -->
                    <div>
                        <label class="form-label mb-1.5 fw-semibold" for="email" style="font-size:13.5px; color:var(--on-surface);">Alamat Email</label>
                        <div class="input-group-stitch">
                            <span class="material-symbols-outlined input-icon">mail</span>
                            <input type="email" id="email" name="email" class="form-control"
                                   value="{{ old('email') }}" required autofocus
                                   placeholder="nama@email.com" autocomplete="email">
                        </div>
                    </div>

                    <!-- Password Field -->
                    <div>
                        <div class="d-flex align-items-center justify-content-between mb-1.5">
                            <label class="form-label mb-0 fw-semibold" for="password" style="font-size:13.5px; color:var(--on-surface);">Kata Sandi</label>
                        </div>
                        <div class="input-group-stitch">
                            <span class="material-symbols-outlined input-icon">lock</span>
                            <input type="password" id="password" name="password" class="form-control"
                                   required placeholder="Masukkan kata sandi akun Anda" autocomplete="current-password">
                            <button type="button" class="btn-toggle-pwd" id="togglePasswordBtn" aria-label="Lihat kata sandi">
                                <span class="material-symbols-outlined" id="togglePasswordIcon" style="font-size:20px;">visibility</span>
                            </button>
                        </div>
                    </div>

                    <!-- Remember & Forgot Options -->
                    <div class="d-flex align-items-center justify-content-between pt-1">
                        <label class="form-check-label d-flex align-items-center gap-2 cursor-pointer" style="font-size:13.5px; color:var(--text-muted); cursor:pointer;">
                            <input class="form-check-input mt-0" type="checkbox" name="remember" id="remember" style="accent-color:var(--primary-container);">
                            <span>Ingat saya</span>
                        </label>
                        <a href="https://wa.me/6281234567890?text=Halo%20TripMate,%20saya%20butuh%20bantuan%20reset%20kata%20sandi" target="_blank" class="text-decoration-none fw-semibold" style="font-size:13px; color:var(--primary-container);">
                            Lupa kata sandi?
                        </a>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" class="btn-stitch-primary mt-2">
                        <span>Masuk ke Akun</span>
                        <span class="material-symbols-outlined" style="font-size:18px;">arrow_forward</span>
                    </button>
                </form>

                <!-- Register Prompt Box -->
                <div class="mt-4 p-3 rounded-3 text-center d-flex align-items-center justify-content-center gap-2 flex-wrap" style="background:var(--surface-container-low); font-size:14px;">
                    <span class="text-muted">Belum punya akun TripMate?</span>
                    <a href="{{ route('register') }}" class="text-decoration-none fw-bold d-inline-flex align-items-center gap-0.5" style="color:var(--primary-container);">
                        <span>Daftar sekarang</span>
                        <span class="material-symbols-outlined" style="font-size:16px;">chevron_right</span>
                    </a>
                </div>

                <!-- Security Guarantee -->
                <div class="mt-4 d-flex align-items-start gap-2.5 text-muted px-1" style="font-size:12px; line-height:1.5;">
                    <span class="material-symbols-outlined shrink-0" style="font-size:18px; color:var(--primary-container);">shield</span>
                    <span>Dilindungi enkripsi data standar perbankan 256-bit untuk memastikan keamanan penuh seluruh data &amp; riwayat transaksi Anda.</span>
                </div>
            </div>

            <!-- Bottom Legal Links -->
            <div class="mx-auto w-100 pt-4 d-flex align-items-center justify-content-between text-muted" style="max-width:440px; font-size:12px;">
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
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const toggleBtn = document.getElementById('togglePasswordBtn');
        const pwdInput = document.getElementById('password');
        const pwdIcon = document.getElementById('togglePasswordIcon');
        if (toggleBtn && pwdInput && pwdIcon) {
            toggleBtn.addEventListener('click', function () {
                if (pwdInput.type === 'password') {
                    pwdInput.type = 'text';
                    pwdIcon.textContent = 'visibility_off';
                } else {
                    pwdInput.type = 'password';
                    pwdIcon.textContent = 'visibility';
                }
            });
        }
    });
</script>
</body>
</html>
