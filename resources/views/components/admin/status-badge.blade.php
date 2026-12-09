@props([
    'tone' => 'gray',
    'dot' => false,
    'icon' => null,
])

@php
    $tones = [
        'emerald' => 'bg-badge-emerald-bg text-badge-emerald-text',
        'green' => 'bg-badge-green-bg text-badge-green-text',
        'amber' => 'bg-badge-amber-bg text-badge-amber-text',
        'blue' => 'bg-badge-blue-bg text-badge-blue-text',
        'red' => 'bg-badge-red-bg text-badge-red-text',
        'gray' => 'bg-badge-gray-bg text-badge-gray-text',
        'primary' => 'bg-primary text-white',
    ];
    $dotTones = [
        'emerald' => 'bg-[#059669]',
        'green' => 'bg-[#16A34A]',
        'amber' => 'bg-[#D97706]',
        'blue' => 'bg-[#0284C7]',
        'red' => 'bg-[#DC2626]',
        'gray' => 'bg-[#6B7280]',
        'primary' => 'bg-white',
    ];
    $cls = $tones[$tone] ?? $tones['gray'];
    $dotCls = $dotTones[$tone] ?? $dotTones['gray'];
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11.5px] font-semibold whitespace-nowrap {$cls}"]) }}>
    @if($dot)
        <span class="w-1.5 h-1.5 rounded-full {{ $dotCls }}"></span>
    @endif
    @if($icon)
        <span class="material-symbols-outlined text-[14px]">{{ $icon }}</span>
    @endif
    {{ $slot }}
</span>
