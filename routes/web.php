<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MejaController;
use App\Http\Controllers\ReservasiController;
use App\Http\Controllers\UserDashboardController;

/*
|--------------------------------------------------------------------------
| Daftar Route Web — Aplikasi Reservasi Meja Restoran (LK 5 & LK 8)
|--------------------------------------------------------------------------
| Route dipisahkan berdasarkan hak akses:
| 1. Publik (semua pengunjung)
| 2. Autentikasi (login, register, logout)
| 3. User / Pelanggan (auth + role:user)
| 4. Administrator (auth + role:admin)
| 5. Alur Pemesanan Reservasi (wajib login: auth)
*/

// =========================================================================
// 1. HALAMAN PUBLIK (DAPAT DIAKSES SEMUA PENGUNJUNG)
// =========================================================================
// Homepage berisi informasi restoran dan daftar meja yang tersedia.
Route::get('/', [HomeController::class, 'index'])
    ->name('home');

// =========================================================================
// 2. AUTENTIKASI (LOGIN, REGISTER, LOGOUT)
// =========================================================================
// Middleware 'guest' memastikan user yang sudah login langsung diarahkan
// ke dashboard sesuai role masing-masing.
Route::middleware('guest')->group(function () {
    // Halaman dan proses Login
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');

    // Halaman dan proses Registrasi akun pelanggan (otomatis role 'user')
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');
});

// Logout wajib login dan dikirim via POST agar aman terhadap CSRF.
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Route pengarah pintar '/dashboard' agar otomatis masuk ke dashboard sesuai role.
Route::get('/dashboard', function () {
    return Auth::user()->isAdmin()
        ? redirect()->route('admin.dashboard')
        : redirect()->route('user.dashboard');
})->middleware('auth')->name('dashboard');

// =========================================================================
// 3. AREA KHUSUS USER / PELANGGAN (role:user)
// =========================================================================
Route::prefix('user')->middleware(['auth', 'role:user'])->group(function () {
    // Dashboard pribadi user: ringkasan & riwayat reservasi miliknya sendiri.
    Route::get('/dashboard', [UserDashboardController::class, 'index'])
        ->name('user.dashboard');

    // Membatalkan reservasi milik sendiri selama status masih 'menunggu'.
    Route::patch('/reservasi/{id}/batal', [UserDashboardController::class, 'batalkan'])
        ->name('user.reservasi.batal');
});

// =========================================================================
// 4. AREA KHUSUS ADMINISTRATOR (role:admin)
// =========================================================================
Route::prefix('admin')->middleware(['auth', 'role:admin'])->group(function () {
    // Dashboard utama admin: statistik operasional, meja, dan reservasi terbaru.
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])
        ->name('admin.dashboard');

    // Pengelolaan Data Meja (CRUD Lengkap) — nama route tetap `meja.*`.
    Route::resource('meja', MejaController::class)->except(['show']);

    // Manajemen Daftar Reservasi (fitur LK 5 dipertahankan) — nama route tetap `reservasi.*`.
    Route::get('/reservasi', [ReservasiController::class, 'index'])
        ->name('reservasi.index');

    // Ekspor laporan seluruh data reservasi ke PDF menggunakan Dompdf (mendukung filter ?status=...).
    Route::get('/reservasi/pdf', [ReservasiController::class, 'exportPdf'])
        ->name('reservasi.exportPdf');

    Route::patch('/reservasi/{id}/status', [ReservasiController::class, 'updateStatus'])
        ->name('reservasi.updateStatus');

    Route::delete('/reservasi/{id}', [ReservasiController::class, 'destroy'])
        ->name('reservasi.destroy');
});

// =========================================================================
// 5. ALUR PEMESANAN RESERVASI (WAJIB LOGIN: USER MAUPUN ADMIN)
// =========================================================================
Route::middleware('auth')->group(function () {
    // Halaman formulir reservasi tersendiri.
    Route::get('/reservasi/create', [ReservasiController::class, 'create'])
        ->name('reservasi.create');

    // Validasi awal & simpan draft ke session sebelum masuk halaman konfirmasi.
    Route::post('/reservasi/konfirmasi', [ReservasiController::class, 'konfirmasi'])
        ->name('reservasi.konfirmasi');

    // Halaman konfirmasi untuk memeriksa detail reservasi sebelum disimpan.
    Route::get('/reservasi/konfirmasi', [ReservasiController::class, 'showKonfirmasi'])
        ->name('reservasi.konfirmasi.show');

    // Menyimpan data reservasi permanen ke database lalu arahkan ke tiket berhasil.
    Route::post('/reservasi', [ReservasiController::class, 'store'])
        ->name('reservasi.store');

    // Halaman bukti reservasi / tiket (dilindungi cek kepemilikan user atau admin).
    Route::get('/reservasi/{id}/sukses', [ReservasiController::class, 'sukses'])
        ->name('reservasi.sukses');

    // Unduh tiket bukti reservasi dalam format PDF (Dompdf).
    Route::get('/reservasi/{id}/pdf', [ReservasiController::class, 'downloadPdf'])
        ->name('reservasi.pdf');
});
