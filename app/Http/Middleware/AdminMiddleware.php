<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Cek apakah user sudah login (auth middleware sudah handle ini)
        if (!Auth::check()) {
            return redirect()->route('login');
        }
        
        // Cek apakah user adalah admin
        if (Auth::user()->role !== 'admin') {
            // Jika bukan admin, redirect atau abort
            return redirect('/')->with('error', 'Akses ditolak. Hanya admin yang dapat mengakses.');
        }
        
        return $next($request);
    }
}