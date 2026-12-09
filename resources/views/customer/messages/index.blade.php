@extends('layouts.customer')

@section('title', 'Pesan & Bantuan — TripMate Executive Mobility')

@push('styles')
<style>
    .tm-chat-shell {
        background: #ffffff;
        border: 1px solid #e2e5e8;
        border-radius: 16px;
        box-shadow: 0 4px 16px rgba(23, 25, 28, 0.04);
        overflow: hidden;
        min-height: 580px;
    }
    .tm-chat-sidebar {
        border-right: 1px solid #e2e5e8;
        background: #ffffff;
    }
    .tm-thread-item {
        display: block;
        padding: 14px 16px;
        border-bottom: 1px solid #eef0f2;
        text-decoration: none;
        color: inherit;
        transition: background-color 0.15s ease;
    }
    .tm-thread-item:hover {
        background: #f7f9ff;
    }
    .tm-thread-item.active {
        background: #e8f5f1;
        border-left: 4px solid #187a5b;
    }
    .tm-chat-stream {
        background: #fafbfd;
        height: 410px;
        overflow-y: auto;
        padding: 20px;
    }
    .tm-bubble-me {
        background: #187a5b;
        color: #ffffff;
        border-radius: 16px 16px 4px 16px;
        padding: 11px 15px;
        max-width: 78%;
        font-size: 13.5px;
        line-height: 1.5;
    }
    .tm-bubble-admin {
        background: #ffffff;
        color: #17191c;
        border: 1px solid #e2e5e8;
        border-radius: 16px 16px 16px 4px;
        padding: 11px 15px;
        max-width: 78%;
        font-size: 13.5px;
        line-height: 1.5;
    }
    @media (max-width: 991.98px) {
        .tm-chat-sidebar {
            border-right: none;
            border-bottom: 1px solid #e2e5e8;
        }
    }
</style>
@endpush

