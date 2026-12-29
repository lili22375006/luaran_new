<?php

namespace App\Http\Controllers;

use App\Models\Teacher;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(Request $request): View|RedirectResponse
    {
        if ($request->session()->has('teacher_id') && Teacher::find($request->session()->get('teacher_id'))) {
            return redirect()->route('menu');
        }

        $recentTeachers = Teacher::orderByDesc('last_login_at')->limit(6)->get();
        return view('auth.login', compact('recentTeachers'));
    }

    public function login(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:100'],
            'school' => ['required', 'string', 'min:3', 'max:140'],
        ], [
            'name.required' => 'Mohon masukkan nama guru.',
            'name.min' => 'Nama guru minimal 2 karakter.',
            'school.required' => 'Mohon masukkan asal sekolah.',
            'school.min' => 'Asal sekolah minimal 3 karakter.',
        ]);

        $teacher = Teacher::firstOrCreate(
            [
                'name' => trim($validated['name']),
                'school' => trim($validated['school']),
            ],
            [
                'bonus_points' => 0,
                'questions_per_level' => 3,
            ]
        );

        $teacher->update(['last_login_at' => now()]);
        $request->session()->put('teacher_id', $teacher->id);

        return redirect()->route('menu')->with('toast', [
            'type' => 'success',
            'message' => 'Selamat datang, ' . $teacher->name . '!',
        ]);
    }

    public function logout(Request $request): RedirectResponse
    {
        $request->session()->forget('teacher_id');
        return redirect()->route('login')->with('toast', [
            'type' => 'info',
            'message' => 'Anda telah keluar. Skor tersimpan aman di database.',
        ]);
    }
}
