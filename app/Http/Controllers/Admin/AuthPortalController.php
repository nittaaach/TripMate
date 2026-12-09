<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminActivityLog;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Password;
use Illuminate\View\View;

class AuthPortalController extends Controller
{
    public function portal(): View|RedirectResponse
    {
        if (Auth::check() && (Auth::user()->isAdmin() || Auth::user()->isStaff())) {
            return redirect()->route('admin.dashboard');
        }

        return view('admin.auth.portal');
    }

    public function showLogin(): View|RedirectResponse
    {
        if (Auth::check() && (Auth::user()->isAdmin() || Auth::user()->isStaff())) {
            return redirect()->route('admin.dashboard');
        }

        return view('admin.auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'password.required' => 'Password wajib diisi.',
        ]);

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()->withErrors([
                'email' => 'Email atau password administrator/staff tidak valid.',
            ])->onlyInput('email');
        }

        /** @var User $user */
        $user = Auth::user();

        if (! $user->isAdmin() && ! $user->isStaff()) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return back()->withErrors([
                'email' => 'Akun pelanggan tidak dapat masuk melalui Admin Portal. Silakan gunakan halaman login pelanggan.',
            ])->onlyInput('email');
        }

        if ($user->is_active === false) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return back()->withErrors([
                'email' => 'Akun Anda sedang dinonaktifkan oleh administrator.',
            ])->onlyInput('email');
        }

        $request->session()->regenerate();
        $user->forceFill(['last_active_at' => now()])->save();
        AdminActivityLog::record($user, 'Login Admin Portal', 'Autentikasi', 'Masuk ke panel operasional melalui Admin Portal.');

        return redirect()->intended(route('admin.dashboard'));
    }

    public function showForgotPassword(): View
    {
        return view('admin.auth.forgot-password');
    }

    public function sendResetLink(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email'],
        ], [
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
        ]);

        $user = User::where('email', $validated['email'])
            ->whereIn('role', ['admin', 'staff'])
            ->first();

        if ($user) {
            try {
                Password::broker()->sendResetLink(['email' => $user->email]);
            } catch (\Throwable) {
                // Fallback gracefully when mail transport is not configured in local environment
            }
        }

        return back()->with('status', 'Jika email terdaftar sebagai Admin/Staff TripMate, tautan reset password telah dikirim ke kotak masuk Anda.');
    }
}
