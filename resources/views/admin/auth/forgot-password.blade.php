<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lupa Password — TripMate Admin Portal</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Manrope:wght@600;700;800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet">
    @vite(['resources/css/admin.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#EFF4FC] text-text-primary flex flex-col justify-between antialiased">
    <main class="flex-1 w-full max-w-5xl mx-auto px-5 sm:px-8 py-10 flex items-center justify-center">
        <div class="w-full grid grid-cols-1 lg:grid-cols-2 items-center gap-12 lg:gap-16">
            <section class="flex flex-col items-center lg:items-start text-center lg:text-left">
                <a href="{{ route('admin.portal') }}" class="inline-flex items-center gap-3 mb-6">
                    <div class="w-14 h-14 rounded-2xl bg-primary text-white flex items-center justify-center shadow-md shadow-primary/20">
                        <span class="material-symbols-outlined text-[30px]">directions_car</span>
                    </div>
                    <div class="text-left">
                        <div class="font-headline font-extrabold text-2xl tracking-tight text-text-primary leading-none">TripMate</div>
                        <div class="text-xs font-semibold text-primary tracking-wide mt-1">ADMIN PORTAL</div>
                    </div>
                </a>
                <h1 class="font-headline font-bold text-3xl sm:text-4xl text-text-primary tracking-tight mb-3">
                    Admin Portal
                </h1>
                <p class="text-[15px] text-text-secondary max-w-md">
                    Kelola operasional rental kendaraan dalam satu sistem yang aman dan terverifikasi.
                </p>
            </section>

            <section class="w-full flex justify-center lg:justify-end">
                <div class="w-full max-w-md bg-white border border-card-border rounded-2xl p-7 sm:p-9 shadow-[0_8px_30px_rgba(23,25,28,0.06)]">
                    <div class="mb-6">
                        <h2 class="font-headline font-bold text-2xl text-text-primary">Lupa Password</h2>
                        <p class="text-sm text-text-secondary mt-1">
                            Masukkan email administrator atau staff Anda untuk menerima tautan reset password.
                        </p>
                    </div>

                    @if(session('status'))
                        <div class="mb-5 p-3.5 rounded-lg bg-primary-subtle border border-[#BFE3D5] text-primary-dark text-xs font-medium flex items-start gap-2">
                            <span class="material-symbols-outlined text-[18px] shrink-0">check_circle</span>
                            <span>{{ session('status') }}</span>
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="mb-5 p-3.5 rounded-lg bg-danger-bg border border-[#FECACA] text-[#991B1B] text-xs font-medium">
                            {{ $errors->first() }}
                        </div>
                    @endif

                    <form action="{{ route('admin.password.email') }}" method="POST" class="space-y-5">
                        @csrf
                        <div>
                            <label for="email" class="tm-label">Email</label>
                            <input id="email" name="email" type="email" value="{{ old('email') }}" required
                                   placeholder="admin@tripmate.id" class="tm-input h-11">
                        </div>

                        <button type="submit" class="tm-btn-primary w-full h-11 text-sm">
                            Kirim Link Reset Password
                        </button>
                    </form>

                    <div class="mt-6 pt-5 border-t border-card-border text-center">
                        <a href="{{ route('admin.login') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-primary hover:underline">
                            <span class="material-symbols-outlined text-[16px]">arrow_back</span>
                            Kembali ke Halaman Masuk Admin
                        </a>
                    </div>
                </div>
            </section>
        </div>
    </main>

    <footer class="py-5 text-center text-xs text-text-secondary">
        TripMate Admin Management System
    </footer>
</body>
</html>
