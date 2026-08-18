<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureStaff
{
    /**
     * Membatasi akses hanya untuk Super Admin, Admin, dan Petugas.
     * Akun dengan role Nasabah akan diarahkan ke portal mereka sendiri.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user || ! $user->isStaff()) {
            if ($user && $user->isNasabah()) {
                return redirect()->route('portal.dashboard');
            }

            abort(403, 'Anda tidak memiliki akses ke halaman ini.');
        }

        return $next($request);
    }
}
