<?php

use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminMaterialController;
use App\Http\Controllers\Admin\AdminMissionController;
use App\Http\Controllers\Admin\AdminQuestionController;
use App\Http\Controllers\Admin\AdminScoreController;
use App\Http\Controllers\Admin\AdminSettingController;
use App\Http\Controllers\Admin\AdminTeacherController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\GameController;
use App\Http\Controllers\MaterialController;
use App\Http\Controllers\MissionController;
use App\Http\Controllers\QuestionController;
use App\Http\Controllers\ScoreController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Area Guru (Public Login + Teacher Routes)
|--------------------------------------------------------------------------
*/
Route::get('/', [AuthController::class, 'showLogin'])->name('home');
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');

Route::middleware('teacher.auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Menu Utama & Panduan
    Route::get('/menu', [DashboardController::class, 'menu'])->name('menu');
    Route::post('/menu/mode', [DashboardController::class, 'updateMode'])->name('menu.mode');
    Route::get('/panduan', [DashboardController::class, 'panduan'])->name('panduan');

    // Materi
    Route::get('/materi', [MaterialController::class, 'index'])->name('materi.index');
    Route::post('/materi/{material}/toggle-read', [MaterialController::class, 'toggleRead'])->name('materi.toggle');

    // Skor
    Route::get('/skor', [ScoreController::class, 'index'])->name('skor.index');
    Route::get('/skor/export', [ScoreController::class, 'exportCsv'])->name('skor.export');
    Route::post('/skor/reset', [ScoreController::class, 'reset'])->name('skor.reset');

    // Bank Soal (CRUD)
    Route::get('/bank-soal', [QuestionController::class, 'index'])->name('bank-soal.index');
    Route::post('/bank-soal', [QuestionController::class, 'store'])->name('bank-soal.store');
    Route::put('/bank-soal/{question}', [QuestionController::class, 'update'])->name('bank-soal.update');
    Route::delete('/bank-soal/{question}', [QuestionController::class, 'destroy'])->name('bank-soal.destroy');

    // Misi Gabungan
    Route::get('/misi', [MissionController::class, 'index'])->name('misi.index');
    Route::post('/misi/{missionKey}/claim', [MissionController::class, 'claim'])->name('misi.claim');

    // Game Engine
    Route::get('/game/mixed', [GameController::class, 'playMixed'])->name('game.mixed');
    Route::get('/game/{subject}/{level}', [GameController::class, 'play'])->name('game.play');
    Route::post('/game/finish', [GameController::class, 'finish'])->name('game.finish');
    Route::get('/hasil/{score}', [GameController::class, 'result'])->name('game.result');
});

/*
|--------------------------------------------------------------------------
| Area Admin (/admin) — Autentikasi & Panel Terpisah
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AdminAuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AdminAuthController::class, 'login'])->name('login.submit');

    Route::middleware('admin.auth')->group(function () {
        Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');

        // Dashboard
        Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');

        // Kelola Guru
        Route::get('/guru', [AdminTeacherController::class, 'index'])->name('teachers.index');
        Route::post('/guru', [AdminTeacherController::class, 'store'])->name('teachers.store');
        Route::get('/guru/{teacher}', [AdminTeacherController::class, 'show'])->name('teachers.show');
        Route::put('/guru/{teacher}', [AdminTeacherController::class, 'update'])->name('teachers.update');
        Route::post('/guru/{teacher}/reset', [AdminTeacherController::class, 'resetProgress'])->name('teachers.reset');
        Route::delete('/guru/{teacher}', [AdminTeacherController::class, 'destroy'])->name('teachers.destroy');

        // Kelola Bank Soal
        Route::get('/soal', [AdminQuestionController::class, 'index'])->name('questions.index');
        Route::get('/soal/export', [AdminQuestionController::class, 'exportCsv'])->name('questions.export');
        Route::post('/soal', [AdminQuestionController::class, 'store'])->name('questions.store');
        Route::put('/soal/{question}', [AdminQuestionController::class, 'update'])->name('questions.update');
        Route::delete('/soal/{question}', [AdminQuestionController::class, 'destroy'])->name('questions.destroy');

        // Kelola Materi
        Route::get('/materi', [AdminMaterialController::class, 'index'])->name('materials.index');
        Route::post('/materi', [AdminMaterialController::class, 'store'])->name('materials.store');
        Route::put('/materi/{material}', [AdminMaterialController::class, 'update'])->name('materials.update');
        Route::delete('/materi/{material}', [AdminMaterialController::class, 'destroy'])->name('materials.destroy');

        // Rekap Skor & Laporan Global
        Route::get('/skor', [AdminScoreController::class, 'index'])->name('scores.index');
        Route::get('/skor/export', [AdminScoreController::class, 'exportCsv'])->name('scores.export');
        Route::get('/skor/{score}', [AdminScoreController::class, 'show'])->name('scores.show');
        Route::delete('/skor/{score}', [AdminScoreController::class, 'destroy'])->name('scores.destroy');

        // Monitoring Misi
        Route::get('/misi', [AdminMissionController::class, 'index'])->name('missions.index');

        // Pengaturan & Akun Admin
        Route::get('/pengaturan', [AdminSettingController::class, 'index'])->name('settings.index');
        Route::put('/pengaturan/game', [AdminSettingController::class, 'updateGame'])->name('settings.game');
        Route::put('/pengaturan/profil', [AdminSettingController::class, 'updateProfile'])->name('settings.profile');
        Route::put('/pengaturan/password', [AdminSettingController::class, 'updatePassword'])->name('settings.password');
    });
});
