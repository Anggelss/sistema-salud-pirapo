<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

/** Cédula (tipo 1): solo números. Pasaporte o documento extranjero (tipo 2): letras y números. */
class NumeroDocumento implements ValidationRule
{
    public function __construct(private ?string $tipo)
    {
    }

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $texto = (string) $value;

        if ($this->tipo === '1' && !preg_match('/^\d{4,10}$/', $texto)) {
            $fail('La cédula solo puede tener números (entre 4 y 10 dígitos), sin puntos ni letras.');
        }
        if ($this->tipo === '2' && !preg_match('/^[A-Z0-9]{4,20}$/', $texto)) {
            $fail('El pasaporte o documento solo puede tener letras y números, sin espacios ni símbolos (4 a 20 caracteres).');
        }
    }
}
