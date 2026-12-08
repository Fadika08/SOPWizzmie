<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use BackedEnum;

class AdminMiddleware
{
    public function handle(
        Request $request,
        Closure $next
    ): Response {
        // Pastikan pengguna sudah login.
        $user = $request->user();

        if (!$user) {
            return redirect()->route('login');
        }

        // Ambil role pengguna.
        $role = $user->role;

        // Jika role berupa Enum, ambil nilai aslinya.
        if ($role instanceof BackedEnum) {
            $role = $role->value;
        }

        // Normalisasi role menjadi string.
        $role = strtolower(trim((string) $role));

        // Hanya pengguna dengan role admin yang diizinkan.
        if ($role !== 'admin') {
            abort(
                403,
                'Anda tidak memiliki akses ke halaman ini.'
            );
        }

        return $next($request);
    }
}
