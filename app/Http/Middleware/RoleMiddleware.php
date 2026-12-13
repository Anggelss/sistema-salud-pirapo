<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

/** Zonas exclusivas por rol (el administrador siempre pasa). Se usa para Usuarios y Profesionales. */
class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string ...$roles)
    {
        $user = $request->user();
        if (!$user || !$user->activo || ($user->rol !== 'admin' && !in_array($user->rol, $roles, true))) {
            abort(403, 'Esta sección es solo para el administrador.');
        }
        return $next($request);
    }
}
