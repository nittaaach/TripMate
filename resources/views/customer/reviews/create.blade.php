@extends('layouts.customer')

@section('title', 'Beri Ulasan Booking ' . $booking->booking_code . ' – TripMate')

@section('content')
<div style="max-width:580px;margin:0 auto;">

    <div class="mb-4">
        <a href="{{ route('customer.bookings.show', $booking) }}"
           style="color:var(--primary);text-decoration:none;font-size:14px;font-weight:600;display:inline-flex;align-items:center;gap:4px;">
            <span class="material-symbols-outlined" style="font-size:18px;">arrow_back</span>
            Kembali ke Detail Booking
        </a>
    </div>

    <div style="background:var(--surface-lowest);border:1px solid var(--outline-variant);border-radius:16px;overflow:hidden;">
        {{-- Header --}}
        <div class="p-4 text-center" style="background:var(--surface-container-low);border-bottom:1px solid var(--outline-variant);">
            <span style="display:inline-flex;align-items:center;gap:5px;padding:.3rem .9rem;border-radius:999px;background:rgba(245,158,11,.12);color:#92400e;font-size:11px;font-weight:800;text-transform:uppercase;letter-spacing:.06em;margin-bottom:.75rem;">
                <span class="material-symbols-outlined" style="font-size:14px;">star</span>
                Ulasan Pelanggan
            </span>
            <h2 style="font-family:var(--font-heading);font-size:24px;font-weight:800;color:var(--on-surface);margin:0 0 .4rem;">Beri Ulasan & Rating</h2>
            <p style="font-size:13px;color:var(--on-surface-variant);margin:0;">
                Bagaimana pengalaman Anda menggunakan <strong style="color:var(--on-surface);">{{ $booking->vehicle->brand }} {{ $booking->vehicle->model }}</strong>?
            </p>
        </div>

        {{-- Vehicle Summary --}}
        <div class="p-4 d-flex align-items-center gap-3" style="border-bottom:1px solid var(--outline-variant);">
            <div style="width:64px;height:48px;border-radius:8px;overflow:hidden;background:var(--surface-container-low);flex-shrink:0;">
                @if($booking->vehicle->primaryImage)
                    <img src="{{ asset('storage/' . $booking->vehicle->primaryImage->image_path) }}" class="w-100 h-100 object-fit-cover">
                @else
                    <div class="d-flex align-items-center justify-content-center h-100">
                        <span class="material-symbols-outlined" style="font-size:24px;color:var(--on-surface-variant);">directions_car</span>
                    </div>
                @endif
            </div>
            <div>
                <div style="font-size:11px;color:var(--on-surface-variant);">{{ $booking->vehicle->category->label() }}</div>
                <div style="font-weight:700;font-size:15px;color:var(--on-surface);">{{ $booking->vehicle->brand }} {{ $booking->vehicle->model }}</div>
                <div style="font-size:12px;color:var(--on-surface-variant);">
                    {{ $booking->pickup_datetime->format('d M Y') }} – {{ $booking->return_datetime->format('d M Y') }} ({{ $booking->rental_days }} hari)
                </div>
            </div>
        </div>

        {{-- Review Form --}}
        <div class="p-4">
            <form action="{{ route('customer.bookings.review.store', $booking) }}" method="POST">
                @csrf

                {{-- Star Rating --}}
                <div class="mb-4">
                    <label style="font-size:13px;font-weight:700;color:var(--on-surface);display:block;text-align:center;margin-bottom:.75rem;">
                        Penilaian Bintang (1 - 5) <span style="color:var(--error);">*</span>
                    </label>
                    <div class="d-flex justify-content-center gap-3 p-3 rounded-3" style="background:var(--surface-container-low);border:1px solid var(--outline-variant);">
                        @for($i = 5; $i >= 1; $i--)
                            <label style="display:flex;flex-direction:column;align-items:center;cursor:pointer;margin:0;">
                                <input type="radio" name="rating" value="{{ $i }}" {{ old('rating', 5) == $i ? 'checked' : '' }}
                                       style="margin-bottom:4px;accent-color:#f59e0b;width:18px;height:18px;">
                                <span style="font-weight:700;font-size:15px;color:#f59e0b;">{{ $i }} ★</span>
                            </label>
                        @endfor
                    </div>
                    @error('rating')
                        <div style="font-size:12px;color:var(--error);margin-top:4px;text-align:center;">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Comment --}}
                <div class="mb-4">
                    <label for="comment" style="font-size:12px;font-weight:700;color:var(--on-surface);display:block;margin-bottom:.4rem;">
                        Ulasan Pengalaman Anda
                    </label>
                    <textarea name="comment" id="comment" rows="4"
                              placeholder="Ceritakan kenyamanan, kebersihan unit, atau performa mesin..."
                              style="width:100%;background:var(--surface-lowest);border:1px solid var(--outline-variant);border-radius:10px;padding:.75rem 1rem;font-size:14px;font-family:var(--font-body);color:var(--on-surface);resize:none;transition:border-color .2s;"
                              onfocus="this.style.borderColor='var(--primary)'" onblur="this.style.borderColor='var(--outline-variant)'">{{ old('comment') }}</textarea>
                    @error('comment')
                        <div style="font-size:12px;color:var(--error);margin-top:4px;">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit"
                        style="width:100%;height:52px;background:var(--primary-container);color:var(--on-primary);border:none;border-radius:12px;font-size:15px;font-weight:700;cursor:pointer;display:inline-flex;align-items:center;justify-content:center;gap:8px;transition:background .2s;"
                        onmouseover="this.style.background='var(--primary)'" onmouseout="this.style.background='var(--primary-container)'">
                    <span class="material-symbols-outlined" style="font-size:20px;">send</span>
                    Kirim Ulasan
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
