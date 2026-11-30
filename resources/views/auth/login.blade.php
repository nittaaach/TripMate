<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk – TripMate</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Playfair+Display:wght@700;900&display=swap" rel="stylesheet"/>
    <link href="{{ asset('landing/css/bootstrap.min.css') }}" rel="stylesheet"/>
    <link rel="stylesheet" href="{{ asset('landing/css/all.min.css') }}"/>
    <link rel="stylesheet" href="{{ asset('landing/css/style.css') }}"/>
    <style>
        :root { --primary: #E63946; --dark: #0f172a; }
        body { font-family: 'Poppins', sans-serif; background: #f8fafc; min-height: 100vh; }

        .auth-wrapper {
            min-height: 100vh;
            display: flex;
            align-items: stretch;
        }

        /* ── Sisi Kiri: Hero Brand ── */
        .auth-hero {
            background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 60%, #E63946 100%);
            color: #fff;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: flex-start;
            padding: 3rem 3.5rem;
            position: relative;
            overflow: hidden;
        }
        .auth-hero::before {
            content: '';
            position: absolute;
            top: -60px; right: -60px;
            width: 320px; height: 320px;
            border-radius: 50%;
            background: rgba(230,57,70,.18);
        }
        .auth-hero::after {
            content: '';
            position: absolute;
            bottom: -40px; left: -40px;
            width: 200px; height: 200px;
            border-radius: 50%;
            background: rgba(255,255,255,.06);
        }
        .auth-hero .hero-brand {
            font-family: 'Playfair Display', serif;
            font-size: 2.5rem;
            font-weight: 900;
            margin-bottom: .5rem;
            position: relative; z-index: 1;
        }
        .auth-hero .hero-brand span { color: var(--primary); }
        .auth-hero .hero-tagline {
            font-size: 1rem;
            font-weight: 300;
            opacity: .8;
            margin-bottom: 2rem;
            position: relative; z-index: 1;
        }
        .auth-hero .hero-features { list-style: none; padding: 0; margin: 0; position: relative; z-index: 1; }
        .auth-hero .hero-features li {
            display: flex;
            align-items: center;
            gap: .6rem;
            margin-bottom: .9rem;
            font-size: .88rem;
            opacity: .88;
        }
        .auth-hero .hero-features li i { color: var(--primary); font-size: .9rem; }
        .auth-hero .hero-car-icon {
            font-size: 6rem;
            opacity: .08;
            position: absolute;
            bottom: 2rem; right: 2rem;
            z-index: 0;
        }

        /* ── Sisi Kanan: Form ── */
        .auth-form-panel {
            background: #fff;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 2.5rem 3rem;
        }
        .auth-form-panel .form-logo {
            display: flex;
            align-items: center;
            gap: .6rem;
            margin-bottom: 2rem;
            text-decoration: none;
            color: inherit;
        }
        .auth-form-panel .form-logo .logo-icon {
            width: 42px; height: 42px;
            background: var(--primary);
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            color: #fff; font-size: 1.1rem;
        }
        .auth-form-panel .form-logo .logo-text {
            font-weight: 700; font-size: 1.1rem; color: #0f172a;
        }
        .auth-form-panel .form-logo .logo-text span { color: var(--primary); }

        .auth-heading { font-size: 1.5rem; font-weight: 700; color: #0f172a; margin-bottom: .3rem; }
        .auth-sub { font-size: .84rem; color: #64748b; margin-bottom: 1.75rem; }

        .tm-input {
            width: 100%;
            padding: .7rem 1rem;
            border: 1.5px solid #e2e8f0;
            border-radius: 10px;
            font-size: .88rem;
            font-family: inherit;
            transition: border-color .2s, box-shadow .2s;
            outline: none;
        }
        .tm-input:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(230,57,70,.12);
        }
        .tm-label {
            display: block;
            font-size: .8rem;
            font-weight: 600;
            color: #374151;
            margin-bottom: .4rem;
        }
        .tm-btn-primary {
            width: 100%;
            padding: .8rem;
            background: var(--primary);
            color: #fff;
            border: none;
            border-radius: 10px;
            font-size: .95rem;
            font-weight: 600;
            font-family: inherit;
            cursor: pointer;
            transition: background .2s, box-shadow .2s;
        }
        .tm-btn-primary:hover { background: #c92c39; box-shadow: 0 4px 16px rgba(230,57,70,.35); }

        .err-msg {
            background: #fff1f2;
            border-left: 3px solid var(--primary);
            border-radius: 0 8px 8px 0;
            padding: .6rem .9rem;
            font-size: .82rem;
            color: #9f1239;
            margin-bottom: 1rem;
        }

        @media (max-width: 767.98px) {
            .auth-hero { display: none !important; }
            .auth-form-panel { padding: 2rem 1.5rem; }
        }
    </style>
</head>
<body>
<div class="auth-wrapper">
    <div class="row g-0 w-100">
        <!-- Kiri: Hero -->
        <div class="col-lg-5 auth-hero d-none d-lg-flex">
            <div class="hero-brand">Trip<span>Mate</span></div>
            <p class="hero-tagline">Platform Rental Mobil &amp; Rekomendasi Perjalanan Cerdas</p>
            <ul class="hero-features">
                <li><i class="fas fa-check-circle"></i> Rekomendasi mobil berbasis destinasi wisata</li>
                <li><i class="fas fa-check-circle"></i> Booking mudah &amp; transparan</li>
                <li><i class="fas fa-check-circle"></i> Ratusan armada terawat siap pakai</li>
                <li><i class="fas fa-check-circle"></i> Sopir profesional tersedia</li>
                <li><i class="fas fa-check-circle"></i> Deposit aman &amp; dikembalikan penuh</li>
            </ul>
            <i class="fas fa-car-side hero-car-icon"></i>
        </div>

        <!-- Kanan: Form -->
        <div class="col-12 col-lg-7 auth-form-panel">
            <div class="mx-auto w-100" style="max-width: 440px;">
                <a href="{{ route('home') }}" class="form-logo">
                    <div class="logo-icon"><i class="fas fa-car-side"></i></div>
                    <div class="logo-text">Trip<span>Mate</span></div>
                </a>

                <h1 class="auth-heading">Selamat Datang Kembali</h1>
                <p class="auth-sub">Masuk ke akun TripMate Anda untuk melanjutkan</p>

                @if($errors->any())
                    <div class="err-msg">
                        @foreach($errors->all() as $error)
                            <div>{{ $error }}</div>
                        @endforeach
                    </div>
                @endif
                @if(session('error'))
                    <div class="err-msg">{{ session('error') }}</div>
                @endif

                <form action="{{ route('login.post') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="tm-label" for="email">Alamat Email</label>
                        <input type="email" id="email" name="email" class="tm-input"
                               value="{{ old('email') }}" required autofocus
                               placeholder="email@contoh.com">
                    </div>

                    <div class="mb-3">
                        <label class="tm-label" for="password">Password</label>
                        <input type="password" id="password" name="password" class="tm-input"
                               required placeholder="••••••••">
                    </div>

                    <div class="d-flex align-items-center justify-content-between mb-4">
                        <label class="d-flex align-items-center gap-2" style="font-size:.82rem;color:#64748b;cursor:pointer;">
                            <input type="checkbox" name="remember" style="accent-color:var(--primary);">
                            Ingat saya
                        </label>
                    </div>

                    <button type="submit" class="tm-btn-primary">
                        <i class="fas fa-sign-in-alt me-2"></i>Masuk Sekarang
                    </button>
                </form>

                <p class="text-center mt-4" style="font-size:.84rem;color:#64748b;">
                    Belum punya akun?
                    <a href="{{ route('register') }}" style="color:var(--primary);font-weight:600;text-decoration:none;">
                        Daftar di sini
                    </a>
                </p>

                <p class="text-center mt-2" style="font-size:.8rem;color:#94a3b8;">
                    <a href="{{ route('home') }}" style="color:#94a3b8;text-decoration:none;">
                        <i class="fas fa-arrow-left me-1"></i>Kembali ke Beranda
                    </a>
                </p>
            </div>
        </div>
    </div>
</div>

<script src="{{ asset('landing/js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>
