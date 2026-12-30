<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PesananAdminController;
use App\Http\Controllers\Admin\AlatAdminController;
use App\Http\Controllers\Auth\DaftarController;
use App\Http\Controllers\Auth\LupaSandiController;
use App\Http\Controllers\Auth\MasukController;
use App\Http\Controllers\Auth\PilihPeranController;
use App\Http\Controllers\KatalogController;
use App\Http\Controllers\PesananController;
use App\Http\Controllers\PembayaranController;
use App\Http\Controllers\UlasanController;
use App\Http\Middleware\AdminAuth;
use App\Http\Middleware\PelangganAuth;
use Illuminate\Support\Facades\Route;


/*
|---------------------------------------------------------------------------
| TAHAP 1 — Implementasi database, registrasi, login, dan e-katalog
|---------------------------------------------------------------------------
*/

// ---------- Pilih peran ----------
Route::get('/', [PilihPeranController::class, 'index'])->name('pilih.peran');
Route::post('/keluar', [MasukController::class, 'keluar'])->name('keluar');

// ---------- Autentikasi pelanggan ----------
Route::prefix('pelanggan')->name('pelanggan.')->group(function () {
    Route::get('/masuk', [MasukController::class, 'formPelanggan'])->name('masuk.form');
    Route::post('/masuk', [MasukController::class, 'prosesPelanggan'])->name('masuk');
    Route::get('/daftar', [DaftarController::class, 'formPelanggan'])->name('daftar.form');
    Route::post('/daftar', [DaftarController::class, 'simpanPelanggan'])->name('daftar');
    Route::get('/lupa-sandi', [LupaSandiController::class, 'form'])->name('lupa.form');
    Route::post('/lupa-sandi', [LupaSandiController::class, 'kirim'])->name('lupa');
});

// ---------- Autentikasi admin ----------
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/masuk', [MasukController::class, 'formAdmin'])->name('masuk.form');
    Route::post('/masuk', [MasukController::class, 'prosesAdmin'])->name('masuk');
    Route::get('/daftar', [DaftarController::class, 'formAdmin'])->name('daftar.form');
    Route::post('/daftar', [DaftarController::class, 'simpanAdmin'])->name('daftar');
    Route::get('/lupa-sandi', [LupaSandiController::class, 'form'])->name('lupa.form');
    Route::post('/lupa-sandi', [LupaSandiController::class, 'kirim'])->name('lupa');
});

// ---------- Atur ulang kata sandi (tautan dari lupa sandi) ----------
Route::get('/reset-sandi/{token}', [LupaSandiController::class, 'formReset'])->name('reset.form');
Route::post('/reset-sandi/{token}', [LupaSandiController::class, 'reset'])->name('reset.proses');

// ---------- Pelanggan (perlu login) ----------
Route::middleware([PelangganAuth::class])->group(function () {
    Route::get('/beranda', [KatalogController::class, 'index'])->name('pelanggan.beranda');

    // Tahap 2 — pemesanan (booking) dan riwayat pesanan
    Route::get('/pesan/{alat}', [PesananController::class, 'form'])->name('pesanan.form');
    Route::post('/pesanan', [PesananController::class, 'store'])->name('pesanan.store');
    Route::get('/pesanan', [PesananController::class, 'index'])->name('pesanan.index');
    Route::get('/pesanan/{pesanan}', [PesananController::class, 'detail'])->name('pesanan.detail');
    Route::get('/pesanan/{pesanan}/ktp', [PesananController::class, 'ktp'])->name('pesanan.ktp');
    Route::get('/riwayat', [PesananController::class, 'riwayat'])->name('riwayat');
    Route::get('/pesanan/{pesanan}/bayar', [PembayaranController::class, 'buatTransaksi'])->name('pembayaran.buat');
    Route::get('/pembayaran/selesai', [PembayaranController::class, 'selesai'])->name('pembayaran.selesai');
});

// ---------- Webhook Midtrans (tanpa login pelanggan, diverifikasi lewat signature) ----------
Route::post('/pembayaran/webhook', [PembayaranController::class, 'webhook'])->name('pembayaran.webhook');

// ---------- Admin (perlu login dan sudah diverifikasi) ----------
Route::prefix('admin')->name('admin.')->middleware([AdminAuth::class])->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('beranda');

    // Tahap 3 — ACC/Tolak pesanan
    Route::get('/pesanan', [PesananAdminController::class, 'index'])->name('pesanan.index');
    Route::post('/pesanan/{pesanan}/acc', [PesananAdminController::class, 'acc'])->name('pesanan.acc');
    Route::post('/pesanan/{pesanan}/tolak', [PesananAdminController::class, 'tolak'])->name('pesanan.tolak');
    Route::post('/pesanan/{pesanan}/pembayaran/verifikasi', [PesananAdminController::class, 'verifikasiPembayaran'])->name('pesanan.verifikasi-pembayaran');
    Route::post('/pesanan/{pesanan}/pembayaran/tolak', [PesananAdminController::class, 'tolakPembayaran'])->name('pesanan.tolak-pembayaran');
    Route::post('/pesanan/{pesanan}/selesai', [PesananAdminController::class, 'selesai'])->name('pesanan.selesai');

    // Tahap 3 — CRUD alat berat admin
    Route::resource('alat', AlatAdminController::class);
});

// ---------- Pelanggan — pembayaran dan ulasan (Tahap 3) ----------
Route::middleware([PelangganAuth::class])->group(function () {
    Route::post('/pesanan/{pesanan}/bukti', [PembayaranController::class, 'uploadBukti'])->name('pembayaran.bukti');
    Route::post('/ulasan', [UlasanController::class, 'store'])->name('ulasan.store');
});
