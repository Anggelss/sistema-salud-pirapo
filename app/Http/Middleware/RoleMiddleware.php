<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

/** Deja pasar solo a los roles indicados en la ruta (el admin siempre pasa). */
class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string ...$roles)
    {
        if (!$request->user()?->puede(...$roles)) {
            abort(403, 'No tiene permiso para entrar a esta sección.');
        }
        return $next($request);
    }
}
