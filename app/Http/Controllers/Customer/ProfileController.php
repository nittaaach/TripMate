<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ProfileController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        return view('customer.profile.index', compact('user'));
    }

    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'phone' => ['required', 'string', 'max:25'],
            'nik' => ['nullable', 'string', 'max:32'],
            'birth_date' => ['nullable', 'date', 'before:today'],
            'gender' => ['nullable', 'in:laki-laki,perempuan'],
            'address' => ['nullable', 'string', 'max:500'],
            'city' => ['nullable', 'string', 'max:100'],
            'province' => ['nullable', 'string', 'max:100'],
            'postal_code' => ['nullable', 'string', 'max:15'],
        ]);

        // Prevent overwriting NIK once KTP has been verified
        if ($user->ktp_status === 'verified') {
            unset($validated['nik']);
        }

        $user->update($validated);

        return redirect()->route('customer.profile')
            ->with('success', 'Perubahan data profil berhasil disimpan ke sistem TripMate.');
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'string', Password::min(8), 'confirmed'],
        ], [
            'current_password.current_password' => 'Kata sandi saat ini tidak sesuai.',
            'password.confirmed' => 'Konfirmasi kata sandi baru tidak cocok.',
            'password.min' => 'Kata sandi baru minimal harus 8 karakter.',
        ]);

        $request->user()->update([
            'password' => Hash::make($validated['password']),
        ]);

        return redirect()->route('customer.profile')
            ->with('success', 'Kata sandi baru berhasil diperbarui.');
    }

    public function updateAvatar(Request $request): RedirectResponse
    {
        $request->validate([
            'avatar' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $user = $request->user();

        if ($user->avatar_path) {
            Storage::disk('public')->delete($user->avatar_path);
        }

        $path = $request->file('avatar')->store('avatars', 'public');

        $user->update([
            'avatar_path' => $path,
        ]);

        return redirect()->route('customer.profile')
            ->with('success', 'Foto profil berhasil diperbarui.');
    }

    public function updateDocument(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'type' => ['required', 'in:ktp,sim'],
            'document_file' => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:4096'],
            'nik' => ['nullable', 'string', 'max:32'],
            'sim_number' => ['nullable', 'string', 'max:32'],
            'sim_expiry' => ['nullable', 'date', 'after:today'],
        ]);

        $user = $request->user();
        $type = $validated['type'];
        $path = $request->file('document_file')->store('identity-documents/' . $user->id, 'local');

        if ($type === 'ktp') {
            if ($user->ktp_path) {
                Storage::disk('local')->delete($user->ktp_path);
            }

            $user->update([
                'nik' => $validated['nik'] ?? $user->nik,
                'ktp_path' => $path,
                'ktp_status' => 'pending',
                'ktp_uploaded_at' => now(),
                'ktp_verified_at' => null,
            ]);

            $msg = 'Berkas KTP Elektronik berhasil diunggah dan masuk antrean verifikasi.';
        } else {
            if ($user->sim_path) {
                Storage::disk('local')->delete($user->sim_path);
            }

            $user->update([
                'sim_number' => $validated['sim_number'] ?? $user->sim_number,
                'sim_expiry' => $validated['sim_expiry'] ?? $user->sim_expiry,
                'sim_path' => $path,
                'sim_status' => 'pending',
                'sim_uploaded_at' => now(),
                'sim_verified_at' => null,
            ]);

            $msg = 'Berkas SIM A berhasil diunggah dan sedang ditinjau oleh Tim QC.';
        }

        return redirect()->to(route('customer.profile') . '#dokumen-identitas')
            ->with('success', $msg);
    }

    public function previewDocument(Request $request, string $type): StreamedResponse
    {
        $user = $request->user();

        abort_unless(in_array($type, ['ktp', 'sim'], true), 404);

        $path = $type === 'ktp' ? $user->ktp_path : $user->sim_path;
        abort_if(empty($path) || !Storage::disk('local')->exists($path), 404);

        return Storage::disk('local')->response($path);
    }

    public function updatePreferences(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'preferred_language' => ['required', 'in:id,en'],
            'preferred_timezone' => ['required', 'in:WIB,WITA,WIT'],
        ]);

        $request->user()->update($validated);

        return redirect()->route('customer.profile')
            ->with('success', 'Preferensi akun berhasil disimpan.');
    }
}
