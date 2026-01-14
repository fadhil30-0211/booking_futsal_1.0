<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Pastikan user sudah login dan memiliki peran admin
        if (!auth()->check() || !auth()->user()->isAdmin()) {
            abort(403, 'Akses ditolak! Hanya admin yang dapat mengakses halaman ini.');
        }

        return $next($request);
    }
}
