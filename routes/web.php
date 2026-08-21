<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\ChangePasswordController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\TrackingController;
use App\Http\Controllers\Pemohon\DashboardController as PemohonDashboardController;
use App\Http\Controllers\Pemohon\PermohonanController as PemohonPermohonanController;
use App\Http\Controllers\Pemohon\KeberatanController as PemohonKeberatanController;
use App\Http\Controllers\Pemohon\ProfilController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\PermohonanController as AdminPermohonanController;
use App\Http\Controllers\Admin\KeberatanController as AdminKeberatanController;
use App\Http\Controllers\Admin\DipController;
use App\Http\Controllers\Admin\KontenController;
use App\Http\Controllers\Admin\OpdController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\LiburController;
use App\Http\Controllers\Admin\LaporanController;
use App\Http\Controllers\Admin\AuditController;
use Illuminate\Support\Facades\Route;

// ══════════════════════════════════════════════
// PUBLIC ROUTES
// ══════════════════════════════════════════════
Route::get('/', [PublicController::class, 'landing'])->name('home');
Route::get('/profil/{slug}', [PublicController::class, 'profil'])->name('profil');
Route::get('/dip', [PublicController::class, 'dip'])->name('dip.index');
Route::get('/dip/{id}', [PublicController::class, 'dipShow'])->name('dip.show');
Route::get('/dip/{id}/download', [PublicController::class, 'dipDownload'])->name('dip.download');
Route::get('/alur-layanan', [PublicController::class, 'alurLayanan'])->name('alur-layanan');
Route::get('/kontak', [PublicController::class, 'kontak'])->name('kontak');
Route::get('/skm', [PublicController::class, 'skm'])->name('skm');
Route::post('/skm', [PublicController::class, 'submitSkm'])->middleware('throttle:skm')->name('skm.store');

// Tracking
Route::get('/tracking', [TrackingController::class, 'index'])->name('tracking');
Route::post('/tracking', [TrackingController::class, 'search'])->middleware('throttle:tracking')->name('tracking.search');

// ══════════════════════════════════════════════
// AUTH ROUTES
// ══════════════════════════════════════════════
Route::middleware('guest')->group(function () {
    Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register'])->middleware('throttle:register');

    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->middleware('throttle:login');

    Route::get('/password/forgot', [ForgotPasswordController::class, 'showForgotForm'])->name('password.request');
    Route::post('/password/forgot', [ForgotPasswordController::class, 'sendResetLink'])->middleware('throttle:forgot-password')->name('password.email');
    Route::get('/password/reset/{token}', [ForgotPasswordController::class, 'showResetForm'])->name('password.reset');
    Route::post('/password/reset', [ForgotPasswordController::class, 'resetPassword'])->name('password.update');
});

Route::post('/logout', [LoginController::class, 'logout'])->middleware('auth')->name('logout');

// Force password change (authenticated)
Route::middleware('auth')->group(function () {
    Route::get('/password/change', [ChangePasswordController::class, 'showChangeForm'])->name('password.change');
    Route::post('/password/change', [ChangePasswordController::class, 'changePassword'])->name('password.change.update');
});

// ══════════════════════════════════════════════
// PEMOHON ROUTES
// ══════════════════════════════════════════════
Route::prefix('pemohon')->name('pemohon.')->middleware(['auth', 'role:pemohon', 'force.password.change'])->group(function () {
    Route::get('/', [PemohonDashboardController::class, 'index'])->name('dashboard');

    Route::get('/permohonan', [PemohonPermohonanController::class, 'index'])->name('permohonan.index');
    Route::get('/permohonan/create', [PemohonPermohonanController::class, 'create'])->name('permohonan.create');
    Route::post('/permohonan', [PemohonPermohonanController::class, 'store'])->middleware('throttle:permohonan')->name('permohonan.store');
    Route::get('/permohonan/{id}', [PemohonPermohonanController::class, 'show'])->name('permohonan.show');
    Route::get('/permohonan/{id}/download-jawaban', [PemohonPermohonanController::class, 'downloadJawaban'])->name('permohonan.download-jawaban');

    Route::get('/permohonan/{id}/keberatan', [PemohonKeberatanController::class, 'create'])->name('keberatan.create');
    Route::post('/permohonan/{id}/keberatan', [PemohonKeberatanController::class, 'store'])->name('keberatan.store');
    Route::get('/keberatan', [PemohonKeberatanController::class, 'index'])->name('keberatan.index');

    Route::get('/profil', [ProfilController::class, 'edit'])->name('profil.edit');
    Route::put('/profil', [ProfilController::class, 'update'])->name('profil.update');
});

// ══════════════════════════════════════════════
// ADMIN / INTERNAL ROUTES
// ══════════════════════════════════════════════
Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin,ppid_utama,ppid_pelaksana,atasan_ppid', 'force.password.change'])->group(function () {
    Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');

    // CRUD DIP
    Route::resource('dip', DipController::class);

    // CRUD Konten
    Route::post('/konten/upload', [KontenController::class, 'uploadAttachment'])->name('konten.upload');
    Route::resource('konten', KontenController::class);

    // CRUD OPD (admin only scoped in controller)
    Route::resource('opd', OpdController::class);

    // CRUD User (admin only scoped in controller)
    Route::resource('user', UserController::class);

    // CRUD Libur
    Route::resource('libur', LiburController::class);

    // Permohonan management
    Route::get('/permohonan', [AdminPermohonanController::class, 'index'])->name('permohonan.index');
    Route::get('/permohonan/{id}', [AdminPermohonanController::class, 'show'])->name('permohonan.show');
    Route::post('/permohonan/{id}/verifikasi', [AdminPermohonanController::class, 'verifikasi'])->name('permohonan.verifikasi');
    Route::post('/permohonan/{id}/disposisi', [AdminPermohonanController::class, 'disposisi'])->name('permohonan.disposisi');
    Route::post('/permohonan/{id}/uji-konsekuensi', [AdminPermohonanController::class, 'ujiKonsekuensi'])->name('permohonan.uji-konsekuensi');
    Route::post('/permohonan/{id}/jawab', [AdminPermohonanController::class, 'jawab'])->name('permohonan.jawab');
    Route::post('/permohonan/{id}/tolak', [AdminPermohonanController::class, 'tolak'])->name('permohonan.tolak');
    Route::post('/permohonan/{id}/perpanjang', [AdminPermohonanController::class, 'perpanjang'])->name('permohonan.perpanjang');
    Route::get('/permohonan/{id}/download-jawaban', [AdminPermohonanController::class, 'downloadJawaban'])->name('permohonan.download-jawaban');

    // Keberatan
    Route::get('/keberatan', [AdminKeberatanController::class, 'index'])->name('keberatan.index');
    Route::get('/keberatan/{id}', [AdminKeberatanController::class, 'show'])->name('keberatan.show');
    Route::post('/keberatan/{id}/tanggapi', [AdminKeberatanController::class, 'tanggapi'])->name('keberatan.tanggapi');

    // Laporan
    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
    Route::get('/laporan/export/excel', [LaporanController::class, 'exportExcel'])->name('laporan.export.excel');
    Route::get('/laporan/export/pdf', [LaporanController::class, 'exportPdf'])->name('laporan.export.pdf');

    // Audit log
    Route::get('/audit', [AuditController::class, 'index'])->name('audit.index');
});
