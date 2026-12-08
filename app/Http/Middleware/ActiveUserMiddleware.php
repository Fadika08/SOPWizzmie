<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class ActiveUserMiddleware
{
    public function handle(
        Request $request,
        Closure $next
    ): Response {

        if (
            Auth::check()
            && !Auth::user()->is_active
        ) {

            $crewApp = $request->session()->get('crew_app', false);
            Auth::logout();

            $request
                ->session()
                ->invalidate();

            $request
                ->session()
                ->regenerateToken();

            return redirect()
                ->route($crewApp ? 'crew.app' : 'login')
                ->withErrors([
                    'email' =>
                    'Akun Anda sudah tidak aktif.',
                ]);
        }

        return $next($request);
    }
}
