<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CrewMiddleware
{
    public function handle(
        Request $request,
        Closure $next
    ): Response {

        abort_unless(config('crew.web_enabled'), 403, 'Gunakan aplikasi Android SOP Wizzmie Crew.');

        if (!auth()->check()) {
            return redirect()->route('login');
        }

        if (!auth()->user()->isCrew()) {
            abort(403, 'Anda tidak memiliki akses ke halaman ini.');
        }

        return $next($request);
    }
}
