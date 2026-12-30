<?php

namespace App\Http\Controllers;

use App\Models\Meja;
use App\Models\Reservasi;
use App\Models\User;

/**
 * Controller khusus untuk Dashboard Administrator restoran.
 * Hanya dapat diakses oleh user login dengan role 'admin'.
 */
class AdminDashboardController extends Controller
{
    /**
     * Menampilkan ringkasan operasional restoran, daftar reservasi terbaru,
     * serta status ketersediaan meja bagi admin.
     */
    public function index()
    {
        // Statistik data meja restoran
        $totalMeja = Meja::count();
        $mejaTersedia = Meja::where('status', 'tersedia')->count();
        $mejaDipesan = Meja::where('status', 'dipesan')->count();
        $mejaTidakTersedia = Meja::where('status', 'tidak_tersedia')->count();

        // Statistik data reservasi pelanggan
        $totalReservasi = Reservasi::count();
        $menunggu = Reservasi::where('status', 'menunggu')->count();
        $dikonfirmasi = Reservasi::where('status', 'dikonfirmasi')->count();
        $dibatalkan = Reservasi::where('status', 'dibatalkan')->count();

        // Total akun pelanggan terdaftar (role 'user')
        $totalUser = User::where('role', 'user')->count();

        // 8 reservasi terbaru untuk tindakan cepat konfirmasi di dashboard admin
        $reservasiTerbaru = Reservasi::with(['pelanggan', 'meja', 'user'])
            ->latest()
            ->take(8)
            ->get();

        // Daftar seluruh meja diurutkan berdasarkan nomor meja untuk panel status cepat
        $daftarMeja = Meja::orderBy('nomor_meja')->get();

        return view('admin.dashboard', compact(
            'totalMeja',
            'mejaTersedia',
            'mejaDipesan',
            'mejaTidakTersedia',
            'totalReservasi',
            'menunggu',
            'dikonfirmasi',
            'dibatalkan',
            'totalUser',
            'reservasiTerbaru',
            'daftarMeja'
        ));
    }
}
