<?php

namespace App\Http\Controllers;

use App\Models\Meja;
use App\Models\Reservasi;
use Illuminate\Support\Facades\Auth;

/**
 * Controller khusus untuk Dashboard User / Pelanggan.
 * Hanya menampilkan reservasi milik akun yang sedang login.
 */
class UserDashboardController extends Controller
{
    /**
     * Menampilkan ringkasan reservasi milik user yang login serta
     * daftar meja tersedia untuk pemesanan cepat.
     */
    public function index()
    {
        $user = Auth::user();

        // Ambil hanya reservasi yang dibuat oleh akun user yang sedang login.
        $reservasiSaya = Reservasi::with(['pelanggan', 'meja'])
            ->where('user_id', $user->id)
            ->latest()
            ->get();

        // Hitung statistik khusus untuk reservasi milik user ini.
        $totalSaya = $reservasiSaya->count();
        $menungguSaya = $reservasiSaya->where('status', 'menunggu')->count();
        $dikonfirmasiSaya = $reservasiSaya->where('status', 'dikonfirmasi')->count();
        $dibatalkanSaya = $reservasiSaya->where('status', 'dibatalkan')->count();

        // Tampilkan meja yang sedang tersedia agar user mudah membuat reservasi baru.
        $mejaTersedia = Meja::where('status', 'tersedia')
            ->orderBy('nomor_meja')
            ->get();

        return view('user.dashboard', compact(
            'user',
            'reservasiSaya',
            'totalSaya',
            'menungguSaya',
            'dikonfirmasiSaya',
            'dibatalkanSaya',
            'mejaTersedia'
        ));
    }

    /**
     * Mengizinkan user membatalkan reservasinya sendiri selama statusnya masih 'menunggu'.
     */
    public function batalkan($id)
    {
        // Cari reservasi sekaligus pastikan kepemilikannya milik user yang sedang login.
        $reservasi = Reservasi::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        if ($reservasi->status !== 'menunggu') {
            return redirect()->route('user.dashboard')
                ->with('error', 'Hanya reservasi berstatus Menunggu yang dapat dibatalkan sendiri.');
        }

        $reservasi->update(['status' => 'dibatalkan']);

        return redirect()->route('user.dashboard')
            ->with('success', 'Reservasi ' . $reservasi->kode_reservasi . ' berhasil dibatalkan.');
    }
}
