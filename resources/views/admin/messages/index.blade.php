@extends('layouts.admin')

@section('title', 'Pesan — TripMate Automotive Admin')
@section('page_title', 'Pesan')
@section('page_subtitle', 'Pusat komunikasi operasional dengan pelanggan terkait booking, dokumen, dan rental aktif')

@section('topbar_actions')
    <button type="button" onclick="TripMateAdmin.openModal('newConversationModal')" class="tm-btn-primary text-xs">
        <span class="material-symbols-outlined text-[18px]">edit_square</span>
        Pesan Baru
    </button>
@endsection

@section('content')
<div class="tm-card overflow-hidden grid grid-cols-1 lg:grid-cols-12 min-h-[620px]">
    <!-- Left Thread List (4 cols) -->
    <div class="lg:col-span-4 border-b lg:border-b-0 lg:border-r border-card-border flex flex-col">
        <div class="p-4 border-b border-card-border space-y-3">
            <form method="GET" action="{{ route('admin.messages.index') }}">
                <input type="hidden" name="filter" value="{{ $filter }}">
                <div class="relative">
                    <span class="material-symbols-outlined text-[18px] text-text-secondary absolute left-3 top-1/2 -translate-y-1/2">search</span>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari percakapan, Booking ID..." class="tm-input pl-9 h-9 text-xs">
                </div>
            </form>
            <div class="flex flex-wrap gap-1.5">
                @foreach(['all' => 'Semua', 'unread' => 'Belum Dibaca', 'booking' => 'Booking', 'rental' => 'Rental', 'resolved' => 'Selesai'] as $fk => $fl)
                    <a href="{{ route('admin.messages.index', ['filter' => $fk]) }}"
                       class="px-2.5 py-1 rounded-full text-[11px] font-semibold {{ $filter === $fk ? 'bg-primary text-white' : 'bg-app-bg text-text-secondary hover:text-text-primary' }}">
                        {{ $fl }}
                    </a>
                @endforeach
            </div>
        </div>

        <div class="flex-1 overflow-y-auto divide-y divide-card-border/70">
            @forelse($conversations as $conv)
                @php $isSelected = $activeConversation && $activeConversation->id === $conv->id; @endphp
                <a href="{{ route('admin.messages.index', ['filter' => $filter, 'conversation' => $conv->id]) }}"
                   class="block p-4 transition-colors {{ $isSelected ? 'bg-primary-subtle/50 border-l-4 border-primary' : 'hover:bg-app-bg/60' }}">
                    <div class="flex items-start justify-between gap-2">
                        <div class="flex items-center gap-2.5 min-w-0">
                            <div class="w-9 h-9 rounded-full bg-primary-subtle text-primary font-headline font-bold text-xs flex items-center justify-center shrink-0">
                                {{ $conv->customer?->initials ?? 'CS' }}
                            </div>
                            <div class="min-w-0">
                                <div class="font-semibold text-xs text-text-primary truncate">{{ $conv->customer?->name ?? 'Pelanggan' }}</div>
                                <div class="text-[11px] text-text-secondary truncate">{{ $conv->latestMessage?->body ?? $conv->subject }}</div>
                            </div>
                        </div>
                        <div class="text-right shrink-0">
                            <div class="text-[10px] text-text-secondary">{{ $conv->last_message_at?->format('H:i') }}</div>
                            @if($conv->unread_admin_count > 0)
                                <span class="inline-block mt-1 px-1.5 py-0.5 rounded-full bg-primary text-white text-[10px] font-bold">
                                    {{ $conv->unread_admin_count }}
                                </span>
                            @endif
                        </div>
                    </div>
                    <div class="flex items-center gap-1.5 mt-2">
                        @if($conv->booking)
                            <span class="px-2 py-0.5 rounded bg-white border border-card-border font-mono text-[10px] font-semibold text-primary">
                                {{ $conv->booking->booking_code }}
                            </span>
                        @endif
                        <span class="px-2 py-0.5 rounded bg-app-bg text-[10px] font-semibold text-text-secondary uppercase">{{ $conv->category }}</span>
                        @if($conv->status === 'resolved')
                            <span class="px-2 py-0.5 rounded bg-badge-emerald-bg text-badge-emerald-text text-[10px] font-semibold">Selesai</span>
                        @endif
                    </div>
                </a>
            @empty
                <div class="p-8 text-center text-xs text-text-secondary">
                    Belum ada percakapan masuk. Klik <strong>Pesan Baru</strong> untuk menghubungi pelanggan.
                </div>
            @endforelse
        </div>
    </div>

    <!-- Right Chat Window (8 cols) -->
    <div class="lg:col-span-8 flex flex-col bg-[#FAFBFD]">
        @if($activeConversation)
            <!-- Chat Header -->
            <div class="px-6 py-4 bg-white border-b border-card-border flex flex-wrap items-center justify-between gap-3">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-primary text-white font-headline font-bold text-xs flex items-center justify-center">
                        {{ $activeConversation->customer?->initials ?? 'CS' }}
                    </div>
                    <div>
                        <h3 class="font-headline font-bold text-sm text-text-primary">{{ $activeConversation->customer?->name ?? 'Pelanggan' }}</h3>
                        <div class="text-xs text-text-secondary">
                            {{ $activeConversation->subject }}
                            @if($activeConversation->booking)
                                &bull; <span class="font-mono text-primary font-semibold">{{ $activeConversation->booking->booking_code }}</span>
                            @endif
                        </div>
                    </div>
                </div>
                <div class="flex items-center gap-2">
                    @if($activeConversation->booking)
                        <a href="{{ route('admin.bookings.show', $activeConversation->booking) }}" class="tm-btn-secondary py-1.5 px-3 text-xs">
                            Lihat Detail Booking
                        </a>
                    @endif
                    <form action="{{ route('admin.messages.resolve', $activeConversation) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="tm-btn-secondary py-1.5 px-3 text-xs">
                            {{ $activeConversation->status === 'resolved' ? 'Buka Kembali' : 'Tandai Selesai' }}
                        </button>
                    </form>
                </div>
            </div>

            <!-- Messages Stream -->
            <div class="flex-1 overflow-y-auto p-6 space-y-3.5 max-h-[450px]">
                @foreach($activeConversation->messages as $msg)
                    @php $isStaffMsg = $msg->sender && ($msg->sender->isAdmin() || $msg->sender->isStaff()); @endphp
                    <div class="flex {{ $isStaffMsg ? 'justify-end' : 'justify-start' }}">
                        <div class="max-w-md rounded-2xl px-4 py-3 text-xs leading-relaxed shadow-2xs {{ $isStaffMsg ? 'bg-primary text-white rounded-br-sm' : 'bg-white border border-card-border text-text-primary rounded-bl-sm' }}">
                            <div class="font-semibold text-[10.5px] mb-1 {{ $isStaffMsg ? 'text-white/80' : 'text-text-secondary' }}">
                                {{ $msg->sender?->name ?? 'Pengguna' }} &bull; {{ $msg->created_at?->format('d M, H:i') }}
                            </div>
                            <div class="whitespace-pre-line">{{ $msg->body }}</div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Reply Bar -->
            <form action="{{ route('admin.messages.reply', $activeConversation) }}" method="POST" class="p-4 bg-white border-t border-card-border flex items-center gap-3">
                @csrf
                <input type="text" name="body" required placeholder="Tulis balasan untuk pelanggan..." class="tm-input h-10 flex-1">
                <button type="submit" class="tm-btn-primary h-10 px-5 text-xs shrink-0">
                    <span class="material-symbols-outlined text-[18px]">send</span>
                    Kirim
                </button>
            </form>
        @else
            <div class="flex-1 flex items-center justify-center p-10">
                <x-admin.empty-state icon="chat" title="Pilih atau mulai percakapan" description="Pilih thread di sebelah kiri atau kirim pesan baru ke pelanggan.">
                    <button type="button" onclick="TripMateAdmin.openModal('newConversationModal')" class="tm-btn-primary text-xs">Mulai Percakapan Baru</button>
                </x-admin.empty-state>
            </div>
        @endif
    </div>
