@extends('layouts.customer')

@section('title', 'Pembayaran Booking ' . $booking->booking_code . ' – TripMate')

@section('content')
<div style="max-width:720px;margin:0 auto;">

    {{-- Back --}}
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
            <span style="display:inline-flex;align-items:center;gap:6px;padding:.35rem 1rem;border-radius:999px;background:rgba(0,96,69,.1);color:var(--primary);font-size:11px;font-weight:800;text-transform:uppercase;letter-spacing:.06em;margin-bottom:.75rem;">
                <span class="material-symbols-outlined" style="font-size:14px;">account_balance</span>
                Instruksi Pembayaran Manual
            </span>
            <h2 style="font-family:var(--font-heading);font-size:28px;font-weight:800;color:var(--on-surface);margin:0 0 .25rem;">Transfer Bank</h2>
            <p style="font-size:13px;color:var(--on-surface-variant);margin:0 0 1.25rem;">Silakan transfer nominal berikut tepat hingga rupiah terakhir</p>

            <div class="p-3 rounded-3" style="background:rgba(0,96,69,.06);border:1px solid rgba(0,96,69,.2);">
                <span style="font-size:12px;color:var(--on-surface-variant);display:block;margin-bottom:4px;">Total yang Harus Ditransfer</span>
                <span style="font-family:var(--font-heading);font-size:32px;font-weight:800;color:var(--primary-container);display:block;line-height:1.1;">
                    Rp {{ number_format((float) $booking->total_amount, 0, ',', '.') }}
                </span>
                <span style="font-size:12px;color:var(--on-surface-variant);display:block;margin-top:4px;">
                    Nomor Booking: <strong style="font-family:monospace;color:var(--on-surface);">{{ $booking->booking_code }}</strong>
                </span>
            </div>
        </div>

        {{-- Rekening Resmi --}}
        <div class="p-4" style="border-bottom:1px solid var(--outline-variant);">
            <h6 style="font-size:13px;font-weight:700;color:var(--on-surface);margin:0 0 .75rem;display:flex;align-items:center;gap:6px;">
                <span class="material-symbols-outlined" style="font-size:16px;color:var(--primary);">account_balance</span>
                Pilihan Rekening Resmi TripMate:
            </h6>

            @foreach([
                ['Bank Central Asia (BCA)', '8012 3456 78'],
                ['Bank Mandiri', '137 00 9876 5432'],
            ] as $bank)
                <div class="d-flex align-items-center justify-content-between p-3 rounded-3 mb-2"
                     style="background:var(--surface-container-low);border:1px solid var(--outline-variant);">
                    <div>
                        <div style="font-weight:700;font-size:14px;color:var(--on-surface);">{{ $bank[0] }}</div>
                        <div style="font-size:12px;color:var(--on-surface-variant);">a.n. PT TripMate Rental Nusantara</div>
                    </div>
                    <div style="font-family:monospace;font-weight:700;font-size:15px;color:var(--on-surface);">{{ $bank[1] }}</div>
                </div>
            @endforeach
        </div>

        {{-- Upload Section --}}
        <div class="p-4">
            <h6 style="font-size:14px;font-weight:700;color:var(--on-surface);margin:0 0 .25rem;display:flex;align-items:center;gap:6px;">
                <span class="material-symbols-outlined" style="font-size:18px;color:var(--primary);">upload_file</span>
                Unggah Bukti Transfer
            </h6>
            <p style="font-size:12px;color:var(--on-surface-variant);margin:0 0 1.25rem;">
                Pastikan nominal, tanggal, dan nama pengirim terlihat jelas pada foto bukti transfer.
            </p>

            @if($booking->latestPayment?->proof_path)
                <div class="d-flex align-items-center justify-content-between p-3 rounded-3 mb-3"
                     style="background:rgba(0,96,69,.06);border:1px solid rgba(0,96,69,.2);">
                    <div>
                        <div style="font-weight:700;font-size:13px;color:var(--primary);">Bukti transfer sudah diunggah</div>
                        <div style="font-size:12px;color:var(--on-surface-variant);">
                            Status: <strong>{{ $booking->latestPayment->status->label() }}</strong>
                        </div>
                    </div>
                    <a href="{{ asset('storage/' . $booking->latestPayment->proof_path) }}" target="_blank"
                       style="height:36px;padding:0 1rem;background:var(--surface-lowest);border:1px solid var(--outline-variant);border-radius:8px;font-size:12px;font-weight:600;color:var(--on-surface);text-decoration:none;display:inline-flex;align-items:center;gap:5px;">
                        <span class="material-symbols-outlined" style="font-size:16px;">visibility</span>
                        Lihat Bukti
                    </a>
                </div>
            @endif

            <form action="{{ route('customer.bookings.payment.store', $booking) }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="mb-3">
                    <label style="font-size:12px;font-weight:600;color:var(--on-surface);display:block;margin-bottom:.4rem;">
                        Pilih Foto Bukti Transfer (JPG, PNG, WEBP, Maks 3MB) <span style="color:var(--error);">*</span>
                    </label>
                    <input type="file" name="proof_file" id="proof_file" required accept="image/*"
                           style="width:100%;padding:.5rem .75rem;background:var(--surface-container-low);border:1px solid var(--outline-variant);border-radius:8px;font-size:14px;color:var(--on-surface);">
                    @error('proof_file')
                        <div style="font-size:12px;color:var(--error);margin-top:4px;">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="notes" style="font-size:12px;font-weight:600;color:var(--on-surface);display:block;margin-bottom:.4rem;">Catatan Pengirim (Opsional)</label>
                    <input type="text" name="notes" id="notes"
                           placeholder="Contoh: Transfer dari rekening BCA a.n. Budi"
                           style="width:100%;height:44px;background:var(--surface-lowest);border:1px solid var(--outline-variant);border-radius:8px;padding:0 1rem;font-size:14px;color:var(--on-surface);">
                </div>

                <button type="submit"
                        style="width:100%;height:52px;background:var(--primary-container);color:var(--on-primary);border:none;border-radius:12px;font-size:15px;font-weight:700;cursor:pointer;display:inline-flex;align-items:center;justify-content:center;gap:8px;transition:background .2s;"
                        onmouseover="this.style.background='var(--primary)'" onmouseout="this.style.background='var(--primary-container)'">
                    <span class="material-symbols-outlined" style="font-size:20px;">send</span>
                    Kirim Bukti Pembayaran
                </button>
            </form>
        </div>

        {{-- Trust Footer --}}
        <div class="p-4 d-flex align-items-center gap-3" style="border-top:1px solid var(--outline-variant);background:var(--surface-container-low);">
            <span class="material-symbols-outlined" style="font-size:22px;color:var(--primary-container);">verified_user</span>
            <div>
                <div style="font-size:12px;font-weight:700;color:var(--on-surface);">Transaksi Aman & Terverifikasi</div>
                <div style="font-size:11px;color:var(--on-surface-variant);">
                    Pembayaran akan diverifikasi oleh Admin TripMate dalam 15–45 menit pada jam kerja.
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
