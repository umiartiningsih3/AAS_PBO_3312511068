<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class EnsureAdmin
{
    public function handle(Request $request, Closure $next)
    {
        if (session('auth_type') !== 'admin') {
            return redirect()->route('login')->with('error', 'Silakan login sebagai Admin HR terlebih dahulu');
        }

        return $next($request);
    }
}