@section('content')
<div class="container" style="max-width: 1200px;">
    <!-- Page Header -->
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
        <div>
            <h1 class="mb-1 fw-bold" style="font-family: var(--font-heading); font-size: 26px; color: var(--on-surface); letter-spacing: -0.02em;">
                Pesan &amp; Bantuan Operasional
            </h1>
            <p class="mb-0" style="font-size: 13.5px; color: var(--on-surface-variant);">
                Hubungi tim Admin &amp; Staff TripMate terkait booking, dokumen, atau perjalanan Anda.
            </p>
        </div>
        <button type="button" class="btn text-white fw-semibold d-inline-flex align-items-center gap-2 px-3 py-2 rounded-3"
                style="background: var(--primary-container); font-size: 13.5px;"
                data-bs-toggle="modal" data-bs-target="#newCustomerMessageModal">
            <span class="material-symbols-outlined" style="font-size: 19px;">edit_square</span>
            Kirim Pesan Baru
        </button>
    </div>

    <!-- Split-Pane Chat Shell -->
    <div class="tm-chat-shell row g-0">
        <!-- Left: Conversation List -->
        <div class="col-12 col-lg-4 tm-chat-sidebar d-flex flex-column">
            <div class="p-3 border-bottom" style="border-color: #e2e5e8 !important;">
                <form method="GET" action="{{ route('customer.messages.index') }}">
                    <div class="input-group input-group-sm">
                        <span class="input-group-text bg-white border-end-0 text-muted">
                            <span class="material-symbols-outlined" style="font-size: 18px;">search</span>
                        </span>
                        <input type="text" name="search" value="{{ request('search') }}"
                               class="form-control border-start-0" placeholder="Cari subjek atau kode booking...">
                    </div>
                </form>
            </div>

            <div class="flex-grow-1 overflow-auto" style="max-height: 515px;">
                @forelse($conversations as $conv)
                    @php $isActive = $activeConversation && $activeConversation->id === $conv->id; @endphp
                    <a href="{{ route('customer.messages.index', ['conversation' => $conv->id]) }}"
                       class="tm-thread-item {{ $isActive ? 'active' : '' }}">
                        <div class="d-flex align-items-start justify-content-between gap-2">
                            <div class="d-flex align-items-center gap-2 min-w-0">
                                <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold flex-shrink-0"
                                     style="width: 36px; height: 36px; background: #e8f5f1; color: #187a5b; font-size: 13px;">
                                    <span class="material-symbols-outlined" style="font-size: 18px;">support_agent</span>
                                </div>
                                <div class="min-w-0">
                                    <div class="fw-semibold text-truncate" style="font-size: 13.5px; color: #17191c;">
                                        {{ $conv->subject ?: 'Tim Operasional TripMate' }}
                                    </div>
                                    <div class="text-truncate" style="font-size: 12px; color: #777d84;">
                                        {{ $conv->latestMessage?->body ?? 'Belum ada pesan' }}
                                    </div>
                                </div>
                            </div>
                            <div class="text-end flex-shrink-0">
                                <div style="font-size: 11px; color: #777d84;">
                                    {{ $conv->last_message_at?->format('H:i') }}
                                </div>
                                @if($conv->unread_customer_count > 0 && !$isActive)
                                    <span class="badge rounded-pill mt-1" style="background: #187a5b; font-size: 10px;">
                                        {{ $conv->unread_customer_count }}
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="d-flex align-items-center gap-2 mt-2">
                            @if($conv->booking)
                                <span class="badge bg-white text-dark border font-monospace" style="font-size: 10.5px;">
                                    {{ $conv->booking->booking_code }}
                                </span>
                            @endif
                            <span class="badge text-uppercase" style="background: #f2f3f4; color: #5d5e62; font-size: 10px;">
                                {{ $conv->category }}
                            </span>
                            @if($conv->status === 'resolved')
                                <span class="badge" style="background: #dcfce7; color: #166534; font-size: 10px;">Selesai</span>
                            @endif
                        </div>
                    </a>
                @empty
                    <div class="p-5 text-center" style="color: #777d84; font-size: 13px;">
                        <span class="material-symbols-outlined d-block mb-2" style="font-size: 36px; color: #187a5b;">chat_bubble_outline</span>
                        Belum ada percakapan.<br>Klik <strong>Kirim Pesan Baru</strong> untuk mulai chat dengan Admin/Staff.
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Right: Active Chat Thread -->
        <div class="col-12 col-lg-8 d-flex flex-column">
            @if($activeConversation)
                <!-- Chat Header -->
                <div class="px-4 py-3 bg-white border-bottom d-flex flex-wrap align-items-center justify-content-between gap-2" style="border-color: #e2e5e8 !important;">
                    <div class="d-flex align-items-center gap-3">
                        <div class="rounded-circle d-flex align-items-center justify-content-center text-white flex-shrink-0"
                             style="width: 40px; height: 40px; background: #187a5b;">
                            <span class="material-symbols-outlined" style="font-size: 20px;">support_agent</span>
                        </div>
                        <div>
                            <div class="fw-bold" style="font-family: var(--font-heading); font-size: 15px; color: #17191c;">
                                {{ $activeConversation->subject ?: 'Tim Operasional TripMate' }}
                            </div>
                            <div style="font-size: 12px; color: #777d84;">
                                Admin &amp; Staff TripMate
                                @if($activeConversation->booking)
                                    &bull; <span class="font-monospace fw-semibold" style="color: #187a5b;">{{ $activeConversation->booking->booking_code }}</span>
                                @endif
                            </div>
                        </div>
                    </div>

                    @if($activeConversation->booking)
                        <a href="{{ route('customer.bookings.show', $activeConversation->booking) }}"
                           class="btn btn-sm btn-outline-secondary rounded-3 d-inline-flex align-items-center gap-1" style="font-size: 12px;">
                            <span class="material-symbols-outlined" style="font-size: 16px;">receipt_long</span>
                            Detail Booking
                        </a>
                    @endif
                </div>

                <!-- Messages Stream -->
                <div class="tm-chat-stream flex-grow-1 d-flex flex-column gap-3" id="customerChatStream">
                    @foreach($activeConversation->messages as $msg)
                        @php $isMe = $msg->sender_id === auth()->id(); @endphp
                        <div class="d-flex {{ $isMe ? 'justify-content-end' : 'justify-content-start' }}">
                            <div class="{{ $isMe ? 'tm-bubble-me' : 'tm-bubble-admin' }}">
                                <div class="mb-1" style="font-size: 11px; opacity: {{ $isMe ? '0.85' : '0.65' }}; font-weight: 600;">
                                    {{ $isMe ? 'Anda' : ($msg->sender?->name ?? 'Admin TripMate') }}
                                    &bull; {{ $msg->created_at?->format('d M, H:i') }}
                                </div>
                                <div style="white-space: pre-line;">{{ $msg->body }}</div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Reply Form -->
                <form action="{{ route('customer.messages.reply', $activeConversation) }}" method="POST"
                      class="p-3 bg-white border-top d-flex align-items-center gap-2" style="border-color: #e2e5e8 !important;">
                    @csrf
                    <input type="text" name="body" required class="form-control rounded-3"
                           placeholder="Tulis balasan untuk Admin / Staff TripMate..." style="height: 44px; font-size: 13.5px;">
                    <button type="submit" class="btn text-white fw-semibold d-inline-flex align-items-center gap-1 px-4 rounded-3 flex-shrink-0"
                            style="height: 44px; background: #187a5b; font-size: 13.5px;">
                        <span class="material-symbols-outlined" style="font-size: 18px;">send</span>
                        Kirim
                    </button>
                </form>
            @else
                <div class="flex-grow-1 d-flex flex-column align-items-center justify-content-center p-5 text-center" style="background: #fafbfd;">
                    <div class="rounded-4 d-flex align-items-center justify-content-center mb-3"
                         style="width: 60px; height: 60px; background: #e8f5f1; color: #187a5b;">
                        <span class="material-symbols-outlined" style="font-size: 30px;">chat</span>
                    </div>
                    <h5 class="fw-bold mb-1" style="font-family: var(--font-heading); color: #17191c;">Butuh Bantuan Tim TripMate?</h5>
                    <p class="mb-4" style="font-size: 13.5px; color: #777d84; max-width: 380px;">
                        Kirim pesan langsung ke tim operasional kami untuk menanyakan ketersediaan mobil, verifikasi dokumen, atau jadwal penjemputan.
                    </p>
                    <button type="button" class="btn text-white fw-semibold px-4 py-2 rounded-3 d-inline-flex align-items-center gap-2"
                            style="background: #187a5b; font-size: 13.5px;"
                            data-bs-toggle="modal" data-bs-target="#newCustomerMessageModal">
                        <span class="material-symbols-outlined" style="font-size: 18px;">edit_square</span>
                        Mulai Percakapan Baru
                    </button>
                </div>
            @endif
        </div>
    </div>
