<?php

use App\Http\Controllers\AcaraController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\JurnalController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\TugasController;
use App\Http\Controllers\UserDashboardController;
use App\Http\Controllers\WellBeingController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// ROUTE KHUSUS SISWA (USER)
Route::middleware(['auth', 'role:user'])->prefix('user')->name('user.')->group(function () {
    Route::get('/dashboard', [UserDashboardController::class, 'index'])->name('dashboard');
    Route::post('/notifikasi/{id}/baca', [UserDashboardController::class, 'bacaNotifikasi'])->name('notifikasi.baca');

    // Tugas Sekolah (dari Guru) & Tugas Tambahan (Pribadi)
    Route::get('/tugas', [TugasController::class, 'index'])->name('tugas.index');
    Route::post('/tugas', [TugasController::class, 'store'])->name('tugas.store');
    Route::put('/tugas/{id}', [TugasController::class, 'update'])->name('tugas.update');
    Route::patch('/tugas/{id}/toggle', [TugasController::class, 'toggleStatus'])->name('tugas.toggle');
    Route::patch('/sub-tugas/{id}/toggle', [TugasController::class, 'toggleSubTugas'])->name('subtugas.toggle');
    Route::delete('/tugas/{id}', [TugasController::class, 'destroy'])->name('tugas.destroy');
    Route::get('/tugas/export-pdf', [TugasController::class, 'exportPdf'])->name('tugas.export.pdf');

    // Emotional Well-Being Assessment & Deteksi Emosi
    Route::get('/wellbeing', [WellBeingController::class, 'index'])->name('wellbeing.index');
    Route::post('/wellbeing', [WellBeingController::class, 'store'])->name('wellbeing.store');
    Route::post('/wellbeing/analyze-text', [WellBeingController::class, 'analyzeText'])->name('wellbeing.analyze');
    Route::post('/wellbeing/{id}/simpan-jurnal', [WellBeingController::class, 'simpanKeJurnal'])->name('wellbeing.jurnal');

    // Jurnal
    Route::get('/jurnal', [JurnalController::class, 'index'])->name('jurnal.index');
    Route::post('/jurnal', [JurnalController::class, 'store'])->name('jurnal.store');
    Route::put('/jurnal/{id}', [JurnalController::class, 'update'])->name('jurnal.update');
    Route::delete('/jurnal/{id}', [JurnalController::class, 'destroy'])->name('jurnal.destroy');
    Route::get('/jurnal/export-pdf', [JurnalController::class, 'exportPdf'])->name('jurnal.export.pdf');

    // Acara
    Route::get('/acara', [AcaraController::class, 'index'])->name('acara.index');
    Route::post('/acara', [AcaraController::class, 'store'])->name('acara.store');
    Route::delete('/acara/{id}', [AcaraController::class, 'destroy'])->name('acara.destroy');

    // Kategori
    Route::get('/kategori', [KategoriController::class, 'index'])->name('kategori.index');
    Route::post('/kategori', [KategoriController::class, 'store'])->name('kategori.store');
    Route::delete('/kategori/{id}', [KategoriController::class, 'destroy'])->name('kategori.destroy');
});

// ROUTE KHUSUS GURU (ADMIN)
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

    // Tugas Sekolah dari Guru ke Siswa
    Route::get('/tugas', [AdminController::class, 'tugasIndex'])->name('tugas.index');
    Route::post('/tugas', [AdminController::class, 'tugasStore'])->name('tugas.store');
    Route::get('/tugas/{id}', [AdminController::class, 'tugasShow'])->name('tugas.show');
    Route::delete('/tugas/{id}', [AdminController::class, 'tugasDestroy'])->name('tugas.destroy');

    // Monitoring Emotional Well-Being Siswa & Instrumen
    Route::get('/wellbeing', [AdminController::class, 'wellbeingIndex'])->name('wellbeing.index');

    // CRUD Master Emosi / Moods
    Route::get('/moods', [AdminController::class, 'moodsIndex'])->name('moods.index');
    Route::post('/moods', [AdminController::class, 'moodsStore'])->name('moods.store');
    Route::delete('/moods/{id}', [AdminController::class, 'moodsDestroy'])->name('moods.destroy');
});
