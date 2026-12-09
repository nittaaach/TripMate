@props([
    'label',
    'value',
    'icon' => 'analytics',
    'iconBg' => 'bg-primary-subtle text-primary',
    'badge' => null,
    'badgeTone' => 'emerald',
    'badgeIcon' => null,
    'subtext' => null,
])

@php
    $toneMap = [
        'emerald' => 'bg-badge-emerald-bg text-badge-emerald-text',
        'green' => 'bg-badge-green-bg text-badge-green-text',
        'amber' => 'bg-badge-amber-bg text-badge-amber-text',
        'blue' => 'bg-badge-blue-bg text-badge-blue-text',
        'red' => 'bg-badge-red-bg text-badge-red-text',
        'gray' => 'bg-badge-gray-bg text-badge-gray-text',
    ];
    $badgeClass = $toneMap[$badgeTone] ?? $toneMap['emerald'];
@endphp

<div {{ $attributes->merge(['class' => 'tm-card tm-card-hover p-4 flex flex-col justify-between gap-3']) }}>
    <div class="flex items-start justify-between gap-3">
        <span class="text-[11px] font-bold uppercase tracking-[0.06em] text-text-secondary leading-snug">{{ $label }}</span>
        <div class="w-10 h-10 rounded-full flex items-center justify-center shrink-0 {{ $iconBg }}">
            <span class="material-symbols-outlined text-[20px]">{{ $icon }}</span>
        </div>
    </div>

    <div>
        <div class="font-headline font-bold text-[26px] leading-tight text-text-primary tracking-tight break-words">
            {{ $value }}
        </div>
        @if($badge)
            <div class="mt-2.5 inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11.5px] font-semibold {{ $badgeClass }}">
                @if($badgeIcon)
                    <span class="material-symbols-outlined text-[14px]">{{ $badgeIcon }}</span>
                @endif
                <span>{{ $badge }}</span>
            </div>
        @elseif($subtext)
            <p class="mt-1.5 text-xs text-text-secondary">{{ $subtext }}</p>
        @endif
    </div>
</div>
