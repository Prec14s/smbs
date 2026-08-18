<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureNasabah
{
    /** Membatasi akses portal hanya untuk akun dengan role Nasabah. */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user || ! $user->isNasabah()) {
            if ($user && $user->isStaff()) {
                return redirect()->route('dashboard');
            }

            abort(403, 'Anda tidak memiliki akses ke halaman ini.');
        }

        if (! $user->nasabah_id) {
            abort(403, 'Akun Anda belum terhubung dengan data nasabah. Hubungi admin bank sampah.');
        }

        return $next($request);
    }
}
