<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

/** Deja pasar solo si el usuario tiene al menos uno de los accesos indicados en la ruta. */
class PermisoMiddleware
{
    public function handle(Request $request, Closure $next, string ...$claves)
    {
        if (!$request->user()?->tiene(...$claves)) {
            abort(403, 'No tiene permiso para entrar a esta sección. Consulte con el administrador.');
        }
        return $next($request);
    }
}
