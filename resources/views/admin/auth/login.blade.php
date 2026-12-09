<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk ke Admin — TripMate Admin Portal</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Manrope:wght@600;700;800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet">
    @vite(['resources/css/admin.css', 'resources/js/app.js'])
    <style>
        .automotive-grid-bg {
            background-image:
                linear-gradient(to right, rgba(24, 122, 91, 0.05) 1px, transparent 1px),
                linear-gradient(to bottom, rgba(24, 122, 91, 0.05) 1px, transparent 1px);
            background-size: 44px 44px;
        }
    </style>
</head>
<body class="min-h-screen bg-[#EFF4FC] text-text-primary flex flex-col justify-between antialiased relative">
    <div aria-hidden="true" class="fixed inset-0 automotive-grid-bg pointer-events-none"></div>

    <main class="relative z-10 flex-1 w-full max-w-6xl mx-auto px-5 sm:px-8 py-10 flex items-center justify-center">
        <div class="w-full grid grid-cols-1 lg:grid-cols-12 items-center gap-10 lg:gap-16">
            <!-- Left Brand Section -->
            <section class="lg:col-span-6 flex flex-col items-center lg:items-start text-center lg:text-left">
                <a href="{{ route('admin.portal') }}" class="inline-flex items-center gap-3 mb-7 group">
                    <div class="w-14 h-14 rounded-2xl bg-primary text-white flex items-center justify-center shadow-md shadow-primary/20">
                        <span class="material-symbols-outlined text-[30px]">directions_car</span>
                    </div>
                    <div class="text-left">
                        <div class="font-headline font-extrabold text-2xl tracking-tight text-text-primary leading-none">TripMate</div>
                        <div class="text-xs font-semibold text-primary tracking-wide mt-1">AUTOMOTIVE OPS CONSOLE</div>
                    </div>
                </a>

                <h1 class="font-headline font-bold text-3xl sm:text-4xl text-text-primary tracking-tight mb-3">
                    Admin Portal
                </h1>
                <p class="text-[15px] text-text-secondary max-w-md leading-relaxed mb-8">
                    Kelola operasional rental kendaraan, verifikasi dokumen, pembayaran, inspeksi armada, hingga settlement dalam satu sistem terpadu.
                </p>

                <div class="hidden lg:grid grid-cols-2 gap-3 w-full max-w-md">
                    <div class="bg-white/80 backdrop-blur border border-card-border rounded-xl p-3.5 flex items-center gap-3">
                        <div class="w-9 h-9 rounded-lg bg-primary-subtle text-primary flex items-center justify-center shrink-0">
                            <span class="material-symbols-outlined text-[18px]">shield_person</span>
                        </div>
                        <div class="text-left">
                            <div class="text-xs font-bold text-text-primary">Akses Terkontrol</div>
                            <div class="text-[11px] text-text-secondary">RBAC Admin &amp; Staff</div>
                        </div>
                    </div>
                    <div class="bg-white/80 backdrop-blur border border-card-border rounded-xl p-3.5 flex items-center gap-3">
                        <div class="w-9 h-9 rounded-lg bg-primary-subtle text-primary flex items-center justify-center shrink-0">
                            <span class="material-symbols-outlined text-[18px]">monitoring</span>
                        </div>
                        <div class="text-left">
                            <div class="text-xs font-bold text-text-primary">Real-Time Ops</div>
                            <div class="text-[11px] text-text-secondary">Armada &amp; Transaksi</div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Right Login Card -->
            <section class="lg:col-span-6 flex justify-center lg:justify-end">
                <div class="w-full max-w-md bg-white border border-card-border rounded-2xl p-7 sm:p-9 shadow-[0_8px_30px_rgba(23,25,28,0.06)]">
                    <div class="mb-6">
                        <h2 class="font-headline font-bold text-2xl text-text-primary">Masuk ke Admin</h2>
                        <p class="text-sm text-text-secondary mt-1">Gunakan kredensial Administrator atau Staff operasional.</p>
                    </div>

                    @if(session('status'))
                        <div class="mb-5 p-3.5 rounded-lg bg-primary-subtle border border-[#BFE3D5] text-primary-dark text-xs font-medium flex items-start gap-2">
                            <span class="material-symbols-outlined text-[18px] shrink-0">check_circle</span>
                            <span>{{ session('status') }}</span>
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="mb-5 p-3.5 rounded-lg bg-danger-bg border border-[#FECACA] text-[#991B1B] text-xs font-medium flex items-start gap-2">
                            <span class="material-symbols-outlined text-[18px] shrink-0">error</span>
                            <span>{{ $errors->first() }}</span>
                        </div>
                    @endif

                    <form action="{{ route('admin.login.post') }}" method="POST" class="space-y-4">
                        @csrf
                        <div>
                            <label for="email" class="tm-label">Email Administrator / Staff</label>
                            <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus
                                   placeholder="admin@tripmate.id" class="tm-input h-11">
                        </div>

                        <div>
                            <div class="flex items-center justify-between mb-1.5">
                                <label for="password" class="tm-label mb-0">Password</label>
                                <a href="{{ route('admin.password.request') }}" class="text-xs font-semibold text-primary hover:underline">
                                    Lupa Password?
                                </a>
                            </div>
                            <div class="relative">
                                <input id="password" name="password" type="password" required
                                       placeholder="••••••••" class="tm-input h-11 pr-10">
                                <button type="button" onclick="toggleAdminPass()"
                                        class="absolute inset-y-0 right-0 px-3 text-text-secondary hover:text-text-primary flex items-center">
                                    <span id="pass-eye" class="material-symbols-outlined text-[19px]">visibility</span>
                                </button>
                            </div>
                        </div>

                        <label class="flex items-center gap-2 text-xs text-text-secondary cursor-pointer select-none pt-1">
                            <input type="checkbox" name="remember" value="1" class="rounded border-card-border text-primary focus:ring-primary">
                            <span>Ingat sesi login saya di perangkat ini</span>
                        </label>

                        <button type="submit" class="tm-btn-primary w-full h-11 text-sm mt-2">
                            <span>Masuk</span>
                            <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
                        </button>
                    </form>

                    <div class="mt-6 pt-5 border-t border-card-border text-center">
                        <p class="text-xs text-text-secondary">
                            Akun Staff baru dibuat oleh Administrator melalui menu <span class="font-semibold text-text-primary">Manajemen Staff</span>.
                        </p>
                        <a href="{{ route('home') }}" class="inline-flex items-center gap-1 text-xs font-semibold text-primary hover:underline mt-2.5">
                            <span class="material-symbols-outlined text-[15px]">arrow_back</span>
                            Kembali ke Situs Pelanggan
                        </a>
                    </div>
                </div>
            </section>
        </div>
    </main>

    <footer class="relative z-10 py-5 text-center text-xs text-text-secondary">
        TripMate Executive Mobility &bull; Admin &amp; Staff Portal
    </footer>

    <script>
        function toggleAdminPass() {
            const input = document.getElementById('password');
            const eye = document.getElementById('pass-eye');
            if (input.type === 'password') {
                input.type = 'text';
                eye.textContent = 'visibility_off';
            } else {
                input.type = 'password';
                eye.textContent = 'visibility';
            }
        }
    </script>
</body>
</html>
