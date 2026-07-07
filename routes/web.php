<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\BKController;
use App\Http\Controllers\PesanController;
use App\Http\Controllers\NotifikasiController;
use App\Http\Controllers\BantuanController;
use App\Http\Controllers\KomunitasController;
use App\Http\Controllers\ProfilController;

// ── Halaman Publik ────────────────────────────────────────
Route::get('/', function () {
    return view('landing');
})->name('beranda');

// ── Auth (hanya untuk yang belum login) ───────────────────
Route::middleware('guest:siswa')->group(function () {
    Route::get('/login',     [AuthController::class, 'formLogin'])->name('login');
    Route::post('/login',    [AuthController::class, 'login']);
    Route::get('/register',  [AuthController::class, 'formRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::middleware('guest:bk')->group(function () {
    Route::get('/bk/login',  [AuthController::class, 'formBkLogin'])->name('bk.login');
    Route::post('/bk/login', [AuthController::class, 'bkLogin'])->name('bk.login.submit');
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('guest')->group(function () {
    Route::get('/forgot-password', [AuthController::class, 'showForgotPasswordForm'])->name('password.request');
    Route::post('/forgot-password', [AuthController::class, 'sendResetLinkEmail'])->name('password.email');
    Route::get('/reset-password/{token}', [AuthController::class, 'showResetForm'])->name('password.reset');
    Route::post('/reset-password', [AuthController::class, 'reset'])->name('password.update');
});

Route::middleware('auth')->group(function () {
    Route::get('/verify-email', [AuthController::class, 'showVerifyEmail'])->name('verification.notice');
    Route::get('/email/verify/{id}/{hash}', [AuthController::class, 'verify'])->name('verification.verify');
    Route::get('/confirm-password', [AuthController::class, 'showConfirmPasswordForm'])->name('password.confirm');
    Route::post('/confirm-password', [AuthController::class, 'confirmPassword']);
    Route::put('/password', [ProfilController::class, 'updatePassword'])->name('password.update.current');
});

// ── Dashboard Siswa ───────────────────────────────────────
Route::middleware(['auth:siswa', 'cek.peran:siswa'])->group(function () {
    Route::get('/dashboard',          [DashboardController::class, 'siswa'])->name('dashboard');

    // Laporan
    Route::get('/laporan',            [LaporanController::class, 'index'])->name('laporan.index');
    Route::get('/laporan/buat',       [LaporanController::class, 'create'])->name('laporan.create');
    Route::post('/laporan',           [LaporanController::class, 'store'])->name('laporan.store');
    Route::get('/laporan/{id}/lacak', [LaporanController::class, 'lacak'])->name('laporan.lacak');

    // Pesan
    Route::get('/pesan',              [PesanController::class, 'index'])->name('pesan.index');
    Route::get('/pesan/{id}',         [PesanController::class, 'show'])->name('pesan.show');
    Route::post('/pesan/{id}',        [PesanController::class, 'kirim'])->name('pesan.kirim');
    Route::post('/laporan/{id}/pesan',[PesanController::class, 'kirimLaporanSiswa'])->name('laporan.pesan.kirim');

    // Notifikasi
    Route::get('/notifikasi',                  [NotifikasiController::class, 'index'])->name('notifikasi.index');
    Route::patch('/notifikasi/{id}/baca',      [NotifikasiController::class, 'tandaiBaca'])->name('notifikasi.baca');
    Route::patch('/notifikasi/baca-semua',     [NotifikasiController::class, 'bacaSemua'])->name('notifikasi.baca.semua');

    // Bantuan, Komunitas & Profil
    Route::get('/bantuan', [BantuanController::class, 'index'])->name('bantuan.index');
    Route::get('/komunitas', [KomunitasController::class, 'index'])->name('komunitas.index');
    Route::post('/komunitas', [KomunitasController::class, 'storeThread'])->name('komunitas.store');
    Route::get('/komunitas/{thread}', [KomunitasController::class, 'show'])->name('komunitas.show');
    Route::post('/komunitas/{thread}/komentar', [KomunitasController::class, 'storeComment'])->name('komunitas.komentar.store');
    Route::get('/profil', [ProfilController::class, 'index'])->name('profil.index');
    Route::patch('/profil', [ProfilController::class, 'update'])->name('profil.update');
    Route::patch('/profil/password', [ProfilController::class, 'updatePassword'])->name('profil.password');
    Route::delete('/profil', [ProfilController::class, 'destroy'])->name('profil.destroy');
});

// ── Dashboard BK (Konselor) ───────────────────────────────
Route::middleware(['auth:bk', 'cek.peran:konselor'])->group(function () {
    Route::get('/bk/dashboard',               [BKController::class, 'index'])->name('bk.dashboard');
    Route::get('/bk/konselor/buat',           [BKController::class, 'createBk'])->name('bk.konselor.create');
    Route::post('/bk/konselor',               [BKController::class, 'storeBk'])->name('bk.konselor.store');
    Route::get('/bk/laporan',                 [BKController::class, 'semuaLaporan'])->name('bk.laporan');
    Route::get('/bk/laporan/{id}',            [BKController::class, 'detail'])->name('bk.laporan.detail');
    Route::patch('/bk/laporan/{id}/status',   [BKController::class, 'updateStatus'])->name('bk.laporan.status');
    Route::post('/bk/laporan/{id}/catatan',   [BKController::class, 'tambahCatatan'])->name('bk.catatan.store');
    Route::patch('/bk/laporan/{id}/konselor', [BKController::class, 'tugaskanKonselor'])->name('bk.konselor.tugaskan');

    // Pesan BK
    Route::get('/bk/pesan',           [PesanController::class, 'indexBK'])->name('bk.pesan.index');
    Route::get('/bk/pesan/{id}',      [PesanController::class, 'showBK'])->name('bk.pesan.show');
    Route::post('/bk/pesan/{id}',     [PesanController::class, 'kirim'])->name('bk.pesan.kirim');
    Route::post('/bk/laporan/{id}/pesan', [PesanController::class, 'kirimLaporanBK'])->name('bk.laporan.pesan.kirim');

    // Notifikasi BK
    Route::get('/bk/notifikasi',              [NotifikasiController::class, 'indexBK'])->name('bk.notifikasi.index');
    Route::patch('/bk/notifikasi/{id}/baca',  [NotifikasiController::class, 'tandaiBaca'])->name('bk.notifikasi.baca');
    Route::patch('/bk/notifikasi/baca-semua', [NotifikasiController::class, 'bacaSemua'])->name('bk.notifikasi.baca.semua');

    // Profil BK
    Route::get('/bk/profil', [ProfilController::class, 'index'])->name('bk.profil.index');
    Route::patch('/bk/profil', [ProfilController::class, 'update'])->name('bk.profil.update');
    Route::patch('/bk/profil/password', [ProfilController::class, 'updatePassword'])->name('bk.profil.password');

    Route::get('/bk/master-data', [BKController::class, 'masterData'])->name('bk.master-data');
    Route::post('/bk/master-data/kategori', [BKController::class, 'storeKategori'])->name('bk.master-data.kategori.store');
    Route::delete('/bk/master-data/kategori/{id}', [BKController::class, 'destroyKategori'])->name('bk.master-data.kategori.destroy');
    Route::post('/bk/master-data/fakultas', [BKController::class, 'storeFakultas'])->name('bk.master-data.fakultas.store');
    Route::delete('/bk/master-data/fakultas/{id}', [BKController::class, 'destroyFakultas'])->name('bk.master-data.fakultas.destroy');
});
