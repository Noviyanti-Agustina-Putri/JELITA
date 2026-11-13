<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureRole
{
    public function handle(Request $request, Closure $next, string $role): Response
    {
        if ($role === 'guru' && $request->user()?->role === 'guru') {
            return $next($request);
        }

        if ($role === 'siswa' && session('auth_role') === 'siswa' && $request->session()->has('auth_siswa_id')) {
            return $next($request);
        }

        if ($request->user() || $request->session()->has('auth_siswa_id')) {
            return redirect()->route('auth.redirect');
        }

        return redirect()->route('auth.pilih');
    }
}
