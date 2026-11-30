<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsHR
{
    public function handle(Request $request, Closure $next): Response
    {
        // Memastikan pengguna sudah login
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $user = auth()->user();

        // Memastikan akun pengguna masih aktif
        if (!$user->is_active) {
            auth()->logout();

            return redirect()
                ->route('login')
                ->with('error', 'Akun Anda sedang tidak aktif.');
        }

        // Memastikan pengguna memiliki role HR
        if ($user->role !== 'hr') {
            abort(403, 'Anda tidak memiliki izin untuk mengakses halaman HR.');
        }

        return $next($request);
    }
}