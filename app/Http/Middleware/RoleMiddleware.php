<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Memeriksa hak akses berdasarkan role pengguna.
     *
     * Selama proses migrasi, nilai superadmin masih
     * digunakan untuk akun Admin baru yang belum
     * dikonversi di database.
     */
    public function handle(
        Request $request,
        Closure $next,
        ...$roles
    ): Response {

        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();

        if (!in_array($user->role, $roles, true)) {
            abort(
                403,
                'Anda tidak memiliki izin untuk mengakses halaman ini.'
            );
        }

        return $next($request);
    }
}
