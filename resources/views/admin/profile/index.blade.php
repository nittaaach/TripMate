@extends('layouts.admin')

@section('title', 'Profil Akun — TripMate Automotive Admin')
@section('page_title', 'Profil Akun')
@section('page_subtitle', 'Kelola informasi pribadi, foto profil, dan keamanan akun Anda')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-12 gap-4 items-start">
    <!-- Left Column (8 cols): Informasi Pribadi + Keamanan Akun -->
    <div class="lg:col-span-8 space-y-4">
        <!-- Card 1: Informasi Pribadi -->
        <section class="tm-card p-6">
            <div class="pb-4 mb-5 border-b border-card-border">
                <h2 class="font-headline font-bold text-lg text-text-primary">Informasi Pribadi</h2>
                <p class="text-xs text-text-secondary mt-0.5">Perbarui detail kontak dan identitas akun operasional Anda.</p>
            </div>

            <form action="{{ route('admin.profile.update') }}" method="POST" class="space-y-5">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="sm:col-span-2">
                        <label for="name" class="tm-label">Nama Lengkap</label>
                        <input id="name" name="name" type="text" value="{{ old('name', $user->name) }}" required class="tm-input h-11">
                    </div>

                    <div>
                        <label for="email" class="tm-label">Alamat Email</label>
                        <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" required class="tm-input h-11">
                    </div>

                    <div>
                        <label for="phone" class="tm-label">Nomor Telepon</label>
                        <input id="phone" name="phone" type="tel" value="{{ old('phone', $user->phone) }}" placeholder="+62 812-3456-7890" class="tm-input h-11">
                    </div>

                    <div>
                        <label for="job_title" class="tm-label">Jabatan</label>
                        <input id="job_title" name="job_title" type="text" value="{{ old('job_title', $user->job_title) }}" placeholder="Contoh: Senior Ops Manager" class="tm-input h-11">
                    </div>

                    <div>
                        <label for="department" class="tm-label">Departemen / Area</label>
                        <input id="department" name="department" type="text" value="{{ old('department', $user->department) }}" placeholder="Contoh: Operasional & Serah Terima" class="tm-input h-11">
                    </div>

                    <div>
                        <label class="tm-label">Role Sistem</label>
                        <input type="text" value="{{ $user->role->label() }}" disabled class="tm-input h-11 bg-app-bg text-text-secondary cursor-not-allowed">
                    </div>

                    <div>
                        <label class="tm-label">ID Staff / Admin</label>
                        <input type="text" value="{{ $user->staff_code_formatted }}" disabled class="tm-input h-11 bg-app-bg text-text-secondary cursor-not-allowed">
                    </div>
                </div>

                <div class="flex items-center justify-end gap-3 pt-2 border-t border-card-border">
                    <button type="reset" class="tm-btn-secondary">Batal</button>
                    <button type="submit" class="tm-btn-primary">
                        <span class="material-symbols-outlined text-[18px]">save</span>
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </section>

        <!-- Card 2: Keamanan Akun -->
        <section class="tm-card p-6">
            <div class="pb-4 mb-5 border-b border-card-border">
                <h2 class="font-headline font-bold text-lg text-text-primary">Keamanan Akun</h2>
                <p class="text-xs text-text-secondary mt-0.5">Ubah password secara berkala untuk menjaga keamanan akses operasional.</p>
            </div>

            <form action="{{ route('admin.profile.password') }}" method="POST" class="space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label for="current_password" class="tm-label">Password Saat Ini</label>
                    <input id="current_password" name="current_password" type="password" required placeholder="Masukkan password saat ini" class="tm-input h-11">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="password" class="tm-label">Password Baru</label>
                        <input id="password" name="password" type="password" required placeholder="Minimal 8 karakter" class="tm-input h-11">
                    </div>
                    <div>
                        <label for="password_confirmation" class="tm-label">Konfirmasi Password Baru</label>
                        <input id="password_confirmation" name="password_confirmation" type="password" required placeholder="Ulangi password baru" class="tm-input h-11">
                    </div>
                </div>

                <div class="flex items-center justify-end pt-2 border-t border-card-border">
                    <button type="submit" class="tm-btn-primary">
                        <span class="material-symbols-outlined text-[18px]">lock_reset</span>
                        Perbarui Password
                    </button>
                </div>
            </form>
        </section>
    </div>

    <!-- Right Column (4 cols): Profile Card + Activity + Sessions -->
    <div class="lg:col-span-4 space-y-4">
        <!-- Profile Summary & Avatar Upload -->
        <section class="tm-card p-6 text-center">
            <div class="relative w-20 h-20 mx-auto rounded-full bg-primary-subtle border-2 border-[#BFE3D5] text-primary font-headline font-bold text-2xl flex items-center justify-center overflow-hidden">
                @if($user->avatar_url)
                    <img src="{{ $user->avatar_url }}" alt="{{ $user->name }}" class="w-full h-full object-cover">
                @else
                    {{ $user->initials }}
                @endif
            </div>
            <h3 class="font-headline font-bold text-lg text-text-primary mt-3">{{ $user->name }}</h3>
            <p class="text-xs text-text-secondary">{{ $user->job_title ?: $user->role->label() }}</p>
            <div class="mt-2.5 flex items-center justify-center gap-2">
                <x-admin.status-badge tone="emerald" dot>{{ $user->role->label() }}</x-admin.status-badge>
                <span class="text-[11px] font-mono font-semibold text-text-secondary bg-app-bg px-2 py-0.5 rounded">{{ $user->staff_code_formatted }}</span>
            </div>

            <form action="{{ route('admin.profile.avatar') }}" method="POST" enctype="multipart/form-data" class="mt-5">
                @csrf
                <label class="tm-btn-secondary w-full cursor-pointer text-xs">
                    <span class="material-symbols-outlined text-[16px]">photo_camera</span>
                    Ubah Foto Profil
                    <input type="file" name="avatar" accept="image/*" class="hidden" onchange="this.form.submit()">
                </label>
            </form>

            <form action="{{ route('logout') }}" method="POST" class="mt-2.5">
                @csrf
                <button type="submit" class="w-full py-2 px-4 rounded-lg border border-[#FECACA] bg-danger-bg text-[#991B1B] text-xs font-semibold hover:bg-red-100 flex items-center justify-center gap-1.5 transition-colors">
                    <span class="material-symbols-outlined text-[16px]">logout</span>
                    Logout dari Akun
                </button>
            </form>
        </section>

        <!-- Aktivitas Akun -->
        <section class="tm-card p-5">
            <h3 class="font-headline font-bold text-sm text-text-primary mb-3.5 flex items-center gap-2">
                <span class="material-symbols-outlined text-[18px] text-primary">history</span>
                Aktivitas Akun Terbaru
            </h3>
            @if($activities->isEmpty())
                <p class="text-xs text-text-secondary">Belum ada catatan aktivitas terbaru.</p>
            @else
                <ul class="space-y-3">
                    @foreach($activities as $act)
                        <li class="flex items-start gap-2.5 text-xs">
                            <span class="w-2 h-2 rounded-full bg-primary mt-1.5 shrink-0"></span>
                            <div class="min-w-0">
                                <div class="font-semibold text-text-primary">{{ $act->action }}</div>
                                @if($act->description)
                                    <div class="text-text-secondary text-[11px] leading-snug">{{ $act->description }}</div>
                                @endif
                                <div class="text-[10.5px] text-text-secondary mt-0.5">{{ $act->created_at->diffForHumans() }}</div>
                            </div>
                        </li>
                    @endforeach
                </ul>
            @endif
        </section>

        <!-- Sesi Login -->
        <section class="tm-card p-5">
            <h3 class="font-headline font-bold text-sm text-text-primary mb-3.5 flex items-center gap-2">
                <span class="material-symbols-outlined text-[18px] text-primary">devices</span>
                Sesi Login Aktif
            </h3>
            <div class="space-y-2.5">
                @forelse($sessions as $session)
                    <div class="p-3 rounded-lg bg-app-bg border border-card-border text-xs">
                        <div class="flex items-center justify-between gap-2">
                            <span class="font-semibold text-text-primary truncate">{{ $session->ip_address ?: '127.0.0.1' }}</span>
                            @if($session->id === session()->getId())
                                <x-admin.status-badge tone="emerald">Perangkat Ini</x-admin.status-badge>
                            @endif
                        </div>
                        <div class="text-[11px] text-text-secondary truncate mt-1">{{ \Illuminate\Support\Str::limit($session->user_agent, 48) }}</div>
                        <div class="text-[10.5px] text-text-secondary mt-0.5">
                            Aktif {{ \Carbon\Carbon::createFromTimestamp($session->last_activity)->diffForHumans() }}
                        </div>
                    </div>
                @empty
                    <div class="p-3 rounded-lg bg-app-bg border border-card-border text-xs">
                        <div class="flex items-center justify-between">
                            <span class="font-semibold text-text-primary">{{ request()->ip() }}</span>
                            <x-admin.status-badge tone="emerald">Sesi Aktif</x-admin.status-badge>
                        </div>
                        <div class="text-[11px] text-text-secondary mt-1">Login saat ini aktif di browser Anda.</div>
                    </div>
                @endforelse
            </div>
        </section>
    </div>
</div>
@endsection
