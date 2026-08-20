<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ForcePasswordChange
{
    /**
     * Jika user punya flag force_password_change, redirect ke form ganti password.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (auth()->check() && auth()->user()->force_password_change) {
            // Izinkan akses ke halaman change-password dan logout
            if ($request->routeIs('password.change') || $request->routeIs('password.change.update') || $request->routeIs('logout')) {
                return $next($request);
            }

            return redirect()->route('password.change')
                ->with('warning', 'Anda wajib mengganti password sebelum melanjutkan.');
        }

        return $next($request);
    }
}
