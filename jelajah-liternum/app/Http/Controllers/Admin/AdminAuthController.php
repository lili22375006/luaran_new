<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AdminAuthController extends Controller
{
    public function showLogin(): View|RedirectResponse
    {
        if (Auth::check()) {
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
            'email.required' => 'Mohon masukkan email admin.',
            'email.email' => 'Format email tidak valid.',
            'password.required' => 'Mohon masukkan kata sandi.',
        ]);

        $remember = $request->boolean('remember');

        if (! Auth::attempt($credentials, $remember)) {
            return back()
                ->withInput($request->only('email', 'remember'))
                ->withErrors(['email' => 'Email atau kata sandi admin tidak sesuai.']);
        }

        $request->session()->regenerate();

        return redirect()->route('admin.dashboard')->with('toast', [
            'type' => 'success',
            'message' => 'Selamat datang di Panel Admin, ' . Auth::user()->name . '!',
        ]);
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login')->with('toast', [
            'type' => 'info',
            'message' => 'Anda telah keluar dari Panel Admin.',
        ]);
    }
}
