<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;
use App\Models\Role;

class CheckRoleAdmin
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next)
    {
        $user = Auth::user();

        // Comprovar si està autenticat
        if (!$user) {
            return response()->view('auth.login', [], 401);
        }

        // Comprovar si és admin
        if (!$user->isAdmin()) {
            abort(403, 'Accés denegat: No tienes permisos para acceder al backoffice');
        }
        return $next($request);
    }
}
