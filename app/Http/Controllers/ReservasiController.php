<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use App\Models\Meja;
use App\Models\Reservasi;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * Controller untuk seluruh alur reservasi (LK 8)
 * serta fitur manajemen daftar reservasi dari LK 5 (lihat, ubah status, hapus).
 */
class ReservasiController extends Controller
{
    /**
     * Menampilkan halaman daftar seluruh reservasi beserta ringkasan status.
     * (Fitur utama dari LK 5 yang tetap dipertahankan.)
     */
    public function index()
    {
        // Eager loading relasi `pelanggan` dan `meja` untuk mencegah query N+1,
        // lalu urutkan dari reservasi yang paling baru dibuat.
        $reservasi = Reservasi::with(['pelanggan', 'meja'])
            ->latest()
            ->get();

        // Data meja diurutkan untuk keperluan referensi di halaman.
        $meja = Meja::orderBy('nomor_meja')->get();

        // Menghitung statistik status reservasi untuk kartu ringkasan.
        $totalReservasi = $reservasi->count();
        $menunggu = $reservasi->where('status', 'menunggu')->count();
        $dikonfirmasi = $reservasi->where('status', 'dikonfirmasi')->count();
        $dibatalkan = $reservasi->where('status', 'dibatalkan')->count();

        return view('reservasi.index', compact(
            'reservasi',
            'meja',
            'totalReservasi',
            'menunggu',
            'dikonfirmasi',
            'dibatalkan'
        ));
    }

    /**
     * Menampilkan halaman formulir reservasi yang terpisah.
     * Mendukung pemilihan meja otomatis dari URL (?meja_id=...) dan pemulihan draft session.
     */
    public function create(Request $request)
    {
        // Ambil semua meja agar bisa ditampilkan di dropdown (meja tak tersedia dinonaktifkan).
        $meja = Meja::orderBy('nomor_meja')->get();

        // Prioritaskan input lama (saat validasi gagal), lalu query string meja_id dari beranda/daftar meja.
        $selectedMejaId = old('meja_id', $request->query('meja_id'));

        // Ambil draft reservasi dari session (jika pengguna kembali dari halaman konfirmasi untuk ubah data).
        $draft = session('reservasi_draft', []);

        // Jika tidak ada old input dan pengguna tidak memilih meja baru lewat URL,
        // gunakan pilihan meja yang sebelumnya tersimpan di draft.
        if (!old() && !empty($draft) && !$request->has('meja_id')) {
            $selectedMejaId = $draft['meja_id'] ?? $selectedMejaId;
        }

        // Isi otomatis data pelanggan dari akun yang sedang login jika draft belum terisi.
        if (Auth::check()) {
            $user = Auth::user();
            $draft['nama'] = $draft['nama'] ?? $user->name;
            $draft['email'] = $draft['email'] ?? $user->email;
            $draft['no_hp'] = $draft['no_hp'] ?? ($user->no_hp ?? '');
        }

        return view('reservasi.create', compact('meja', 'selectedMejaId', 'draft'));
    }

    /**
     * Memvalidasi data formulir reservasi terlebih dahulu dan menyimpannya sementara
     * di session (`reservasi_draft`) sebelum diarahkan ke halaman konfirmasi.
     */
    public function konfirmasi(Request $request)
    {
        // Jalankan validasi dasar input formulir.
        $validated = $this->validateReservasi($request);

        // Ambil data meja yang dipilih untuk pemeriksaan bisnis (status & kapasitas).
        $meja = Meja::findOrFail($validated['meja_id']);

        // Tolak jika meja yang dipilih sedang tidak berstatus 'tersedia'.
        if ($meja->status !== 'tersedia') {
            return back()
                ->withInput()
                ->withErrors(['meja_id' => 'Meja ' . $meja->nomor_meja . ' saat ini tidak tersedia untuk dipesan.']);
        }

        // Tolak jika jumlah tamu melebihi kapasitas maksimal meja yang dipilih.
        if ($validated['jumlah_tamu'] > $meja->kapasitas) {
            return back()
                ->withInput()
                ->withErrors(['jumlah_tamu' => 'Jumlah tamu (' . $validated['jumlah_tamu'] . ' orang) melebihi kapasitas meja ' . $meja->nomor_meja . ' (' . $meja->kapasitas . ' orang).']);
        }

        // Simpan data yang sudah valid ke session (belum ditulis ke database!).
        session(['reservasi_draft' => $validated]);

        // Gunakan redirect (pola Post/Redirect/Get) agar refresh halaman konfirmasi aman.
        return redirect()->route('reservasi.konfirmasi.show');
    }

