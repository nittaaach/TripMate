<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Portal — TripMate Car Rental Management System</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Manrope:wght@600;700;800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet">
    @vite(['resources/css/admin.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-white text-text-primary antialiased flex flex-col justify-between relative overflow-hidden">
    <!-- Concentric Automotive Precision Rings -->
    <div aria-hidden="true" class="pointer-events-none fixed inset-0 flex items-center justify-center">
        <div class="w-[720px] h-[720px] rounded-full border border-card-border/50"></div>
        <div class="absolute w-[480px] h-[480px] rounded-full border border-card-border/60"></div>
        <div class="absolute w-full h-px bg-card-border/35"></div>
        <div class="absolute h-full w-px bg-card-border/35"></div>
    </div>

    <main class="relative z-10 flex-1 flex flex-col items-center justify-center px-6 py-12 text-center">
        <div class="w-20 h-20 rounded-2xl bg-primary text-white flex items-center justify-center shadow-lg shadow-primary/20 mb-7">
            <span class="material-symbols-outlined text-[42px]">directions_car</span>
        </div>

        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-primary-subtle text-primary text-xs font-bold tracking-wide uppercase mb-4">
            <span class="w-1.5 h-1.5 rounded-full bg-primary"></span>
            TripMate Executive Mobility
        </div>

        <h1 class="font-headline font-bold text-4xl sm:text-5xl text-text-primary tracking-tight mb-3">
            Admin Portal
        </h1>
        <p class="text-base text-text-secondary max-w-md mb-8">
            Sistem Manajemen Rental Kendaraan &amp; Operasional Armada Terpadu.
        </p>

        <div class="flex flex-col sm:flex-row items-center gap-3">
            <a href="{{ route('admin.login') }}" class="tm-btn-primary px-8 py-3 text-sm">
                <span class="material-symbols-outlined text-[18px]">login</span>
                Masuk sebagai Admin / Staff
            </a>
            <a href="{{ route('home') }}" class="tm-btn-secondary px-6 py-3 text-sm">
                <span class="material-symbols-outlined text-[18px]">public</span>
                Ke Situs Pelanggan
            </a>
        </div>
    </main>

    <footer class="relative z-10 py-6 text-center text-xs text-text-secondary">
        TripMate Admin Management System &bull; &copy; {{ date('Y') }}
    </footer>
</body>
</html>
