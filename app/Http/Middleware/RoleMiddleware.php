<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Middleware untuk membatasi akses halaman berdasarkan peran (role) pengguna.
 * Cara pakai di route: ->middleware('role:admin') atau ->middleware('role:user').
 */
class RoleMiddleware
{
    /**
     * Memeriksa apakah user sudah login dan memiliki role yang diizinkan.
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        // Jika belum login, arahkan ke halaman login.
        if (!$request->user()) {
            return redirect()->route('login')
                ->with('error', 'Silakan login terlebih dahulu untuk mengakses halaman ini.');
        }

        // Jika role user saat ini tidak termasuk dalam daftar role yang diizinkan, tolak akses (403).
        if (!in_array($request->user()->role, $roles, true)) {
            abort(403, 'Anda tidak memiliki hak akses ke halaman ini.');
        }

        // Jika lolos pemeriksaan, lanjutkan request ke controller tujuan.
        return $next($request);
    }
}