    /**
     * Menampilkan halaman konfirmasi agar pelanggan dapat memeriksa detail
     * reservasi sebelum benar-benar disimpan ke database.
     */
    public function showKonfirmasi()
    {
        // Ambil data draft dari session.
        $data = session('reservasi_draft');

        // Jika belum ada draft (misal akses URL langsung), kembalikan ke form reservasi.
        if (!$data) {
            return redirect()->route('reservasi.create')
                ->with('error', 'Silakan lengkapi formulir reservasi terlebih dahulu.');
        }

        // Pastikan meja yang ada di draft masih tersedia di database.
        $meja = Meja::find($data['meja_id']);
        if (!$meja) {
            session()->forget('reservasi_draft');
            return redirect()->route('reservasi.create')
                ->with('error', 'Meja yang dipilih sudah tidak ditemukan. Silakan pilih meja lain.');
        }

        return view('reservasi.konfirmasi', compact('data', 'meja'));
    }

    /**
     * Menyimpan reservasi secara permanen ke database setelah dikonfirmasi,
     * lalu mengarahkan pengguna ke halaman bukti/tiket reservasi berhasil.
     */
    public function store(Request $request)
    {
        // Validasi ulang di sisi server untuk mencegah manipulasi input dari browser.
        $validated = $this->validateReservasi($request);

        // Cek ulang keberadaan, kapasitas, dan status meja saat penyimpanan.
        $meja = Meja::findOrFail($validated['meja_id']);

        if ($validated['jumlah_tamu'] > $meja->kapasitas) {
            return redirect()->route('reservasi.create')
                ->withInput()
                ->withErrors(['jumlah_tamu' => 'Jumlah tamu (' . $validated['jumlah_tamu'] . ' orang) melebihi kapasitas meja ' . $meja->nomor_meja . ' (' . $meja->kapasitas . ' orang).']);
        }

        if ($meja->status !== 'tersedia') {
            return redirect()->route('reservasi.create')
                ->withInput()
                ->withErrors(['meja_id' => 'Meja ' . $meja->nomor_meja . ' saat ini tidak tersedia untuk dipesan.']);
        }

        // Simpan atau perbarui data pelanggan berdasarkan email unik agar tidak duplikat.
        $pelanggan = Pelanggan::updateOrCreate(
            ['email' => $validated['email']],
            [
                'nama' => $validated['nama'],
                'no_hp' => $validated['no_hp'],
            ]
        );

        // Buat record reservasi baru dengan status awal 'menunggu' dan hubungkan ke user login.
        $reservasi = Reservasi::create([
            'user_id' => Auth::id(),
            'pelanggan_id' => $pelanggan->id,
            'meja_id' => $validated['meja_id'],
            'tanggal' => $validated['tanggal'],
            'jam' => $validated['jam'],
            'jumlah_tamu' => $validated['jumlah_tamu'],
            'catatan' => $validated['catatan'] ?? null,
            'status' => 'menunggu',
        ]);

        // Bersihkan draft di session karena reservasi sudah berhasil disimpan.
        session()->forget('reservasi_draft');

        // Arahkan ke halaman bukti reservasi / tiket untuk ID reservasi yang baru dibuat.
        return redirect()->route('reservasi.sukses', $reservasi->id)
            ->with('success', 'Reservasi berhasil dibuat dan disimpan!');
    }

    /**
     * Menampilkan halaman reservasi berhasil lengkap dengan bukti atau tiket reservasi.
     */
    public function sukses($id)
    {
        // Ambil reservasi beserta data pelanggan dan meja; jika ID tidak ada tampilkan 404.
        $reservasi = Reservasi::with(['pelanggan', 'meja'])->findOrFail($id);

        // Keamanan akses: admin boleh melihat semua tiket, sedangkan user hanya tiket miliknya.
        $user = Auth::user();
        if ($user && !$user->isAdmin() && $reservasi->user_id !== $user->id) {
            abort(403, 'Anda tidak memiliki akses untuk melihat tiket reservasi ini.');
        }

        return view('reservasi.sukses', compact('reservasi'));
    }

