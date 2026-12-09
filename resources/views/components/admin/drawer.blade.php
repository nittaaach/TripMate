@props([
    'id',
    'title' => 'Detail',
    'subtitle' => null,
    'width' => 'max-w-xl',
])

<div id="{{ $id }}" class="fixed inset-0 z-50 hidden" aria-hidden="true" data-tm-drawer>
    <div class="fixed inset-0 tm-drawer-backdrop transition-opacity" onclick="TripMateAdmin.closeDrawer('{{ $id }}')"></div>
    <div class="fixed inset-y-0 right-0 flex max-w-full pl-10">
        <div class="w-screen {{ $width }} bg-white shadow-2xl border-l border-card-border flex flex-col h-full">
            <div class="px-6 py-5 border-b border-card-border flex items-start justify-between gap-4 shrink-0">
                <div class="min-w-0">
                    <h3 class="font-headline font-bold text-lg text-text-primary leading-tight" data-drawer-title>{{ $title }}</h3>
                    @if($subtitle)
                        <p class="text-xs text-text-secondary mt-1" data-drawer-subtitle>{{ $subtitle }}</p>
                    @endif
                </div>
                <button type="button" onclick="TripMateAdmin.closeDrawer('{{ $id }}')"
                    class="w-8 h-8 rounded-lg border border-card-border text-text-secondary hover:text-text-primary hover:bg-app-bg flex items-center justify-center transition-colors shrink-0">
                    <span class="material-symbols-outlined text-[18px]">close</span>
                </button>
            </div>
            <div class="flex-1 overflow-y-auto p-6">
                {{ $slot }}
            </div>
            @isset($footer)
                <div class="px-6 py-4 border-t border-card-border bg-[#FAFBFD] flex items-center justify-end gap-3 shrink-0">
                    {{ $footer }}
                </div>
            @endisset
        </div>
    </div>
</div>
