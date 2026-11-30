@extends('layouts.customer')

@section('title', 'Beri Ulasan Booking ' . $booking->booking_code . ' – TripMate')

@section('content')
<div class="row justify-content-center">
    <div class="col-12 col-md-6 col-lg-5">
        <div class="card border-0 shadow-sm p-4 p-md-5 my-4" style="border-radius:20px;">
            <div class="text-center mb-4">
                <span class="badge rounded-pill mb-2 px-3 py-1" style="background:#fef3c7;color:#92400e;font-size:.75rem;font-weight:700;">
                    ULASAN PELANGGAN
                </span>
                <h2 class="fw-bold text-dark mb-1" style="font-size:1.6rem;">Beri Ulasan & Rating</h2>
                <p class="text-muted" style="font-size:.82rem;">
                    Bagaimana pengalaman Anda menggunakan <strong>{{ $booking->vehicle->brand }} {{ $booking->vehicle->model }}</strong>?
                </p>
            </div>

            <form action="{{ route('customer.bookings.review.store', $booking) }}" method="POST">
                @csrf

                <div class="mb-4">
                    <label class="form-label fw-bold text-dark d-block text-center" style="font-size:.85rem;">
                        Penilaian Bintang (1 - 5) <span class="text-danger">*</span>
                    </label>
                    <div class="d-flex justify-content-center gap-3 p-3 rounded-3" style="background:#f8fafc;border:1px solid #e2e8f0;">
                        @for($i = 5; $i >= 1; $i--)
                            <label class="d-flex flex-column align-items-center cursor-pointer m-0">
                                <input type="radio" name="rating" value="{{ $i }}" {{ old('rating', 5) == $i ? 'checked' : '' }}
                                    class="form-check-input mb-1" style="accent-color:#f59e0b;">
                                <span class="fw-bold" style="font-size:.9rem;color:#f59e0b;">{{ $i }} ★</span>
                            </label>
                        @endfor
                    </div>
                </div>

                <div class="mb-4">
                    <label for="comment" class="form-label fw-bold text-dark" style="font-size:.85rem;">Ulasan Pengalaman Anda</label>
                    <textarea name="comment" id="comment" rows="4" placeholder="Ceritakan kenyamanan, kebersihan unit, atau performa mesin..."
                        class="form-control" style="border-radius:10px;font-size:.85rem;">{{ old('comment') }}</textarea>
                </div>

                <button type="submit" class="btn btn-lg fw-bold text-white w-100 shadow-sm"
                        style="background:var(--primary);border-radius:12px;font-size:.95rem;">
                    <i class="fas fa-paper-plane me-1"></i>Kirim Ulasan
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
