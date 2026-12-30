<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

/**
 * Controller autentikasi untuk menangani Login, Register (khusus User),
 * dan Logout sekaligus mengarahkan pengguna ke dashboard sesuai perannya.
 */
class AuthController extends Controller
{
    /**
     * Menampilkan halaman formulir Login.
     */
    public function showLogin()
    {
        return view('auth.login');
    }

    /**
     * Memproses kredensial login lalu mengarahkan ke dashboard Admin atau User.
     */
    public function login(Request $request)
    {
        // Validasi format email dan keberadaan password.
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'password.required' => 'Password wajib diisi.',
        ]);

        // Opsi "Ingat saya" agar sesi login tetap aktif jika dicentang.
        $remember = $request->boolean('remember');

        // Cek kecocokan email & password menggunakan guard autentikasi Laravel.
        if (Auth::attempt($credentials, $remember)) {
            // Regenerasi ID session untuk mencegah serangan session fixation.
            $request->session()->regenerate();

            $user = Auth::user();

            // Arahkan ke dashboard terpisah berdasarkan role akun.
            if ($user->isAdmin()) {
                return redirect()->route('admin.dashboard')
                    ->with('success', 'Selamat datang kembali, ' . $user->name . '!');
            }

            return redirect()->route('user.dashboard')
                ->with('success', 'Selamat datang, ' . $user->name . '! Anda berhasil login.');
        }

        // Jika login gagal, kembalikan ke form dengan pesan error tanpa membocorkan detail akun.
        return back()
            ->withInput($request->only('email', 'remember'))
            ->withErrors([
                'email' => 'Email atau password yang Anda masukkan salah.',
            ]);
    }

    /**
     * Menampilkan halaman formulir pendaftaran akun pelanggan (role: user).
     */
    public function showRegister()
    {
        return view('auth.register');
    }

    /**
     * Mendaftarkan akun pelanggan baru.
     * Role selalu dipaksa 'user' di sisi server agar tidak bisa mendaftar sebagai admin.
     */
    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:120',
            'email' => 'required|email|max:120|unique:users,email',
            'no_hp' => 'required|string|max:25',
            'password' => 'required|string|min:6|confirmed',
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email ini sudah terdaftar, silakan login.',
            'no_hp.required' => 'Nomor HP / WhatsApp wajib diisi.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        // Simpan akun baru dengan role otomatis 'user'.
        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'no_hp' => $validated['no_hp'],
            'password' => Hash::make($validated['password']),
            'role' => 'user',
        ]);

        // Otomatis login setelah registrasi berhasil lalu arahkan ke Dashboard User.
        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('user.dashboard')
            ->with('success', 'Akun berhasil dibuat! Selamat datang di Restoran Rasa Nusantara.');
    }

    /**
     * Mengakhiri sesi login pengguna secara aman dan mengarahkan ke Beranda.
     */
    public function logout(Request $request)
    {
        Auth::logout();

        // Hapus seluruh data session lama dan buat ulang token CSRF baru.
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')
            ->with('success', 'Anda berhasil logout.');
    }
}
