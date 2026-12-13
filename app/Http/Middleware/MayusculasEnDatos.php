<?php

namespace App\Http\Middleware;

use App\Support\Texto;
use Closure;
use Illuminate\Http\Request;

/** Pasa a MAYÚSCULAS los campos de texto listados en config/mayusculas.php antes de validar y guardar. */
class MayusculasEnDatos
{
    public function handle(Request $request, Closure $next)
    {
        if (in_array($request->method(), ['POST', 'PUT', 'PATCH'], true)) {
            $request->merge($this->convertir($request->all(), config('mayusculas.campos', [])));
        }

        return $next($request);
    }

    private function convertir(array $datos, array $campos): array
    {
        foreach ($datos as $clave => $valor) {
            if (is_array($valor)) {
                $datos[$clave] = $this->convertir($valor, $campos);   // listas como diagnosticos[0][nombre]
            } elseif (is_string($valor) && in_array($clave, $campos, true)) {
                $datos[$clave] = Texto::mayus($valor);
            }
        }
        return $datos;
    }
}
