<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureAuthenticatedOrStudent
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->user() || ($request->session()->has('auth_siswa_id') && $request->session()->get('auth_role') === 'siswa')) {
            return $next($request);
        }

        return redirect()->route('auth.pilih');
    }
}
