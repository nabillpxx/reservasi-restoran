<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use App\Models\Meja;
use App\Models\Reservasi;
use Illuminate\Http\Request;

class ReservasiController extends Controller
{
    // Menampilkan halaman utama
    public function index()
    {
        $reservasi = Reservasi::with(['pelanggan', 'meja'])
            ->latest()
            ->get();

        $meja = Meja::all();

        return view('reservasi.index', compact('reservasi', 'meja'));
    }

    // Menyimpan reservasi
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'email' => 'required|email',
            'no_hp' => 'required',
            'meja_id' => 'required|exists:meja,id',
            'tanggal' => 'required|date',
            'jam' => 'required',
            'jumlah_tamu' => 'required|integer|min:1',
        ]);

        $pelanggan = Pelanggan::firstOrCreate(
            ['email' => $request->email],
            [
                'nama' => $request->nama,
                'no_hp' => $request->no_hp
            ]
        );

        Reservasi::create([
            'pelanggan_id' => $pelanggan->id,
            'meja_id' => $request->meja_id,
            'tanggal' => $request->tanggal,
            'jam' => $request->jam,
            'jumlah_tamu' => $request->jumlah_tamu,
            'catatan' => $request->catatan,
            'status' => 'menunggu'
        ]);

        return redirect()->route('reservasi.index')
            ->with('success', 'Reservasi berhasil ditambahkan!');
    }

    // Menghapus reservasi
    public function destroy($id)
    {
        Reservasi::findOrFail($id)->delete();

        return redirect()->route('reservasi.index')
            ->with('success', 'Reservasi berhasil dihapus!');
    }
    // Mengubah status reservasi
    public function updateStatus(Request $request, $id)
    {
    $request->validate([
        'status' => 'required|in:menunggu,dikonfirmasi,dibatalkan'
    ]);

    $reservasi = Reservasi::findOrFail($id);
    $reservasi->update([
        'status' => $request->status
    ]);

    return redirect()->route('reservasi.index')
        ->with('success', 'Status reservasi berhasil diperbarui!');
    }
}