</div>

<!-- Modal Percakapan Baru -->
<x-admin.modal id="newConversationModal" title="Kirim Pesan Baru ke Pelanggan">
    <form action="{{ route('admin.messages.store') }}" method="POST" class="space-y-4">
        @csrf
        <div>
            <label class="tm-label">Pelanggan *</label>
            <select name="customer_id" required class="tm-select">
                <option value="">-- Pilih Pelanggan --</option>
                @foreach($customers as $c)
                    <option value="{{ $c->id }}">{{ $c->name }} ({{ $c->email }})</option>
                @endforeach
            </select>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <div>
                <label class="tm-label">Kategori *</label>
                <select name="category" required class="tm-select">
                    <option value="booking">Booking</option>
                    <option value="rental">Rental</option>
                    <option value="general">Umum</option>
                </select>
            </div>
            <div>
                <label class="tm-label">Terkait Booking (Opsional)</label>
                <select name="booking_id" class="tm-select">
                    <option value="">-- Tidak Ada --</option>
                    @foreach($bookings as $b)
                        <option value="{{ $b->id }}">{{ $b->booking_code }} — {{ $b->user?->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div>
            <label class="tm-label">Subjek</label>
            <input type="text" name="subject" placeholder="Contoh: Konfirmasi Jadwal Pengambilan Unit" class="tm-input">
        </div>
        <div>
            <label class="tm-label">Isi Pesan *</label>
            <textarea name="body" rows="3" required placeholder="Tulis pesan untuk pelanggan..." class="tm-textarea"></textarea>
        </div>
        <div class="flex justify-end gap-2.5 pt-2">
            <button type="button" onclick="TripMateAdmin.closeModal('newConversationModal')" class="tm-btn-secondary text-xs">Batal</button>
            <button type="submit" class="tm-btn-primary text-xs">Kirim Pesan</button>
        </div>
    </form>
</x-admin.modal>
@endsection
