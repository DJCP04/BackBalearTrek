<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class CheckRoleAdminSecure
{
    /**
     * Handle an incoming request.
     * Soporta autenticación web (sesiones) y API (Sanctum)
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Intentar autenticar con Sanctum primero (para APIs)
        if (Auth::guard('sanctum')->check()) {
            $user = Auth::guard('sanctum')->user();
            
            if (!$user->isAdmin()) {
                return response()->json(['message' => 'Accés denegat: permisos insuficients'], 403);
            }
            
            return $next($request);
        }
        
        // Sino, usar sesión web
        $user = Auth::user();
        
        if (!$user) {
            return response()->view('auth.login', [], 401);
        }
        
        if (!$user->isAdmin()) {
            abort(403, 'Accés denegat: No tienes permisos para acceder al backoffice');
        }
        
        return $next($request);
    }
}
