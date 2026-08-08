<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\GuruMateriController;
use App\Http\Controllers\MateriController;
use App\Http\Controllers\NilaiController;
use App\Http\Controllers\QuizController;
use App\Http\Controllers\QuizPaketController;
use App\Http\Controllers\SimulasiController;
use Illuminate\Support\Facades\Route;

// ── Root Route: Langsung ke login (atau dashboard jika sudah login) ──
Route::get('/', function () {
    return auth()->check() ? redirect()->route('dashboard') : redirect()->route('login');
});

// ── Auth Routes (guest only) ──
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
});

// ── Protected Routes (auth) ──
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Materi
    Route::get('/materi', [MateriController::class, 'index'])->name('materi.index');
    Route::get('/materi/{id}', [MateriController::class, 'show'])->name('materi.show');

    // Simulasi
    Route::get('/simulasi', [SimulasiController::class, 'index'])->name('simulasi.index');

    // Quiz — Siswa: daftar paket & kerjakan
    Route::get('/quiz', [QuizController::class, 'index'])->name('quiz.index');
    Route::get('/quiz/{paket}', [QuizController::class, 'show'])->name('quiz.show');
    Route::post('/quiz/{paket}/submit', [QuizController::class, 'submit'])->name('quiz.submit');

    // Materi — Guru: manajemen materi
    Route::middleware('role:guru')
        ->prefix('guru/materi')
        ->name('guru.materi.')
        ->group(function () {
            Route::get('/', [GuruMateriController::class, 'index'])->name('index');
            Route::get('/create', [GuruMateriController::class, 'create'])->name('create');
            Route::post('/', [GuruMateriController::class, 'store'])->name('store');
            Route::get('/{materi}/edit', [GuruMateriController::class, 'edit'])->name('edit');
            Route::put('/{materi}', [GuruMateriController::class, 'update'])->name('update');
            Route::delete('/{materi}', [GuruMateriController::class, 'destroy'])->name('destroy');
            Route::post('/{materi}/toggle', [GuruMateriController::class, 'togglePublish'])->name('toggle');
        });

    // Quiz — Guru: manajemen paket
    Route::middleware('role:guru')
        ->prefix('guru/quiz')
        ->name('guru.quiz.')
        ->group(function () {
            Route::get('/', [QuizPaketController::class, 'index'])->name('index');
            Route::get('/create', [QuizPaketController::class, 'create'])->name('create');
            Route::post('/', [QuizPaketController::class, 'store'])->name('store');
            Route::get('/{paket}/edit', [QuizPaketController::class, 'edit'])->name('edit');
            Route::put('/{paket}', [QuizPaketController::class, 'update'])->name('update');
            Route::delete('/{paket}', [QuizPaketController::class, 'destroy'])->name('destroy');
            Route::post('/{paket}/toggle', [QuizPaketController::class, 'togglePublish'])->name('toggle');
        });

    // Nilai (guru only)
    Route::get('/nilai', [NilaiController::class, 'index'])
        ->name('nilai.index')
        ->middleware('role:guru');

    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});
