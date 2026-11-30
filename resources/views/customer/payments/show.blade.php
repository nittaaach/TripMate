@extends('layouts.customer')

@section('title', 'Pembayaran Booking ' . $booking->booking_code . ' – TripMate')

@section('content')
<div class="row justify-content-center">
    <div class="col-12 col-md-8 col-lg-6">
        <div class="mb-4">
            <a href="{{ route('customer.bookings.show', $booking) }}" class="text-decoration-none fw-semibold" style="color:var(--primary);font-size:.875rem;">
                <i class="fas fa-arrow-left me-1"></i>Kembali ke Detail Booking
            </a>
        </div>

        <div class="card border-0 shadow-sm p-4 p-md-5" style="border-radius:20px;">
            <div class="text-center pb-4 border-bottom">
                <span class="badge rounded-pill mb-2 px-3 py-1" style="background:#fee2e2;color:var(--primary);font-size:.75rem;font-weight:700;">
                    INSTRUKSI PEMBAYARAN MANUAL
                </span>
                <h2 class="fw-bold text-dark mt-1 mb-1" style="font-size:1.75rem;">Transfer Bank</h2>
                <p class="text-muted mb-3" style="font-size:.82rem;">Silakan transfer nominal berikut tepat hingga rupiah terakhir</p>

                <div class="p-3 rounded-3" style="background:#fef2f2;border:1px solid #fecaca;">
                    <span class="text-muted d-block mb-1" style="font-size:.75rem;">Total yang Harus Ditransfer</span>
                    <span class="fw-bold text-nowrap d-inline-block" style="font-size:2rem;color:var(--primary);letter-spacing:-.5px;">
                        Rp {{ number_format((float) $booking->total_amount, 0, ',', '.') }}
                    </span>
                    <span class="text-muted d-block mt-1" style="font-size:.75rem;">
                        Nomor Booking: <strong class="font-monospace text-dark">{{ $booking->booking_code }}</strong>
                    </span>
                </div>
            </div>

            <!-- Pilihan Rekening Resmi -->
            <div class="py-4 border-bottom">
                <h6 class="fw-bold text-dark mb-3" style="font-size:.85rem;">Pilihan Rekening Resmi TripMate:</h6>

                <div class="p-3 rounded-3 mb-2 d-flex align-items-center justify-content-between" style="background:#f8fafc;border:1px solid #e2e8f0;">
                    <div>
                        <strong class="text-dark d-block" style="font-size:.85rem;">Bank Central Asia (BCA)</strong>
                        <span class="text-muted" style="font-size:.75rem;">a.n. PT TripMate Rental Nusantara</span>
                    </div>
                    <span class="font-monospace fw-bold text-dark" style="font-size:.9rem;">8012 3456 78</span>
                </div>

                <div class="p-3 rounded-3 d-flex align-items-center justify-content-between" style="background:#f8fafc;border:1px solid #e2e8f0;">
                    <div>
                        <strong class="text-dark d-block" style="font-size:.85rem;">Bank Mandiri</strong>
                        <span class="text-muted" style="font-size:.75rem;">a.n. PT TripMate Rental Nusantara</span>
                    </div>
                    <span class="font-monospace fw-bold text-dark" style="font-size:.9rem;">137 00 9876 5432</span>
                </div>
            </div>

            <!-- Upload Bukti -->
            <div class="pt-4">
                <h6 class="fw-bold text-dark mb-1" style="font-size:.9rem;">Unggah Bukti Transfer</h6>
                <p class="text-muted mb-3" style="font-size:.78rem;">Pastikan nominal, tanggal, dan nama pengirim terlihat jelas pada foto bukti transfer.</p>

                @if($booking->latestPayment?->proof_path)
                    <div class="p-3 rounded-3 mb-3 d-flex align-items-center justify-content-between" style="background:#dcfce7;border:1px solid #86efac;font-size:.8rem;color:#14532d;">
                        <div>
                            <strong class="d-block mb-0.5">Bukti transfer sudah diunggah</strong>
                            <span>Status: <strong>{{ $booking->latestPayment->status->label() }}</strong></span>
                        </div>
                        <a href="{{ asset('storage/' . $booking->latestPayment->proof_path) }}" target="_blank" class="btn btn-sm btn-light fw-semibold" style="font-size:.75rem;">
                            Lihat Bukti
                        </a>
                    </div>
                @endif

                <form action="{{ route('customer.bookings.payment.store', $booking) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <label for="proof_file" class="form-label fw-semibold" style="font-size:.8rem;">
                            Pilih Foto Bukti Transfer (JPG, PNG, WEBP, Maks 3MB) <span class="text-danger">*</span>
                        </label>
                        <input type="file" name="proof_file" id="proof_file" required accept="image/*"
                            class="form-control form-control-sm" style="border-radius:8px;">
                    </div>

                    <div class="mb-3">
                        <label for="notes" class="form-label fw-semibold" style="font-size:.8rem;">Catatan Pengirim (Opsional)</label>
                        <input type="text" name="notes" id="notes" placeholder="Contoh: Transfer dari rekening BCA a.n. Budi"
                            class="form-control form-control-sm" style="border-radius:8px;">
                    </div>

                    <button type="submit" class="btn btn-lg fw-bold text-white w-100 shadow-sm"
                            style="background:var(--primary);border-radius:12px;font-size:.95rem;">
                        <i class="fas fa-paper-plane me-1"></i>Kirim Bukti Pembayaran
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
