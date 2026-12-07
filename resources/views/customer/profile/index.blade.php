@extends('layouts.customer')

@section('title', 'Akun Saya — TripMate Executive Mobility')

@push('styles')
<style>
    .acct-card {
        background: var(--surface-container-lowest);
        border: 1px solid rgba(190, 201, 194, 0.45);
        border-radius: 14px;
        box-shadow: 0 4px 16px rgba(23, 25, 28, 0.04);
    }
    .acct-doc-card {
        background: var(--surface);
        border: 1px solid rgba(190, 201, 194, 0.45);
        border-radius: 14px;
        box-shadow: 0 2px 8px rgba(23, 25, 28, 0.03);
        transition: box-shadow 0.2s ease, transform 0.2s ease;
    }
    .acct-doc-card:hover {
        box-shadow: 0 8px 20px rgba(23, 25, 28, 0.06);
    }
    .acct-id-preview {
        background: var(--surface-container-high);
        border-radius: 10px;
        height: 148px;
        position: relative;
        overflow: hidden;
    }
    .acct-input-wrap {
        position: relative;
        display: flex;
        align-items: center;
    }
    .acct-input-icon {
        position: absolute;
        left: 13px;
        color: var(--outline);
        font-size: 20px;
        pointer-events: none;
        z-index: 2;
    }
    .acct-input {
        width: 100%;
        height: 44px;
        padding-left: 42px;
        padding-right: 14px;
        border-radius: 8px;
        background: var(--surface-container-lowest);
        color: var(--on-surface);
        font-family: var(--font-body);
        font-size: 14.5px;
        border: 1px solid rgba(190, 201, 194, 0.7);
        transition: border-color 0.2s ease, background-color 0.2s ease, box-shadow 0.2s ease;
    }
    .acct-input:focus {
        outline: none;
        background: var(--surface-container-low);
        border-color: var(--primary);
        box-shadow: 0 0 0 3px rgba(0, 96, 69, 0.1);
    }
    .acct-input:disabled,
    .acct-input[readonly] {
        background: var(--surface-container-low);
        color: var(--on-surface);
        cursor: not-allowed;
    }
    .acct-textarea {
        width: 100%;
        padding: 12px 14px;
        border-radius: 8px;
        background: var(--surface-container-lowest);
        color: var(--on-surface);
        font-family: var(--font-body);
        font-size: 14.5px;
        border: 1px solid rgba(190, 201, 194, 0.7);
        resize: none;
        line-height: 1.55;
        transition: border-color 0.2s ease, background-color 0.2s ease;
    }
    .acct-textarea:focus {
        outline: none;
        background: var(--surface-container-low);
        border-color: var(--primary);
        box-shadow: 0 0 0 3px rgba(0, 96, 69, 0.1);
    }
    .acct-gender-label {
        display: flex;
        align-items: center;
        gap: 10px;
        height: 44px;
        padding: 0 14px;
        border-radius: 8px;
        border: 1px solid rgba(190, 201, 194, 0.7);
        background: var(--surface-container-lowest);
        cursor: pointer;
        transition: all 0.2s ease;
        font-size: 14px;
        color: var(--on-surface-variant);
    }
    .acct-gender-label.is-selected {
        background: var(--surface-container-low);
        border-color: rgba(0, 96, 69, 0.45);
        color: var(--on-surface);
        font-weight: 600;
    }
    .acct-pill-verified {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 4px 10px;
        border-radius: 999px;
        background: var(--primary-fixed);
        color: #002115;
        font-size: 11px;
        font-weight: 700;
    }
    .acct-pill-pending {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 4px 10px;
        border-radius: 999px;
        background: #e2e2e6;
        color: #1a1c1f;
        font-size: 11px;
        font-weight: 700;
    }
    .acct-pill-rejected {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 4px 10px;
        border-radius: 999px;
        background: var(--error-container);
        color: #93000a;
        font-size: 11px;
        font-weight: 700;
    }
    .acct-pill-unverified {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 4px 10px;
        border-radius: 999px;
        background: var(--amber-soft);
        color: #92400e;
        font-size: 11px;
        font-weight: 700;
    }
    .acct-pulse-dot {
        width: 9px;
        height: 9px;
        border-radius: 50%;
        background: var(--primary-container);
        display: inline-block;
        animation: acctPulse 1.8s ease-in-out infinite;
    }
    @keyframes acctPulse {
        0%, 100% { opacity: 1; transform: scale(1); }
        50% { opacity: 0.45; transform: scale(0.88); }
    }
    @media (min-width: 992px) {
        .acct-sidebar-sticky {
            position: sticky;
            top: 92px;
        }
    }
</style>
@endpush

@section('content')
@php
    $ktpStatus = $user->ktp_status ?? 'unverified';
    $simStatus = $user->sim_status ?? 'unverified';

    $verifiedCount = ($ktpStatus === 'verified' ? 1 : 0) + ($simStatus === 'verified' ? 1 : 0);
    $uploadedCount = ($user->ktp_path ? 1 : 0) + ($user->sim_path ? 1 : 0);

    $maskedNik = $user->nik
        ? (strlen($user->nik) >= 12
            ? substr($user->nik, 0, 8) . '-****-' . substr($user->nik, -4)
            : $user->nik)
        : 'Belum dilengkapi';

    $maskedSim = $user->sim_number
        ? (strlen($user->sim_number) >= 8
            ? substr($user->sim_number, 0, 8) . '-****'
            : $user->sim_number)
        : 'Belum dilengkapi';

    $renderDocStatus = function (string $status) {
        return match ($status) {
            'verified' => ['class' => 'acct-pill-verified', 'icon' => 'check_circle', 'label' => 'Terverifikasi'],
            'pending'  => ['class' => 'acct-pill-pending', 'icon' => 'schedule', 'label' => 'Ditinjau'],
            'rejected' => ['class' => 'acct-pill-rejected', 'icon' => 'error', 'label' => 'Perlu Revisi'],
            default    => ['class' => 'acct-pill-unverified', 'icon' => 'upload_file', 'label' => 'Belum Diunggah'],
        };
    };

    $ktpMeta = $renderDocStatus($ktpStatus);
    $simMeta = $renderDocStatus($simStatus);
@endphp

