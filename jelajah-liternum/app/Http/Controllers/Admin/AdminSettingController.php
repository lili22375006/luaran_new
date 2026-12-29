<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AppSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AdminSettingController extends Controller
{
    public function index(): View
    {
        $settings = [
            'pass_threshold' => AppSetting::getInt('pass_threshold', (int) config('liternum.pass_threshold', 70)),
            'points_per_correct' => AppSetting::getInt('points_per_correct', (int) config('liternum.points_per_correct', 20)),
            'combo_bonus' => AppSetting::getInt('combo_bonus', (int) config('liternum.combo_bonus', 10)),
            'speed_bonus' => AppSetting::getInt('speed_bonus', (int) config('liternum.speed_bonus', 10)),
            'speed_limit_sec' => AppSetting::getInt('speed_limit_sec', (int) config('liternum.speed_limit_sec', 10)),
        ];

        return view('admin.settings.index', [
            'settings' => $settings,
            'admin' => Auth::user(),
        ]);
    }

    public function updateGame(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'pass_threshold' => ['required', 'integer', 'between:50,100'],
            'points_per_correct' => ['required', 'integer', 'between:1,200'],
            'combo_bonus' => ['required', 'integer', 'between:0,100'],
            'speed_bonus' => ['required', 'integer', 'between:0,100'],
            'speed_limit_sec' => ['required', 'integer', 'between:3,60'],
        ]);

        AppSetting::setValue('pass_threshold', $validated['pass_threshold'], 'Batas Lulus KKM (%)');
        AppSetting::setValue('points_per_correct', $validated['points_per_correct'], 'Poin per Jawaban Benar');
        AppSetting::setValue('combo_bonus', $validated['combo_bonus'], 'Bonus Combo Beruntun');
        AppSetting::setValue('speed_bonus', $validated['speed_bonus'], 'Bonus Jawaban Cepat');
        AppSetting::setValue('speed_limit_sec', $validated['speed_limit_sec'], 'Batas Waktu Bonus Cepat (detik)');

        return back()->with('toast', [
            'type' => 'success',
            'message' => 'Pengaturan aturan permainan berhasil disimpan!',
        ]);
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $admin = Auth::user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:100'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email,' . $admin->id],
        ]);

        $admin->update([
            'name' => trim($validated['name']),
            'email' => trim($validated['email']),
        ]);

        return back()->with('toast', [
            'type' => 'success',
            'message' => 'Profil admin berhasil diperbarui!',
        ]);
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $admin = Auth::user();

        $validated = $request->validate([
            'current_password' => ['required', 'string'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'password.min' => 'Kata sandi baru minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi baru tidak cocok.',
        ]);

        if (! Hash::check($validated['current_password'], $admin->password)) {
            return back()->withErrors(['current_password' => 'Kata sandi lama tidak sesuai.']);
        }

        $admin->update(['password' => $validated['password']]);

        return back()->with('toast', [
            'type' => 'success',
            'message' => 'Kata sandi admin berhasil diubah!',
        ]);
    }
}
