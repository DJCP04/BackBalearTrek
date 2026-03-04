<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Laravel\Sanctum\PersonalAccessToken;

class WebTokenLoginMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (Auth::check()) {
            return $next($request);
        }

        $plainTextToken = (string) $request->query('token', '');

        if ($plainTextToken === '') {
            return $next($request);
        }

        $accessToken = PersonalAccessToken::findToken($plainTextToken);
        $user = $accessToken?->tokenable;

        if ($user) {
            Auth::login($user);
            $request->session()->regenerate();
        }

        return $next($request);
    }
}
