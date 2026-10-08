<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CheckRole
{
    public function handle(Request $request, Closure $next, ...$roles)
    {
        // Cek user sudah login
        if (!session('user_id')) {
            return redirect('/login')->with('error', 'Silakan login terlebih dahulu');
        }
        
        // Cek role
        if (!in_array(session('user_role'), $roles)) {
            // Redirect ke dashboard sesuai role masing-masing
            $role = session('user_role');
            if ($role === 'admin') return redirect('/dashboard');
            if ($role === 'mentor') return redirect('/mentor/dashboard');
            if ($role === 'peserta') return redirect('/peserta/dashboard');
            return redirect('/login');
        }
        
        return $next($request);
    }
}