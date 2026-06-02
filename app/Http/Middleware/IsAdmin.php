<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class IsAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        // Kalau sudah login dan role-nya adalah 'admin', boleh lewat
        if (Auth::check() && Auth::user()->role === 'admin') {
            return $next($request);
        }

        // Kalau bukan admin, tendang balik ke dashboard biasa
        return redirect('/dashboard')->with('error', 'Lu bukan admin, gak usah macam-macam.');
    }
}