</div>

<!-- Modal Kirim Pesan Baru -->
<div class="modal fade" id="newCustomerMessageModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 shadow-lg">
            <div class="modal-header border-bottom px-4 py-3">
                <h5 class="modal-title fw-bold" style="font-family: var(--font-heading); font-size: 17px;">Kirim Pesan ke Tim TripMate</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <form action="{{ route('customer.messages.store') }}" method="POST">
                @csrf
                <div class="modal-body px-4 py-3">
                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="font-size: 13px;">Topik / Kategori *</label>
                        <select name="category" required class="form-select rounded-3" style="font-size: 13.5px;">
                            <option value="booking">Pertanyaan Booking</option>
                            <option value="rental">Operasional / Pengambilan Unit</option>
                            <option value="general">Bantuan Umum</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="font-size: 13px;">Terkait Booking (Opsional)</label>
                        <select name="booking_id" class="form-select rounded-3" style="font-size: 13.5px;">
                            <option value="">-- Tidak terkait booking tertentu --</option>
                            @foreach($bookings as $b)
                                <option value="{{ $b->id }}">
                                    {{ $b->booking_code }} — {{ $b->vehicle?->brand }} {{ $b->vehicle?->model }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="font-size: 13px;">Subjek</label>
                        <input type="text" name="subject" class="form-control rounded-3" style="font-size: 13.5px;"
                               placeholder="Contoh: Konfirmasi jam pengambilan unit">
                    </div>
                    <div class="mb-1">
                        <label class="form-label fw-semibold" style="font-size: 13px;">Isi Pesan *</label>
                        <textarea name="body" rows="4" required class="form-control rounded-3" style="font-size: 13.5px;"
                                  placeholder="Tuliskan pesan atau pertanyaan Anda..."></textarea>
                    </div>
                </div>
                <div class="modal-footer border-top px-4 py-3">
                    <button type="button" class="btn btn-light border rounded-3" data-bs-dismiss="modal" style="font-size: 13px;">Batal</button>
                    <button type="submit" class="btn text-white fw-semibold rounded-3 px-4" style="background: #187a5b; font-size: 13px;">
                        Kirim Pesan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const chatStream = document.getElementById('customerChatStream');
    if (chatStream) {
        chatStream.scrollTop = chatStream.scrollHeight;
    }
</script>
@endpush