<div style="max-width: 1280px; margin: 0 auto;">

    <!-- Top Breadcrumb & Page Title -->
    <div class="mb-4">
        <nav class="d-flex align-items-center gap-2 mb-2" style="font-size: 12px; font-weight: 600; color: var(--on-surface-variant);">
            <a href="{{ route('home') }}" class="text-decoration-none d-inline-flex align-items-center gap-1" style="color: var(--on-surface-variant);">
                <span class="material-symbols-outlined" style="font-size: 16px;">home</span>
                Beranda
            </a>
            <span style="color: var(--outline-variant);">/</span>
            <span style="color: var(--on-surface); font-weight: 700;">Akun Saya</span>
        </nav>

        <div class="d-flex flex-column flex-md-row align-items-start align-items-md-end justify-content-between gap-3">
            <div>
                <h1 class="mb-1" style="font-family: var(--font-heading); font-size: clamp(1.75rem, 3vw, 2.35rem); font-weight: 700; color: var(--on-surface); letter-spacing: -0.02em;">
                    Akun Saya
                </h1>
                <p class="mb-0" style="font-size: 15px; color: var(--on-surface-variant);">
                    Kelola informasi pribadi, berkas identitas resmi, dan keamanan akses akun Anda.
                </p>
            </div>
            <div class="d-inline-flex align-items-center gap-2 px-3 py-1.5 rounded-pill" style="background: var(--surface-container-high);">
                <span class="acct-pulse-dot"></span>
                <span style="font-size: 11px; font-weight: 700; color: var(--on-surface); letter-spacing: 0.04em; text-transform: uppercase;">
                    ID Pelanggan: {{ $user->customer_code }}
                </span>
            </div>
        </div>
    </div>

    <!-- Alert Verification Banner -->
    <div class="acct-card p-3 p-md-4 mb-4 d-flex flex-column flex-md-row align-items-start align-items-md-center justify-content-between gap-3">
        <div class="d-flex align-items-start gap-3">
            <div class="rounded-2 d-flex align-items-center justify-content-center flex-shrink-0" style="width: 44px; height: 44px; background: rgba(0, 96, 69, 0.1); color: var(--primary);">
                <span class="material-symbols-outlined" style="font-size: 24px;">verified_user</span>
            </div>
            <div>
                <div class="d-flex flex-wrap align-items-center gap-2">
                    <span style="font-family: var(--font-heading); font-size: 18px; font-weight: 700; color: var(--on-surface);">
                        @if($verifiedCount === 2)
                            Seluruh Dokumen Identitas Terverifikasi
                        @elseif($uploadedCount > 0)
                            Verifikasi Dokumen Sedang Berlangsung
                        @else
                            Lengkapi Dokumen Identitas (KTP &amp; SIM A)
                        @endif
                    </span>
                    <span class="acct-pill-verified">
                        Tahap {{ $verifiedCount }}/2
                    </span>
                </div>
                <p class="mb-0 mt-1" style="font-size: 13px; color: var(--on-surface-variant); line-height: 1.55;">
                    @if($verifiedCount === 2)
                        KTP Elektronik dan SIM A Anda telah divalidasi oleh Tim QC TripMate. Anda siap melakukan reservasi armada tanpa hambatan.
                    @elseif($ktpStatus === 'verified' && $simStatus !== 'verified')
                        Dokumen identitas resmi wajib divalidasi sebelum reservasi mobil disetujui. KTP Anda telah disetujui, saat ini SIM A {{ $simStatus === 'pending' ? 'sedang dalam antrean verifikasi QC' : 'perlu diunggah untuk verifikasi' }}.
                    @else
                        Dokumen identitas resmi wajib diunggah dan divalidasi oleh Tim QC sebelum reservasi mobil disetujui untuk keamanan polis Asuransi All-Risk.
                    @endif
                </p>
            </div>
        </div>
        <a href="#dokumen-identitas" class="btn flex-shrink-0 d-inline-flex align-items-center gap-2 fw-semibold"
           style="background: var(--surface-container); color: var(--on-surface); border-radius: 8px; padding: 9px 16px; font-size: 13.5px;">
            <span>Periksa Status Berkas</span>
            <span class="material-symbols-outlined" style="font-size: 18px;">south</span>
        </a>
    </div>

    <!-- 2-Column Responsive Workspace Grid -->
    <div class="row g-4 align-items-start">

        <!-- MAIN COLUMN (Left ~67%) -->
        <div class="col-12 col-lg-8 d-flex flex-column gap-4">

            <!-- SECTION 1: DOKUMEN IDENTITAS -->
            <section id="dokumen-identitas" class="acct-card p-4 p-md-4 d-flex flex-column gap-3">
                <div class="pb-1">
                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-1">
                        <div class="d-flex align-items-center gap-2">
                            <span class="material-symbols-outlined" style="color: var(--primary); font-size: 24px;">badge</span>
                            <h2 class="mb-0" style="font-family: var(--font-heading); font-size: 24px; font-weight: 700; color: var(--on-surface); letter-spacing: -0.015em;">
                                Dokumen Identitas (KTP &amp; SIM)
                            </h2>
                        </div>
                        <span class="d-none d-sm-inline-flex align-items-center gap-1 px-2.5 py-1 rounded-pill" style="background: var(--surface-container); color: var(--on-surface); font-size: 11px; font-weight: 600;">
                            <span class="material-symbols-outlined" style="font-size: 15px; color: var(--primary);">security</span>
                            Validasi All-Risk BAST
                        </span>
                    </div>
                    <p class="mb-0" style="font-size: 13px; color: var(--on-surface-variant); line-height: 1.6;">
                        Dokumen identitas diperlukan untuk proses verifikasi sebelum booking disetujui. Booking armada tidak dapat diproses jika dokumen wajib belum terverifikasi oleh Admin TripMate.
                    </p>
                </div>

                <!-- Alert Callout Info Box -->
                <div class="p-3 rounded-3 d-flex align-items-start gap-3" style="background: var(--surface-container-low);">
                    <span class="material-symbols-outlined flex-shrink-0 mt-0.5" style="color: var(--primary-container); font-size: 22px;">info</span>
                    <div>
                        <span class="d-block fw-semibold" style="font-size: 14px; color: var(--on-surface);">
                            Status Verifikasi:
                            @if($verifiedCount === 2)
                                Terverifikasi Lengkap
                            @elseif($verifiedCount === 1 || $uploadedCount > 0)
                                Terverifikasi Parsial / Dalam Tinjauan
                            @else
                                Menunggu Unggahan Berkas
                            @endif
                        </span>
                        <p class="mb-0 mt-1" style="font-size: 13px; color: var(--on-surface-variant);">
                            Pastikan nama pada KTP dan SIM A Anda tetap aktif dan sesuai dengan identitas pengemudi utama yang tertera pada formulir profil ini.
                        </p>
                    </div>
                </div>

                <!-- Two Document Verification Cards Grid -->
                <div class="row g-3">
                    <!-- Document 1: KTP -->
                    <div class="col-12 col-md-6">
                        <div class="acct-doc-card p-3 h-100 d-flex flex-column justify-content-between">
                            <div class="d-flex flex-column gap-2">
                                <div class="d-flex align-items-center justify-content-between gap-2">
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="material-symbols-outlined" style="font-size: 20px; color: var(--outline);">id_card</span>
                                        <span class="fw-semibold" style="font-size: 14px; color: var(--on-surface);">KTP Elektronik</span>
                                    </div>
                                    <span class="{{ $ktpMeta['class'] }}">
                                        <span class="material-symbols-outlined" style="font-size: 14px;">{{ $ktpMeta['icon'] }}</span>
                                        {{ $ktpMeta['label'] }}
                                    </span>
                                </div>

                                <!-- Miniature Visual Card Preview -->
                                <div class="acct-id-preview p-3 d-flex flex-column justify-content-between">
                                    <div class="d-flex align-items-start justify-content-between position-relative z-1">
                                        <div>
                                            <span class="d-block text-uppercase fw-bold" style="font-size: 10px; letter-spacing: 0.1em; color: var(--on-surface-variant);">Republik Indonesia</span>
                                            <span class="fw-semibold" style="font-size: 11px; color: var(--on-surface);">Kartu Tanda Penduduk</span>
                                        </div>
                                        <span class="material-symbols-outlined" style="color: var(--outline-variant); font-size: 28px;">contact_emergency</span>
                                    </div>
                                    <div class="position-relative z-1">
                                        <span class="d-block font-monospace" style="font-size: 11.5px; letter-spacing: 0.05em; color: var(--on-surface);">{{ $maskedNik }}</span>
                                        <span class="d-block fw-bold text-uppercase text-truncate" style="font-family: var(--font-heading); font-size: 14.5px; color: var(--on-surface);">{{ $user->name }}</span>
                                        <span class="d-block text-uppercase text-truncate" style="font-size: 11px; color: var(--on-surface-variant);">
                                            {{ $user->city ? $user->city . ($user->province ? ', ' . $user->province : '') : 'Indonesia' }}
                                        </span>
                                    </div>
                                    <div class="position-absolute d-flex align-items-center justify-content-center rounded-2" style="right: 12px; bottom: 12px; width: 40px; height: 30px; background: rgba(198, 198, 202, 0.45);">
                                        <div class="rounded-1" style="width: 24px; height: 18px; background: rgba(190, 201, 196, 0.7);"></div>
                                    </div>
                                </div>

                                <!-- Metadata Log -->
                                <div class="pt-1 d-flex flex-column gap-1" style="font-size: 11.5px;">
                                    <div class="d-flex align-items-center justify-content-between">
                                        <span style="color: var(--on-surface-variant);">{{ $ktpStatus === 'verified' ? 'Waktu Validasi:' : 'Waktu Unggah:' }}</span>
                                        <span class="fw-semibold" style="color: var(--on-surface);">
                                            @if($user->ktp_verified_at)
                                                {{ $user->ktp_verified_at->format('d M Y, H:i') }} WIB
                                            @elseif($user->ktp_uploaded_at)
                                                {{ $user->ktp_uploaded_at->format('d M Y, H:i') }} WIB
                                            @else
                                                Belum diunggah
                                            @endif
                                        </span>
                                    </div>
                                    <div class="d-flex align-items-center justify-content-between">
                                        <span style="color: var(--on-surface-variant);">Pemeriksaan:</span>
                                        <span class="fw-semibold d-inline-flex align-items-center gap-1" style="color: {{ $ktpStatus === 'verified' ? 'var(--primary)' : 'var(--on-surface-variant)' }};">
                                            @if($ktpStatus === 'verified')
                                                <span class="material-symbols-outlined" style="font-size: 13px;">verified</span> Tim QC TripMate
                                            @elseif($ktpStatus === 'pending')
                                                <span class="material-symbols-outlined" style="font-size: 13px;">timer</span> Antrean Verifikasi
                                            @else
                                                Wajib diunggah
                                            @endif
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <!-- Card Action Buttons -->
                            <div class="row g-2 mt-3 pt-1">
                                <div class="col-6">
                                    <button type="button"
                                            class="btn w-100 d-inline-flex align-items-center justify-content-center gap-1 fw-semibold"
                                            style="height: 38px; background: var(--surface-container); color: var(--on-surface); border-radius: 8px; font-size: 12px;"
                                            onclick="openDocModal('KTP Elektronik — {{ addslashes($user->name) }}', '{{ addslashes($maskedNik) }}', '{{ $ktpMeta['label'] }}', '{{ $user->ktp_path ? route('customer.profile.documents.preview', 'ktp') : '' }}', {{ str_ends_with(strtolower((string) $user->ktp_path), '.pdf') ? 'true' : 'false' }})">
                                        <span class="material-symbols-outlined" style="font-size: 16px;">visibility</span>
                                        <span>Lihat Berkas</span>
                                    </button>
                                </div>
                                <div class="col-6">
                                    <button type="button"
                                            class="btn w-100 d-inline-flex align-items-center justify-content-center gap-1 fw-semibold"
                                            style="height: 38px; background: {{ $user->ktp_path ? 'var(--surface-container-lowest)' : 'var(--primary)' }}; color: {{ $user->ktp_path ? 'var(--on-surface)' : '#fff' }}; border: 1px solid rgba(190, 201, 194, 0.6); border-radius: 8px; font-size: 12px;"
                                            onclick="openUploadModal('ktp')">
                                        <span class="material-symbols-outlined" style="font-size: 16px;">{{ $user->ktp_path ? 'sync' : 'cloud_upload' }}</span>
                                        <span>{{ $user->ktp_path ? 'Unggah Ulang' : 'Unggah KTP' }}</span>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Document 2: SIM A -->
                    <div class="col-12 col-md-6">
                        <div class="acct-doc-card p-3 h-100 d-flex flex-column justify-content-between">
                            <div class="d-flex flex-column gap-2">
                                <div class="d-flex align-items-center justify-content-between gap-2">
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="material-symbols-outlined" style="font-size: 20px; color: var(--outline);">directions_car</span>
                                        <span class="fw-semibold" style="font-size: 14px; color: var(--on-surface);">SIM A (Mobil Pribadi)</span>
                                    </div>
                                    <span class="{{ $simMeta['class'] }}">
                                        <span class="material-symbols-outlined" style="font-size: 14px;">{{ $simMeta['icon'] }}</span>
                                        {{ $simMeta['label'] }}
                                    </span>
                                </div>

                                <!-- Miniature Visual Card Preview SIM -->
                                <div class="acct-id-preview p-3 d-flex flex-column justify-content-between">
                                    <div class="d-flex align-items-start justify-content-between position-relative z-1">
                                        <div>
                                            <span class="d-block text-uppercase fw-bold" style="font-size: 10px; letter-spacing: 0.1em; color: var(--primary-container);">Surat Izin Mengemudi</span>
                                            <span class="fw-semibold" style="font-size: 11px; color: var(--on-surface);">GOLONGAN: A (PENUMPANG)</span>
                                        </div>
                                        <span class="material-symbols-outlined" style="color: var(--outline-variant); font-size: 28px;">drive_eta</span>
                                    </div>
                                    <div class="position-relative z-1">
                                        <span class="d-block font-monospace" style="font-size: 11.5px; letter-spacing: 0.05em; color: var(--on-surface);">{{ $maskedSim }}</span>
                                        <span class="d-block fw-bold text-uppercase text-truncate" style="font-family: var(--font-heading); font-size: 14.5px; color: var(--on-surface);">{{ $user->name }}</span>
                                        <span class="d-block text-uppercase" style="font-size: 11px; color: var(--on-surface-variant);">
                                            BERLAKU S/D: {{ $user->sim_expiry ? $user->sim_expiry->format('d-m-Y') : 'Belum diisi' }}
                                        </span>
                                    </div>
                                    <span class="material-symbols-outlined position-absolute" style="right: 8px; bottom: 4px; font-size: 68px; color: rgba(110, 122, 115, 0.15); pointer-events: none;">local_police</span>
                                </div>

                                <!-- Metadata Log -->
                                <div class="pt-1 d-flex flex-column gap-1" style="font-size: 11.5px;">
                                    <div class="d-flex align-items-center justify-content-between">
                                        <span style="color: var(--on-surface-variant);">{{ $simStatus === 'verified' ? 'Waktu Validasi:' : 'Waktu Unggah:' }}</span>
                                        <span class="fw-semibold" style="color: var(--on-surface);">
                                            @if($user->sim_verified_at)
                                                {{ $user->sim_verified_at->format('d M Y, H:i') }} WIB
                                            @elseif($user->sim_uploaded_at)
                                                {{ $user->sim_uploaded_at->format('d M Y, H:i') }} WIB
                                            @else
                                                Belum diunggah
                                            @endif
                                        </span>
                                    </div>
                                    <div class="d-flex align-items-center justify-content-between">
                                        <span style="color: var(--on-surface-variant);">Estimasi Antrean:</span>
                                        <span class="fw-semibold d-inline-flex align-items-center gap-1" style="color: {{ $simStatus === 'verified' ? 'var(--primary)' : 'var(--on-surface-variant)' }};">
                                            @if($simStatus === 'verified')
                                                <span class="material-symbols-outlined" style="font-size: 13px;">verified</span> Tim QC TripMate
                                            @elseif($simStatus === 'pending')
                                                <span class="material-symbols-outlined" style="font-size: 13px;">timer</span> 1–2 Jam Kerja
                                            @else
                                                Wajib diunggah
                                            @endif
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <!-- Card Action Buttons -->
                            <div class="row g-2 mt-3 pt-1">
                                <div class="col-6">
                                    <button type="button"
                                            class="btn w-100 d-inline-flex align-items-center justify-content-center gap-1 fw-semibold"
                                            style="height: 38px; background: var(--surface-container); color: var(--on-surface); border-radius: 8px; font-size: 12px;"
                                            onclick="openDocModal('Surat Izin Mengemudi (SIM A)', '{{ addslashes($maskedSim) }}', '{{ $simMeta['label'] }}', '{{ $user->sim_path ? route('customer.profile.documents.preview', 'sim') : '' }}', {{ str_ends_with(strtolower((string) $user->sim_path), '.pdf') ? 'true' : 'false' }})">
                                        <span class="material-symbols-outlined" style="font-size: 16px;">visibility</span>
                                        <span>Lihat Berkas</span>
                                    </button>
                                </div>
                                <div class="col-6">
                                    <button type="button"
                                            class="btn w-100 d-inline-flex align-items-center justify-content-center gap-1 fw-semibold text-white"
                                            style="height: 38px; background: var(--primary); border-radius: 8px; font-size: 12px;"
                                            onclick="openUploadModal('sim')">
                                        <span class="material-symbols-outlined" style="font-size: 16px;">cloud_upload</span>
                                        <span>{{ $user->sim_path ? 'Perbarui Berkas' : 'Unggah SIM A' }}</span>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Notice Card: Prosedur & Dokumen Tambahan -->
                <div class="p-3 rounded-3 d-flex flex-column flex-md-row align-items-start align-items-md-center justify-content-between gap-2" style="background: var(--surface-container);">
                    <div class="d-flex align-items-center gap-2">
                        <span class="material-symbols-outlined flex-shrink-0" style="color: var(--outline); font-size: 20px;">help_outline</span>
                        <p class="mb-0" style="font-size: 13px; color: var(--on-surface-variant);">
                            Butuh menyewa dengan driver kedua atau layanan sewa bulanan perusahaan? Anda dapat melampirkan NPWP atau Paspor saat serah terima BAST.
                        </p>
                    </div>
                    <button type="button" class="btn btn-link p-0 text-decoration-none fw-semibold flex-shrink-0 d-inline-flex align-items-center gap-1"
                            style="color: var(--primary); font-size: 12.5px;"
                            onclick="openUploadModal('sim')">
                        <span>Perbarui Dokumen</span>
                        <span class="material-symbols-outlined" style="font-size: 16px;">add</span>
                    </button>
                </div>
            </section>

            <!-- SECTION 2: INFORMASI PRIBADI -->
            <section class="acct-card p-4 p-md-4 d-flex flex-column gap-3">
                <div class="pb-1">
                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-2">
                        <div class="d-flex align-items-center gap-2">
                            <div class="rounded-2 d-flex align-items-center justify-content-center flex-shrink-0" style="width: 40px; height: 40px; background: rgba(0, 96, 69, 0.1); color: var(--primary);">
                                <span class="material-symbols-outlined" style="font-size: 24px;">person</span>
                            </div>
                            <h2 class="mb-0" style="font-family: var(--font-heading); font-size: 24px; font-weight: 700; color: var(--on-surface); letter-spacing: -0.015em;">
                                Informasi Pribadi
                            </h2>
                        </div>
                        <span class="acct-pill-verified">
                            <span class="material-symbols-outlined" style="font-size: 15px;">verified_user</span>
                            {{ $ktpStatus === 'verified' ? 'Data Terverifikasi BAST' : 'Data Penyewa BAST' }}
                        </span>
                    </div>
                    <p class="mb-0" style="font-size: 13px; color: var(--on-surface-variant); line-height: 1.6;">
                        Data identitas resmi penyewa sesuai KTP untuk keperluan pembuatan Berita Acara Serah Terima (BAST) dan polis asuransi all-risk.
                    </p>
                </div>

                <form id="profileForm" action="{{ route('customer.profile.update') }}" method="POST" class="d-flex flex-column gap-3">
                    @csrf
                    @method('PUT')

                    <div class="row g-3">
                        <!-- Field 1: Nama Lengkap -->
                        <div class="col-12 col-md-6">
                            <label for="nama_lengkap" class="form-label d-flex align-items-center justify-content-between mb-1.5" style="font-size: 13.5px; color: var(--on-surface);">
                                <span class="fw-semibold">Nama Lengkap (Sesuai KTP)</span>
                                <span style="font-size: 11px; color: var(--outline);">Wajib untuk Polis Asuransi</span>
                            </label>
                            <div class="acct-input-wrap">
                                <span class="material-symbols-outlined acct-input-icon">badge</span>
                                <input type="text" id="nama_lengkap" name="name" class="acct-input" required value="{{ old('name', $user->name) }}">
                            </div>
                        </div>

                        <!-- Field 2: NIK (KTP) -->
                        <div class="col-12 col-md-6">
                            <div class="d-flex align-items-center justify-content-between mb-1.5">
                                <label for="nik_ktp" class="form-label mb-0 fw-semibold" style="font-size: 13.5px; color: var(--on-surface);">
                                    Nomor Induk Kependudukan (NIK)
                                </label>
                                @if($ktpStatus === 'verified')
                                    <span class="acct-pill-verified" style="padding: 2px 8px;">
                                        <span class="material-symbols-outlined" style="font-size: 13px;">check_circle</span> Terverifikasi
                                    </span>
                                @endif
                            </div>
                            <div class="acct-input-wrap">
                                <span class="material-symbols-outlined acct-input-icon">fingerprint</span>
                                <input type="text" id="nik_ktp" name="nik" class="acct-input font-monospace"
                                       style="font-size: 13.5px;"
                                       placeholder="Masukkan 16 digit NIK sesuai KTP"
                                       value="{{ $ktpStatus === 'verified' ? $maskedNik : old('nik', $user->nik) }}"
                                       {{ $ktpStatus === 'verified' ? 'disabled' : '' }}>
                            </div>
                        </div>

                        <!-- Field 3: Email Akun -->
                        <div class="col-12 col-md-6">
                            <div class="d-flex align-items-center justify-content-between mb-1.5">
                                <label for="email" class="form-label mb-0 fw-semibold" style="font-size: 13.5px; color: var(--on-surface);">Email Akun</label>
                                <span class="d-inline-flex align-items-center gap-1 fw-medium" style="font-size: 11px; color: var(--primary);">
                                    <span class="material-symbols-outlined" style="font-size: 14px;">verified</span> Terverifikasi
                                </span>
                            </div>
                            <div class="acct-input-wrap">
                                <span class="material-symbols-outlined acct-input-icon">mail</span>
                                <input type="email" id="email" class="acct-input pe-5" disabled value="{{ $user->email }}">
                                <span class="material-symbols-outlined position-absolute" style="right: 12px; color: var(--primary); font-size: 18px;">check</span>
                            </div>
                        </div>

                        <!-- Field 4: Nomor Telepon / WhatsApp -->
                        <div class="col-12 col-md-6">
                            <label for="telepon" class="form-label d-flex align-items-center justify-content-between mb-1.5" style="font-size: 13.5px; color: var(--on-surface);">
                                <span class="fw-semibold">Nomor Telepon / WhatsApp</span>
                                <span style="font-size: 11px; color: var(--outline);">Notifikasi &amp; Koordinasi</span>
                            </label>
                            <div class="acct-input-wrap">
                                <span class="material-symbols-outlined acct-input-icon">call</span>
                                <input type="tel" id="telepon" name="phone" class="acct-input" required placeholder="0812-3456-7890" value="{{ old('phone', $user->phone) }}">
                            </div>
                        </div>

                        <!-- Field 5: Tanggal Lahir -->
                        <div class="col-12 col-md-6">
                            <label for="tgl_lahir" class="form-label mb-1.5 fw-semibold" style="font-size: 13.5px; color: var(--on-surface);">Tanggal Lahir</label>
                            <div class="acct-input-wrap">
                                <span class="material-symbols-outlined acct-input-icon">calendar_today</span>
                                <input type="date" id="tgl_lahir" name="birth_date" class="acct-input"
                                       value="{{ old('birth_date', $user->birth_date?->format('Y-m-d')) }}">
                            </div>
                        </div>

                        <!-- Field 6: Jenis Kelamin -->
                        <div class="col-12 col-md-6">
                            <label class="form-label mb-1.5 fw-semibold" style="font-size: 13.5px; color: var(--on-surface);">Jenis Kelamin</label>
                            @php $selectedGender = old('gender', $user->gender ?? 'laki-laki'); @endphp
                            <div class="row g-2">
                                <div class="col-6">
                                    <label class="acct-gender-label {{ $selectedGender === 'laki-laki' ? 'is-selected' : '' }}">
                                        <input type="radio" name="gender" value="laki-laki" {{ $selectedGender === 'laki-laki' ? 'checked' : '' }}
                                               style="width: 16px; height: 16px; accent-color: var(--primary-container);"
                                               onchange="updateGenderStyle()">
                                        <span>Laki-laki</span>
                                    </label>
                                </div>
                                <div class="col-6">
                                    <label class="acct-gender-label {{ $selectedGender === 'perempuan' ? 'is-selected' : '' }}">
                                        <input type="radio" name="gender" value="perempuan" {{ $selectedGender === 'perempuan' ? 'checked' : '' }}
                                               style="width: 16px; height: 16px; accent-color: var(--primary-container);"
                                               onchange="updateGenderStyle()">
                                        <span>Perempuan</span>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <!-- Field 7: Alamat Domisili KTP -->
                        <div class="col-12">
                            <label for="alamat" class="form-label mb-1.5 fw-semibold" style="font-size: 13.5px; color: var(--on-surface);">Alamat Domisili Sesuai KTP</label>
                            <textarea id="alamat" name="address" rows="2" class="acct-textarea" placeholder="Contoh: Jl. Margonda Raya No. 128, Kel. Kemiri Muka, Kec. Beji">{{ old('address', $user->address) }}</textarea>
                        </div>

                        <!-- Field 8: Kota, Provinsi, Kode Pos -->
                        <div class="col-12 col-md-4">
                            <label for="kota" class="form-label mb-1.5 fw-semibold" style="font-size: 13.5px; color: var(--on-surface);">Kota / Kabupaten</label>
                            <div class="acct-input-wrap">
                                <span class="material-symbols-outlined acct-input-icon">location_city</span>
                                <input type="text" id="kota" name="city" class="acct-input" placeholder="Kota Depok" value="{{ old('city', $user->city) }}">
                            </div>
                        </div>
                        <div class="col-12 col-md-4">
                            <label for="provinsi" class="form-label mb-1.5 fw-semibold" style="font-size: 13.5px; color: var(--on-surface);">Provinsi</label>
                            <div class="acct-input-wrap">
                                <span class="material-symbols-outlined acct-input-icon">map</span>
                                <input type="text" id="provinsi" name="province" class="acct-input" placeholder="Jawa Barat" value="{{ old('province', $user->province) }}">
                            </div>
                        </div>
                        <div class="col-12 col-md-4">
                            <label for="kodepos" class="form-label mb-1.5 fw-semibold" style="font-size: 13.5px; color: var(--on-surface);">Kode Pos</label>
                            <div class="acct-input-wrap">
                                <span class="material-symbols-outlined acct-input-icon">mark_as_unread</span>
                                <input type="text" id="kodepos" name="postal_code" class="acct-input" placeholder="16423" value="{{ old('postal_code', $user->postal_code) }}">
                            </div>
                        </div>
                    </div>

                    <!-- Audit Callout -->
                    <div class="p-3 rounded-3 d-flex align-items-center gap-2 border" style="background: var(--surface-container-low); border-color: rgba(190, 201, 194, 0.4) !important; font-size: 13px; color: var(--on-surface-variant);">
                        <span class="material-symbols-outlined flex-shrink-0" style="font-size: 18px; color: var(--primary);">security</span>
                        <span>Seluruh perubahan data pribadi akan dicatat pada sistem audit log TripMate demi keamanan polis dan verifikasi BAST.</span>
                    </div>

                    <!-- Form Action Buttons -->
                    <div class="d-flex flex-column flex-sm-row align-items-center justify-content-end gap-2 pt-1">
                        <button type="reset" class="btn w-100 w-sm-auto d-inline-flex align-items-center justify-content-center gap-1 fw-semibold"
                                style="height: 44px; padding: 0 20px; border-radius: 8px; border: 1px solid rgba(190, 201, 194, 0.8); color: var(--on-surface); font-size: 14px;">
                            <span class="material-symbols-outlined" style="font-size: 18px;">undo</span>
                            <span>Batal / Reset</span>
                        </button>
                        <button type="submit" class="btn w-100 w-sm-auto d-inline-flex align-items-center justify-content-center gap-2 fw-semibold text-white"
                                style="height: 44px; padding: 0 24px; border-radius: 8px; background: var(--primary-container); box-shadow: 0 2px 8px rgba(24, 122, 91, 0.2); font-size: 14px;">
                            <span class="material-symbols-outlined" style="font-size: 18px;">save</span>
                            <span>Simpan Perubahan</span>
                        </button>
                    </div>
                </form>
            </section>
        </div>

        <!-- SIDEBAR (Right Column ~33%) -->
        <aside class="col-12 col-lg-4">
            <div class="acct-sidebar-sticky d-flex flex-column gap-4">

                <!-- SIDEBAR CARD A: PROFILE OVERVIEW -->
                <div class="acct-card p-4 d-flex flex-column gap-3">
                    <div class="d-flex align-items-center justify-content-between">
                        <span class="text-uppercase fw-bold" style="font-size: 11px; letter-spacing: 0.06em; color: var(--outline);">Ringkasan Profil</span>
                        <span class="acct-pill-verified">
                            <span class="rounded-circle" style="width: 6px; height: 6px; background: var(--primary);"></span>
                            {{ $user->is_active ? 'Aktif' : 'Nonaktif' }}
                        </span>
                    </div>

                    <!-- Avatar & Identity Core -->
                    <div class="d-flex flex-column align-items-center text-center py-2">
                        <div class="position-relative mb-2">
                            @if($user->avatar_path)
                                <img src="{{ asset('storage/' . $user->avatar_path) }}" alt="{{ $user->name }}"
                                     class="rounded-circle object-fit-cover shadow-sm"
                                     style="width: 96px; height: 96px; border: 4px solid rgba(0, 96, 69, 0.12);">
                            @else
                                <div class="rounded-circle d-flex align-items-center justify-content-center text-white shadow-sm"
                                     style="width: 96px; height: 96px; background: var(--primary); font-family: var(--font-heading); font-size: 32px; font-weight: 700; border: 4px solid rgba(0, 96, 69, 0.12);">
                                    {{ $user->initials }}
                                </div>
                            @endif

                            <form id="avatarUploadForm" action="{{ route('customer.profile.avatar') }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                <input type="file" name="avatar" id="avatarInput" accept="image/*" class="d-none" onchange="document.getElementById('avatarUploadForm').submit()">
                                <button type="button" aria-label="Ubah Foto Profil"
                                        onclick="document.getElementById('avatarInput').click()"
                                        class="btn position-absolute bottom-0 end-0 rounded-circle shadow-sm d-flex align-items-center justify-content-center p-0"
                                        style="width: 32px; height: 32px; background: var(--surface-container-lowest); color: var(--on-surface); border: 1px solid var(--border-subtle);">
                                    <span class="material-symbols-outlined" style="font-size: 16px;">photo_camera</span>
                                </button>
                            </form>
                        </div>

                        <div class="d-flex align-items-center justify-content-center gap-1 mt-1">
                            <h3 class="mb-0" style="font-family: var(--font-heading); font-size: 20px; font-weight: 700; color: var(--on-surface);">
                                {{ $user->name }}
                            </h3>
                            @if($user->isIdentityVerified())
                                <span class="material-symbols-outlined" style="color: var(--primary); font-size: 18px;" title="Customer Terverifikasi">verified</span>
                            @endif
                        </div>
                        <span class="fw-semibold mt-1" style="font-size: 11.5px; color: var(--primary);">
                            {{ $user->isIdentityVerified() ? 'Customer Terverifikasi' : 'Member TripMate' }}
                        </span>
                    </div>

                    <!-- Contact & Join Info Strip -->
                    <div class="d-flex flex-column gap-2">
                        <div class="d-flex align-items-center justify-content-between px-3 py-2 rounded-2" style="background: var(--surface-container-low);">
                            <span class="d-inline-flex align-items-center gap-1.5" style="font-size: 13px; color: var(--on-surface-variant);">
                                <span class="material-symbols-outlined" style="font-size: 16px; color: var(--outline);">mail</span>
                                Email
                            </span>
                            <span class="font-monospace fw-medium text-truncate" style="font-size: 11.5px; color: var(--on-surface); max-width: 165px;">{{ $user->email }}</span>
                        </div>
                        <div class="d-flex align-items-center justify-content-between px-3 py-2 rounded-2" style="background: var(--surface-container-low);">
                            <span class="d-inline-flex align-items-center gap-1.5" style="font-size: 13px; color: var(--on-surface-variant);">
                                <span class="material-symbols-outlined" style="font-size: 16px; color: var(--outline);">smartphone</span>
                                Telepon
                            </span>
                            <span class="font-monospace fw-medium" style="font-size: 11.5px; color: var(--on-surface);">{{ $user->phone ?: '—' }}</span>
                        </div>
                        <div class="d-flex align-items-center justify-content-between px-3 py-2 rounded-2" style="background: var(--surface-container-low);">
                            <span class="d-inline-flex align-items-center gap-1.5" style="font-size: 13px; color: var(--on-surface-variant);">
                                <span class="material-symbols-outlined" style="font-size: 16px; color: var(--outline);">calendar_month</span>
                                Bergabung
                            </span>
                            <span class="fw-medium" style="font-size: 11.5px; color: var(--on-surface);">{{ $user->created_at?->translatedFormat('F Y') }}</span>
                        </div>
                    </div>

                    <button type="button"
                            class="btn w-100 d-inline-flex align-items-center justify-content-center gap-2 fw-semibold"
                            style="height: 44px; background: var(--surface-container); color: var(--on-surface); border-radius: 8px; font-size: 14px;"
                            onclick="document.getElementById('nama_lengkap').focus()">
                        <span class="material-symbols-outlined" style="font-size: 18px;">edit</span>
                        <span>Ubah Data Profil</span>
                    </button>
                </div>

                <!-- SIDEBAR CARD B: KEAMANAN AKUN (PASSWORD) -->
                <div class="acct-card p-4 d-flex flex-column gap-3">
                    <div>
                        <div class="d-flex align-items-center gap-2 mb-1">
                            <span class="material-symbols-outlined" style="color: var(--primary); font-size: 20px;">lock_reset</span>
                            <h3 class="mb-0" style="font-family: var(--font-heading); font-size: 20px; font-weight: 700; color: var(--on-surface);">Keamanan Akun</h3>
                        </div>
                        <p class="mb-0" style="font-size: 13px; color: var(--on-surface-variant);">
                            Perbarui kata sandi akun Anda secara berkala demi privasi reservasi.
                        </p>
                    </div>

                    <form id="securityForm" action="{{ route('customer.profile.password') }}" method="POST" class="d-flex flex-column gap-3">
                        @csrf
                        @method('PUT')

                        <!-- Readonly Authenticated Identifier -->
                        <div>
                            <label class="form-label mb-1" style="font-size: 11px; color: var(--on-surface-variant); font-weight: 600;">Email Terdaftar</label>
                            <div class="d-flex align-items-center justify-content-between px-3 rounded-2" style="height: 42px; background: var(--surface-container-low);">
                                <span class="font-monospace text-truncate" style="font-size: 12.5px; color: var(--on-surface);">{{ $user->email }}</span>
                                <span class="d-inline-flex align-items-center gap-1 fw-semibold" style="font-size: 11px; color: var(--primary);">
                                    <span class="material-symbols-outlined" style="font-size: 14px;">verified</span> Terverifikasi
                                </span>
                            </div>
                        </div>

                        <!-- Kata Sandi Saat Ini -->
                        <div>
                            <label for="current_password" class="form-label mb-1 fw-semibold" style="font-size: 12px; color: var(--on-surface);">Kata Sandi Saat Ini</label>
                            <div class="acct-input-wrap">
                                <input type="password" id="current_password" name="current_password" class="acct-input" style="padding-left: 14px; padding-right: 40px;" placeholder="••••••••" required>
                                <button type="button" class="btn p-0 position-absolute border-0 bg-transparent" style="right: 12px; color: var(--outline);" onclick="togglePasswordVisibility('current_password', 'eyeIcon0')">
                                    <span class="material-symbols-outlined" style="font-size: 18px;" id="eyeIcon0">visibility</span>
                                </button>
                            </div>
                        </div>

                        <!-- Kata Sandi Baru -->
                        <div>
                            <label for="new_password" class="form-label mb-1 fw-semibold" style="font-size: 12px; color: var(--on-surface);">Kata Sandi Baru</label>
                            <div class="acct-input-wrap">
                                <input type="password" id="new_password" name="password" class="acct-input" style="padding-left: 14px; padding-right: 40px;" placeholder="••••••••" required minlength="8">
                                <button type="button" class="btn p-0 position-absolute border-0 bg-transparent" style="right: 12px; color: var(--outline);" onclick="togglePasswordVisibility('new_password', 'eyeIcon1')">
                                    <span class="material-symbols-outlined" style="font-size: 18px;" id="eyeIcon1">visibility</span>
                                </button>
                            </div>
                            <span class="d-block mt-1" style="font-size: 11px; color: var(--outline);">Min. 8 karakter kombinasi huruf &amp; angka</span>
                        </div>

                        <!-- Konfirmasi Kata Sandi Baru -->
                        <div>
                            <label for="confirm_password" class="form-label mb-1 fw-semibold" style="font-size: 12px; color: var(--on-surface);">Konfirmasi Kata Sandi</label>
                            <div class="acct-input-wrap">
                                <input type="password" id="confirm_password" name="password_confirmation" class="acct-input" style="padding-left: 14px; padding-right: 40px;" placeholder="••••••••" required minlength="8">
                                <button type="button" class="btn p-0 position-absolute border-0 bg-transparent" style="right: 12px; color: var(--outline);" onclick="togglePasswordVisibility('confirm_password', 'eyeIcon2')">
                                    <span class="material-symbols-outlined" style="font-size: 18px;" id="eyeIcon2">visibility</span>
                                </button>
                            </div>
                        </div>

                        <button type="submit" class="btn w-100 d-inline-flex align-items-center justify-content-center gap-2 fw-semibold text-white"
                                style="height: 44px; border-radius: 8px; background: var(--primary-container); box-shadow: 0 2px 8px rgba(24, 122, 91, 0.2); font-size: 14px;">
                            <span class="material-symbols-outlined" style="font-size: 18px;">key</span>
                            <span>Simpan Password Baru</span>
                        </button>

                        <span class="text-center" style="font-size: 11px; color: var(--outline); line-height: 1.55;">
                            Password lama Anda dienkripsi end-to-end dan tidak ditampilkan dalam teks biasa demi standar keamanan.
                        </span>
                    </form>
                </div>

                <!-- SIDEBAR CARD C: PREFERENSI AKUN -->
                <div class="acct-card p-4 d-flex flex-column gap-3">
                    <div class="d-flex align-items-center gap-2">
                        <span class="material-symbols-outlined" style="color: var(--primary); font-size: 20px;">tune</span>
                        <h3 class="mb-0" style="font-family: var(--font-heading); font-size: 20px; font-weight: 700; color: var(--on-surface);">Preferensi Akun</h3>
                    </div>

                    <form id="preferencesForm" action="{{ route('customer.profile.preferences') }}" method="POST" class="d-flex flex-column gap-3">
                        @csrf
                        @method('PUT')

                        <div>
                            <label for="select_lang" class="form-label mb-1 fw-semibold" style="font-size: 12px; color: var(--on-surface);">Bahasa Antarmuka</label>
                            <div class="acct-input-wrap">
                                <span class="material-symbols-outlined acct-input-icon" style="font-size: 18px;">translate</span>
                                <select id="select_lang" name="preferred_language" class="form-select acct-input" style="font-size: 13.5px;" onchange="document.getElementById('preferencesForm').submit()">
                                    <option value="id" {{ ($user->preferred_language ?? 'id') === 'id' ? 'selected' : '' }}>Bahasa Indonesia (ID)</option>
                                    <option value="en" {{ ($user->preferred_language ?? 'id') === 'en' ? 'selected' : '' }}>English (US)</option>
                                </select>
                            </div>
                        </div>

                        <div>
                            <label for="select_timezone" class="form-label mb-1 fw-semibold" style="font-size: 12px; color: var(--on-surface);">Zona Waktu Operasional</label>
                            <div class="acct-input-wrap">
                                <span class="material-symbols-outlined acct-input-icon" style="font-size: 18px;">schedule</span>
                                <select id="select_timezone" name="preferred_timezone" class="form-select acct-input" style="font-size: 13.5px;" onchange="document.getElementById('preferencesForm').submit()">
                                    <option value="WIB" {{ ($user->preferred_timezone ?? 'WIB') === 'WIB' ? 'selected' : '' }}>WIB - Waktu Indonesia Barat (UTC+7)</option>
                                    <option value="WITA" {{ ($user->preferred_timezone ?? 'WIB') === 'WITA' ? 'selected' : '' }}>WITA - Waktu Indonesia Tengah (UTC+8)</option>
                                    <option value="WIT" {{ ($user->preferred_timezone ?? 'WIB') === 'WIT' ? 'selected' : '' }}>WIT - Waktu Indonesia Timur (UTC+9)</option>
                                </select>
                            </div>
                        </div>

                        <div class="d-flex align-items-center justify-content-between pt-1" style="font-size: 11px; color: var(--on-surface-variant);">
                            <span class="d-inline-flex align-items-center gap-1">
                                <span class="material-symbols-outlined" style="font-size: 14px;">lock</span> Data Terenkripsi
                            </span>
                            <span class="fw-semibold" style="color: var(--primary);">Tersimpan Otomatis</span>
                        </div>
                    </form>
                </div>

            </div>
        </aside>
    </div>
</div>

<!-- Document Preview Modal (Bootstrap 5) -->
<div class="modal fade" id="documentPreviewModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 p-3" style="background: var(--surface-container-lowest); box-shadow: 0 24px 48px rgba(23,25,28,0.14);">
            <div class="modal-header border-0 pb-2">
                <div class="d-flex align-items-center gap-2">
                    <span class="material-symbols-outlined" style="color: var(--primary); font-size: 22px;">verified</span>
                    <h5 class="modal-title mb-0" id="modalDocTitle" style="font-family: var(--font-heading); font-weight: 700; color: var(--on-surface);">Detail Pratinjau Dokumen</h5>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="rounded-3 p-4 d-flex flex-column align-items-center justify-content-center text-center" style="background: var(--surface-container-high); min-height: 220px;">
                    <img id="modalDocImage" src="" alt="Pratinjau Dokumen" class="img-fluid rounded-2 mb-3 d-none" style="max-height: 240px; object-fit: contain;">
                    <a id="modalDocPdfLink" href="#" target="_blank" class="btn btn-sm fw-semibold text-white mb-3 d-none" style="background: var(--primary); border-radius: 8px;">
                        <span class="material-symbols-outlined align-middle me-1" style="font-size: 16px;">picture_as_pdf</span>
                        Buka Berkas PDF di Tab Baru
                    </a>
                    <span id="modalDocFallbackIcon" class="material-symbols-outlined mb-2" style="font-size: 64px; color: rgba(0, 96, 69, 0.4);">document_scanner</span>
                    <span id="modalDocNumber" class="font-monospace fw-bold" style="font-size: 16px; color: var(--on-surface); letter-spacing: 0.06em;">—</span>
                    <span style="font-size: 13px; color: var(--on-surface-variant);" class="mt-1">Pemilik: {{ $user->name }}</span>
                    <div class="mt-3 d-inline-flex align-items-center gap-1 px-3 py-1 rounded-pill" style="background: var(--surface-container); font-size: 11px; color: var(--on-surface);">
                        <span class="material-symbols-outlined" style="font-size: 15px; color: var(--primary);">security</span>
                        Watermark TripMate Verification Safe
                    </div>
                </div>
            </div>
            <div class="modal-footer border-0 d-flex align-items-center justify-content-between pt-2">
                <span id="modalDocStatus" class="fw-semibold" style="font-size: 12px; color: var(--primary);">Status: —</span>
                <button type="button" class="btn fw-semibold text-white" data-bs-dismiss="modal"
                        style="background: var(--primary-container); border-radius: 8px; padding: 8px 18px; font-size: 13.5px;">
                    Tutup Pratinjau
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Document Upload Modal (Bootstrap 5) -->
<div class="modal fade" id="documentUploadModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 p-3" style="background: var(--surface-container-lowest); box-shadow: 0 24px 48px rgba(23,25,28,0.14);">
            <div class="modal-header border-0 pb-2">
                <div class="d-flex align-items-center gap-2">
                    <span class="material-symbols-outlined" style="color: var(--primary); font-size: 22px;">cloud_upload</span>
                    <h5 class="modal-title mb-0" id="uploadModalTitle" style="font-family: var(--font-heading); font-weight: 700; color: var(--on-surface);">Unggah Dokumen Identitas</h5>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('customer.profile.documents') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="type" id="uploadDocType" value="ktp">
                <div class="modal-body d-flex flex-column gap-3">
                    <div id="ktpExtraFields">
                        <label for="upload_nik" class="form-label fw-semibold" style="font-size: 13px;">Nomor NIK (16 Digit)</label>
                        <input type="text" id="upload_nik" name="nik" class="form-control" value="{{ old('nik', $user->nik) }}" placeholder="Contoh: 3273041708940002">
                    </div>

                    <div id="simExtraFields" class="d-none">
                        <div class="mb-2">
                            <label for="upload_sim_number" class="form-label fw-semibold" style="font-size: 13px;">Nomor SIM A</label>
                            <input type="text" id="upload_sim_number" name="sim_number" class="form-control" value="{{ old('sim_number', $user->sim_number) }}" placeholder="Contoh: 940218040001">
                        </div>
                        <div>
                            <label for="upload_sim_expiry" class="form-label fw-semibold" style="font-size: 13px;">Masa Berlaku SIM A</label>
                            <input type="date" id="upload_sim_expiry" name="sim_expiry" class="form-control" value="{{ old('sim_expiry', $user->sim_expiry?->format('Y-m-d')) }}">
                        </div>
                    </div>

                    <div>
                        <label for="document_file" class="form-label fw-semibold" style="font-size: 13px;">Pilih Berkas (JPG, PNG, atau PDF maks. 4 MB) <span class="text-danger">*</span></label>
                        <input type="file" id="document_file" name="document_file" class="form-control" accept=".jpg,.jpeg,.png,.pdf" required>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-2">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn text-white fw-semibold" style="background: var(--primary); border-radius: 8px;">
                        Unggah &amp; Kirim Verifikasi
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function togglePasswordVisibility(inputId, iconId) {
    const input = document.getElementById(inputId);
    const icon = document.getElementById(iconId);
    if (input.type === 'password') {
        input.type = 'text';
        icon.textContent = 'visibility_off';
    } else {
        input.type = 'password';
        icon.textContent = 'visibility';
    }
}

function updateGenderStyle() {
    document.querySelectorAll('.acct-gender-label').forEach(function (label) {
        const radio = label.querySelector('input[type="radio"]');
        if (radio && radio.checked) {
            label.classList.add('is-selected');
        } else {
            label.classList.remove('is-selected');
        }
    });
}

function openDocModal(title, docNumber, status, previewUrl, isPdf) {
    document.getElementById('modalDocTitle').textContent = title;
    document.getElementById('modalDocNumber').textContent = docNumber;
    document.getElementById('modalDocStatus').textContent = 'Status: ' + status;

    const img = document.getElementById('modalDocImage');
    const pdfLink = document.getElementById('modalDocPdfLink');
    const fallbackIcon = document.getElementById('modalDocFallbackIcon');

    img.classList.add('d-none');
    pdfLink.classList.add('d-none');
    fallbackIcon.classList.remove('d-none');

    if (previewUrl && isPdf) {
        pdfLink.href = previewUrl;
        pdfLink.classList.remove('d-none');
    } else if (previewUrl) {
        img.src = previewUrl;
        img.classList.remove('d-none');
        fallbackIcon.classList.add('d-none');
    } else {
        img.src = '';
    }

    const modal = new bootstrap.Modal(document.getElementById('documentPreviewModal'));
    modal.show();
}

function openUploadModal(type) {
    document.getElementById('uploadDocType').value = type;
    const title = type === 'ktp' ? 'Unggah KTP Elektronik' : 'Unggah SIM A (Mobil Pribadi)';
    document.getElementById('uploadModalTitle').textContent = title;

    const ktpFields = document.getElementById('ktpExtraFields');
    const simFields = document.getElementById('simExtraFields');

    if (type === 'ktp') {
        ktpFields.classList.remove('d-none');
        simFields.classList.add('d-none');
    } else {
        ktpFields.classList.add('d-none');
        simFields.classList.remove('d-none');
    }

    const modal = new bootstrap.Modal(document.getElementById('documentUploadModal'));
    modal.show();
}
</script>
@endpush
