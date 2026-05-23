<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class TwoFactorMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user && $user->two_factor_enabled && !$request->session()->get('2fa_verified')) {
            if (!$request->routeIs('two-factor.*')) {
                return redirect()->route('two-factor.challenge');
            }
        }

        return $next($request);
    }
}
