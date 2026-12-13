<?php

namespace App\Rules;

use App\Support\Texto;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

/**
 * El distrito tiene que existir dentro del departamento elegido (config/his.php).
 * Si no existe, el mensaje sugiere el más parecido: «PIRAPOPO» => ¿Quiso decir PIRAPÓ?
 * Si el departamento es EXTRANJERO, el "distrito" es el país de residencia.
 */
class DistritoValido implements ValidationRule
{
    public function __construct(private ?string $departamento)
    {
    }

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $valor = (string) $value;

        if (Texto::clave((string) $this->departamento) === 'EXTRANJERO') {
            $paises = array_keys(config('his.paises'));
            if (!Texto::enCatalogo($valor, $paises)) {
                $sugerencia = Texto::sugerencia($valor, $paises);
                $fail("«{$valor}» no está en la lista de países." . ($sugerencia ? " ¿Quiso decir {$sugerencia}?" : ' Elija uno de la lista.'));
            }
            return;
        }

        $departamento = Texto::enCatalogo($this->departamento, config('his.departamentos'));
        if (!$departamento) {
            return; // el departamento se valida por separado
        }

        $distritos = config('his.distritos')[$departamento] ?? [];
        if (!$distritos || Texto::enCatalogo($valor, $distritos)) {
            return;
        }

        $sugerencia = Texto::sugerencia($valor, $distritos);
        $fail("«{$valor}» no es un distrito de {$departamento}." . ($sugerencia ? " ¿Quiso decir {$sugerencia}?" : ' Elija uno de la lista.'));
    }
}
