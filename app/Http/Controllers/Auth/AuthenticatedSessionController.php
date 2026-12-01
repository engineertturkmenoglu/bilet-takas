<?php

namespace App\Http\Controllers\Auth;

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
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $user = Auth::user();
        $user->clearExpiredBan();
        $user->refresh();

        if ($user->isBanned()) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            $daysRemaining = $user->banned_until
                ? max(0, (int) $user->banned_until->diffInDays(now(), false))
                : null;
            return redirect()->route('login')
                ->with('error', 'Hesabınız yasaklanmıştır.')
                ->with('ban_reason', $user->ban_reason)
                ->with('ban_days_remaining', $daysRemaining)
                ->with('ban_until_date', $user->banned_until?->format('d.m.Y'))
                ->withInput($request->only('email'));
        }

        $request->session()->regenerate();

        return redirect()->intended(route('tickets.index', absolute: false));
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
