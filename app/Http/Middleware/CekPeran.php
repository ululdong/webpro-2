<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CekPeran
{
    public function handle(Request $request, Closure $next, string $peran)
    {
        $guard = $peran === 'konselor' || $peran === 'bk' ? 'bk' : 'siswa';

        if (!Auth::guard($guard)->check()) {
            return redirect()->route($guard === 'bk' ? 'bk.login' : 'login');
        }

        if ($guard === 'siswa' && ($peran !== 'siswa')) {
            abort(403, 'Akses ditolak. Anda tidak memiliki izin untuk halaman ini.');
        }

        return $next($request);
    }
}
