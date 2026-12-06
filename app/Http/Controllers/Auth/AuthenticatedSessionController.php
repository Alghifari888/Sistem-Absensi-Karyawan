<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    public function create(): View
    {
        return view('auth.login');
    }

    public function store(LoginRequest $request): Response|RedirectResponse
    {
        $request->authenticate();

        $user = $request->user();

        // Blokir login jika akun sudah dinonaktifkan admin
        if (! $user->is_active) {
            Auth::guard('web')->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return back()->withErrors([
                'email' => 'Akun Anda telah dinonaktifkan. Silakan hubungi admin untuk informasi lebih lanjut.',
            ])->onlyInput('email');
        }

        $request->session()->regenerate();

        $defaultUrl = route('dashboard');

        if ($user->isAdmin()) {
            $defaultUrl = route('admin.dashboard');
        } elseif ($user->isAtasan()) {
            $defaultUrl = route('atasan.dashboard');
        } elseif ($user->isKaryawan()) {
            $defaultUrl = route('karyawan.dashboard');
        }

        $targetUrl = redirect()->intended($defaultUrl)->getTargetUrl();

        return redirect()->to($targetUrl)->with('login_success', 'Login Berhasil!');
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}