    /**
     * Mengunduh bukti tiket reservasi dalam format PDF menggunakan Dompdf.
     */
    public function downloadPdf($id)
    {
        $reservasi = Reservasi::with(['pelanggan', 'meja'])->findOrFail($id);

        $user = Auth::user();
        if ($user && !$user->isAdmin() && $reservasi->user_id !== $user->id) {
            abort(403, 'Anda tidak memiliki akses untuk mengunduh tiket reservasi ini.');
        }

        $pdf = Pdf::loadView('reservasi.pdf-tiket', compact('reservasi'))
            ->setPaper('a5', 'landscape');

        return $pdf->download('tiket-' . $reservasi->kode_reservasi . '.pdf');
    }

    /**
     * Mengekspor laporan daftar reservasi ke format PDF (khusus Administrator).
     * Mendukung parameter query opsional ?status=menunggu|dikonfirmasi|dibatalkan.
     */
    public function exportPdf(Request $request)
    {
        $allowedStatus = ['menunggu', 'dikonfirmasi', 'dibatalkan'];
        $statusFilter = $request->query('status');

        $query = Reservasi::with(['pelanggan', 'meja'])->latest();

        if ($statusFilter && in_array($statusFilter, $allowedStatus, true)) {
            $query->where('status', $statusFilter);
            $filterLabel = 'Status ' . ucfirst($statusFilter);
            $fileSuffix = '-' . $statusFilter;
        } else {
            $filterLabel = 'Semua Status';
            $fileSuffix = '-semua';
        }

        $reservasi = $query->get();

        $totalReservasi = $reservasi->count();
        $menunggu = $reservasi->where('status', 'menunggu')->count();
        $dikonfirmasi = $reservasi->where('status', 'dikonfirmasi')->count();
        $dibatalkan = $reservasi->where('status', 'dibatalkan')->count();

        $pdf = Pdf::loadView('reservasi.pdf-laporan', compact(
            'reservasi',
            'totalReservasi',
            'menunggu',
            'dikonfirmasi',
            'dibatalkan',
            'filterLabel'
        ))->setPaper('a4', 'landscape');

        return $pdf->download('laporan-reservasi' . $fileSuffix . '-' . date('Ymd') . '.pdf');
    }

    /**
     * Menghapus data reservasi dari database.
     * (Fitur LK 5 dipertahankan.)
     */
    public function destroy($id)
    {
        Reservasi::findOrFail($id)->delete();

        return redirect()->route('reservasi.index')
            ->with('success', 'Reservasi berhasil dihapus!');
    }

    /**
     * Memperbarui status reservasi (menunggu, dikonfirmasi, atau dibatalkan).
     * (Fitur LK 5 dipertahankan.)
     */
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:menunggu,dikonfirmasi,dibatalkan',
        ]);

        $reservasi = Reservasi::findOrFail($id);
        $reservasi->update([
            'status' => $request->status,
        ]);

        // Kembali ke halaman sebelumnya (dashboard admin atau daftar reservasi).
        return back()
            ->with('success', 'Status reservasi berhasil diperbarui!');
    }

    /**
     * Method pembantu privat untuk memusatkan aturan dan pesan validasi reservasi
     * agar dapat dipakai ulang oleh method `konfirmasi()` dan `store()`.
     */
    private function validateReservasi(Request $request): array
    {
        return $request->validate([
            'nama' => 'required|string|max:120',
            'email' => 'required|email|max:120',
            'no_hp' => 'required|string|max:25',
            'meja_id' => 'required|exists:meja,id',
            'tanggal' => 'required|date',
            'jam' => 'required',
            'jumlah_tamu' => 'required|integer|min:1',
            'catatan' => 'nullable|string|max:500',
        ], [
            'nama.required' => 'Nama pelanggan wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'no_hp.required' => 'Nomor HP wajib diisi.',
            'meja_id.required' => 'Silakan pilih meja restoran.',
            'meja_id.exists' => 'Meja yang dipilih tidak ditemukan.',
            'tanggal.required' => 'Tanggal reservasi wajib diisi.',
            'jam.required' => 'Jam reservasi wajib diisi.',
            'jumlah_tamu.required' => 'Jumlah tamu wajib diisi.',
            'jumlah_tamu.integer' => 'Jumlah tamu harus berupa angka.',
            'jumlah_tamu.min' => 'Jumlah tamu minimal 1 orang.',
        ]);
    }
}
