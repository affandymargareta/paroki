<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class JabatanMiddleware
{
    public function handle($request, Closure $next, ...$jabatans)
    {
        $user = Auth::user();

        if (!$user || !in_array($user->jabatan, $jabatans)) {
            abort(403, '🚫 Akses ditolak: Anda tidak memiliki izin.');
        }

        return $next($request);
    }
}

