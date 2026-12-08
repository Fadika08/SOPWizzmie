<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

class CrewMobileToken
{
    public function handle(Request $request, Closure $next): Response
    {
        $token = $request->bearerToken();
        abort_unless($token && preg_match('/\A[0-9a-f]{64}\z/', $token), 401, 'Silakan masuk ke aplikasi Crew.');
        $hash = hash('sha256', $token);
        $userId = DB::table('crew_mobile_tokens')->where('token_hash', $hash)
            ->where('expires_at', '>', now())->value('user_id');
        $user = $userId ? User::find($userId) : null;
        abort_unless($user?->isCrew() && $user->is_active, 401, 'Akun atau sesi Crew tidak aktif.');

        $request->setUserResolver(fn () => $user);
        $response = $next($request);
        $response->headers->set('Cache-Control', 'private, no-store');

        return $response;
    }
}
