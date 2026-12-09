@props([
    'id',
    'title' => 'Konfirmasi Tindakan',
    'width' => 'max-w-lg',
])

<div id="{{ $id }}" class="fixed inset-0 z-50 hidden items-center justify-center p-4" aria-hidden="true" data-tm-modal>
    <div class="fixed inset-0 tm-drawer-backdrop" onclick="TripMateAdmin.closeModal('{{ $id }}')"></div>
    <div class="relative w-full {{ $width }} bg-white rounded-2xl border border-card-border shadow-2xl overflow-hidden z-10 max-h-[90vh] flex flex-col">
        <div class="px-6 py-4 border-b border-card-border flex items-center justify-between gap-3 shrink-0">
            <h3 class="font-headline font-bold text-lg text-text-primary">{{ $title }}</h3>
            <button type="button" onclick="TripMateAdmin.closeModal('{{ $id }}')"
                class="w-8 h-8 rounded-lg border border-card-border text-text-secondary hover:text-text-primary hover:bg-app-bg flex items-center justify-center transition-colors">
                <span class="material-symbols-outlined text-[18px]">close</span>
            </button>
        </div>
        <div class="p-6 overflow-y-auto">
            {{ $slot }}
        </div>
        @isset($footer)
            <div class="px-6 py-4 border-t border-card-border bg-[#FAFBFD] flex items-center justify-end gap-3 shrink-0">
                {{ $footer }}
            </div>
        @endisset
    </div>
</div>
