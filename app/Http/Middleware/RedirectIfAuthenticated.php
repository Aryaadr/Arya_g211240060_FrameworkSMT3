<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class RedirectIfAuthenticated
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Jika user sudah login, arahkan ke halaman utama
        if (Auth::check()) {
            return redirect('/perpus');
        }

        // Jika belum login, lanjutkan request ke halaman yang diminta
        return $next($request);
    }
}
