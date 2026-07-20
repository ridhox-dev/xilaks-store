<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        // Cek apakah user sudah login
        if (!Auth::check()) {
            return redirect('/admin/login');
        }

        // (Opsional) Cek apakah user adalah admin
        // Bisa pakai role atau field is_admin di tabel users
        // if (!Auth::user()->is_admin) {
        //     abort(403, 'Akses admin ditolak!');
        // }

        return $next($request);
    }
}