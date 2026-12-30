<?php

namespace App\Http\Controllers;

use App\Models\Meja;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/**
 * Controller untuk mengelola CRUD data pilihan meja restoran (Tambah, Lihat, Edit, Hapus).
 */
class MejaController extends Controller
{
    /**
     * Menampilkan halaman daftar seluruh meja beserta jumlah reservasi terkait
     * dan ringkasan status masing-masing meja.
     */
    public function index()
    {
        // withCount('reservasi') menambahkan atribut `reservasi_count` pada setiap meja
        // agar kita tahu berapa riwayat reservasi yang terhubung dengan meja tersebut.
        $meja = Meja::withCount('reservasi')
            ->orderBy('nomor_meja')
            ->get();

        // Menghitung ringkasan jumlah meja berdasarkan statusnya.
        $totalMeja = $meja->count();
        $mejaTersedia = $meja->where('status', 'tersedia')->count();
        $mejaDipesan = $meja->where('status', 'dipesan')->count();
        $mejaTidakTersedia = $meja->where('status', 'tidak_tersedia')->count();

        return view('meja.index', compact(
            'meja',
            'totalMeja',
            'mejaTersedia',
            'mejaDipesan',
            'mejaTidakTersedia'
        ));
    }

    /**
     * Menampilkan halaman formulir untuk menambahkan data meja baru.
     */
    public function create()
    {
        return view('meja.create');
    }

    /**
     * Memvalidasi input dan menyimpan data meja baru ke database.
     */
    public function store(Request $request)
    {
        // Validasi input beserta pesan error dalam bahasa Indonesia.
        $validated = $request->validate([
            'nomor_meja' => 'required|string|max:20|unique:meja,nomor_meja',
            'kapasitas' => 'required|integer|min:1|max:50',
            'status' => 'required|in:tersedia,dipesan,tidak_tersedia',
        ], [
            'nomor_meja.required' => 'Nomor meja wajib diisi.',
            'nomor_meja.unique' => 'Nomor meja sudah terdaftar, silakan gunakan nomor lain.',
            'kapasitas.required' => 'Kapasitas meja wajib diisi.',
            'kapasitas.integer' => 'Kapasitas harus berupa angka.',
            'kapasitas.min' => 'Kapasitas minimal 1 orang.',
            'status.required' => 'Status meja wajib dipilih.',
            'status.in' => 'Status meja tidak valid.',
        ]);

        // Normalisasi nomor meja: hapus spasi di awal/akhir dan ubah ke huruf besar.
        $validated['nomor_meja'] = strtoupper(trim($validated['nomor_meja']));

        // Simpan data meja baru ke tabel `meja`.
        Meja::create($validated);

        // Kembali ke halaman daftar meja dengan pesan sukses.
        return redirect()->route('meja.index')
            ->with('success', 'Data meja ' . $validated['nomor_meja'] . ' berhasil ditambahkan!');
    }

    /**
     * Menampilkan halaman formulir edit untuk meja tertentu.
     * Laravel otomatis mencari data Meja berdasarkan parameter URL (route model binding).
     */
    public function edit(Meja $meja)
    {
        return view('meja.edit', compact('meja'));
    }

    /**
     * Memvalidasi perubahan dan memperbarui data meja di database.
     */
    public function update(Request $request, Meja $meja)
    {
        // Rule::unique(...)->ignore($meja->id) mengizinkan meja tetap memakai nomornya sendiri
        // saat diedit, tetapi tetap menolak jika nomor sama dengan meja lain.
        $validated = $request->validate([
            'nomor_meja' => [
                'required',
                'string',
                'max:20',
                Rule::unique('meja', 'nomor_meja')->ignore($meja->id),
            ],
            'kapasitas' => 'required|integer|min:1|max:50',
            'status' => 'required|in:tersedia,dipesan,tidak_tersedia',
        ], [
            'nomor_meja.required' => 'Nomor meja wajib diisi.',
            'nomor_meja.unique' => 'Nomor meja sudah digunakan meja lain.',
            'kapasitas.required' => 'Kapasitas meja wajib diisi.',
            'kapasitas.integer' => 'Kapasitas harus berupa angka.',
            'kapasitas.min' => 'Kapasitas minimal 1 orang.',
            'status.required' => 'Status meja wajib dipilih.',
            'status.in' => 'Status meja tidak valid.',
        ]);

        // Normalisasi format nomor meja menjadi huruf besar.
        $validated['nomor_meja'] = strtoupper(trim($validated['nomor_meja']));

        // Perbarui data meja di database.
        $meja->update($validated);

        return redirect()->route('meja.index')
            ->with('success', 'Data meja ' . $validated['nomor_meja'] . ' berhasil diperbarui!');
    }

    /**
     * Menghapus data meja dari database.
     * Catatan: reservasi terkait ikut terhapus otomatis karena foreign key memakai cascadeOnDelete.
     */
    public function destroy(Meja $meja)
    {
        // Simpan nomor meja dulu agar bisa ditampilkan pada pesan sukses setelah dihapus.
        $nomor = $meja->nomor_meja;
        $meja->delete();

        return redirect()->route('meja.index')
            ->with('success', 'Data meja ' . $nomor . ' berhasil dihapus!');
    }
}
