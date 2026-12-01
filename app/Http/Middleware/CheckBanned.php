<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckBanned
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::user();
        if (Auth::check() && $user) {
            $user->clearExpiredBan();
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
                    ->with('ban_until_date', $user->banned_until?->format('d.m.Y'));
            }
        }

        return $next($request);
    }
}
