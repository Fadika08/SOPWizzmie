<?php

namespace App\Http\Controllers\Auth;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(Request $request): View|RedirectResponse
    {
        if (config('crew.web_enabled') && str_contains((string) $request->userAgent(), ' SOPCrewAndroid/1.0')) {
            return redirect()->route('crew.app');
        }

        return view('auth.login');
    }

    public function createForCrew(Request $request): View|RedirectResponse
    {
        abort_unless(config('crew.web_enabled'), 403, 'Gunakan aplikasi Android SOP Wizzmie Crew.');

        if ($request->user()) {
            abort_unless($request->user()->isCrew(), 403);

            if ($request->user()->is_active) {
                return redirect()->route('crew.dashboard');
            }

            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
        }

        return view('auth.login', ['crewApp' => true]);
    }

    public function storeForCrew(LoginRequest $request): RedirectResponse
    {
        abort_unless(config('crew.web_enabled'), 403, 'Gunakan aplikasi Android SOP Wizzmie Crew.');

        abort_if($request->user() && !$request->user()->isCrew(), 403);
        $request->authenticate([
            'role' => UserRole::CREW->value,
            'is_active' => true,
        ]);
        $request->session()->regenerate();
        $request->session()->forget('url.intended');
        $request->session()->put('crew_app', true);

        return redirect()->route('crew.dashboard');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate(config('crew.web_enabled')
            ? []
            : ['role' => UserRole::ADMIN->value, 'is_active' => true]);

        $request->session()->regenerate();

        return redirect()->intended(route('dashboard', absolute: false));
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $crewApp = $request->session()->get('crew_app', false);
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return $crewApp ? redirect()->route('crew.app') : redirect('/');
    }
}
