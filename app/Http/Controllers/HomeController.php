<?php

namespace App\Http\Controllers;

use App\Models\Meja;
use App\Models\Reservasi;

/**
 * Controller untuk menangani Halaman Utama (Homepage) restoran.
 */
class HomeController extends Controller
{
    /**
     * Menampilkan halaman beranda berisi informasi restoran,
     * statistik ringkas, dan daftar meja yang sedang tersedia.
     */
    public function index()
    {
        // Mengambil hanya meja dengan status 'tersedia', diurutkan berdasarkan nomor meja.
        $mejaTersedia = Meja::where('status', 'tersedia')
            ->orderBy('nomor_meja')
            ->get();

        // Menghitung angka statistik yang ditampilkan pada kartu ringkasan di homepage.
        $totalMeja = Meja::count();                 // Jumlah seluruh meja terdaftar
        $jumlahTersedia = $mejaTersedia->count();   // Jumlah meja yang bisa langsung dipesan
        $totalReservasi = Reservasi::count();       // Total seluruh transaksi reservasi
        $kapasitasTotal = Meja::sum('kapasitas');   // Total kursi dari semua meja

        // Mengirim seluruh variabel data ke view `resources/views/home.blade.php`.
        return view('home', compact(
            'mejaTersedia',
            'totalMeja',
            'jumlahTersedia',
            'totalReservasi',
            'kapasitasTotal'
        ));
    }
}
