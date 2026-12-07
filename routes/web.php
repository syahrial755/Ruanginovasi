<?php

use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\PenggunaController;
use App\Http\Controllers\AdminKomentarController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\KoleksiController;
use App\Http\Controllers\KolaborasiController;
use App\Http\Controllers\InteraksiController;
use App\Http\Controllers\AdminLaporanController;
use App\Http\Controllers\BerandaController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\IdeaController;
use App\Http\Controllers\ModerasiController;
use App\Http\Controllers\NotifikasiController;
use App\Models\Idea;
use Illuminate\Support\Facades\Route;

Route::get('/', BerandaController::class)->name('beranda');

// Semua aktor (akses dibatasi IdeaPolicy)
Route::get('/ideas/{idea:slug}', [IdeaController::class, 'show'])->name('ideas.show');

// Tamu
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'formLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/registrasi', [AuthController::class, 'formRegistrasi'])->name('registrasi');
    Route::post('/registrasi', [AuthController::class, 'registrasi']);
});

// Admin dan Member
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/notifikasi', [NotifikasiController::class, 'index'])->name('notifikasi.index');
    Route::post('/notifikasi/{notification}', [NotifikasiController::class, 'buka'])->name('notifikasi.buka');
    Route::get('/profil', [ProfilController::class, 'edit'])->name('profil.edit');
    Route::put('/profil', [ProfilController::class, 'update'])->name('profil.update');
});

// Tombol "Masuk untuk berinteraksi": setelah login kembali ke ide
Route::get('/ideas/{idea:slug}/masuk', fn (Idea $idea) => redirect()->route('ideas.show', $idea->slug))
    ->middleware('auth')->name('ideas.masuk');

// Member
Route::middleware(['auth', 'role:member'])->group(function () {
    Route::get('/dasbor', DashboardController::class)->name('member.dashboard');
    Route::get('/unggah-ide', [IdeaController::class, 'create'])->name('ideas.create');
    Route::post('/ideas', [IdeaController::class, 'store'])->name('ideas.store');
    Route::get('/ideas/{idea:slug}/edit', [IdeaController::class, 'edit'])->name('ideas.edit');
    Route::put('/ideas/{idea:slug}', [IdeaController::class, 'update'])->name('ideas.update');
    Route::delete('/ideas/{idea:slug}', [IdeaController::class, 'destroy'])->name('ideas.destroy');

    Route::post('/ideas/{idea:slug}/suka', [InteraksiController::class, 'suka'])->name('ideas.suka');
    Route::post('/ideas/{idea:slug}/bookmark', [InteraksiController::class, 'bookmark'])->name('ideas.bookmark');
    Route::post('/ideas/{idea:slug}/komentar', [InteraksiController::class, 'komentar'])->name('ideas.komentar');
    Route::post('/kreator/{user}/ikuti', [InteraksiController::class, 'ikuti'])->name('kreator.ikuti');
    Route::get('/koleksi', KoleksiController::class)->name('koleksi.index');

    Route::get('/kolaborasi', [KolaborasiController::class, 'index'])->name('kolaborasi.index');
    Route::post('/ideas/{idea:slug}/kolaborasi', [KolaborasiController::class, 'store'])->name('kolaborasi.store');
    Route::patch('/kolaborasi/{collaboration}', [KolaborasiController::class, 'update'])->name('kolaborasi.update');
    Route::post('/ideas/{idea:slug}/laporan', [LaporanController::class, 'store'])->name('laporan.store');
});

// Admin
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', AdminDashboardController::class)->name('dashboard');
    Route::resource('kategori', CategoryController::class)
        ->parameters(['kategori' => 'category'])
        ->except('show');
    Route::get('/moderasi', [ModerasiController::class, 'index'])->name('moderasi.index');
    Route::get('/moderasi/{idea}', [ModerasiController::class, 'show'])->name('moderasi.show');
    Route::patch('/moderasi/{idea}/setujui', [ModerasiController::class, 'setujui'])->name('moderasi.setujui');
    Route::patch('/moderasi/{idea}/tolak', [ModerasiController::class, 'tolak'])->name('moderasi.tolak');
    Route::get('/laporan', [AdminLaporanController::class, 'index'])->name('laporan.index');
    Route::get('/laporan/{report}', [AdminLaporanController::class, 'show'])->name('laporan.show');
    Route::patch('/laporan/{report}/terbukti', [AdminLaporanController::class, 'terbukti'])->name('laporan.terbukti');
    Route::patch('/laporan/{report}/abaikan', [AdminLaporanController::class, 'abaikan'])->name('laporan.abaikan');
    Route::get('/pengguna', [PenggunaController::class, 'index'])->name('pengguna.index');
    Route::patch('/pengguna/{user}/status', [PenggunaController::class, 'ubahStatus'])->name('pengguna.status');
    Route::get('/komentar', [AdminKomentarController::class, 'index'])->name('komentar.index');
    Route::delete('/komentar/{comment}', [AdminKomentarController::class, 'destroy'])->name('komentar.destroy');
});
