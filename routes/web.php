<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MejaController;
use App\Http\Controllers\ReservasiController;

/*
|--------------------------------------------------------------------------
| Daftar Route Web — Aplikasi Reservasi Meja Restoran (LK 5 & LK 8)
|--------------------------------------------------------------------------
| File ini memetakan setiap alamat URL ke method controller yang sesuai.
| Penamaan route (->name(...)) dipakai agar link/redirect tetap konsisten.
*/

// =========================================================================
// 1. HALAMAN UTAMA (HOMEPAGE)
// =========================================================================
// Menampilkan informasi restoran dan daftar meja yang sedang tersedia.
Route::get('/', [HomeController::class, 'index'])
    ->name('home');

// =========================================================================
// 2. PENGELOLAAN DATA MEJA (CRUD LENGKAP)
// =========================================================================
// Route::resource otomatis membuat 6 route CRUD (kecuali halaman detail 'show'):
// - GET    /meja              -> meja.index   (daftar semua meja)
// - GET    /meja/create       -> meja.create  (form tambah meja)
// - POST   /meja              -> meja.store   (simpan meja baru)
// - GET    /meja/{meja}/edit  -> meja.edit    (form edit meja)
// - PUT    /meja/{meja}       -> meja.update  (simpan perubahan meja)
// - DELETE /meja/{meja}       -> meja.destroy (hapus meja)
Route::resource('meja', MejaController::class)->except(['show']);

// =========================================================================
// 3. PROSES RESERVASI (LK 8) & MANAJEMEN RESERVASI (LK 5)
// =========================================================================

// Menampilkan halaman daftar seluruh reservasi (fitur LK 5 dipertahankan).
Route::get('/reservasi', [ReservasiController::class, 'index'])
    ->name('reservasi.index');

// Menampilkan halaman formulir reservasi yang sudah dipisahkan tersendiri.
Route::get('/reservasi/create', [ReservasiController::class, 'create'])
    ->name('reservasi.create');

// Menerima submit form reservasi, memvalidasi data, lalu menyimpannya sementara
// ke session sebagai draft sebelum masuk ke halaman konfirmasi.
Route::post('/reservasi/konfirmasi', [ReservasiController::class, 'konfirmasi'])
    ->name('reservasi.konfirmasi');

// Menampilkan halaman konfirmasi untuk memeriksa ulang detail sebelum disimpan.
Route::get('/reservasi/konfirmasi', [ReservasiController::class, 'showKonfirmasi'])
    ->name('reservasi.konfirmasi.show');

// Menyimpan data reservasi permanen ke database lalu mengarahkan ke tiket berhasil.
Route::post('/reservasi', [ReservasiController::class, 'store'])
    ->name('reservasi.store');

// Menampilkan halaman bukti reservasi / tiket setelah pemesanan berhasil dibuat.
Route::get('/reservasi/{id}/sukses', [ReservasiController::class, 'sukses'])
    ->name('reservasi.sukses');

// Memperbarui status reservasi (menunggu / dikonfirmasi / dibatalkan) — fitur LK 5.
Route::patch('/reservasi/{id}/status', [ReservasiController::class, 'updateStatus'])
    ->name('reservasi.updateStatus');

// Menghapus data reservasi dari database — fitur LK 5.
Route::delete('/reservasi/{id}', [ReservasiController::class, 'destroy'])
    ->name('reservasi.destroy');
