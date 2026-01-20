<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class SiswaMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        // Check if siswa is logged in via session
        if (!session('login_siswa') || session('role') !== 'siswa') {
            return redirect()->route('login')->withErrors([
                'username' => 'Silakan login sebagai siswa terlebih dahulu'
            ]);
        }

        return $next($request);
    }
}
