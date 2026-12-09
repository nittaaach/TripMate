@props([
    'icon' => 'inbox',
    'title' => 'Belum ada data',
    'description' => 'Data yang Anda cari belum tersedia atau tidak cocok dengan filter saat ini.',
])

<div class="py-12 px-6 text-center flex flex-col items-center justify-center">
    <div class="w-14 h-14 rounded-2xl bg-app-bg border border-card-border flex items-center justify-center text-text-secondary mb-3.5">
        <span class="material-symbols-outlined text-[28px]">{{ $icon }}</span>
    </div>
    <h4 class="font-headline font-bold text-base text-text-primary">{{ $title }}</h4>
    <p class="text-sm text-text-secondary mt-1 max-w-md">{{ $description }}</p>
    @if(trim($slot) !== '')
        <div class="mt-4">
            {{ $slot }}
        </div>
    @endif
</div>
