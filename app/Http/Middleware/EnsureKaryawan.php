<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class EnsureKaryawan
{
    public function handle(Request $request, Closure $next)
    {
        if (session('auth_type') !== 'karyawan') {
            return redirect()->route('login')->with('error', 'Silakan login sebagai Karyawan terlebih dahulu');
        }

        return $next($request);
    }
}
