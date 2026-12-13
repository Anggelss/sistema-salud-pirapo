<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/** Si el administrador desactiva a un usuario que está conectado, se le cierra la sesión. */
class UsuarioActivo
{
    public function handle(Request $request, Closure $next)
    {
        if ($request->user() && !$request->user()->activo) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')->withErrors(['cedula' => 'Su usuario está desactivado. Consulte con el administrador.']);
        }
        return $next($request);
    }
}
