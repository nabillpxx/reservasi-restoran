<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * Middleware guest: mencegah user yang sudah login membuka halaman login/register lagi,
 * lalu langsung mengarahkannya ke dashboard sesuai role masing-masing.
 */
class RedirectIfAuthenticated
{
    /**
     * Menangani request masuk pada route khusus tamu (guest).
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, string ...$guards): Response
    {
        $guards = empty($guards) ? [null] : $guards;

        foreach ($guards as $guard) {
            if (Auth::guard($guard)->check()) {
                // Arahkan Admin ke dashboard admin, User ke dashboard user.
                $user = Auth::guard($guard)->user();
                $targetRoute = $user->isAdmin() ? 'admin.dashboard' : 'user.dashboard';

                return redirect()->route($targetRoute);
            }
        }

        return $next($request);
    }
}
